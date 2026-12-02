<?php
// Dịch vụ tự động duy trì lịch chiếu cuốn chiếu 6 ngày liên tiếp từ hôm nay
class ShowtimeSyncService {
    private static $checkedInRequest = false;

    public static function ensureRollingWindow(PDO $db, ?int $cinemaScope = null, bool $force = false): array {
        $today = date('Y-m-d');
        $targetDates = [];
        for ($i = 0; $i < 6; $i++) {
            $targetDates[] = date('Y-m-d', strtotime("+$i days", strtotime($today)));
        }
        $endDate = end($targetDates);

        if (!$force) {
            if (self::$checkedInRequest) {
                return ['deleted' => 0, 'inserted' => 0, 'skipped' => true];
            }
            self::$checkedInRequest = true;

            $checkStmt = $db->prepare("
                SELECT
                    (SELECT COUNT(*) FROM showtimes WHERE show_date < ? AND id NOT IN (SELECT DISTINCT showtime_id FROM bookings WHERE status NOT IN ('cancelled', 'refunded'))) AS past_cnt,
                    (SELECT COUNT(DISTINCT show_date) FROM showtimes WHERE show_date BETWEEN ? AND ?) AS window_days
            ");
            $checkStmt->execute([$today, $today, $endDate]);
            $st = $checkStmt->fetch(PDO::FETCH_ASSOC);

            if ((int)($st['past_cnt'] ?? 0) === 0 && (int)($st['window_days'] ?? 0) >= 6) {
                return ['deleted' => 0, 'inserted' => 0, 'skipped' => true];
            }
        }

        $startedTx = !$db->inTransaction() && $db->beginTransaction();
        try {
            // 1. Xóa các suất chiếu cũ trong quá khứ chưa có vé đặt
            $delSql = "DELETE FROM showtimes WHERE show_date < ? AND id NOT IN (SELECT DISTINCT showtime_id FROM bookings WHERE status NOT IN ('cancelled', 'refunded'))";
            $delParams = [$today];
            if ($cinemaScope !== null) {
                $delSql .= " AND cinema_id = ?";
                $delParams[] = $cinemaScope;
            }
            $delStmt = $db->prepare($delSql);
            $delStmt->execute($delParams);
            $deleted = $delStmt->rowCount();

            // 2. Lấy danh sách phim đang chiếu và danh sách rạp
            $movies = $db->query("SELECT id, COALESCE(NULLIF(duration, 0), 120) AS duration FROM movies WHERE status = 'now_showing' ORDER BY id LIMIT 30")->fetchAll(PDO::FETCH_ASSOC);
            if ($cinemaScope !== null) {
                $cStmt = $db->prepare("SELECT id FROM cinemas WHERE id = ?");
                $cStmt->execute([$cinemaScope]);
                $cinemas = $cStmt->fetchAll(PDO::FETCH_COLUMN);
            } else {
                $cinemas = $db->query("SELECT id FROM cinemas ORDER BY id")->fetchAll(PDO::FETCH_COLUMN);
            }

            // 3. Kiểm tra các suất chiếu đã tồn tại trong 6 ngày tới
            $existStmt = $db->prepare("SELECT movie_id, cinema_id, show_date, show_time FROM showtimes WHERE show_date BETWEEN ? AND ?");
            $existStmt->execute([$today, $endDate]);
            $existingMap = [];
            while ($r = $existStmt->fetch(PDO::FETCH_ASSOC)) {
                [$h, $m] = explode(':', $r['show_time']);
                $existingMap[(int)$r['movie_id']][(int)$r['cinema_id']][$r['show_date']][] = ((int)$h) * 60 + (int)$m;
            }

            // Tạo khung giờ cách nhau 15 phút từ 09:00 đến 23:15
            $slots = range(9 * 60, 23 * 60 + 15, 15);
            $insStmt = $db->prepare("
                INSERT INTO showtimes (movie_id, cinema_id, room_name, show_date, show_time, end_time, price, status, start_datetime, end_datetime, ticket_price)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'scheduled', ?, ?, ?)
            ");

            $inserted = 0;
            foreach ($movies as $movie) {
                $mId = (int)$movie['id'];
                $duration = (int)$movie['duration'];
                foreach ($cinemas as $cinemaId) {
                    $cId = (int)$cinemaId;
                    $prevSig = '';
                    foreach ($targetDates as $dStr) {
                        if (!empty($existingMap[$mId][$cId][$dStr])) {
                            $prevSig = implode(',', $existingMap[$mId][$cId][$dStr]);
                            continue;
                        }
                        $times   = self::generateTimes($mId, $cId, $dStr, $slots, $prevSig);
                        $prevSig = implode(',', $times);
                        $price   = in_array(date('w', strtotime($dStr)), ['0', '6'], true) ? 85000 : 75000;

                        foreach ($times as $idx => $mins) {
                            $roomName = 'Phòng ' . ((($cId + $idx + (int)date('z', strtotime($dStr))) % 6) + 1);
                            $showTime = sprintf('%02d:%02d:00', intdiv($mins, 60), $mins % 60);
                            $startDt  = $dStr . ' ' . $showTime;
                            $endTs    = strtotime($startDt) + ($duration * 60);

                            $insStmt->execute([$mId, $cId, $roomName, $dStr, $showTime, date('H:i:s', $endTs), $price, $startDt, date('Y-m-d H:i:s', $endTs), $price]);
                            $inserted++;
                        }
                    }
                }
            }

            if ($startedTx) $db->commit();
            return ['deleted' => $deleted, 'inserted' => $inserted, 'today' => $today, 'end_date' => $endDate];
        } catch (Throwable $e) {
            if ($startedTx && $db->inTransaction()) $db->rollBack();
            throw $e;
        }
    }

    // Sinh ngẫu nhiên 1-5 suất chiếu trong ngày (cách nhau tối thiểu 90 phút)
    private static function generateTimes(int $movieId, int $cinemaId, string $dateStr, array $slots, string $prevSig = ''): array {
        $seed = crc32("m{$movieId}_c{$cinemaId}_{$dateStr}");
        mt_srand($seed);
        $k = [2, 3, 3, 4, 4, 5][mt_rand(0, 5)];
        $total = count($slots);

        $chosen = [];
        $bucket = $total / $k;
        for ($b = 0; $b < $k; $b++) {
            $min = (int)floor($b * $bucket);
            $max = (int)floor(($b + 1) * $bucket) - 1;
            if (!empty($chosen)) {
                $last = end($chosen);
                while ($min <= $max && ($slots[$min] - $last) < 90) $min++;
            }
            if ($min > $max) $min = $max;
            $chosen[] = $slots[mt_rand($min, $max)];
        }
        $chosen = array_values(array_unique($chosen));
        sort($chosen);
        return $chosen;
    }
}
