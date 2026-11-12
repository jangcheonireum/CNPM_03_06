<?php
$currentStatus = $complaint['status'];
$canHandle = $currentStatus === 'pending';
$canAdjust = in_array($evaluation['status'], EVAL_RESULT_VISIBLE, true);
?>
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div>
        <h1 class="h4 mb-1">Đối chiếu khiếu nại</h1>
        <p class="text-muted mb-0"><?= e($student['full_name']) ?> · <?= e($student['student_code']) ?> · <?= e($period['name']) ?></p>
    </div>
    <a href="<?= e(url('admin/complaints')) ?>" class="btn btn-outline-secondary">← Danh sách khiếu nại</a>
</div>

<section class="card-block p-4 mb-4">
    <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
        <div>
            <div class="fw-semibold"><?= $complaint['item_id'] ? 'Khiếu nại khoản ' . e($complaint['item_code'] ?? '') : 'Khiếu nại toàn bài' ?></div>
            <div class="small text-muted"><?= e($student['class_code']) ?> · Gửi lúc <?= e(fmt_datetime($complaint['created_at'])) ?></div>
        </div>
        <?= badge(['pending' => 'Đang chờ', 'resolved' => 'Đã chấp nhận', 'rejected' => 'Từ chối'][$currentStatus] ?? $currentStatus,
            ['pending' => 'warning', 'resolved' => 'success', 'rejected' => 'secondary'][$currentStatus] ?? 'secondary') ?>
    </div>
    <div class="mt-3"><?= nl2br(e($complaint['content'])) ?></div>
    <?php if (!$canHandle && $complaint['response']): ?>
        <div class="alert alert-light mt-3 mb-0">
            <strong>Phản hồi:</strong> <?= nl2br(e($complaint['response'])) ?>
            <?php if ($complaint['handled_at']): ?><div class="small text-muted mt-1">Đã xử lý lúc <?= e(fmt_datetime($complaint['handled_at'])) ?></div><?php endif; ?>
        </div>
    <?php endif; ?>
</section>

<div class="stat-grid mb-4">
    <div class="stat-card"><div class="stat-num"><?= e(fmt_score($evaluation['self_total'])) ?></div><div class="stat-label">Sinh viên tự chấm</div></div>
    <div class="stat-card"><div class="stat-num"><?= e(fmt_score($evaluation['class_total'])) ?></div><div class="stat-label">Cán bộ lớp chấm</div></div>
    <div class="stat-card"><div class="stat-num"><?= e(fmt_score($evaluation['final_total'] ?? $evaluation['advisor_total'])) ?></div><div class="stat-label">Điểm chính thức</div></div>
    <div class="stat-card"><div class="stat-num"><?= $canAdjust ? e($evaluation['rating'] ?? '—') : '—' ?></div><div class="stat-label">Xếp loại chính thức</div></div>
</div>

<?php if ($canHandle): ?>
    <form method="post" action="<?= e(url('admin/handle-complaint/' . $complaint['id'])) ?>">
        <?= csrf_field() ?>
<?php endif; ?>

