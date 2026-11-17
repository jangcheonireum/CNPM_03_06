<?php
// Khu vực sinh viên. Cán bộ lớp cũng là sinh viên nên được vào.
class StudentController extends Controller
{
    // Tổng quan: thông tin sinh viên và danh sách các đợt đánh giá
    public function dashboard()
    {
        $user = $this->requireRole([ROLE_STUDENT, ROLE_MONITOR]);
        Period::lockExpired();
        $student = Student::findByUserId($user['id']);

        $periods = [];
        if ($student) {
            foreach (Period::listForStudent($student['id']) as $p) {
                $p['phase'] = Period::phase($p);
                // Còn sửa/nộp được không? (chưa có bài: xem đợt còn trong hạn nộp không)
                $p['can_edit'] = $p['evaluation_id']
                    ? Assessment::canEdit(['status' => $p['evaluation_status']], $p)
                    : Period::studentWindowOpen($p);
                // Chỉ cho xem điểm chính thức khi GVCN đã duyệt
                $p['show_result'] = in_array($p['evaluation_status'], EVAL_RESULT_VISIBLE, true);
                $periods[] = $p;
            }
        }
        $this->render('student/dashboard', ['pageTitle' => 'Tổng quan sinh viên', 'student' => $student, 'periods' => $periods]);
    }

    // Trang "Kết quả của tôi" - xem chi tiết điểm các đợt
    public function results()
    {
        $user = $this->requireRole([ROLE_STUDENT, ROLE_MONITOR]);
        Period::lockExpired();
        $student = Student::findByUserId($user['id']);
        if (!$student) {
            $this->abort(403, 'Tài khoản của bạn chưa gắn với hồ sơ sinh viên.');
        }

        $periods = [];
        foreach (Period::listForStudent($student['id']) as $p) {
            $p['phase'] = Period::phase($p);
            $p['show_result'] = in_array($p['evaluation_status'], EVAL_RESULT_VISIBLE, true);
            if ($p['evaluation_id']) {
                $p['tree']       = Criteria::tree($p['framework_id']);
                $p['scores']     = Assessment::scores($p['evaluation_id']);
                $p['evidences']  = Assessment::evidencesByItem($p['evaluation_id']);
                $p['history']    = Approval::history($p['evaluation_id']);
                $p['complaints'] = Complaint::byEvaluation($p['evaluation_id']);
            }
            $periods[] = $p;
        }
        $this->render('student/results', [
            'pageTitle' => 'Kết quả của tôi',
            'student'   => $student,
            'periods'   => $periods,
        ]);
    }

    // Trang xem kết quả một đợt cụ thể (kèm để gửi khiếu nại)
    public function result(int $evaluationId)
    {
        $user = $this->requireRole([ROLE_STUDENT, ROLE_MONITOR]);
        Period::lockExpired();
        $student = Student::findByUserId($user['id']);
        if (!$student) {
            $this->abort(403, 'Tài khoản của bạn chưa gắn với hồ sơ sinh viên.');
        }
        $ev = Assessment::find($evaluationId);
        if (!$ev || (int)$ev['student_id'] !== (int)$student['id']) {
            $this->abort(403, 'Bài đánh giá này không thuộc về bạn.');
        }
        $period = Period::find($ev['period_id']);

        $this->render('student/result-detail', [
            'pageTitle'  => 'Kết quả đợt ' . $period['name'],
            'ev'         => $ev,
            'period'     => $period,
            'phase'      => Period::phase($period),
            'tree'       => Criteria::tree($period['framework_id']),
            'scores'     => Assessment::scores($ev['id']),
            'evidences'  => Assessment::evidencesByItem($ev['id']),
            'history'    => Approval::history($ev['id']),
            'complaints' => Complaint::byEvaluation($ev['id']),
            'student'    => $student,
        ]);
    }

    // Trang danh sách khiếu nại
    public function complaints()
    {
        $user = $this->requireRole([ROLE_STUDENT, ROLE_MONITOR]);
        $student = Student::findByUserId($user['id']);
        if (!$student) {
            $this->abort(403, 'Tài khoản của bạn chưa gắn với hồ sơ sinh viên.');
        }
        $complaints = Complaint::byStudent($student['id']);
        $periods = Period::listForStudent($student['id']);
        $this->render('student/complaints', [
            'pageTitle'  => 'Khiếu nại của tôi',
            'student'    => $student,
            'complaints' => $complaints,
            'periods'    => array_filter($periods, fn($p) => !empty($p['evaluation_id'])),
        ]);
    }

    // Gửi khiếu nại mới
    public function complain()
    {
        $user = $this->requireRole([ROLE_STUDENT, ROLE_MONITOR]);
        $this->requirePost();
        $student = Student::findByUserId($user['id']);
        if (!$student) {
            $this->abort(403, 'Tài khoản của bạn chưa gắn với hồ sơ sinh viên.');
        }

        $evaluationId = (int) $this->post('evaluation_id');
        $ev = Assessment::find($evaluationId);
        if (!$ev || (int)$ev['student_id'] !== (int)$student['id']) {
            $this->abort(403, 'Bài đánh giá không hợp lệ.');
        }
        // Chỉ gửi khiếu nại khi điểm đã được GVCN duyệt
        if (!in_array($ev['status'], EVAL_RESULT_VISIBLE, true)) {
            flash('warning', 'Chỉ có thể gửi khiếu nại khi bài đã được GVCN duyệt.');
            $this->redirect('student/complaints');
        }

        $itemValue = $this->post('item_id');
        $itemId = null;
        if ($itemValue !== '') {
            if (!ctype_digit($itemValue) || (int) $itemValue < 1) {
                flash('danger', 'Tiêu chí khiếu nại không hợp lệ.');
                $this->redirect('student/result/' . $evaluationId);
            }
            $itemId = (int) $itemValue;
        }
        $content = trim($this->post('content'));
        if ($content === '' || mb_strlen($content) > 2000) {
            flash('danger', 'Nội dung khiếu nại không được để trống và tối đa 2000 ký tự.');
            $this->redirect('student/result/' . $evaluationId);
        }

        // Kiểm tra itemId thuộc bài này
        if ($itemId) {
            $period = Period::find($ev['period_id']);
            $items = tree_items(Criteria::tree($period['framework_id']));
            if (!isset($items[$itemId])) {
                flash('danger', 'Tiêu chí khiếu nại không thuộc khung đánh giá của bài này.');
                $this->redirect('student/result/' . $evaluationId);
            }
        }

        // Không cho phép gửi trùng khiếu nại đang chờ xử lý
        if (Complaint::hasPending($evaluationId, $itemId)) {
            flash('warning', 'Bạn đã có khiếu nại đang chờ xử lý cho mục này. Vui lòng chờ quản trị viên phản hồi.');
            $this->redirect('student/result/' . $evaluationId);
        }

        Complaint::create($evaluationId, $itemId, $content, $user['id']);
        flash('success', 'Gửi khiếu nại thành công. Quản trị viên sẽ xem xét và phản hồi.');
        $this->redirect('student/result/' . $evaluationId);
    }
}
