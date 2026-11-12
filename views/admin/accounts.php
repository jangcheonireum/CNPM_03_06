<?php
// Admin - Quản lý tài khoản
$roleLabels = ['student' => 'Sinh viên', 'monitor' => 'Cán bộ lớp', 'advisor' => 'Giáo viên CN', 'admin' => 'Quản trị viên'];
$statusLabels = ['active' => 'Hoạt động', 'locked' => 'Bị khóa', 'pending' => 'Chờ kích hoạt'];
$statusColors = ['active' => 'success', 'locked' => 'danger', 'pending' => 'warning'];
?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h1 class="h4 mb-1">Quản lý tài khoản</h1>
        <p class="text-muted mb-0">Tổng <?= e($pagination['total']) ?> tài khoản<?= $filter['role'] || $filter['status'] || $filter['search'] ? ' (đang lọc)' : '' ?></p>
    </div>
    <a href="<?= e(url('admin/create-account')) ?>" class="btn btn-brand px-4">+ Tạo tài khoản</a>
</div>

<!-- Bộ lọc -->
<form method="get" action="<?= e(url('admin/accounts')) ?>" class="d-flex gap-2 flex-wrap mb-4">
    <input type="text" class="form-control" name="q" value="<?= e($filter['search']) ?>"
           placeholder="Tìm theo tên, username, email..." style="max-width:280px;">
    <select name="role" class="form-select" style="max-width:180px;">
        <option value="">Tất cả vai trò</option>
        <?php foreach ($roles as $r): ?>
            <option value="<?= e($r['code']) ?>" <?= $filter['role'] === $r['code'] ? 'selected' : '' ?>><?= e($r['name']) ?></option>
        <?php endforeach; ?>
    </select>
    <select name="status" class="form-select" style="max-width:160px;">
        <option value="">Tất cả trạng thái</option>
        <option value="active"  <?= $filter['status'] === 'active'  ? 'selected' : '' ?>>Hoạt động</option>
        <option value="locked"  <?= $filter['status'] === 'locked'  ? 'selected' : '' ?>>Bị khóa</option>
        <option value="pending" <?= $filter['status'] === 'pending' ? 'selected' : '' ?>>Chờ kích hoạt</option>
    </select>
    <button class="btn btn-outline-secondary px-4" type="submit">Lọc</button>
    <?php if ($filter['role'] || $filter['status'] || $filter['search']): ?>
        <a href="<?= e(url('admin/accounts')) ?>" class="btn btn-outline-danger">Xóa lọc</a>
    <?php endif; ?>
</form>

<?php if (!$users): ?>
    <div class="alert alert-info">Không tìm thấy tài khoản nào.</div>
<?php else: ?>
    <div class="table-card">
        <table class="table table-hover align-middle mb-0">
            <thead>
            <tr>
                <th>Tên đăng nhập</th>
                <th>Họ và tên</th>
                <th>Email / SĐT</th>
                <th>Vai trò</th>
                <th>Trạng thái</th>
                <th>Đăng nhập lần cuối</th>
                <th class="text-end">Thao tác</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td class="fw-semibold"><?= e($u['username']) ?></td>
                    <td><?= e($u['full_name']) ?>
                        <?php if ($u['must_change_password']): ?>
                            <span class="soon-badge">Chưa đổi MK</span>
                        <?php endif; ?>
                    </td>
                    <td class="small text-muted">
                        <?= $u['email'] ? e($u['email']) : '<em>—</em>' ?>
                        <?php if ($u['phone']): ?><br><?= e($u['phone']) ?><?php endif; ?>
                    </td>
                    <td>
                        <span class="badge text-bg-light text-dark role-<?= e($u['role_code']) ?>">
                            <?= e($roleLabels[$u['role_code']] ?? $u['role_code']) ?>
                        </span>
                    </td>
                    <td>
                        <span class="badge text-bg-<?= $statusColors[$u['status']] ?? 'secondary' ?>">
                            <?= e($statusLabels[$u['status']] ?? $u['status']) ?>
                        </span>
                    </td>
                    <td class="small text-muted text-nowrap">
                        <?= $u['last_login_at'] ? e(fmt_datetime($u['last_login_at'])) : '<em>Chưa đăng nhập</em>' ?>
                    </td>
                    <td class="text-end">
                        <div class="d-flex gap-1 justify-content-end flex-wrap">
                            <a href="<?= e(url('admin/edit-account/' . $u['id'])) ?>" class="btn btn-outline-secondary btn-sm">Sửa</a>
                            <?php if ($u['status'] === 'locked'): ?>
                                <form method="post" action="<?= e(url('admin/unlock-account/' . $u['id'])) ?>" class="m-0">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-outline-success btn-sm" data-confirm="Mở khóa tài khoản «<?= e($u['username']) ?>»?">Mở khóa</button>
                                </form>
                            <?php elseif ((int)$u['id'] !== (int)Auth::user()['id']): ?>
                                <form method="post" action="<?= e(url('admin/lock-account/' . $u['id'])) ?>" class="m-0">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-outline-danger btn-sm" data-confirm="Khóa tài khoản «<?= e($u['username']) ?>»? Người dùng sẽ không đăng nhập được.">Khóa</button>
                                </form>
                            <?php endif; ?>
                            <form method="post" action="<?= e(url('admin/reset-password/' . $u['id'])) ?>" class="m-0">
                                <?= csrf_field() ?>
                                <button class="btn btn-outline-warning btn-sm"
                                        data-confirm="Đặt lại mật khẩu cho tài khoản «<?= e($u['username']) ?>»? Hệ thống sẽ tạo mật khẩu ngẫu nhiên và yêu cầu đổi mật khẩu ở lần đăng nhập tiếp theo.">Đặt lại MK</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($pagination['pages'] > 1): ?>
        <nav class="mt-4" aria-label="Phân trang tài khoản">
            <ul class="pagination justify-content-center">
                <?php for ($page = 1; $page <= $pagination['pages']; $page++): ?>
                    <li class="page-item <?= $page === $pagination['page'] ? 'active' : '' ?>">
                        <a class="page-link" href="<?= e(url('admin/accounts')) ?>?q=<?= rawurlencode($filter['search']) ?>&amp;role=<?= rawurlencode($filter['role']) ?>&amp;status=<?= rawurlencode($filter['status']) ?>&amp;page=<?= $page ?>"><?= $page ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
<?php endif; ?>
