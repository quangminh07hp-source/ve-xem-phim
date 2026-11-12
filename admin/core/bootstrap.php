<?php
/**
 * Khởi tạo trang quản trị: session, CSDL, hàm tiện ích, phân quyền, validate, upload.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('ADMIN_ROOT', dirname(__DIR__));
define('SITE_ROOT', dirname(ADMIN_ROOT));

require_once SITE_ROOT . '/config/database.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/Auth.php';
require_once __DIR__ . '/Validator.php';
require_once __DIR__ . '/Uploader.php';
require_once __DIR__ . '/AdminController.php';

