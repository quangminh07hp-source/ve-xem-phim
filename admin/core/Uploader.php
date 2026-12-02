<?php
// Xử lý tải lên file ảnh và video an toàn cho khu vực Admin
class Uploader {
    const IMAGE_MAX_MB = 2;
    const VIDEO_MAX_MB = 40;
    const IMAGE_EXT    = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    const IMAGE_MIME   = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    const VIDEO_EXT    = ['mp4', 'webm', 'ogg'];
    const VIDEO_MIME   = ['video/mp4', 'video/webm', 'video/ogg', 'application/ogg'];

    public static function hasFile($field) {
        return isset($_FILES[$field]) && $_FILES[$field]['error'] !== UPLOAD_ERR_NO_FILE;
    }

    public static function image($field, $subDir) {
        return self::handle($field, $subDir, self::IMAGE_EXT, self::IMAGE_MIME, self::IMAGE_MAX_MB, true);
    }

    public static function video($field, $subDir) {
        return self::handle($field, $subDir, self::VIDEO_EXT, self::VIDEO_MIME, self::VIDEO_MAX_MB, false);
    }

    private static function handle($field, $subDir, array $exts, array $mimes, $maxMb, $isImage) {
        if (!self::hasFile($field)) return [null, null];
        $f = $_FILES[$field];

        if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] === 0 || $f['size'] > $maxMb * 1024 * 1024) {
            return [null, "File lỗi hoặc vượt quá dung lượng cho phép ({$maxMb}MB)."];
        }
        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $exts, true)) {
            return [null, 'Định dạng không hợp lệ. Chỉ chấp nhận: ' . implode(', ', $exts) . '.'];
        }
        $mime = function_exists('finfo_open') ? finfo_file(finfo_open(FILEINFO_MIME_TYPE), $f['tmp_name']) : $f['type'];
        if (!in_array($mime, $mimes, true)) {
            return [null, 'Nội dung file không đúng định dạng ' . ($isImage ? 'ảnh' : 'video') . '.'];
        }
        if ($isImage) {
            $info = @getimagesize($f['tmp_name']);
            if (!$info || $info[0] < 50 || $info[1] < 50) {
                return [null, 'File ảnh bị lỗi hoặc kích thước quá nhỏ (tối thiểu 50x50 px).'];
            }
        }

        $relDir = 'assets/uploads/' . $subDir;
        $absDir = SITE_ROOT . '/' . $relDir;
        if (!is_dir($absDir) && !mkdir($absDir, 0775, true)) {
            return [null, 'Không tạo được thư mục lưu file.'];
        }
        $name = date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        if (!move_uploaded_file($f['tmp_name'], $absDir . '/' . $name)) {
            return [null, 'Không lưu được file lên máy chủ.'];
        }
        return [$relDir . '/' . $name, null];
    }

    public static function delete($path) {
        if ($path && strpos($path, 'assets/uploads/') === 0 && is_file(SITE_ROOT . '/' . $path)) {
            @unlink(SITE_ROOT . '/' . $path);
        }
    }
}
