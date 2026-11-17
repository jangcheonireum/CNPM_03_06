<?php
// Trang chi tiết kết quả một đợt + gửi khiếu nại
$canComplain = in_array($ev['status'], EVAL_RESULT_VISIBLE, true);
$showResult = $canComplain;
$items = [];
foreach ($tree as $cat) {
    foreach ($cat['items'] as $it) {
        $items[$it['id']] = $it;
    }
}
?>
<div class="d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2">
    <div>
        <h1 class="h4 mb-1">Kết quả đợt <?= e($period['name']) ?></h1>
        <div class="text-muted small"><?= e($period['semester_name']) ?> · <?= phase_badge($phase) ?> · <?= eval_badge($ev['status']) ?></div>
    </div>
    <a href="<?= e(url('student/results')) ?>" class="btn btn-outline-secondary btn-sm">← Về kết quả của tôi</a>
</div>

<!-- Tóm tắt điểm -->
<div class="stat-grid mb-4">
    <div class="stat-card">
        <div class="stat-num"><?= e(fmt_score($ev['self_total'])) ?></div>
        <div class="stat-label">Tự chấm</div>
    </div>
    <div class="stat-card">
        <div class="stat-num"><?= e(fmt_score($ev['class_total'])) ?></div>
        <div class="stat-label">Lớp chấm</div>
    </div>
    <div class="stat-card">
        <div class="stat-num"><?= in_array($ev['status'], EVAL_RESULT_VISIBLE, true) ? e(fmt_score($ev['final_total'] ?? $ev['advisor_total'])) : '—' ?></div>
        <div class="stat-label">Chính thức</div>
    </div>
    <div class="stat-card">
        <div class="stat-num" style="color:<?= in_array($ev['status'], EVAL_RESULT_VISIBLE, true) ? 'var(--brand)' : 'var(--muted)' ?>">
            <?= $showResult && $ev['rating'] ? e($ev['rating']) : '—' ?>
        </div>
        <div class="stat-label">Xếp loại</div>
    </div>
</div>

<?php if ($ev['status'] === EVAL_NEED_EDIT && $ev['advisor_note']): ?>
    <div class="alert alert-warning">
        <strong>GVCN yêu cầu chỉnh sửa:</strong><br><?= nl2br(e($ev['advisor_note'])) ?>
        <div class="mt-2">
            <a href="<?= e(url('assessment/form/' . $period['id'])) ?>" class="btn btn-warning btn-sm">
                ✏️ Chỉnh sửa điểm &amp; Bổ sung minh chứng ngay →
            </a>
        </div>
    </div>
<?php endif; ?>
<?php if (in_array($ev['status'], EVAL_RESULT_VISIBLE, true) && !empty($ev['advisor_note'])): ?>
    <div class="alert alert-light border"><strong>Nhận xét của GVCN:</strong><br><?= nl2br(e($ev['advisor_note'])) ?></div>
<?php endif; ?>
<?php if (!empty($ev['final_note'])): ?>
    <div class="alert alert-light border"><strong>Ghi chú xử lý của nhà trường:</strong><br><?= nl2br(e($ev['final_note'])) ?></div>
<?php endif; ?>

<!-- Điểm chi tiết từng điều -->
<?php foreach ($tree as $cat): ?>
    <div class="card-block mb-3">
        <div class="card-block-head">
            <div><strong>Điều <?= e($cat['code']) ?>.</strong> <?= e($cat['title']) ?></div>
            <?php
            $catFinal = 0; $catSelf = 0;
            foreach ($cat['items'] as $it) {
                $row = $scores[$it['id']] ?? [];
                $catSelf  += (float)($row['self_score'] ?? 0);
                $catFinal += (float)(($row['final_score'] ?? $row['advisor_score'] ?? $row['self_score'] ?? 0));
            }
            ?>
            <div class="text-nowrap small text-muted">
                <?php if ($showResult): ?>
                    Chính thức: <strong class="text-success"><?= e(fmt_score($catFinal)) ?></strong> / <?= e(fmt_score($cat['max_score'])) ?>
                    <span class="ms-2">(Tự chấm: <?= e(fmt_score($catSelf)) ?>)</span>
                <?php else: ?>
                    Tự chấm: <?= e(fmt_score($catSelf)) ?> / <?= e(fmt_score($cat['max_score'])) ?>
                <?php endif; ?>
            </div>
        </div>
        <table class="table align-middle mb-0 score-table" style="font-size:.88rem;">
            <thead>
            <tr>
                <th style="width:4.5rem">Khoản</th>
                <th>Nội dung</th>
                <th class="text-center" style="width:5.5rem">Tự chấm</th>
                <th class="text-center" style="width:5.5rem">Lớp chấm</th>
                <?php if ($showResult): ?><th class="text-center" style="width:5.5rem">Chính thức</th><?php endif; ?>
                <th style="width:14rem">Minh chứng</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($cat['items'] as $it): ?>
                <?php $row = $scores[$it['id']] ?? []; $files = $evidences[$it['id']] ?? []; ?>
                <tr>
                    <td class="fw-semibold"><?= e($it['code']) ?></td>
                    <td><?= e($it['content']) ?>
                        <?php if ($it['require_evidence']): ?><span class="soon-badge">Cần minh chứng</span><?php endif; ?>
                    </td>
                    <td class="text-center"><?= e(fmt_score($row['self_score'] ?? null)) ?>
                        <?php if (!empty($row['self_note'])): ?><div class="small text-muted" title="<?= e($row['self_note']) ?>">💬</div><?php endif; ?>
                    </td>
                    <td class="text-center"><?= e(fmt_score($row['class_score'] ?? null)) ?></td>
                    <?php if ($showResult): ?>
                        <td class="text-center fw-semibold text-success">
                            <?= e(fmt_score(($row['final_score'] ?? $row['advisor_score'] ?? null))) ?>
                        </td>
                    <?php endif; ?>
                    <td>
                        <?php foreach ($files as $f): ?>
                            <div class="file-line">
                                <a href="<?= e(url('evidence/view/' . $f['id'])) ?>" target="_blank" rel="noopener"><?= e($f['original_name']) ?></a>
                                <span class="text-muted">(<?= e(round($f['file_size'] / 1024)) ?> KB)</span>
                            </div>
                        <?php endforeach; ?>
                        <?php if (!$files): ?><span class="small text-muted">Không có</span><?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endforeach; ?>

