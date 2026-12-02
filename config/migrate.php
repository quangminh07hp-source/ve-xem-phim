<?php
// Tự động khởi tạo / cập nhật cấu trúc bảng MySQL cho hệ thống MOFLIX (chạy 1 lần khi nâng cấp)
class Migrator {
    const VERSION = 3;

    public static function run(PDO $db) {
        $db->exec("CREATE TABLE IF NOT EXISTS app_meta (meta_key VARCHAR(50) PRIMARY KEY, meta_value VARCHAR(255) NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        $current = (int)$db->query("SELECT meta_value FROM app_meta WHERE meta_key = 'schema_version'")->fetchColumn();
        if ($current >= self::VERSION) return;

        self::migrate($db);
        $db->prepare("REPLACE INTO app_meta (meta_key, meta_value) VALUES ('schema_version', ?)")->execute([self::VERSION]);
    }

    private static function addColumn(PDO $db, $table, $column, $definition) {
        $stmt = $db->prepare("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?");
        $stmt->execute([$table, $column]);
        if ((int)$stmt->fetchColumn() === 0) {
            $db->exec("ALTER TABLE `$table` ADD COLUMN `$column` $definition");
        }
    }

    private static function migrate(PDO $db) {
        $opt = "ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

        // 1. Bảng vai trò & phân quyền
        $db->exec("CREATE TABLE IF NOT EXISTS roles (id INT PRIMARY KEY, code VARCHAR(30) NOT NULL UNIQUE, name VARCHAR(100) NOT NULL) $opt");
        $db->exec("INSERT IGNORE INTO roles (id, code, name) VALUES (1,'super_admin','Super Admin'),(2,'admin','Admin'),(3,'staff','Nhân viên rạp'),(4,'user','Khách hàng')");
        $db->exec("CREATE TABLE IF NOT EXISTS role_permissions (role_id INT NOT NULL, permission VARCHAR(50) NOT NULL, PRIMARY KEY (role_id, permission)) $opt");

        if ((int)$db->query("SELECT COUNT(*) FROM role_permissions")->fetchColumn() === 0) {
            $ins = $db->prepare("INSERT IGNORE INTO role_permissions (role_id, permission) VALUES (?, ?)");
            foreach (['dashboard','cinemas','genres','rooms','movies','showtimes','bookings','comments','users','stats'] as $p) $ins->execute([2, $p]);
            foreach (['dashboard','rooms','showtimes','bookings','stats'] as $p) $ins->execute([3, $p]);
        }

        // 2. Bổ sung cột cho bảng users, cinemas, movies, showtimes, bookings
        self::addColumn($db, 'users', 'role_id', "INT NOT NULL DEFAULT 4 AFTER id");
        self::addColumn($db, 'users', 'status', "VARCHAR(20) NOT NULL DEFAULT 'active'");
        self::addColumn($db, 'users', 'cinema_id', "INT NULL DEFAULT NULL");
        self::addColumn($db, 'users', 'last_login', "DATETIME NULL DEFAULT NULL");
        self::addColumn($db, 'users', 'birthday', "DATE NULL DEFAULT NULL AFTER phone");

        self::addColumn($db, 'cinemas', 'phone', "VARCHAR(20) NULL DEFAULT NULL");
        self::addColumn($db, 'cinemas', 'image', "VARCHAR(500) NULL DEFAULT NULL");
        self::addColumn($db, 'cinemas', 'status', "VARCHAR(20) NOT NULL DEFAULT 'active'");

        self::addColumn($db, 'movies', 'actors', "VARCHAR(500) NULL DEFAULT NULL");
        self::addColumn($db, 'movies', 'country', "VARCHAR(100) NULL DEFAULT NULL");
        self::addColumn($db, 'movies', 'age_rating', "VARCHAR(10) NULL DEFAULT NULL");
        self::addColumn($db, 'movies', 'trailer', "VARCHAR(500) NULL DEFAULT NULL");
        self::addColumn($db, 'movies', 'status', "VARCHAR(20) NOT NULL DEFAULT 'now_showing'");

        self::addColumn($db, 'showtimes', 'room_id', "INT NULL DEFAULT NULL AFTER cinema_id");
        self::addColumn($db, 'showtimes', 'end_time', "TIME NULL DEFAULT NULL AFTER show_time");
        self::addColumn($db, 'bookings', 'status', "VARCHAR(20) NOT NULL DEFAULT 'paid'");

        // 3. Tạo các bảng phụ trợ quản trị: rooms, booking_status_logs, comments, comment_reports, activity_logs
        $db->exec("CREATE TABLE IF NOT EXISTS rooms (
            id INT AUTO_INCREMENT PRIMARY KEY, cinema_id INT NOT NULL, name VARCHAR(100) NOT NULL,
            room_type VARCHAR(30) NOT NULL DEFAULT '2D', rows_count INT NOT NULL DEFAULT 5,
            cols_count INT NOT NULL DEFAULT 8, capacity INT NOT NULL DEFAULT 40, seat_layout TEXT NULL,
            status VARCHAR(20) NOT NULL DEFAULT 'active', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uq_room (cinema_id, name)
        ) $opt");

        $db->exec("CREATE TABLE IF NOT EXISTS booking_status_logs (
            id INT AUTO_INCREMENT PRIMARY KEY, booking_id INT NOT NULL, old_status VARCHAR(20) NULL,
            new_status VARCHAR(20) NOT NULL, note VARCHAR(500) NULL, changed_by INT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) $opt");

        $db->exec("CREATE TABLE IF NOT EXISTS comments (
            id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, movie_id INT NOT NULL,
            rating TINYINT NOT NULL DEFAULT 5, content TEXT NOT NULL,
            status VARCHAR(20) NOT NULL DEFAULT 'visible', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) $opt");

        $db->exec("CREATE TABLE IF NOT EXISTS comment_reports (
            id INT AUTO_INCREMENT PRIMARY KEY, comment_id INT NOT NULL, user_id INT NOT NULL,
            reason VARCHAR(255) NOT NULL, status VARCHAR(20) NOT NULL DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, UNIQUE KEY uq_report (comment_id, user_id)
        ) $opt");

        $db->exec("CREATE TABLE IF NOT EXISTS activity_logs (
            id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NULL, action VARCHAR(50) NOT NULL,
            description VARCHAR(1000) NULL, ip VARCHAR(45) NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) $opt");
    }
}
