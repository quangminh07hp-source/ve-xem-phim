<?php
/**
 * Dịch vụ gửi Email qua giao thức SMTP (tối ưu tốc độ kết nối IPv4 cho Gmail SMTP).
 */
class MailService {
    private $config;

    public function __construct() {
        $this->config = require __DIR__ . '/../config/mail.php';
    }

    /**
     * Gửi mã OTP 6 chữ số đến địa chỉ email người dùng đăng ký.
     * @return array ['success' => bool, 'message' => string]
     */
    public function sendOtpEmail($toEmail, $toName, $otp) {
        $subject = "Mã xác thực OTP đăng ký tài khoản MOFLIX: {$otp}";
        $safeName = htmlspecialchars($toName, ENT_QUOTES, 'UTF-8');
        $safeOtp = htmlspecialchars($otp, ENT_QUOTES, 'UTF-8');

        $htmlBody = "
        <div style='font-family: Arial, sans-serif; max-width: 520px; margin: 0 auto; padding: 24px; background: #0f172a; color: #f8fafc; border-radius: 12px; border: 1px solid #334155;'>
            <h2 style='margin: 0 0 12px; color: #f58220;'>MOFLIX Cinema</h2>
            <p style='margin: 0 0 16px; color: #cbd5e1; font-size: 15px;'>Xin chào <strong>{$safeName}</strong>,</p>
            <p style='margin: 0 0 16px; color: #cbd5e1; font-size: 15px;'>Mã xác thực OTP để hoàn tất đăng ký tài khoản của bạn là:</p>
            <div style='text-align: center; margin: 24px 0;'>
                <span style='display: inline-block; padding: 14px 28px; font-size: 28px; font-weight: bold; letter-spacing: 8px; color: #ffffff; background: #1e293b; border: 2px solid #f58220; border-radius: 10px;'>{$safeOtp}</span>
            </div>
            <p style='margin: 0 0 8px; color: #ef4444; font-size: 14px;'>⏱️ Mã này có hiệu lực trong vòng <strong>5 phút</strong>.</p>
            <p style='margin: 0; color: #94a3b8; font-size: 13px;'>Vui lòng không chia sẻ mã này cho bất kỳ ai.</p>
        </div>";

        return $this->send($toEmail, $subject, $htmlBody);
    }

    /**
     * Gửi email góp ý của khách hàng về hộp thư quản trị MOFLIX.
     */
    public function sendFeedbackEmail($fullname, $email, $phone, $content) {
        $toEmail = 'quangminh07hp@gmail.com';
        $safeName = htmlspecialchars($fullname, ENT_QUOTES, 'UTF-8');
        $safeEmail = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
        $safePhone = htmlspecialchars($phone !== '' ? $phone : 'Không cung cấp', ENT_QUOTES, 'UTF-8');
        $safeContent = nl2br(htmlspecialchars($content, ENT_QUOTES, 'UTF-8'));
        $subject = "[MOFLIX Góp Ý] Từ {$fullname}";

        $htmlBody = "
        <div style='font-family: Arial, sans-serif; max-width: 560px; margin: 0 auto; padding: 24px; background: #0f172a; color: #f8fafc; border-radius: 12px; border: 1px solid #334155;'>
            <h2 style='margin: 0 0 12px; color: #f58220;'>Góp Ý Mới Từ Khách Hàng - MOFLIX</h2>
            <p style='margin: 0 0 8px; color: #cbd5e1;'><strong>Họ và tên:</strong> {$safeName}</p>
            <p style='margin: 0 0 8px; color: #cbd5e1;'><strong>Email:</strong> {$safeEmail}</p>
            <p style='margin: 0 0 14px; color: #cbd5e1;'><strong>Số điện thoại:</strong> {$safePhone}</p>
            <div style='padding: 14px 16px; background: #1e293b; border-left: 4px solid #f58220; border-radius: 8px; color: #f8fafc; line-height: 1.6;'>
                {$safeContent}
            </div>
        </div>";

        return $this->send($toEmail, $subject, $htmlBody);
    }

