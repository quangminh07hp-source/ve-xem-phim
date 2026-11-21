<?php
class UserModel {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    // Kiểm tra email đã tồn tại chưa
    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([trim($email)]);
        return $stmt->fetch();
    }

    // Kiểm tra số điện thoại đã tồn tại chưa
    public function findByPhone($phone) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE phone = ?");
        $stmt->execute([trim($phone)]);
        return $stmt->fetch();
    }

    // Đăng ký tài khoản mới
    public function register($fullname, $email, $phone, $password) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("
            INSERT INTO users (fullname, email, phone, password) 
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([trim($fullname), trim($email), trim($phone), $hashedPassword]);
        return $this->db->lastInsertId();
    }

    // Xác thực đăng nhập
    public function login($email, $password) {
        $user = $this->findByEmail($email);
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    // Cập nhật mật khẩu mới theo email
    public function updatePasswordByEmail($email, $newPassword) {
        $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("UPDATE users SET password = ? WHERE email = ?");
        return $stmt->execute([$hashed, trim($email)]);
    }
}

