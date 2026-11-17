<?php
// Trang "Kết quả của tôi" - danh sách đợt và điểm chi tiết từng đợt
?>
<section class="welcome-card">
    <h1 class="h3 mb-1">Kết quả rèn luyện</h1>
    <p class="mb-0 text-muted">
        Mã sinh viên <strong><?= e($student['student_code']) ?></strong>
        · Lớp <strong><?= e($student['class_code']) ?></strong>
        · <?= e($student['faculty_name']) ?> · Khóa <?= e($student['cohort']) ?>
    </p>
</section>

<?php if (!$periods): ?>
    <div class="alert alert-info mt-4">Chưa có đợt đánh giá nào.</div>
<?php else: ?>
    <?php foreach ($periods as $p): ?>
        <div class="mt-4">
            <!-- Header của đợt -->
            <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                <div>
                    <h2 class="h5 mb-0"><?= e($p['name']) ?> <span class="fw-normal text-muted fs-6">· <?= e($p['semester_name']) ?></span></h2>
                    <div class="small mt-1"><?= phase_badge($p['phase']) ?> <?= $p['evaluation_id'] ? eval_badge($p['evaluation_status']) : '<span class="text-muted">Chưa bắt đầu</span>' ?></div>
                </div>
                <?php if ($p['evaluation_id']): ?>
                    <a href="<?= e(url('student/result/' . $p['evaluation_id'])) ?>" class="btn btn-outline-secondary btn-sm">
                        Xem chi tiết &amp; khiếu nại →
                    </a>
                <?php endif; ?>
            </div>

            <?php if (!$p['evaluation_id']): ?>
                <div class="alert alert-light">Bạn chưa có bài đánh giá trong đợt này.</div>
            <?php else: ?>
                <!-- Bảng tóm tắt điểm -->
                <div class="table-card mb-3">
                    <table class="table align-middle mb-0">
                        <thead>
                        <tr>
                            <th>Cấp</th>
                            <th class="text-center">Tổng điểm</th>
                            <th>Xếp loại</th>
                            <th>Ghi chú</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td>Tự chấm</td>
                            <td class="text-center"><?= e(fmt_score($p['self_total'])) ?></td>
                            <td>—</td>
                            <td class="small text-muted"><?= e($p['self_note'] ?? '') ?></td>
                        </tr>
                        <tr>
                            <td>Lớp chấm</td>
                            <td class="text-center"><?= e(fmt_score($p['class_total'] ?? null)) ?></td>
                            <td>—</td>
                            <td class="small text-muted"><?= e($p['class_note'] ?? '') ?></td>
                        </tr>
                        <?php if ($p['show_result']): ?>
                        <tr class="table-success">
                            <td class="fw-semibold">Chính thức (GVCN)</td>
                            <td class="text-center fw-bold"><?= e(fmt_score($p['final_total'] ?? $p['advisor_total'])) ?></td>
                            <td><span class="badge text-bg-success"><?= e($p['rating'] ?? '') ?></span></td>
                            <td class="small text-muted"><?= e($p['advisor_note'] ?? '') ?></td>
                        </tr>
                        <?php else: ?>
                        <tr>
                            <td class="text-muted">Chính thức</td>
                            <td class="text-center text-muted">—</td>
                            <td class="text-muted">Chưa duyệt</td>
                            <td></td>
                        </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Điểm chi tiết từng điều -->
                <?php if ($p['tree'] ?? false): ?>
                    <?php
                    $scores = $p['scores'] ?? [];
                    foreach ($p['tree'] as $cat):
                    ?>
                    <div class="card-block mb-2">
                        <div class="card-block-head">
                            <div><strong>Điều <?= e($cat['code']) ?>.</strong> <?= e($cat['title']) ?></div>
                            <?php
                            $catSum = 0;
                            foreach ($cat['items'] as $it) {
                                $row = $scores[$it['id']] ?? [];
                                $val = $p['show_result']
                                    ? ($row['final_score'] ?? $row['advisor_score'] ?? null)
                                    : ($row['self_score'] ?? null);
                                if ($val !== null) $catSum += (float)$val;
                            }
                            ?>
                            <div class="text-nowrap text-muted small">
                                <?= e(fmt_score($catSum)) ?> / <?= e(fmt_score($cat['max_score'])) ?>
                            </div>
                        </div>
                        <table class="table align-middle mb-0 score-table" style="font-size:.87rem;">
                            <thead>
                            <tr>
                                <th style="width:4.5rem">Khoản</th><th>Nội dung</th>
                                <th class="text-center" style="width:5.5rem">Tự chấm</th>
                                <th class="text-center" style="width:5.5rem">Lớp chấm</th>
                                <?php if ($p['show_result']): ?><th class="text-center" style="width:5.5rem">Chính thức</th><?php endif; ?>
                                <th style="width:14rem">Minh chứng</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            $evList = $p['evidences'] ?? [];
                            foreach ($cat['items'] as $it):
                                $row = $scores[$it['id']] ?? [];
                                $files = $evList[$it['id']] ?? [];
                            ?>
                                <tr>
                                    <td class="fw-semibold"><?= e($it['code']) ?></td>
                                    <td>
                                        <?= e($it['content']) ?>
                                        <?php if ($it['require_evidence']): ?><span class="soon-badge">Cần minh chứng</span><?php endif; ?>
                                    </td>
                                    <td class="text-center"><?= e(fmt_score($row['self_score'] ?? null)) ?></td>
                                    <td class="text-center"><?= e(fmt_score($row['class_score'] ?? null)) ?></td>
                                    <?php if ($p['show_result']): ?>
                                        <td class="text-center fw-semibold text-success"><?= e(fmt_score($row['final_score'] ?? $row['advisor_score'] ?? null)) ?></td>
                                    <?php endif; ?>
                                    <td>
                                        <?php foreach ($files as $f): ?>
                                            <div class="file-line">
                                                <a href="<?= e(url('evidence/view/' . $f['id'])) ?>" target="_blank" rel="noopener" title="<?= e($f['original_name']) ?>">📎 <?= e($f['original_name']) ?></a>
                                                <span class="text-muted">(<?= e(round($f['file_size'] / 1024)) ?> KB)</span>
                                            </div>
                                        <?php endforeach; ?>
                                        <?php if (!$files): ?><span class="small text-muted">—</span><?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <!-- Lịch sử duyệt -->
                <?php if (!empty($p['history'])): ?>
                    <details class="mb-3">
                        <summary class="small fw-semibold text-muted" style="cursor:pointer;user-select:none;">
                            Lịch sử chuyển bài (<?= count($p['history']) ?> lần)
                        </summary>
                        <div class="table-card mt-2">
                            <table class="table table-sm mb-0" style="font-size:.83rem;">
                                <thead><tr><th>Thời gian</th><th>Cấp</th><th>Hành động</th><th>Lý do / ghi chú</th><th>Người thực hiện</th></tr></thead>
                                <tbody>
                                <?php foreach ($p['history'] as $h): ?>
                                    <tr>
                                        <td class="text-nowrap"><?= e(fmt_datetime($h['created_at'])) ?></td>
                                        <td><?= e(['class'=>'Lớp','advisor'=>'GVCN','school'=>'Trường'][$h['level']] ?? $h['level']) ?></td>
                                        <td><?= e(['submit'=>'Gửi lên','approve'=>'Duyệt','request_edit'=>'Yêu cầu sửa'][$h['action']] ?? $h['action']) ?></td>
                                        <td class="text-muted"><?= e($h['reason'] ?? '') ?></td>
                                        <td><?= e($h['actor_name'] ?? '—') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </details>
                <?php endif; ?>

                <!-- Khiếu nại -->
                <?php if (!empty($p['complaints'])): ?>
                    <div class="mb-3 p-3" style="background:#fffbeb;border:1px solid #fcd34d;border-radius:10px;">
                        <div class="fw-semibold small mb-2">Khiếu nại đã gửi</div>
                        <?php foreach ($p['complaints'] as $c): ?>
                            <div class="mb-2 p-2" style="background:#fff;border-radius:8px;border:1px solid #e5e7eb;">
                                <div class="small">
                                    <strong><?= $c['item_code'] ? 'Khoản ' . e($c['item_code']) : 'Toàn bài' ?></strong>
                                    · <span class="badge text-bg-<?= $c['status'] === 'pending' ? 'warning' : ($c['status'] === 'resolved' ? 'success' : 'secondary') ?>">
                                        <?= e(['pending'=>'Đang chờ','resolved'=>'Đã chấp nhận','rejected'=>'Từ chối'][$c['status']]) ?>
                                    </span>
                                    · <?= e(fmt_datetime($c['created_at'])) ?>
                                </div>
                                <div class="small mt-1"><?= nl2br(e($c['content'])) ?></div>
                                <?php if ($c['response']): ?>
                                    <div class="small mt-1 text-success"><em>Phản hồi: <?= nl2br(e($c['response'])) ?></em></div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
