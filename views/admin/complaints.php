<?php
$statusLabels = ['pending' => 'Đang chờ', 'resolved' => 'Đã chấp nhận', 'rejected' => 'Từ chối'];
$statusColors = ['pending' => 'warning', 'resolved' => 'success', 'rejected' => 'secondary'];
?>
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div>
        <h1 class="h4 mb-1">Khiếu nại & phúc khảo</h1>
        <p class="text-muted mb-0">Xem nội dung, đối chiếu kết quả và phản hồi cho sinh viên.</p>
    </div>
    <a href="<?= e(url('admin/dashboard')) ?>" class="btn btn-outline-secondary">← Tổng quan</a>
</div>

<form method="get" action="<?= e(url('admin/complaints')) ?>" class="d-flex gap-2 mb-3">
    <select name="status" class="form-select" style="max-width:240px;">
        <option value="">Tất cả trạng thái</option>
        <?php foreach ($statusLabels as $key => $label): ?>
            <option value="<?= e($key) ?>" <?= $filterStatus === $key ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
    </select>
    <button class="btn btn-outline-secondary" type="submit">Lọc</button>
</form>

<?php if (!$complaints): ?>
    <div class="alert alert-info">Không có khiếu nại trong bộ lọc này.</div>
<?php else: ?>
    <?php foreach ($complaints as $complaint): ?>
        <article class="card-block p-4 mb-3">
            <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                <div>
                    <div class="fw-semibold"><?= e($complaint['student_name']) ?> <span class="text-muted fw-normal">· <?= e($complaint['student_code']) ?></span></div>
                    <div class="small text-muted"><?= e($complaint['class_code']) ?> · <?= e($complaint['period_name']) ?> · <?= e(fmt_datetime($complaint['created_at'])) ?></div>
                </div>
                <span class="badge text-bg-<?= e($statusColors[$complaint['status']] ?? 'secondary') ?>"><?= e($statusLabels[$complaint['status']] ?? $complaint['status']) ?></span>
            </div>
            <div class="mt-3 small fw-semibold"><?= $complaint['item_code'] ? 'Khoản ' . e($complaint['item_code']) : 'Khiếu nại toàn bài' ?></div>
            <div class="mt-1"><?= nl2br(e($complaint['content'])) ?></div>
            <div class="d-flex align-items-center gap-2 mt-3 flex-wrap">
                <span class="small text-muted">Tự chấm <?= e(fmt_score($complaint['self_total'])) ?> · Lớp <?= e(fmt_score($complaint['class_total'])) ?> · Chính thức <?= e(fmt_score($complaint['final_total'] ?? $complaint['advisor_total'])) ?></span>
                <a class="btn btn-outline-secondary btn-sm ms-auto" href="<?= e(url('admin/review-complaint/' . $complaint['id'])) ?>">Đối chiếu bài &amp; xử lý</a>
            </div>

            <?php if ($complaint['status'] !== 'pending'): ?>
                <div class="alert alert-light mt-3 mb-0">
                    <strong>Phản hồi:</strong> <?= nl2br(e($complaint['response'] ?? '')) ?>
                    <?php if ($complaint['handled_name']): ?><div class="small text-muted mt-1">Xử lý bởi <?= e($complaint['handled_name']) ?></div><?php endif; ?>
                </div>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
<?php endif; ?>