    /**
     * Gửi email qua SMTP (tối ưu IPv4 tránh delay DNS trên Windows).
     */
    public function send($toEmail, $subject, $htmlBody) {
        $host = trim($this->config['host'] ?? 'smtp.gmail.com');
        $port = (int)($this->config['port'] ?? 465);
        $encryption = strtolower(trim($this->config['encryption'] ?? 'ssl'));
        $username = trim($this->config['username'] ?? '');
        $password = str_replace(' ', '', trim($this->config['password'] ?? ''));
        $fromName = trim($this->config['from_name'] ?? 'MOFLIX');

        if ($username === '' || $password === '') {
            return [
                'success' => false,
                'message' => 'Chưa cấu hình tài khoản hoặc Mật khẩu ứng dụng Gmail trong file config/mail.php.'
            ];
        }

        // Phân giải thẳng sang IPv4 để tránh Windows chờ timeout IPv6 (giảm 2-3 giây)
        $ip = gethostbyname($host);
        $remote = ($encryption === 'ssl' ? 'ssl://' : 'tcp://') . $ip . ':' . $port;
        $context = stream_context_create([
            'ssl' => [
                'peer_name'         => $host,
                'verify_peer'       => false,
                'verify_peer_name'  => false,
                'allow_self_signed' => true,
            ],
            'socket' => [
                'tcp_nodelay' => true,
            ]
        ]);

        $socket = @stream_socket_client($remote, $errno, $errstr, 8, STREAM_CLIENT_CONNECT, $context);
        if (!$socket) {
            return ['success' => false, 'message' => "Không kết nối được tới máy chủ SMTP ({$errstr})."];
        }
        stream_set_timeout($socket, 8);

        $expect = function ($codes) use ($socket) {
            $response = '';
            while (($line = fgets($socket, 515)) !== false) {
                $response .= $line;
                if (isset($line[3]) && $line[3] === ' ') {
                    break;
                }
            }
            $code = (int)substr($response, 0, 3);
            if (!in_array($code, (array)$codes, true)) {
                return [false, trim($response)];
            }
            return [true, trim($response)];
        };

        $cmd = function ($command, $codes) use ($socket, $expect) {
            fwrite($socket, $command . "\r\n");
            return $expect($codes);
        };

        [$ok, $resp] = $expect(220);
        if (!$ok) { fclose($socket); return ['success' => false, 'message' => "SMTP Greet lỗi: {$resp}"]; }

        [$ok, $resp] = $cmd("EHLO localhost", 250);
        if (!$ok) { fclose($socket); return ['success' => false, 'message' => "SMTP EHLO lỗi: {$resp}"]; }

        if ($encryption === 'tls') {
            [$ok, $resp] = $cmd("STARTTLS", 220);
            if (!$ok) { fclose($socket); return ['success' => false, 'message' => "STARTTLS lỗi: {$resp}"]; }
            if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                fclose($socket);
                return ['success' => false, 'message' => 'Không bật được mã hóa TLS.'];
            }
            [$ok, $resp] = $cmd("EHLO localhost", 250);
            if (!$ok) { fclose($socket); return ['success' => false, 'message' => "SMTP EHLO sau TLS lỗi: {$resp}"]; }
        }

        [$ok, $resp] = $cmd("AUTH LOGIN", 334);
        if (!$ok) { fclose($socket); return ['success' => false, 'message' => "SMTP AUTH lỗi: {$resp}"]; }

        [$ok, $resp] = $cmd(base64_encode($username), 334);
        if (!$ok) { fclose($socket); return ['success' => false, 'message' => "Sai địa chỉ email gửi: {$resp}"]; }

        [$ok, $resp] = $cmd(base64_encode($password), 235);
        if (!$ok) {
            fclose($socket);
            return ['success' => false, 'message' => 'Xác thực Gmail thất bại. Vui lòng kiểm tra lại Mật khẩu ứng dụng (16 ký tự) trong config/mail.php.'];
        }

        [$ok, $resp] = $cmd("MAIL FROM:<{$username}>", 250);
        if (!$ok) { fclose($socket); return ['success' => false, 'message' => "MAIL FROM lỗi: {$resp}"]; }

        [$ok, $resp] = $cmd("RCPT TO:<{$toEmail}>", [250, 251]);
        if (!$ok) { fclose($socket); return ['success' => false, 'message' => "Địa chỉ email nhận không hợp lệ: {$resp}"]; }

        [$ok, $resp] = $cmd("DATA", 354);
        if (!$ok) { fclose($socket); return ['success' => false, 'message' => "SMTP DATA lỗi: {$resp}"]; }

        $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
        $encodedFromName = '=?UTF-8?B?' . base64_encode($fromName) . '?=';

        $headers = [
            "Date: " . date('r'),
            "From: {$encodedFromName} <{$username}>",
            "To: <{$toEmail}>",
            "Subject: {$encodedSubject}",
            "MIME-Version: 1.0",
            "Content-Type: text/html; charset=UTF-8",
            "Content-Transfer-Encoding: base64",
        ];

        $messageData = implode("\r\n", $headers) . "\r\n\r\n"
            . chunk_split(base64_encode($htmlBody)) . "\r\n.";

        [$ok, $resp] = $cmd($messageData, 250);
        // Gửi QUIT không cần chờ phản hồi để đóng kết nối tức thì
        @fwrite($socket, "QUIT\r\n");
        fclose($socket);

        if (!$ok) {
            return ['success' => false, 'message' => "Không gửi được nội dung email: {$resp}"];
        }

        return ['success' => true, 'message' => 'OK'];
    }
}
