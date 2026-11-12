<?php
/**
 * Cấu hình gửi Email OTP qua SMTP Gmail (hoàn toàn miễn phí).
 *
 * Hướng dẫn lấy Mật khẩu ứng dụng (App Password) của Gmail:
 * 1. Truy cập https://myaccount.google.com/security
 * 2. Bật "Xác minh 2 bước" (2-Step Verification) nếu chưa bật.
 * 3. Truy cập https://myaccount.google.com/apppasswords
 * 4. Đặt tên ứng dụng (VD: "MOFLIX") -> Nhấn "Tạo" (Create).
 * 5. Copy mã 16 ký tự hiện ra và dán vào mục 'password' bên dưới.
 */
return [
    'host'       => 'smtp.gmail.com',
    'port'       => 465, // 465 (SSL) hoặc 587 (TLS)
    'encryption' => 'ssl',
    'username'   => 'quangminh07hp@gmail.com', // Email Gmail dùng để gửi mã
    'password'   => 'gcht cdei auab wyqt',     // Mật khẩu ứng dụng 16 ký tự của Gmail
    'from_name'  => 'MOFLIX Cinema',
];