<!-- Lịch sử duyệt -->
<?php if ($history): ?>
    <h2 class="h6 mt-4 mb-2">Lịch sử chuyển bài</h2>
    <div class="table-card mb-4">
        <table class="table table-sm mb-0" style="font-size:.84rem;">
            <thead><tr><th>Thời gian</th><th>Cấp</th><th>Hành động</th><th>Lý do / ghi chú</th><th>Người thực hiện</th></tr></thead>
            <tbody>
            <?php foreach ($history as $h): ?>
                <tr>
                    <td class="text-nowrap"><?= e(fmt_datetime($h['created_at'])) ?></td>
                    <td><?= e(['class'=>'Lớp','advisor'=>'GVCN','school'=>'Trường'][$h['level']] ?? $h['level']) ?></td>
                    <td><?= e(['submit'=>'Gửi lên','approve'=>'Duyệt','request_edit'=>'Yêu cầu chỉnh sửa'][$h['action']] ?? $h['action']) ?></td>
                    <td class="text-muted"><?= nl2br(e($h['reason'] ?? '')) ?></td>
                    <td><?= e($h['actor_name'] ?? '—') ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<!-- Khiếu nại đã gửi -->
<h2 class="h6 mt-4 mb-2">Khiếu nại</h2>
<?php if ($complaints): ?>
    <div class="table-card mb-4">
        <table class="table table-sm mb-0" style="font-size:.84rem;">
            <thead><tr><th>Khoản</th><th>Nội dung</th><th>Trạng thái</th><th>Phản hồi</th><th>Thời gian</th></tr></thead>
            <tbody>
            <?php foreach ($complaints as $c): ?>
                <tr>
                    <td><?= $c['item_code'] ? '<span class="fw-semibold">' . e($c['item_code']) . '</span>' : '<em class="text-muted">Toàn bài</em>' ?></td>
                    <td><?= nl2br(e($c['content'])) ?></td>
                    <td>
                        <span class="badge text-bg-<?= $c['status'] === 'pending' ? 'warning' : ($c['status'] === 'resolved' ? 'success' : 'secondary') ?>">
                            <?= e(['pending'=>'Đang chờ','resolved'=>'Chấp nhận','rejected'=>'Từ chối'][$c['status']] ?? $c['status']) ?>
                        </span>
                    </td>
                    <td class="text-muted"><?= nl2br(e($c['response'] ?? '')) ?></td>
                    <td class="text-nowrap"><?= e(fmt_datetime($c['created_at'])) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="alert alert-light">Bạn chưa gửi khiếu nại nào cho đợt này.</div>
<?php endif; ?>

<!-- Form gửi khiếu nại -->
<?php if ($canComplain): ?>
    <div class="card-block p-4 mb-4">
        <h3 class="h6 mb-3">Gửi khiếu nại mới</h3>
        <form method="post" action="<?= e(url('student/complain')) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="evaluation_id" value="<?= (int)$ev['id'] ?>">
            <div class="mb-3">
                <label for="item_id" class="form-label">Khiếu nại về</label>
                <select class="form-select" id="item_id" name="item_id">
                    <option value="">Toàn bộ bài đánh giá</option>
                    <?php foreach ($items as $it): ?>
                        <option value="<?= (int)$it['id'] ?>">Khoản <?= e($it['code']) ?> – <?= e(mb_substr($it['content'], 0, 60)) ?>…</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="complain_content" class="form-label">Nội dung khiếu nại <span class="text-danger">*</span></label>
                <textarea class="form-control" id="complain_content" name="content" rows="4" maxlength="2000" required
                          placeholder="Mô tả lý do khiếu nại, tiêu chí nào bị sai, minh chứng bổ sung..."></textarea>
                <div class="form-text">Tối đa 2000 ký tự.</div>
            </div>
            <button type="submit" class="btn btn-brand px-4"
                    data-confirm="Gửi khiếu nại này? Sau khi gửi bạn không thể chỉnh sửa.">Gửi khiếu nại</button>
        </form>
    </div>
<?php elseif (!in_array($ev['status'], EVAL_RESULT_VISIBLE, true)): ?>
    <div class="alert alert-info">Khiếu nại chỉ khả dụng sau khi GVCN đã duyệt điểm của bạn.</div>
<?php endif; ?>
