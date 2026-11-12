<?php
$isEdit = $account !== null;
$roleCode = $account['role_code'] ?? ($old['role_code'] ?? ROLE_STUDENT);
$oldValue = static function ($key, $fallback = '') use ($old) {
    return is_string($old[$key] ?? null) ? $old[$key] : (string) $fallback;
};
$selectedClass = $oldValue('class_id', $profile['class_id'] ?? ($advisorClasses[0]['id'] ?? ''));
?>
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div>
        <h1 class="h4 mb-1"><?= $isEdit ? 'Cập nhật tài khoản' : 'Tạo tài khoản mới' ?></h1>
        <p class="text-muted mb-0">
            <?= $isEdit ? 'Vai trò và tên đăng nhập được giữ cố định để bảo toàn lịch sử.' : 'Tạo tài khoản và hồ sơ liên quan trong cùng một lần lưu.' ?>
        </p>
    </div>
    <a href="<?= e(url('admin/accounts')) ?>" class="btn btn-outline-secondary">← Danh sách tài khoản</a>
</div>

<form method="post" action="<?= e(url($isEdit ? 'admin/update-account/' . $account['id'] : 'admin/store-account')) ?>" class="card-block p-4">
    <?= csrf_field() ?>
    <div class="row g-3">
        <?php if (!$isEdit): ?>
            <div class="col-md-6">
                <label for="username" class="form-label">Tên đăng nhập <span class="text-danger">*</span></label>
                <input class="form-control" id="username" name="username" required maxlength="50" autocomplete="off"
                       value="<?= e($oldValue('username')) ?>" pattern="[A-Za-z0-9._-]{3,50}">
                <div class="form-text">3–50 ký tự: chữ, số, dấu chấm, gạch dưới hoặc gạch ngang.</div>
            </div>
        <?php else: ?>
            <div class="col-md-6">
                <label class="form-label">Tên đăng nhập</label>
                <input class="form-control" value="<?= e($account['username']) ?>" disabled>
            </div>
        <?php endif; ?>

        <div class="col-md-6">
            <label for="role_code" class="form-label">Vai trò <span class="text-danger">*</span></label>
            <?php if ($isEdit): ?>
                <input class="form-control" value="<?= e(ROLE_LABELS[$roleCode] ?? $roleCode) ?>" disabled>
            <?php else: ?>
                <select class="form-select" id="role_code" name="role_code" required>
                    <?php foreach ($roles as $role): ?>
                        <option value="<?= e($role['code']) ?>" <?= $roleCode === $role['code'] ? 'selected' : '' ?>><?= e($role['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            <?php endif; ?>
        </div>

        <div class="col-md-6">
            <label for="full_name" class="form-label">Họ và tên <span class="text-danger">*</span></label>
            <input class="form-control" id="full_name" name="full_name" required maxlength="100"
                   value="<?= e($oldValue('full_name', $account['full_name'] ?? '')) ?>">
        </div>
        <div class="col-md-6">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" maxlength="150"
                   value="<?= e($oldValue('email', $account['email'] ?? '')) ?>" autocomplete="email">
        </div>
        <div class="col-md-6">
            <label for="phone" class="form-label">Số điện thoại</label>
            <input type="tel" class="form-control" id="phone" name="phone" maxlength="20"
                   value="<?= e($oldValue('phone', $account['phone'] ?? '')) ?>" autocomplete="tel">
        </div>

        <?php if (!$isEdit): ?>
            <div class="col-md-6">
                <label for="password" class="form-label">Mật khẩu khởi tạo <span class="text-danger">*</span></label>
                <input type="password" class="form-control" id="password" name="password" minlength="8" maxlength="72" required autocomplete="new-password">
                <div class="form-text">Tối thiểu 8 ký tự. Người dùng sẽ phải đổi mật khẩu ngay lần đăng nhập đầu tiên.</div>
            </div>
            <div class="col-md-6">
                <label for="password_confirmation" class="form-label">Nhập lại mật khẩu <span class="text-danger">*</span></label>
                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" minlength="8" maxlength="72" required autocomplete="new-password">
            </div>
        <?php endif; ?>
    </div>

    <?php if ($isEdit && in_array($roleCode, [ROLE_STUDENT, ROLE_MONITOR], true) && $hasEvaluations): ?>
        <div class="alert alert-info mt-4 mb-0">
            Hồ sơ đã có lịch sử đánh giá. Mã sinh viên có thể cập nhật, nhưng không thể chuyển sinh viên sang lớp khác.
        </div>
    <?php endif; ?>

    <?php if (!$isEdit || in_array($roleCode, [ROLE_STUDENT, ROLE_MONITOR], true)): ?>
        <div class="border-top mt-4 pt-4 account-association" data-account-role="student,monitor" <?= in_array($roleCode, [ROLE_STUDENT, ROLE_MONITOR], true) ? '' : 'hidden' ?>>
            <h2 class="h6 mb-3">Hồ sơ sinh viên</h2>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="student_code" class="form-label">Mã sinh viên <span class="text-danger">*</span></label>
                    <input class="form-control" id="student_code" name="student_code" maxlength="20"
                           value="<?= e($oldValue('student_code', $profile['student_code'] ?? '')) ?>">
                </div>
                <div class="col-md-6">
                    <label for="class_id" class="form-label">Lớp <span class="text-danger">*</span></label>
                    <?php if ($isEdit && $hasEvaluations): ?>
                        <select class="form-select" id="class_id" disabled>
                            <?php foreach ($classes as $class): ?>
                                <option value="<?= (int) $class['id'] ?>" <?= (string) $selectedClass === (string) $class['id'] ? 'selected' : '' ?>>
                                    <?= e($class['code'] . ' · ' . $class['faculty_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <input type="hidden" name="class_id" value="<?= (int) $selectedClass ?>">
                        <div class="form-text text-muted">Lớp được khóa vì sinh viên đã có lịch sử đánh giá.</div>
                    <?php else: ?>
                        <select class="form-select" id="class_id" name="class_id">
                            <option value="">-- Chọn lớp --</option>
                            <?php foreach ($classes as $class): ?>
                                <option value="<?= (int) $class['id'] ?>" <?= (string) $selectedClass === (string) $class['id'] ? 'selected' : '' ?>>
                                    <?= e($class['code'] . ' · ' . $class['faculty_name']) ?><?= $class['monitor_code'] ? ' (đã có cán bộ lớp)' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if (!$isEdit || $roleCode === ROLE_ADVISOR): ?>
        <div class="border-top mt-4 pt-4 account-association" data-account-role="advisor" <?= $roleCode === ROLE_ADVISOR ? '' : 'hidden' ?>>
            <h2 class="h6 mb-1">Phân công giáo viên chủ nhiệm</h2>
            <p class="small text-muted">Không bắt buộc. Có thể phân công thêm lớp; lớp đã có GVCN khác sẽ không thể chọn.</p>
            <?php if (!empty($advisorClasses)): ?>
                <div class="mb-3">
                    <label class="form-label d-block text-muted small fw-semibold">Các lớp đang phụ trách:</label>
                    <div class="d-flex gap-2 flex-wrap">
                        <?php foreach ($advisorClasses as $ac): ?>
                            <span class="badge text-bg-light border text-dark p-2">
                                🏫 <?= e($ac['code']) ?> · <?= e($ac['faculty_name']) ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
            <label for="advisor_class_id" class="form-label">Phân công thêm lớp</label>
            <select class="form-select" id="advisor_class_id" name="class_id">
                <option value="">Không phân công thêm lớp</option>
                <?php foreach ($classes as $class): ?>
                    <?php if (!$class['advisor_id'] || (int) $class['advisor_id'] === (int) ($account['id'] ?? 0)): ?>
                        <option value="<?= (int) $class['id'] ?>" <?= (string) $selectedClass === (string) $class['id'] ? 'selected' : '' ?>>
                            <?= e($class['code'] . ' · ' . $class['faculty_name']) ?>
                        </option>
                    <?php endif; ?>
                <?php endforeach; ?>
            </select>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-end gap-2 border-top mt-4 pt-4">
        <a href="<?= e(url('admin/accounts')) ?>" class="btn btn-outline-secondary">Hủy</a>
        <button type="submit" class="btn btn-brand px-4"><?= $isEdit ? 'Lưu thay đổi' : 'Tạo tài khoản' ?></button>
    </div>
</form>

<?php if (!$isEdit): ?>
    <script>
        (() => {
            const role = document.getElementById('role_code');
            const sections = document.querySelectorAll('.account-association');
            const updateSections = () => {
                sections.forEach(section => {
                    const visible = section.dataset.accountRole.split(',').includes(role.value);
                    section.hidden = !visible;
                    section.querySelectorAll('input, select, textarea').forEach(field => {
                        field.disabled = !visible;
                        field.required = visible && field.dataset.required === 'true';
                    });
                });
            };
            document.querySelectorAll('[data-account-role="student,monitor"] [name="student_code"], [data-account-role="student,monitor"] select[name="class_id"]').forEach(field => {
                field.dataset.required = 'true';
            });
            role.addEventListener('change', updateSections);
            updateSections();
        })();
    </script>
<?php endif; ?>
