<?php
// Admin dashboard - tổng quan hệ thống
$totalUsers = 0;
$roleMap    = [];
foreach ($userStats as $r) {
    $totalUsers += (int)$r['total'];
    $roleMap[$r['code']] = $r;
}
?>
<section class="welcome-card mb-4">
    <h1 class="h3 mb-1">Khu vực quản trị viên 🛡️</h1>
    <p class="mb-0 text-muted">Tổng quan hệ thống và các liên kết nhanh.</p>
</section>

<!-- Thẻ thống kê nhanh -->
<div class="stat-grid mb-4">
    <div class="stat-card">
        <div class="stat-num"><?= e($totalUsers) ?></div>
        <div class="stat-label">Tổng tài khoản</div>
    </div>
    <div class="stat-card">
        <div class="stat-num"><?= e(($roleMap[ROLE_STUDENT]['total'] ?? 0) + ($roleMap[ROLE_MONITOR]['total'] ?? 0)) ?></div>
        <div class="stat-label">Sinh viên</div>
    </div>
    <div class="stat-card">
        <div class="stat-num"><?= e($roleMap[ROLE_ADVISOR]['total'] ?? 0) ?></div>
        <div class="stat-label">Giáo viên CN</div>
    </div>
    <div class="stat-card">
        <div class="stat-num"><?= e($totalPeriods ?? count($periods)) ?></div>
        <div class="stat-label">Đợt đánh giá</div>
    </div>
    <div class="stat-card">
        <div class="stat-num <?= $pendingComplaints > 0 ? 'text-danger' : '' ?>"><?= e($pendingComplaints) ?></div>
        <div class="stat-label">Khiếu nại chờ xử lý</div>
    </div>
</div>

<!-- Liên kết nhanh -->
<div class="row g-3 mb-4">
    <div class="col-md-6 col-lg-3">
        <a href="<?= e(url('admin/accounts')) ?>" class="feature-card text-decoration-none" style="display:flex;">
            <div class="feature-icon">👥</div>
            <div>
                <div class="fw-semibold">Quản lý tài khoản</div>
                <div class="small text-muted mt-1">Tạo, khóa/mở, đặt lại mật khẩu</div>
            </div>
        </a>
    </div>
    <div class="col-md-6 col-lg-3">
        <a href="<?= e(url('admin/statistics')) ?>" class="feature-card text-decoration-none" style="display:flex;">
            <div class="feature-icon">📊</div>
            <div>
                <div class="fw-semibold">Thống kê & báo cáo</div>
                <div class="small text-muted mt-1">Xếp loại theo lớp, xuất dữ liệu</div>
            </div>
        </a>
    </div>
    <div class="col-md-6 col-lg-3">
        <a href="<?= e(url('admin/complaints')) ?>" class="feature-card text-decoration-none" style="display:flex;">
            <div class="feature-icon">📋</div>
            <div>
                <div class="fw-semibold">Khiếu nại</div>
                <div class="small text-muted mt-1">
                    <?= $pendingComplaints > 0 ? '<span class="text-danger fw-semibold">' . $pendingComplaints . ' đang chờ xử lý</span>' : 'Không có khiếu nại mới' ?>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-6 col-lg-3">
        <a href="<?= e(url('criteria')) ?>" class="feature-card text-decoration-none" style="display:flex;">
            <div class="feature-icon">📐</div>
            <div>
                <div class="fw-semibold">Khung điểm & tiêu chí</div>
                <div class="small text-muted mt-1">Quản lý cấu trúc điểm rèn luyện</div>
            </div>
        </a>
    </div>
</div>

<!-- Bảng tóm tắt xếp loại đợt mới nhất -->
<?php if ($latestPeriod && $ratingStats): ?>
    <h2 class="h5 mb-3">Xếp loại đợt <?= e($latestPeriod['name']) ?> theo lớp</h2>
    <div class="table-card">
        <table class="table align-middle mb-0">
            <thead>
            <tr>
                <th>Lớp</th><th>Khoa</th>
                <th class="text-center">SV đang học</th>
                <th class="text-center">Có bài</th>
                <th class="text-center">Đã duyệt</th>
                <th class="text-center" style="color:#059669">Xuất sắc</th>
                <th class="text-center" style="color:#2563eb">Tốt</th>
                <th class="text-center" style="color:#7c3aed">Khá</th>
                <th class="text-center" style="color:#d97706">TB</th>
                <th class="text-center" style="color:#dc2626">Yếu/Kém</th>
                <th class="text-center">ĐTB</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($ratingStats as $r): ?>
                <tr>
                    <td class="fw-semibold"><?= e($r['class_code']) ?></td>
                    <td class="small text-muted"><?= e($r['faculty_name']) ?></td>
                    <td class="text-center"><?= e($r['student_count']) ?></td>
                    <td class="text-center"><?= e($r['total']) ?></td>
                    <td class="text-center"><?= e($r['finalized']) ?></td>
                    <td class="text-center"><?= (int)$r['excellent'] ?: '—' ?></td>
                    <td class="text-center"><?= (int)$r['good'] ?: '—' ?></td>
                    <td class="text-center"><?= (int)$r['above_avg'] ?: '—' ?></td>
                    <td class="text-center"><?= (int)$r['avg'] ?: '—' ?></td>
                    <td class="text-center"><?= ((int)$r['weak'] + (int)$r['poor']) ?: '—' ?></td>
                    <td class="text-center"><?= $r['avg_score'] ? e(fmt_score($r['avg_score'])) : '—' ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<!-- Các đợt gần nhất -->
<?php if ($periods): ?>
    <h2 class="h5 mt-4 mb-3">Đợt đánh giá gần nhất</h2>
    <div class="table-card">
        <table class="table align-middle mb-0">
            <thead><tr><th>Đợt</th><th>Học kỳ</th><th>Giai đoạn</th><th>Hạn GVCN duyệt</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($periods as $p): ?>
                <tr>
                    <td class="fw-semibold"><?= e($p['name']) ?></td>
                    <td class="small text-muted"><?= e($p['semester_name']) ?></td>
                    <td><?= phase_badge($p['phase']) ?></td>
                    <td class="text-nowrap small"><?= e(fmt_datetime($p['advisor_end_at'])) ?></td>
                    <td class="text-end"><a class="btn btn-outline-secondary btn-sm" href="<?= e(url('period/edit/' . $p['id'])) ?>">Sửa</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
