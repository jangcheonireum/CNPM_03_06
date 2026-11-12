<?php
// Trang danh sách khiếu nại của sinh viên
$statusColors = ['pending' => 'warning', 'resolved' => 'success', 'rejected' => 'secondary'];
$statusLabels = ['pending' => 'Đang chờ', 'resolved' => 'Chấp nhận', 'rejected' => 'Từ chối'];
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h4 mb-1">Khiếu nại của tôi</h1>
        <p class="text-muted mb-0">Danh sách các khiếu nại đã gửi về điểm rèn luyện.</p>
    </div>
    <a href="<?= e(url('student/results')) ?>" class="btn btn-outline-secondary btn-sm">← Xem kết quả</a>
</div>

<?php
$finalizedPeriods = array_filter($periods ?? [], fn($p) => !empty($p['evaluation_id']) && in_array($p['evaluation_status'], EVAL_RESULT_VISIBLE, true));
?>
<?php if (!empty($finalizedPeriods)): ?>
    <div class="card-block p-3 mb-4 bg-light border">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <strong>Gửi khiếu nại mới:</strong>
                <span class="text-muted small">Chọn đợt đã có kết quả chính thức để xem chi tiết bài và gửi khiếu nại.</span>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <?php foreach ($finalizedPeriods as $p): ?>
                    <a href="<?= e(url('student/result/' . $p['evaluation_id'])) ?>" class="btn btn-sm btn-outline-primary">
                        <?= e($p['name']) ?> →
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php if (!$complaints): ?>
    <div class="alert alert-info">
        Bạn chưa gửi khiếu nại nào.<br>
        <small class="text-muted">Để gửi khiếu nại, hãy vào <a href="<?= e(url('student/results')) ?>">Kết quả của tôi</a>,
        chọn đợt đã được duyệt, rồi bấm "Xem chi tiết & khiếu nại".</small>
    </div>
<?php else: ?>
    <div class="table-card">
        <table class="table align-middle mb-0">
            <thead>
            <tr>
                <th>Đợt đánh giá</th>
                <th>Khoản</th>
                <th>Nội dung khiếu nại</th>
                <th>Trạng thái</th>
                <th>Phản hồi</th>
                <th>Thời gian</th>
                <th class="text-end"></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($complaints as $c): ?>
                <tr>
                    <td>
                        <div class="fw-semibold"><?= e($c['period_name']) ?></div>
                    </td>
                    <td>
                        <?php if ($c['item_code']): ?>
                            <span class="badge text-bg-light text-dark">Khoản <?= e($c['item_code']) ?></span>
                        <?php else: ?>
                            <span class="text-muted small">Toàn bài</span>
                        <?php endif; ?>
                    </td>
                    <td style="max-width:22rem;">
                        <div style="overflow:hidden;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;">
                            <?= nl2br(e($c['content'])) ?>
                        </div>
                    </td>
                    <td>
                        <span class="badge text-bg-<?= $statusColors[$c['status']] ?? 'secondary' ?>">
                            <?= e($statusLabels[$c['status']] ?? $c['status']) ?>
                        </span>
                    </td>
                    <td style="max-width:18rem;" class="text-muted small">
                        <?php if ($c['response']): ?>
                            <?= nl2br(e($c['response'])) ?>
                            <?php if ($c['handled_name']): ?>
                                <div class="text-muted">&mdash; <?= e($c['handled_name']) ?></div>
                            <?php endif; ?>
                        <?php else: ?>
                            <em>Chưa có phản hồi</em>
                        <?php endif; ?>
                    </td>
                    <td class="text-nowrap small text-muted"><?= e(fmt_datetime($c['created_at'])) ?></td>
                    <td class="text-end text-nowrap">
                        <a href="<?= e(url('student/result/' . $c['evaluation_id'])) ?>" class="btn btn-outline-secondary btn-sm">Xem bài →</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="text-muted small mt-3">
        Khiếu nại đang chờ sẽ được quản trị viên xem xét. Khi có phản hồi, trạng thái sẽ được cập nhật ở đây.
    </p>
<?php endif; ?>
