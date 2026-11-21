<?php
require_once __DIR__ . '/core/bootstrap.php';

if (Auth::user()) {
    redirect('index.php');
}

$error = '';
$email = '';

if (is_post()) {
    csrf_check();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Chống dò mật khẩu: tối đa 5 lần sai trong 5 phút
    $attempts = array_filter($_SESSION['admin_login_fail'] ?? [], fn($t) => $t > time() - 300);
    $_SESSION['admin_login_fail'] = $attempts;

    if (count($attempts) >= 5) {
        $error = 'Bạn đã nhập sai quá 5 lần. Vui lòng thử lại sau 5 phút.';
    } elseif ($email === '' || $password === '') {
        $error = 'Vui lòng nhập đầy đủ email và mật khẩu.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Email không đúng định dạng.';
    } else {
        $result = Auth::attempt($email, $password);
        if ($result === true) {
            unset($_SESSION['admin_login_fail']);
            redirect('index.php');
        }
        $_SESSION['admin_login_fail'][] = time();
        $error = $result;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập quản trị - MOFLIX</title>
    <link rel="stylesheet" href="assets/admin.css?v=1">
</head>
<body class="login-body">
    <div class="login-card">
        <div class="login-brand">
            <div class="brand-mark">M</div>
            <div>
                <h1>MOFLIX Admin</h1>
                <p>Hệ thống quản trị rạp chiếu phim</p>
            </div>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" class="js-validate" novalidate>
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="email">Email quản trị</label>
                <input type="email" id="email" name="email" value="<?= e($email) ?>" required placeholder="Nhập tài khoản" autofocus>
                <div class="field-error"></div>
            </div>
            <div class="form-group">
                <label for="password">Mật khẩu</label>
                <input type="password" id="password" name="password" required minlength="6" placeholder="Nhập mật khẩu">
                <div class="field-error"></div>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Đăng nhập</button>
        </form>
        <a class="login-back" href="../index.php">← Quay về trang khách hàng</a>
    </div>
    <script src="assets/admin.js?v=1"></script>
</body>
</html>

