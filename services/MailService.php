<?php
// Dịch vụ gửi Email qua giao thức SMTP Gmail
class MailService {
    private $config;

    public function __construct() {
        $this->config = require __DIR__ . '/../config/mail.php';
    }

    // 1. Gửi mã OTP 6 chữ số tới Email người dùng
    public function sendOtpEmail($toEmail, $toName, $otp) {
        $subject  = "Mã xác thực OTP tài khoản MOFLIX: {$otp}";
        $safeName = htmlspecialchars($toName, ENT_QUOTES, 'UTF-8');
        $safeOtp  = htmlspecialchars($otp, ENT_QUOTES, 'UTF-8');

        $htmlBody = "
        <div style='font-family:Arial,sans-serif;max-width:520px;margin:0 auto;padding:24px;background:#0f172a;color:#f8fafc;border-radius:12px;border:1px solid #334155;'>
            <h2 style='margin:0 0 12px;color:#f58220;'>MOFLIX Cinema</h2>
            <p style='margin:0 0 16px;color:#cbd5e1;'>Xin chào <strong>{$safeName}</strong>,</p>
            <p style='margin:0 0 16px;color:#cbd5e1;'>Mã xác thực OTP gồm 6 chữ số của bạn là:</p>
            <div style='text-align:center;margin:24px 0;'>
                <span style='display:inline-block;padding:14px 28px;font-size:28px;font-weight:bold;letter-spacing:8px;color:#fff;background:#1e293b;border:2px solid #f58220;border-radius:10px;'>{$safeOtp}</span>
            </div>
            <p style='margin:0;color:#94a3b8;font-size:13px;'>Mã có hiệu lực trong 5 phút. Vui lòng không chia sẻ mã này cho bất kỳ ai.</p>
        </div>";

        return $this->send($toEmail, $subject, $htmlBody);
    }

    // 2. Gửi nội dung Góp ý của khách hàng về hộp thư quản trị
    public function sendFeedbackEmail($fullname, $email, $phone, $content) {
        $toEmail     = 'quangminh07hp@gmail.com';
        $safeName    = htmlspecialchars($fullname, ENT_QUOTES, 'UTF-8');
        $safeEmail   = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
        $safePhone   = htmlspecialchars($phone !== '' ? $phone : 'Không cung cấp', ENT_QUOTES, 'UTF-8');
        $safeContent = nl2br(htmlspecialchars($content, ENT_QUOTES, 'UTF-8'));

        $htmlBody = "
        <div style='font-family:Arial,sans-serif;max-width:560px;margin:0 auto;padding:24px;background:#0f172a;color:#f8fafc;border-radius:12px;border:1px solid #334155;'>
            <h2 style='margin:0 0 12px;color:#f58220;'>Góp Ý Mới Từ Khách Hàng - MOFLIX</h2>
            <p><strong>Họ và tên:</strong> {$safeName}</p>
            <p><strong>Email:</strong> {$safeEmail}</p>
            <p><strong>Số điện thoại:</strong> {$safePhone}</p>
            <div style='padding:14px;background:#1e293b;border-left:4px solid #f58220;border-radius:8px;'>{$safeContent}</div>
        </div>";

        return $this->send($toEmail, "[MOFLIX Góp Ý] Từ {$fullname}", $htmlBody);
    }

    // 3. Kết nối SMTP trực tiếp và gửi nội dung HTML
    public function send($toEmail, $subject, $htmlBody) {
        $host     = trim($this->config['host'] ?? 'smtp.gmail.com');
        $port     = (int)($this->config['port'] ?? 465);
        $enc      = strtolower(trim($this->config['encryption'] ?? 'ssl'));
        $username = trim($this->config['username'] ?? '');
        $password = str_replace(' ', '', trim($this->config['password'] ?? ''));
        $fromName = trim($this->config['from_name'] ?? 'MOFLIX');

        if ($username === '' || $password === '') {
            return ['success' => false, 'message' => 'Chưa cấu hình tài khoản Gmail trong config/mail.php.'];
        }

        $remote  = ($enc === 'ssl' ? 'ssl://' : 'tcp://') . gethostbyname($host) . ':' . $port;
        $context = stream_context_create([
            'ssl' => ['peer_name' => $host, 'verify_peer' => false, 'verify_peer_name' => false, 'allow_self_signed' => true],
        ]);

        $socket = @stream_socket_client($remote, $errno, $errstr, 8, STREAM_CLIENT_CONNECT, $context);
        if (!$socket) {
            return ['success' => false, 'message' => "Không kết nối được SMTP ({$errstr})."];
        }
        stream_set_timeout($socket, 8);

        $read = function ($codes) use ($socket) {
            $resp = '';
            while (($line = fgets($socket, 515)) !== false) {
                $resp .= $line;
                if (isset($line[3]) && $line[3] === ' ') break;
            }
            return [in_array((int)substr($resp, 0, 3), (array)$codes, true), trim($resp)];
        };
        $cmd = function ($command, $codes) use ($socket, $read) {
            fwrite($socket, $command . "\r\n");
            return $read($codes);
        };

        if (!$read(220)[0] || !$cmd("EHLO localhost", 250)[0]) {
            fclose($socket);
            return ['success' => false, 'message' => 'Lỗi khởi tạo kết nối SMTP.'];
        }
        if ($enc === 'tls') {
            if (!$cmd("STARTTLS", 220)[0] || !stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT) || !$cmd("EHLO localhost", 250)[0]) {
                fclose($socket);
                return ['success' => false, 'message' => 'Không bật được mã hóa TLS.'];
            }
        }
        if (!$cmd("AUTH LOGIN", 334)[0] || !$cmd(base64_encode($username), 334)[0] || !$cmd(base64_encode($password), 235)[0]) {
            fclose($socket);
            return ['success' => false, 'message' => 'Xác thực Gmail thất bại. Kiểm tra lại mật khẩu ứng dụng trong config/mail.php.'];
        }
        if (!$cmd("MAIL FROM:<{$username}>", 250)[0] || !$cmd("RCPT TO:<{$toEmail}>", [250, 251])[0] || !$cmd("DATA", 354)[0]) {
            fclose($socket);
            return ['success' => false, 'message' => 'Không gửi được tới địa chỉ email nhận.'];
        }

        $headers = [
            "Date: " . date('r'),
            "From: =?UTF-8?B?" . base64_encode($fromName) . "?= <{$username}>",
            "To: <{$toEmail}>",
            "Subject: =?UTF-8?B?" . base64_encode($subject) . "?=",
            "MIME-Version: 1.0",
            "Content-Type: text/html; charset=UTF-8",
            "Content-Transfer-Encoding: base64",
        ];
        $payload = implode("\r\n", $headers) . "\r\n\r\n" . chunk_split(base64_encode($htmlBody)) . "\r\n.";
        [$ok, $resp] = $cmd($payload, 250);

        @fwrite($socket, "QUIT\r\n");
        fclose($socket);
        return $ok ? ['success' => true, 'message' => 'OK'] : ['success' => false, 'message' => "Lỗi gửi mail: {$resp}"];
    }
}
