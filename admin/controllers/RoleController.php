<?php
class RoleController extends AdminController {
    protected $permission = 'roles';

    public function index() {
        $roles = $this->fetchAll("
            SELECT r.*, (SELECT COUNT(*) FROM users u WHERE u.role_id = r.id) AS user_count
            FROM roles r ORDER BY r.id
        ");
        $rows = $this->fetchAll("SELECT role_id, permission FROM role_permissions");
        $matrix = [];
        foreach ($rows as $r) {
            $matrix[(int)$r['role_id']][$r['permission']] = true;
        }
        $this->render('roles/index', compact('roles', 'matrix'), 'Hệ thống phân quyền');
    }

    public function save() {
        $this->requirePost();
        $permsInput = $_POST['perms'] ?? [];

        $this->exec("DELETE FROM role_permissions WHERE role_id IN (2, 3)");
        $ins = $this->db->prepare("INSERT INTO role_permissions (role_id, permission) VALUES (?, ?)");
        foreach ([2, 3] as $roleId) {
            $selected = $permsInput[$roleId] ?? [];
            if (is_array($selected)) {
                foreach ($selected as $perm) {
                    if (isset(ADMIN_PERMISSIONS[$perm])) {
                        $ins->execute([$roleId, $perm]);
                    }
                }
            }
        }
        log_activity('role_permissions', 'Cập nhật ma trận phân quyền cho Admin và Nhân viên rạp');
        flash('success', 'Đã lưu cấu hình phân quyền.');
        redirect(url('roles'));
    }
}

