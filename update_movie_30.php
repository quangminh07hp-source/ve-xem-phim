<?php
require_once __DIR__ . '/config/Database.php';

$db = (new Database())->getConnection();
$stmt = $db->prepare("UPDATE movies SET 
    title = :title, 
    genre_id = :genre_id, 
    director = :director, 
    duration = :duration, 
    release_date = :release_date, 
    poster = :poster, 
    description = :description 
    WHERE id = 30");

$res = $stmt->execute([
    ':title' => 'Hẹn Em Ngày Nhật Thực',
    ':genre_id' => 3,
    ':director' => 'Lê Thiện Viễn',
    ':duration' => 118,
    ':release_date' => '2026-04-03',
    ':poster' => 'assets/movie_henemngaynhatthuc.jpg',
    ':description' => 'Lấy bối cảnh xóm đạo Trà Mây yên bình qua hai cột mốc năm 1989 và 1995, bộ phim khắc họa câu chuyện tình yêu đầy trắc trở nhưng sâu sắc, day dứt giữa An Thiên và Thiên Ân trước ranh giới định kiến tôn giáo và đức tin.'
]);

echo "Execute result: " . ($res ? "SUCCESS" : "FAILED") . ", RowCount: " . $stmt->rowCount() . "\n";

