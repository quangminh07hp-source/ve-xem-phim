<?php
date_default_timezone_set('Asia/Ho_Chi_Minh');

class Database {
    private static $host = '127.0.0.1';
    private static $dbname = 'cinema_mvc';
    private static $username = 'root';
    private static $password = '';
    private static $conn = null;

    public static function getConnection() {
        if (self::$conn === null) {
            try {
                // Kết nối đến MySQL server và tự động khởi tạo DB nếu chưa có
                $pdo = new PDO("mysql:host=" . self::$host . ";charset=utf8mb4", self::$username, self::$password, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]);

                // Kiểm tra database đã tồn tại chưa
                $stmt = $pdo->query("SHOW DATABASES LIKE '" . self::$dbname . "'");
                if ($stmt->rowCount() === 0) {
                    $sqlFile = __DIR__ . '/../database.sql';
                    if (file_exists($sqlFile)) {
                        $sql = file_get_contents($sqlFile);
                        $pdo->exec($sql);
                    }
                }

                // Kết nối chính thức vào database cinema_mvc
                self::$conn = new PDO(
                    "mysql:host=" . self::$host . ";dbname=" . self::$dbname . ";charset=utf8mb4",
                    self::$username,
                    self::$password,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                    ]
                );

                // Tự động bổ sung bảng / cột cho trang quản trị (chỉ chạy khi chưa nâng cấp)
                self::$conn->exec("SET time_zone = '+07:00'");
                require_once __DIR__ . '/migrate.php';
                Migrator::run(self::$conn);
            } catch (PDOException $e) {
                die("<div style='font-family:sans-serif;padding:20px;background:#fee2e2;color:#991b1b;border-radius:8px;max-width:600px;margin:40px auto;'>
                    <h3>Lỗi kết nối Cơ sở dữ liệu!</h3>
                    <p>Vui lòng bật MySQL trong XAMPP/Laragon hoặc kiểm tra cấu hình trong <code>config/database.php</code>.</p>
                    <p><small>Chi tiết: " . htmlspecialchars($e->getMessage()) . "</small></p>
                </div>");
            }
        }
        return self::$conn;
    }
}

