<?php
// Menu bên trái theo vai trò. Mỗi mục: [nhãn, đường dẫn, tiền tố để tô sáng mục đang xem].
// Tiền tố có thể gồm nhiều giá trị ngăn bằng dấu | (mục sáng khi đang ở một trong các trang đó).
// Đường dẫn = null nghĩa là chức năng "sắp có" (hiện mờ, chưa bấm được).
// Khi làm xong một chức năng: thay null bằng đường dẫn thật.
$studentMenu = [
    ['Tổng quan',       'student/dashboard',  'student/dashboard'],
    ['Tự đánh giá',     'assessment/current', 'assessment'],
    ['Kết quả của tôi', 'student/results',   'student/results|student/result'],
    ['Khiếu nại',       'student/complaints','student/complaints'],
];

return [
    ROLE_STUDENT => $studentMenu,
    // Cán bộ lớp cũng là sinh viên nên có thêm các mục của sinh viên (đổi tên mục đầu để khỏi trùng "Tổng quan")
    ROLE_MONITOR => array_merge([
        ['Cán bộ lớp',       'class/dashboard', 'class/dashboard'],
        ['Chấm điểm lớp',    'class/current',   'class/students|class/grade'],
        ['Biên bản họp lớp', 'minute/current', 'minute'],
        ['Trang sinh viên',  'student/dashboard', 'student/dashboard'],
    ], array_slice($studentMenu, 1)),
    ROLE_ADVISOR => [
        ['Tổng quan',      'advisor/dashboard', 'advisor/dashboard'],
        ['Duyệt điểm lớp', 'advisor/current', 'advisor/review|advisor/student'],
    ],
    ROLE_ADMIN => [
        ['Tổng quan',             'admin/dashboard', 'admin/dashboard'],
        ['Khung điểm & tiêu chí', 'criteria',        'criteria'],
        ['Đợt đánh giá',          'period',          'period'],
        ['Tài khoản',             'admin/accounts', 'admin/accounts|admin/create-account|admin/edit-account'],
        ['Thống kê & báo cáo',    'admin/statistics', 'admin/statistics'],
        ['Khiếu nại',             'admin/complaints', 'admin/complaints'],
    ],
];
