<?php
/**
 * Tự động nâng cấp cấu trúc CSDL cho trang quản trị (chạy 1 lần, an toàn khi chạy lại).
 * Giữ nguyên dữ liệu cũ, chỉ bổ sung bảng / cột còn thiếu.
 */
class Migrator {
    const VERSION = 3;

    public static function run(PDO $db) {
        $db->exec("CREATE TABLE IF NOT EXISTS app_meta (
            meta_key VARCHAR(50) PRIMARY KEY,
            meta_value VARCHAR(255) NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $current = (int)$db->query("SELECT meta_value FROM app_meta WHERE meta_key = 'schema_version'")->fetchColumn();
        if ($current >= self::VERSION) {
            return;
        }

        self::migrate($db);

        $stmt = $db->prepare("REPLACE INTO app_meta (meta_key, meta_value) VALUES ('schema_version', ?)");
        $stmt->execute([self::VERSION]);
    }

    private static function hasColumn(PDO $db, $table, $column) {
        $stmt = $db->prepare("SELECT COUNT(*) FROM information_schema.COLUMNS
                              WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?");
        $stmt->execute([$table, $column]);
        return (int)$stmt->fetchColumn() > 0;
    }

    private static function addColumn(PDO $db, $table, $column, $definition) {
        if (!self::hasColumn($db, $table, $column)) {
            $db->exec("ALTER TABLE `$table` ADD COLUMN `$column` $definition");
        }
    }

    private static function migrate(PDO $db) {
        $opt = "ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

        // ===== 1. Vai trò & phân quyền =====
        $db->exec("CREATE TABLE IF NOT EXISTS roles (
            id INT PRIMARY KEY,
            code VARCHAR(30) NOT NULL UNIQUE,
            name VARCHAR(100) NOT NULL
        ) $opt");
        $db->exec("INSERT IGNORE INTO roles (id, code, name) VALUES
            (1, 'super_admin', 'Super Admin'),
            (2, 'admin', 'Admin'),
            (3, 'staff', 'Nhân viên rạp'),
            (4, 'user', 'Khách hàng')");

        $db->exec("CREATE TABLE IF NOT EXISTS role_permissions (
            role_id INT NOT NULL,
            permission VARCHAR(50) NOT NULL,
            PRIMARY KEY (role_id, permission)
        ) $opt");

        $adminPerms = ['dashboard', 'cinemas', 'genres', 'rooms', 'movies', 'showtimes', 'bookings', 'comments', 'users', 'stats'];
        $staffPerms = ['dashboard', 'rooms', 'showtimes', 'bookings', 'stats'];
        $ins = $db->prepare("INSERT IGNORE INTO role_permissions (role_id, permission) VALUES (?, ?)");
        $hasPerms = (int)$db->query("SELECT COUNT(*) FROM role_permissions")->fetchColumn() > 0;
        if (!$hasPerms) {
            foreach ($adminPerms as $p) { $ins->execute([2, $p]); }
            foreach ($staffPerms as $p) { $ins->execute([3, $p]); }
        }

        // ===== 2. Người dùng =====
        self::addColumn($db, 'users', 'role_id', "INT NOT NULL DEFAULT 4 AFTER id");
        self::addColumn($db, 'users', 'status', "VARCHAR(20) NOT NULL DEFAULT 'active'");
        self::addColumn($db, 'users', 'cinema_id', "INT NULL DEFAULT NULL");
        self::addColumn($db, 'users', 'last_login', "DATETIME NULL DEFAULT NULL");

        // Tài khoản Super Admin mặc định: admin@gmail.com / 17092007
        $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute(['admin@gmail.com']);
        $adminId = $stmt->fetchColumn();
        $hash = password_hash('17092007', PASSWORD_DEFAULT);
        if ($adminId) {
            $db->prepare("UPDATE users SET role_id = 1, status = 'active' WHERE id = ?")->execute([$adminId]);
        } else {
            $db->prepare("INSERT INTO users (role_id, fullname, email, phone, password, status) VALUES (1, 'Super Admin', 'admin@gmail.com', '0900000000', ?, 'active')")
               ->execute([$hash]);
        }

        // ===== 3. Rạp =====
        self::addColumn($db, 'cinemas', 'phone', "VARCHAR(20) NULL DEFAULT NULL");
        self::addColumn($db, 'cinemas', 'image', "VARCHAR(500) NULL DEFAULT NULL");
        self::addColumn($db, 'cinemas', 'status', "VARCHAR(20) NOT NULL DEFAULT 'active'");
        self::addColumn($db, 'cinemas', 'created_at', "TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP");

        // ===== 4. Phòng chiếu =====
        $db->exec("CREATE TABLE IF NOT EXISTS rooms (
            id INT AUTO_INCREMENT PRIMARY KEY,
            cinema_id INT NOT NULL,
            name VARCHAR(100) NOT NULL,
            room_type VARCHAR(30) NOT NULL DEFAULT '2D',
            rows_count INT NOT NULL DEFAULT 5,
            cols_count INT NOT NULL DEFAULT 8,
            capacity INT NOT NULL DEFAULT 40,
            seat_layout TEXT NULL,
            status VARCHAR(20) NOT NULL DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uq_room (cinema_id, name),
            FOREIGN KEY (cinema_id) REFERENCES cinemas(id) ON DELETE CASCADE
        ) $opt");

        // ===== 5. Phim =====
        self::addColumn($db, 'movies', 'actors', "VARCHAR(500) NULL DEFAULT NULL");
        self::addColumn($db, 'movies', 'country', "VARCHAR(100) NULL DEFAULT NULL");
        self::addColumn($db, 'movies', 'age_rating', "VARCHAR(10) NULL DEFAULT NULL");
        self::addColumn($db, 'movies', 'trailer', "VARCHAR(500) NULL DEFAULT NULL");
        self::addColumn($db, 'movies', 'status', "VARCHAR(20) NOT NULL DEFAULT 'now_showing'");

        // ===== 6. Suất chiếu =====
        self::addColumn($db, 'showtimes', 'room_id', "INT NULL DEFAULT NULL AFTER cinema_id");
        self::addColumn($db, 'showtimes', 'end_time', "TIME NULL DEFAULT NULL AFTER show_time");

        // Tạo phòng chiếu từ dữ liệu suất chiếu cũ và liên kết lại
        $db->exec("INSERT IGNORE INTO rooms (cinema_id, name, room_type, rows_count, cols_count, capacity, status)
            SELECT DISTINCT cinema_id, room_name,
                CASE
                    WHEN room_name LIKE '%IMAX%' THEN 'IMAX'
                    WHEN room_name LIKE '%Gold%' THEN 'GoldClass'
                    WHEN room_name LIKE '%Comfort%' THEN 'CineComfort'
                    WHEN room_name LIKE '%Onyx%' THEN 'Onyx'
                    ELSE '2D'
                END, 5, 8, 40, 'active'
            FROM showtimes");
        $db->exec("UPDATE showtimes s JOIN rooms r ON r.cinema_id = s.cinema_id AND r.name = s.room_name
                   SET s.room_id = r.id WHERE s.room_id IS NULL");
        $db->exec("UPDATE showtimes s JOIN movies m ON m.id = s.movie_id
                   SET s.end_time = ADDTIME(s.show_time, SEC_TO_TIME((m.duration + 15) * 60))
                   WHERE s.end_time IS NULL");

        // ===== 7. Đơn đặt vé & lịch sử trạng thái =====
        self::addColumn($db, 'bookings', 'status', "VARCHAR(20) NOT NULL DEFAULT 'paid'");
        $db->exec("CREATE TABLE IF NOT EXISTS booking_status_logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            booking_id INT NOT NULL,
            old_status VARCHAR(20) NULL,
            new_status VARCHAR(20) NOT NULL,
            note VARCHAR(500) NULL,
            changed_by INT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
        ) $opt");

        // ===== 8. Bình luận & báo cáo vi phạm =====
        $db->exec("CREATE TABLE IF NOT EXISTS comments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            movie_id INT NOT NULL,
            rating TINYINT NOT NULL DEFAULT 5,
            content TEXT NOT NULL,
            status VARCHAR(20) NOT NULL DEFAULT 'visible',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE
        ) $opt");
        $db->exec("CREATE TABLE IF NOT EXISTS comment_reports (
            id INT AUTO_INCREMENT PRIMARY KEY,
            comment_id INT NOT NULL,
            user_id INT NOT NULL,
            reason VARCHAR(255) NOT NULL,
            status VARCHAR(20) NOT NULL DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uq_report (comment_id, user_id),
            FOREIGN KEY (comment_id) REFERENCES comments(id) ON DELETE CASCADE,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) $opt");

        // ===== 9. Nhật ký hoạt động =====
        $db->exec("CREATE TABLE IF NOT EXISTS activity_logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NULL,
            action VARCHAR(50) NOT NULL,
            description VARCHAR(1000) NULL,
            ip VARCHAR(45) NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_user (user_id)
        ) $opt");

        // Bình luận mẫu để trang quản trị có dữ liệu
        $hasComments = (int)$db->query("SELECT COUNT(*) FROM comments")->fetchColumn() > 0;
        $customer = $db->query("SELECT id FROM users WHERE email = 'khachhang@gmail.com'")->fetchColumn();
        if (!$hasComments && $customer) {
            $c = $db->prepare("INSERT INTO comments (user_id, movie_id, rating, content, status) VALUES (?, ?, ?, ?, ?)");
            $c->execute([$customer, 1, 5, 'Phim hay, diễn viên diễn xuất rất tốt!', 'visible']);
            $c->execute([$customer, 3, 4, 'Kịch bản bất ngờ, hài đen duyên dáng.', 'visible']);
            $c->execute([$customer, 5, 5, 'Kỹ xảo đỉnh cao, rất đáng xem ở phòng IMAX.', 'visible']);
        }
    }
}

