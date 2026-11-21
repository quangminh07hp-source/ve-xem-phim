<?php
require_once __DIR__ . '/core/bootstrap.php';

$page = $_GET['page'] ?? 'dashboard';

if ($page === 'logout') {
    if (is_post()) {
        csrf_check();
        Auth::logout();
    }
    redirect('login.php');
}

Auth::requireLogin();

$routes = [
    'dashboard' => 'DashboardController',
    'cinemas'   => 'CinemaController',
    'genres'    => 'GenreController',
    'rooms'     => 'RoomController',
    'movies'    => 'MovieController',
    'showtimes' => 'ShowtimeController',
    'bookings'     => 'BookingController',
    'combo_orders' => 'ComboOrderController',
    'comments'     => 'CommentController',
    'users'     => 'UserController',
    'roles'     => 'RoleController',
    'stats'     => 'StatsController',
];

if (!isset($routes[$page])) {
    $page = 'dashboard';
}

// Nếu không có quyền xem tổng quan, chuyển đến chức năng đầu tiên được cấp quyền
if ($page === 'dashboard' && !Auth::can('dashboard')) {
    foreach (array_keys(ADMIN_PERMISSIONS) as $perm) {
        if (Auth::can($perm)) {
            redirect(url($perm));
        }
    }
    Auth::forbidden('Tài khoản của bạn chưa được cấp quyền chức năng nào.');
}

$class = $routes[$page];
require_once __DIR__ . '/controllers/' . $class . '.php';

$action = $_GET['do'] ?? 'index';
$controller = new $class();

$method = new ReflectionMethod($controller, method_exists($controller, $action) ? $action : 'index');
if (!$method->isPublic() || $method->isConstructor() || $method->isStatic()) {
    $method = new ReflectionMethod($controller, 'index');
}
$method->invoke($controller);