<?php foreach ($tree as $category): ?>
    <section class="card-block mb-3">
        <div class="card-block-head">
            <div><strong>Điều <?= e($category['code']) ?>.</strong> <?= e($category['title']) ?></div>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0 score-table">
                <thead><tr><th>Khoản</th><th>Nội dung</th><th class="text-center">SV</th><th class="text-center">Lớp</th><th class="text-center">Chính thức</th><th>Minh chứng</th><?php if ($canHandle && $canAdjust): ?><th>Điểm phúc khảo</th><?php endif; ?></tr></thead>
                <tbody>
                <?php foreach ($category['items'] as $item): ?>
                    <?php
                    $itemId = (int) $item['id'];
                    $row = $scores[$itemId] ?? [];
                    $official = $row['final_score'] ?? $row['advisor_score'] ?? null;
                    $files = $evidences[$itemId] ?? [];
                    $canCorrectItem = !$complaint['item_id'] || $itemId === (int) $complaint['item_id'];
                    ?>
                    <tr class="<?= $complaint['item_id'] && $itemId === (int) $complaint['item_id'] ? 'table-warning' : '' ?>">
                        <td class="fw-semibold"><?= e($item['code']) ?></td>
                        <td><?= e($item['content']) ?></td>
                        <td class="text-center"><?= e(fmt_score($row['self_score'] ?? null)) ?></td>
                        <td class="text-center"><?= e(fmt_score($row['class_score'] ?? null)) ?></td>
                        <td class="text-center fw-semibold"><?= e(fmt_score($official)) ?></td>
                        <td>
                            <?php foreach ($files as $file): ?>
                                <div><a href="<?= e(url('evidence/view/' . $file['id'])) ?>" target="_blank" rel="noopener"><?= e($file['original_name']) ?></a></div>
                            <?php endforeach; ?>
                            <?php if (!$files): ?><span class="small text-muted">Không có</span><?php endif; ?>
                        </td>
                        <?php if ($canHandle && $canAdjust): ?>
                            <td>
                                <?php if ($canCorrectItem): ?>
                                    <input type="number" step="0.1" min="<?= e($item['min_score']) ?>" max="<?= e($item['max_score']) ?>"
                                           class="form-control form-control-sm" name="scores[<?= $itemId ?>]" value=""
                                           placeholder="<?= e(score_input($official)) ?>" aria-label="Điểm phúc khảo khoản <?= e($item['code']) ?>">
                                <?php else: ?>
                                    <span class="small text-muted">Ngoài phạm vi</span>
                                <?php endif; ?>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php endforeach; ?>

<?php if ($canHandle): ?>
    <section class="card-block p-4 mb-4">
        <?php if ($canAdjust): ?>
            <div class="alert alert-info">
                Nếu chấp nhận thay đổi điểm, nhập điểm mới ở các ô phúc khảo; để trống nếu giữ nguyên. Hệ thống sẽ tính lại tổng điểm/xếp loại và ghi vào lịch sử.
            </div>
        <?php else: ?>
            <div class="alert alert-warning">Bài đánh giá chưa có kết quả chính thức; hiện chỉ có thể phản hồi khiếu nại, chưa thể chỉnh điểm.</div>
        <?php endif; ?>
        <label for="response" class="form-label">Phản hồi và căn cứ xử lý <span class="text-danger">*</span></label>
        <textarea class="form-control mb-3" id="response" name="response" rows="4" maxlength="2000" required
                  placeholder="Nêu rõ kết quả đối chiếu, căn cứ và thay đổi (nếu có)..."></textarea>
        <div class="d-flex justify-content-end gap-2 flex-wrap">
            <button type="submit" class="btn btn-outline-danger" name="status" value="rejected"
                    data-confirm="Từ chối khiếu nại? Điểm chính thức sẽ không thay đổi.">Từ chối khiếu nại</button>
            <button type="submit" class="btn btn-brand" name="status" value="resolved"
                    data-confirm="Chấp nhận khiếu nại và lưu phản hồi/điểm phúc khảo?">Chấp nhận &amp; xử lý</button>
        </div>
    </section>
    </form>
<?php endif; ?>

<?php if ($history): ?>
    <details class="mb-4">
        <summary class="small fw-semibold text-muted" style="cursor:pointer;">Lịch sử xử lý bài đánh giá (<?= count($history) ?>)</summary>
        <div class="table-card mt-2">
            <table class="table table-sm mb-0">
                <thead><tr><th>Thời gian</th><th>Cấp</th><th>Thao tác</th><th>Ghi chú</th><th>Người thực hiện</th></tr></thead>
                <tbody>
                <?php foreach ($history as $entry): ?>
                    <tr>
                        <td class="text-nowrap"><?= e(fmt_datetime($entry['created_at'])) ?></td>
                        <td><?= e(['class' => 'Lớp', 'advisor' => 'GVCN', 'school' => 'Phúc khảo'][$entry['level']] ?? $entry['level']) ?></td>
                        <td><?= e(['submit' => 'Gửi lên', 'approve' => 'Duyệt', 'request_edit' => 'Yêu cầu sửa'][$entry['action']] ?? $entry['action']) ?></td>
                        <td><?= nl2br(e($entry['reason'] ?? '')) ?></td>
                        <td><?= e($entry['actor_name'] ?? '—') ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </details>
<?php endif; ?>
