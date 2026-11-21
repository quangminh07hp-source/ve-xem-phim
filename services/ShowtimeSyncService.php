<?php
/**
 * Đồng bộ lịch chiếu cuốn chiếu 6 ngày liên tiếp tính từ hôm nay:
 * - Tự động xóa suất chiếu quá khứ (chưa có đơn đặt hợp lệ)
 * - Giữ nguyên lịch đã có trong khoảng [today .. today + 5]
 * - Tự động tạo 1–6 khung giờ chiếu khác nhau (không trùng) cho ngày mới trên toàn bộ rạp & 30 phim đang chiếu
 */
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
            $status = $checkStmt->fetch(PDO::FETCH_ASSOC);

            if ((int)($status['past_cnt'] ?? 0) === 0 && (int)($status['window_days'] ?? 0) >= 6) {
                return ['deleted' => 0, 'inserted' => 0, 'skipped' => true];
            }
        }

        $startedTx = false;
        if (!$db->inTransaction()) {
            $db->beginTransaction();
            $startedTx = true;
        }

        try {
            // 1. Xóa suất chiếu quá khứ chưa có đơn đặt vé hợp lệ
            if ($cinemaScope !== null) {
                $delStmt = $db->prepare(
                    "DELETE FROM showtimes WHERE cinema_id = ? AND show_date < ? AND id NOT IN (SELECT DISTINCT showtime_id FROM bookings WHERE status NOT IN ('cancelled', 'refunded'))"
                );
                $delStmt->execute([$cinemaScope, $today]);
            } else {
                $delStmt = $db->prepare(
                    "DELETE FROM showtimes WHERE show_date < ? AND id NOT IN (SELECT DISTINCT showtime_id FROM bookings WHERE status NOT IN ('cancelled', 'refunded'))"
                );
                $delStmt->execute([$today]);
            }
            $deleted = $delStmt->rowCount();

            // 2. Lấy tối đa 30 phim đang chiếu & danh sách rạp
            $movies = $db->query("SELECT id, COALESCE(NULLIF(duration, 0), 120) AS duration FROM movies WHERE status = 'now_showing' ORDER BY id LIMIT 30")->fetchAll(PDO::FETCH_ASSOC);
            if ($cinemaScope !== null) {
                $cStmt = $db->prepare("SELECT id FROM cinemas WHERE id = ? ORDER BY id");
                $cStmt->execute([$cinemaScope]);
                $cinemas = $cStmt->fetchAll(PDO::FETCH_COLUMN);
            } else {
                $cinemas = $db->query("SELECT id FROM cinemas ORDER BY id")->fetchAll(PDO::FETCH_COLUMN);
            }

            // 3. Nạp lịch đã có trong [today .. today + 5]
            $scopeSql = ($cinemaScope !== null) ? ' AND cinema_id = ?' : '';
            $scopeParams = ($cinemaScope !== null) ? [$today, $endDate, $cinemaScope] : [$today, $endDate];
            $existStmt = $db->prepare(
                "SELECT movie_id, cinema_id, show_date, show_time FROM showtimes WHERE show_date BETWEEN ? AND ? $scopeSql ORDER BY show_time ASC"
            );
            $existStmt->execute($scopeParams);

            $existingMap = [];
            while ($r = $existStmt->fetch(PDO::FETCH_ASSOC)) {
                $mId = (int)$r['movie_id'];
                $cId = (int)$r['cinema_id'];
                $dStr = $r['show_date'];
                [$h, $m] = explode(':', $r['show_time']);
                $existingMap[$mId][$cId][$dStr][] = ((int)$h) * 60 + (int)$m;
            }

            // Bể khung giờ 15 phút từ 09:00 đến 23:15
            $slots = [];
            for ($m = 9 * 60; $m <= 23 * 60 + 15; $m += 15) {
                $slots[] = $m;
            }

            $batch = [];
            $inserted = 0;
            $flushBatch = function () use ($db, &$batch, &$inserted) {
                if (empty($batch)) {
                    return;
                }
                $placeholders = implode(',', array_fill(0, count($batch), "(?, ?, ?, ?, ?, ?, ?, 'scheduled', ?, ?, ?)"));
                $sql = "INSERT INTO showtimes (movie_id, cinema_id, room_name, show_date, show_time, end_time, price, status, start_datetime, end_datetime, ticket_price) VALUES $placeholders";
                $flat = [];
                foreach ($batch as $row) {
                    foreach ($row as $val) {
                        $flat[] = $val;
                    }
                }
                $stmt = $db->prepare($sql);
                $stmt->execute($flat);
                $inserted += count($batch);
                $batch = [];
            };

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

                        $times = self::generateVariedShowtimes($mId, $cId, $dStr, $slots, $prevSig);
                        $prevSig = implode(',', $times);
                        $isWeekend = in_array(date('w', strtotime($dStr)), ['0', '6'], true);
                        $price = $isWeekend ? 85000 : 75000;

                        foreach ($times as $idx => $mins) {
                            $roomName = 'Phòng ' . ((($cId + $idx + (int)date('z', strtotime($dStr))) % 6) + 1);
                            $showTime = sprintf('%02d:%02d:00', intdiv($mins, 60), $mins % 60);
                            $startDt = $dStr . ' ' . $showTime;
                            $endTs = strtotime($startDt) + ($duration * 60);
                            $batch[] = [
                                $mId,
                                $cId,
                                $roomName,
                                $dStr,
                                $showTime,
                                date('H:i:s', $endTs),
                                $price,
                                $startDt,
                                date('Y-m-d H:i:s', $endTs),
                                $price,
                            ];
                            if (count($batch) >= 400) {
                                $flushBatch();
                            }
                        }
                    }
                }
            }
            $flushBatch();

            if ($startedTx) {
                $db->commit();
            }

            return ['deleted' => $deleted, 'inserted' => $inserted, 'today' => $today, 'end_date' => $endDate];
        } catch (Throwable $e) {
            if ($startedTx && $db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }

    /** Sinh 1-6 khung giờ chiếu khác nhau (cách nhau >= 90 phút), không trùng với ngày trước */
    private static function generateVariedShowtimes(int $movieId, int $cinemaId, string $dateStr, array $slots, string $prevSignature = ''): array {
        $seed = crc32("m{$movieId}_c{$cinemaId}_{$dateStr}");
        mt_srand($seed);

        $countPool = [1, 2, 2, 3, 3, 4, 4, 5, 5, 6];
        $k = $countPool[mt_rand(0, count($countPool) - 1)];
        $totalSpan = count($slots);

        for ($attempt = 0; $attempt < 20; $attempt++) {
            $chosen = [];
            if ($k === 1) {
                $chosen[] = $slots[mt_rand(4, $totalSpan - 8)];
            } else {
                $bucketSize = $totalSpan / $k;
                for ($b = 0; $b < $k; $b++) {
                    $minIdx = (int)floor($b * $bucketSize);
                    $maxIdx = (int)floor(($b + 1) * $bucketSize) - 1;
                    if (!empty($chosen)) {
                        $lastMins = end($chosen);
                        while ($minIdx <= $maxIdx && ($slots[$minIdx] - $lastMins) < 90) {
                            $minIdx++;
                        }
                    }
                    if ($minIdx > $maxIdx) {
                        $minIdx = $maxIdx;
                    }
                    $timeMins = $slots[mt_rand($minIdx, $maxIdx)];
                    if (empty($chosen) || $timeMins > end($chosen)) {
                        $chosen[] = $timeMins;
                    }
                }
            }
            $chosen = array_values(array_unique($chosen));
            sort($chosen);
            $sig = implode(',', $chosen);
            if ($sig !== $prevSignature && count($chosen) >= 1) {
                return $chosen;
            }
            mt_srand($seed + $attempt + 1);
        }
        return $chosen;
    }
}
