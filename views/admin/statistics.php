<?php
$ratingColumns = [
    ['excellent', 'Xuất sắc'], ['good', 'Tốt'], ['above_avg', 'Khá'],
    ['avg', 'Trung bình'], ['weak', 'Yếu'], ['poor', 'Kém'],
];
$studentTotal = array_sum(array_map(static function ($row) { return (int) $row['student_count']; }, $stats));
$evaluationTotal = array_sum(array_map(static function ($row) { return (int) $row['total']; }, $stats));
$finalizedTotal = array_sum(array_map(static function ($row) { return (int) $row['finalized']; }, $stats));
$average = [];
foreach ($stats as $row) {
    if ($row['avg_score'] !== null) {
        $average[] = [(float) $row['avg_score'], (int) $row['finalized']];
    }
}
$weightedScore = 0;
$weightedCount = 0;
foreach ($average as [$score, $count]) {
    $weightedScore += $score * $count;
    $weightedCount += $count;
}
$overallAverage = $weightedCount ? $weightedScore / $weightedCount : null;
?>
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div>
        <h1 class="h4 mb-1">Thống kê & báo cáo</h1>
        <p class="text-muted mb-0">Tiến độ và kết quả chính thức theo lớp, chỉ tính bài đã được GVCN duyệt.</p>
    </div>
    <?php if ($selectedPeriod): ?>
        <a class="btn btn-brand" href="<?= e(url('admin/export-statistics')) ?>?period_id=<?= (int) $selectedPeriod['id'] ?>">Tải báo cáo CSV</a>
    <?php endif; ?>
</div>

<form method="get" action="<?= e(url('admin/statistics')) ?>" class="d-flex gap-2 mb-4 flex-wrap">
    <select name="period_id" class="form-select" style="max-width:420px;" aria-label="Chọn đợt đánh giá">
        <?php foreach ($periods as $period): ?>
            <option value="<?= (int) $period['id'] ?>" <?= $selectedPeriod && (int) $selectedPeriod['id'] === (int) $period['id'] ? 'selected' : '' ?>>
                <?= e($period['name'] . ' · ' . $period['semester_name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button class="btn btn-outline-secondary" type="submit">Xem báo cáo</button>
</form>

<?php if (!$selectedPeriod): ?>
    <div class="alert alert-info">Chưa có đợt đánh giá để thống kê.</div>
<?php else: ?>
    <section class="welcome-card mb-4">
        <div class="small text-uppercase fw-semibold opacity-75">Báo cáo đang xem</div>
        <h2 class="h5 mt-1 mb-1"><?= e($selectedPeriod['name']) ?></h2>
        <div class="small text-muted"><?= e($selectedPeriod['semester_name']) ?> · <?= phase_badge(Period::phase($selectedPeriod)) ?></div>
    </section>

    <div class="stat-grid mb-4">
        <div class="stat-card"><div class="stat-num"><?= e($studentTotal) ?></div><div class="stat-label">Sinh viên đang học</div></div>
        <div class="stat-card"><div class="stat-num"><?= e($evaluationTotal) ?></div><div class="stat-label">Đã có bài đánh giá</div></div>
        <div class="stat-card"><div class="stat-num"><?= e($finalizedTotal) ?></div><div class="stat-label">Đã được GVCN duyệt</div></div>
        <div class="stat-card"><div class="stat-num"><?= $overallAverage === null ? '—' : e(fmt_score($overallAverage)) ?></div><div class="stat-label">Điểm trung bình chính thức</div></div>
    </div>

    <?php if (!$stats): ?>
        <div class="alert alert-info">Chưa có dữ liệu lớp trong hệ thống.</div>
    <?php else: ?>
        <div class="table-card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                    <tr>
                        <th>Lớp / Khoa</th><th class="text-center">SV</th><th class="text-center">Có bài</th>
                        <th class="text-center">Đã duyệt</th>
                        <?php foreach ($ratingColumns as [, $label]): ?><th class="text-center"><?= e($label) ?></th><?php endforeach; ?>
                        <th class="text-center">ĐTB</th><th style="min-width:130px;">Tiến độ duyệt</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($stats as $row): ?>
                        <?php $progress = (int) $row['student_count'] ? (int) round(100 * (int) $row['finalized'] / (int) $row['student_count']) : 0; ?>
                        <tr>
                            <td><div class="fw-semibold"><?= e($row['class_code']) ?></div><div class="small text-muted"><?= e($row['faculty_name']) ?> · <?= e($row['cohort']) ?></div></td>
                            <td class="text-center"><?= e($row['student_count']) ?></td>
                            <td class="text-center"><?= e($row['total']) ?></td>
                            <td class="text-center"><?= e($row['finalized']) ?></td>
                            <?php foreach ($ratingColumns as [$key, $label]): ?><td class="text-center"><?= (int) $row[$key] ?: '—' ?></td><?php endforeach; ?>
                            <td class="text-center fw-semibold"><?= $row['avg_score'] === null ? '—' : e(fmt_score($row['avg_score'])) ?></td>
                            <td>
                                <div class="progress" role="progressbar" aria-label="Tiến độ duyệt <?= e($row['class_code']) ?>" aria-valuenow="<?= $progress ?>" aria-valuemin="0" aria-valuemax="100" style="height:8px;">
                                    <div class="progress-bar bg-success" style="width:<?= $progress ?>%"></div>
                                </div>
                                <div class="small text-muted mt-1"><?= $progress ?>%</div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <p class="small text-muted mt-3 mb-0">Báo cáo CSV dùng UTF-8 và có thể mở bằng Excel. Kết quả xếp loại không tính bài chưa được GVCN duyệt.</p>
    <?php endif; ?>
<?php endif; ?>
