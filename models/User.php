<?php
// Làm việc với bảng users. Model chỉ chứa câu SQL.
class User extends Model
{
    const SELECT = 'SELECT u.*, r.code AS role_code, r.name AS role_name FROM users u JOIN roles r ON r.id = u.role_id';

    // Tìm người dùng theo tên đăng nhập, kèm mã vai trò (cột role_code)
    public static function findByUsername($username)
    {
        return self::one(self::SELECT . ' WHERE u.username = ?', [$username]);
    }

    // Tìm theo id, kèm vai trò
    public static function find($id)
    {
        return self::one(self::SELECT . ' WHERE u.id = ?', [$id]);
    }

    // Danh sách tất cả người dùng, có thể lọc theo vai trò, trạng thái, từ khóa
    public static function listAll($roleCode = null, $status = null, $search = null)
    {
        $where = [];
        $params = [];
        if ($roleCode) {
            $where[] = 'r.code = ?'; $params[] = $roleCode;
        }
        if ($status) {
            $where[] = 'u.status = ?'; $params[] = $status;
        }
        if ($search) {
            $where[] = '(u.username LIKE ? OR u.full_name LIKE ? OR u.email LIKE ?)';
            $like = '%' . $search . '%';
            $params[] = $like; $params[] = $like; $params[] = $like;
        }
        $sql = self::SELECT . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY u.created_at DESC';
        return self::all($sql, $params);
    }

    public static function paginate($roleCode, $status, $search, $page, $pageSize = 50)
    {
        $where = [];
        $params = [];
        if ($roleCode !== '') {
            $where[] = 'r.code = ?';
            $params[] = $roleCode;
        }
        if ($status !== '') {
            $where[] = 'u.status = ?';
            $params[] = $status;
        }
        if ($search !== '') {
            $where[] = '(u.username LIKE ? OR u.full_name LIKE ? OR u.email LIKE ?)';
            $like = '%' . $search . '%';
            array_push($params, $like, $like, $like);
        }
        $condition = $where ? ' WHERE ' . implode(' AND ', $where) : '';
        $count = self::one('SELECT COUNT(*) AS total FROM users u JOIN roles r ON r.id = u.role_id' . $condition, $params);
        $pageSize = max(1, min(100, (int) $pageSize));
        $total = (int) ($count['total'] ?? 0);
        $pages = max(1, (int) ceil($total / $pageSize));
        $page = max(1, min($pages, (int) $page));
        $params[] = $pageSize;
        $params[] = ($page - 1) * $pageSize;
        $rows = self::all(
            self::SELECT . $condition . ' ORDER BY u.created_at DESC, u.id DESC LIMIT ? OFFSET ?',
            $params
        );
        return ['rows' => $rows, 'total' => $total, 'page' => $page, 'pages' => $pages];
    }

    // Tạo tài khoản mới
    public static function create($data, $createdBy)
    {
        return self::insert(
            'INSERT INTO users (username, email, password_hash, full_name, phone, role_id, status, must_change_password, created_by)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$data['username'], $data['email'] ?: null, $data['password_hash'],
             $data['full_name'], $data['phone'] ?: null, $data['role_id'],
             $data['status'] ?? 'active', $data['must_change_password'] ?? 1, $createdBy]
        );
    }

    // Cập nhật tài khoản
    public static function update($id, $data)
    {
        self::run(
            'UPDATE users SET full_name = ?, email = ?, phone = ?, role_id = ?, status = ? WHERE id = ?',
            [$data['full_name'], $data['email'] ?: null, $data['phone'] ?: null, $data['role_id'], $data['status'], $id]
        );
    }

    public static function updateManaged($id, $data)
    {
        self::run(
            'UPDATE users SET full_name = ?, email = ?, phone = ? WHERE id = ?',
            [$data['full_name'], $data['email'] ?: null, $data['phone'] ?: null, $id]
        );
    }

    // Đổi mật khẩu
    public static function updatePassword($id, $hash)
    {
        self::run('UPDATE users SET password_hash = ?, must_change_password = 0 WHERE id = ?', [$hash, $id]);
    }

    public static function setTemporaryPassword($id, $hash)
    {
        self::run('UPDATE users SET password_hash = ?, must_change_password = 1 WHERE id = ?', [$hash, $id]);
    }

    public static function activeAdminCount()
    {
        $row = self::one(
            'SELECT COUNT(*) AS total FROM users u JOIN roles r ON r.id = u.role_id
              WHERE r.code = ? AND u.status = ?',
            [ROLE_ADMIN, 'active']
        );
        return (int) ($row['total'] ?? 0);
    }

    // Khóa tài khoản
    public static function lock($id)
    {
        self::run("UPDATE users SET status = 'locked' WHERE id = ?", [$id]);
    }

    // Mở khóa tài khoản
    public static function unlock($id)
    {
        self::run("UPDATE users SET status = 'active' WHERE id = ?", [$id]);
    }

    // Đếm người dùng theo vai trò
    public static function countByRole()
    {
        return self::all(
            'SELECT r.code, r.name, COUNT(u.id) AS total,
                    SUM(u.status = \'active\') AS active,
                    SUM(u.status = \'locked\') AS locked
               FROM roles r LEFT JOIN users u ON u.role_id = r.id
              GROUP BY r.id, r.code, r.name'
        );
    }

    // Danh sách tất cả vai trò
    public static function roles()
    {
        return self::all('SELECT * FROM roles ORDER BY id');
    }

    // Ghi lại thời điểm đăng nhập gần nhất
    public static function touchLastLogin($id)
    {
        $st = Database::pdo()->prepare('UPDATE users SET last_login_at = ? WHERE id = ?');
        $st->execute([date('Y-m-d H:i:s'), $id]);
    }
}
