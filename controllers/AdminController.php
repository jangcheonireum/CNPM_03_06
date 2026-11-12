<?php
// Khu vực quản trị viên.
class AdminController extends Controller
{
    public function dashboard()
    {
        $this->requireRole([ROLE_ADMIN]);
        Period::lockExpired();
        $allPeriods = Period::listAll();
        $periods = array_slice($allPeriods, 0, 5);
        $startedPeriods = Period::started();
        foreach ($periods as $key => $period) {
            $periods[$key]['phase'] = Period::phase($period);
        }
        $latestPeriod = $startedPeriods[0] ?? null;

        $this->render('admin/dashboard', [
            'pageTitle'        => 'Khu vực quản trị',
            'userStats'        => User::countByRole(),
            'totalPeriods'     => count($allPeriods),
            'periods'          => $periods,
            'latestPeriod'     => $latestPeriod,
            'ratingStats'      => $latestPeriod ? Student::ratingStats($latestPeriod['id']) : [],
            'pendingComplaints' => Complaint::countPending(),
        ]);
    }

    public function accounts()
    {
        $this->requireRole([ROLE_ADMIN]);
        $role = $this->queryFilter('role', array_column(User::roles(), 'code'));
        $status = $this->queryFilter('status', ['active', 'locked', 'pending']);
        $search = mb_substr(trim((string) ($_GET['q'] ?? '')), 0, 100);
        $page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT);
        $result = User::paginate($role, $status, $search, $page ?: 1);
        $this->render('admin/accounts', [
            'pageTitle' => 'Quản lý tài khoản',
            'users' => $result['rows'],
            'pagination' => $result,
            'roles' => User::roles(),
            'filter' => ['role' => $role, 'status' => $status, 'search' => $search],
        ]);
    }

    public function createAccount()
    {
        $this->requireRole([ROLE_ADMIN]);
        $this->accountForm(null);
    }

    public function storeAccount()
    {
        $admin = $this->requireRole([ROLE_ADMIN]);
        $this->requirePost();
        [$data, $error] = $this->readAccount(null);
        if ($error) {
            $this->failAccount($error, 'admin/create-account');
        }

        try {
            Model::transaction(function () use ($data, $admin) {
                $userId = User::create($data, $admin['id']);
                $this->saveAssociations($userId, $data);
            });
        } catch (PDOException $e) {
            if (Model::errorCode($e) === 1062) {
                $this->failAccount('Tên đăng nhập, email hoặc mã sinh viên đã được sử dụng.', 'admin/create-account');
            }
            throw $e;
        }

        flash('success', 'Đã tạo tài khoản. Người dùng có thể đăng nhập bằng mật khẩu khởi tạo bạn đã đặt.');
        $this->redirect('admin/accounts');
    }

    public function editAccount(int $id)
    {
        $this->requireRole([ROLE_ADMIN]);
        $account = $this->findAccount($id);
        $this->accountForm($account);
    }

    public function updateAccount(int $id)
    {
        $this->requireRole([ROLE_ADMIN]);
        $this->requirePost();
        $account = $this->findAccount($id);
        [$data, $error] = $this->readAccount($account);
        if ($error) {
            $this->failAccount($error, 'admin/edit-account/' . $id);
        }

        try {
            Model::transaction(function () use ($id, $data) {
                User::updateManaged($id, $data);
                $this->saveAssociations($id, $data);
            });
        } catch (PDOException $e) {
            if (Model::errorCode($e) === 1062) {
                $this->failAccount('Email hoặc mã sinh viên đã được sử dụng.', 'admin/edit-account/' . $id);
            }
            throw $e;
        }

        flash('success', 'Đã cập nhật tài khoản.');
        $this->redirect('admin/accounts');
    }

    public function lockAccount(int $id)
    {
        $admin = $this->requireRole([ROLE_ADMIN]);
        $this->requirePost();
        $account = $this->findAccount($id);
        if ($id === (int) $admin['id']) {
            flash('danger', 'Bạn không thể tự khóa tài khoản đang đăng nhập.');
            $this->redirect('admin/accounts');
        }
        if ($account['role_code'] === ROLE_ADMIN && $account['status'] === 'active' && User::activeAdminCount() <= 1) {
            flash('danger', 'Không thể khóa quản trị viên hoạt động cuối cùng.');
            $this->redirect('admin/accounts');
        }
        User::lock($id);
        flash('success', 'Đã khóa tài khoản ' . $account['username'] . '.');
        $this->redirect('admin/accounts');
    }

    public function unlockAccount(int $id)
    {
        $this->requireRole([ROLE_ADMIN]);
        $this->requirePost();
        $account = $this->findAccount($id);
        User::unlock($id);
        flash('success', 'Đã mở khóa tài khoản ' . $account['username'] . '.');
        $this->redirect('admin/accounts');
    }

    public function resetPassword(int $id)
    {
        $this->requireRole([ROLE_ADMIN]);
        $this->requirePost();
        $account = $this->findAccount($id);
        $temporaryPassword = bin2hex(random_bytes(6));
        User::setTemporaryPassword($id, password_hash($temporaryPassword, PASSWORD_DEFAULT));
        flash('warning', 'Mật khẩu tạm thời của ' . $account['username'] . ': ' . $temporaryPassword . '. Người dùng sẽ phải đổi mật khẩu ở lần đăng nhập tiếp theo; hãy chuyển qua kênh riêng.');
        $this->redirect('admin/accounts');
    }

    public function complaints()
    {
        $this->requireRole([ROLE_ADMIN]);
        $status = $this->queryFilter('status', ['pending', 'resolved', 'rejected']);
        $this->render('admin/complaints', [
            'pageTitle' => 'Xử lý khiếu nại',
            'complaints' => Complaint::listAll($status !== '' ? $status : null),
            'filterStatus' => $status,
        ]);
    }

    public function handleComplaint(int $id)
    {
        $admin = $this->requireRole([ROLE_ADMIN]);
        $this->requirePost();
        $complaint = Complaint::find($id);
        if (!$complaint) {
            $this->abort(404, 'Không tìm thấy khiếu nại.');
        }
        if ($complaint['status'] !== 'pending') {
            flash('warning', 'Khiếu nại này đã được xử lý trước đó.');
            $this->redirect('admin/complaints');
        }
        $status = $this->post('status');
        $response = $this->post('response');
        if (!in_array($status, ['resolved', 'rejected'], true) || $response === '' || mb_strlen($response) > 2000) {
            flash('danger', 'Hãy chọn kết quả xử lý và nhập phản hồi từ 1 đến 2000 ký tự.');
            $this->redirect('admin/review-complaint/' . $id);
        }

        $period = Period::find($complaint['period_id']);
        $itemMap = $period ? tree_items(Criteria::tree($period['framework_id'])) : [];
        $rawScores = is_array($_POST['scores'] ?? null) ? $_POST['scores'] : [];
        $corrections = [];
        foreach ($rawScores as $itemId => $rawScore) {
            if (!ctype_digit((string) $itemId) || !is_string($rawScore)) {
                flash('danger', 'Dữ liệu điểm điều chỉnh không hợp lệ.');
                $this->redirect('admin/review-complaint/' . $id);
            }
            $rawScore = trim($rawScore);
            if ($rawScore === '') {
                continue;
            }
            $itemId = (int) $itemId;
            $outsideComplaintItem = $complaint['item_id'] && $itemId !== (int) $complaint['item_id'];
            if (!isset($itemMap[$itemId]) || $outsideComplaintItem) {
                flash('danger', 'Chỉ được điều chỉnh tiêu chí thuộc nội dung khiếu nại.');
                $this->redirect('admin/review-complaint/' . $id);
            }
            $score = to_float($rawScore);
            if ($score === null || $score < $itemMap[$itemId]['min_score'] || $score > $itemMap[$itemId]['max_score']) {
                flash('danger', 'Điểm điều chỉnh khoản ' . $itemMap[$itemId]['code'] . ' nằm ngoài giới hạn cho phép.');
                $this->redirect('admin/review-complaint/' . $id);
            }
            $corrections[$itemId] = round($score, 1);
        }
        if ($status === 'rejected' && $corrections) {
            flash('danger', 'Không thể cập nhật điểm khi từ chối khiếu nại.');
            $this->redirect('admin/review-complaint/' . $id);
        }
        if ($corrections && !in_array($complaint['evaluation_status'], EVAL_RESULT_VISIBLE, true)) {
            flash('danger', 'Chỉ có thể điều chỉnh điểm chính thức sau khi bài đã được GVCN duyệt.');
            $this->redirect('admin/review-complaint/' . $id);
        }

        try {
            Model::transaction(function () use ($complaint, $corrections, $itemMap, $response, $status, $admin, $id) {
                if (!Complaint::lockPending($id)) {
                    throw new DomainException('Khiếu nại vừa được xử lý ở một phiên khác.');
                }
                if ($corrections) {
                    $lockedEvaluation = Review::lockOfficialEvaluation($complaint['evaluation_id']);
                    if (!$lockedEvaluation || !in_array($lockedEvaluation['status'], EVAL_RESULT_VISIBLE, true)) {
                        throw new DomainException('Bài đánh giá không còn ở trạng thái có thể phúc khảo điểm.');
                    }
                    $current = Assessment::scores($complaint['evaluation_id']);
                    $rows = [];
                    foreach ($itemMap as $itemId => $item) {
                        $currentScore = $current[$itemId]['final_score'] ?? $current[$itemId]['advisor_score'] ?? null;
                        if ($currentScore === null) {
                            throw new DomainException('Bài đã duyệt nhưng thiếu điểm chính thức ở khoản ' . $item['code'] . '.');
                        }
                        $rows[$itemId] = ['score' => $corrections[$itemId] ?? (float) $currentScore];
                    }
                    Review::updateOfficialScores($complaint['evaluation_id'], $rows, $response, $admin['id']);
                }
                if (!Complaint::handle($id, $status, $response, $admin['id'])) {
                    throw new DomainException('Khiếu nại vừa được xử lý ở một phiên khác.');
                }
            });
        } catch (DomainException $e) {
            flash('warning', $e->getMessage());
            $this->redirect('admin/review-complaint/' . $id);
        }

        flash('success', $corrections
            ? 'Đã phản hồi khiếu nại, cập nhật điểm chính thức và ghi lịch sử phúc khảo.'
            : 'Đã cập nhật kết quả xử lý khiếu nại.');
        $this->redirect('admin/complaints');
    }

    public function reviewComplaint(int $id)
    {
        $this->requireRole([ROLE_ADMIN]);
        $complaint = Complaint::find($id);
        if (!$complaint) {
            $this->abort(404, 'Không tìm thấy khiếu nại.');
        }
        $evaluation = Assessment::find($complaint['evaluation_id']);
        $period = Period::find($complaint['period_id']);
        $student = Student::find($complaint['student_id']);
        $tree = Criteria::tree($period['framework_id']);
        $this->render('admin/complaint-review', [
            'pageTitle' => 'Đối chiếu khiếu nại',
            'complaint' => $complaint,
            'evaluation' => $evaluation,
            'period' => $period,
            'student' => $student,
            'tree' => $tree,
            'scores' => Assessment::scores($evaluation['id']),
            'evidences' => Assessment::evidencesByItem($evaluation['id']),
            'history' => Approval::history($evaluation['id']),
        ]);
    }

    public function statistics()
    {
        $this->requireRole([ROLE_ADMIN]);
        $periods = Period::listAll();
        $periodId = filter_var($_GET['period_id'] ?? 0, FILTER_VALIDATE_INT);
        $selected = null;
        foreach ($periods as $period) {
            if ((int) $period['id'] === (int) $periodId) {
                $selected = $period;
                break;
            }
        }
        if (!$selected && $periods) {
            $selected = $periods[0];
        }
        $stats = $selected ? Student::ratingStats($selected['id']) : [];
        $this->render('admin/statistics', [
            'pageTitle' => 'Thống kê & báo cáo',
            'periods' => $periods,
            'selectedPeriod' => $selected,
            'stats' => $stats,
        ]);
    }

    public function exportStatistics()
    {
        $this->requireRole([ROLE_ADMIN]);
        $periodId = filter_var($_GET['period_id'] ?? 0, FILTER_VALIDATE_INT);
        $period = $periodId ? Period::find($periodId) : null;
        if (!$period) {
            $this->abort(404, 'Không tìm thấy đợt đánh giá để xuất báo cáo.');
        }
        $rows = Student::ratingStats($period['id']);
        $filename = 'bao-cao-ren-luyen-dot-' . (int) $period['id'] . '.csv';
        session_write_close();
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: private, no-store');
        $output = fopen('php://output', 'w');
        if ($output === false) {
            throw new RuntimeException('Không thể tạo luồng xuất báo cáo.');
        }
        fwrite($output, "\xEF\xBB\xBF");
        fputcsv($output, ['Đợt đánh giá', $this->csvCell($period['name'])]);
        fputcsv($output, ['Lớp', 'Khoa', 'Khóa', 'Tổng sinh viên', 'Đã có bài', 'Đã duyệt', 'Xuất sắc', 'Tốt', 'Khá', 'Trung bình', 'Yếu', 'Kém', 'Điểm trung bình đã duyệt']);
        foreach ($rows as $row) {
            fputcsv($output, array_map([$this, 'csvCell'], [
                $row['class_code'], $row['faculty_name'], $row['cohort'], $row['student_count'],
                $row['total'], $row['finalized'], $row['excellent'], $row['good'], $row['above_avg'],
                $row['avg'], $row['weak'], $row['poor'],
                $row['avg_score'] !== null ? fmt_score($row['avg_score']) : '—',
            ]));
        }
        fclose($output);
        exit;
    }

    private function accountForm($account)
    {
        $old = $_SESSION['old_account'] ?? [];
        unset($_SESSION['old_account']);
        $profile = $account ? Student::findByUserId($account['id']) : null;
        $hasEvaluations = $profile ? Student::hasEvaluations($profile['id']) : false;
        $advisorClasses = $account && $account['role_code'] === ROLE_ADVISOR
            ? Classroom::forAdvisor($account['id'])
            : [];
        $this->render('admin/account-form', [
            'pageTitle' => $account ? 'Sửa tài khoản' : 'Tạo tài khoản',
            'account' => $account,
            'profile' => $profile,
            'hasEvaluations' => $hasEvaluations,
            'roles' => User::roles(),
            'classes' => Classroom::listForAdmin(),
            'advisorClasses' => $advisorClasses,
            'old' => $old,
        ]);
    }

    private function readAccount($existing)
    {
        $fullName = $this->post('full_name');
        $email = $this->post('email');
        $phone = $this->post('phone');
        if ($fullName === '' || mb_strlen($fullName) > 100) {
            return [null, 'Họ và tên không được để trống và tối đa 100 ký tự.'];
        }
        $invalidEmail = false;
        if ($email !== '') {
            $invalidEmail = mb_strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL);
        }
        if ($invalidEmail) {
            return [null, 'Địa chỉ email không hợp lệ hoặc vượt quá 150 ký tự.'];
        }
        $invalidPhone = mb_strlen($phone) > 20;
        if ($phone !== '' && !preg_match('/^[0-9+(). -]+$/', $phone)) {
            $invalidPhone = true;
        }
        if ($invalidPhone) {
            return [null, 'Số điện thoại không hợp lệ.'];
        }

        $roleCode = $existing ? $existing['role_code'] : $this->post('role_code');
        $role = null;
        foreach (User::roles() as $candidate) {
            if ($candidate['code'] === $roleCode) {
                $role = $candidate;
                break;
            }
        }
        if (!$role) {
            return [null, 'Vai trò tài khoản không hợp lệ.'];
        }

        $data = ['full_name' => $fullName, 'email' => $email, 'phone' => $phone, 'role_id' => $role['id'], 'role_code' => $roleCode];
        if (!$existing) {
            $username = $this->post('username');
            $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
            $confirmation = is_string($_POST['password_confirmation'] ?? null) ? $_POST['password_confirmation'] : '';
            if (!preg_match('/^[A-Za-z0-9._-]{3,50}$/', $username)) {
                return [null, 'Tên đăng nhập phải dài 3–50 ký tự, chỉ gồm chữ, số, dấu chấm, gạch dưới hoặc gạch ngang.'];
            }
            if (strlen($password) < 8 || strlen($password) > 72 || $password !== $confirmation) {
                return [null, 'Mật khẩu phải dài 8–72 ký tự và hai ô mật khẩu phải khớp nhau.'];
            }
            $data['username'] = $username;
            $data['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
            $data['status'] = 'active';
            $data['must_change_password'] = 1;
        }

        $studentCode = $this->post('student_code');
        $classIdRaw = $this->post('class_id');
        $classId = $classIdRaw !== '' && ctype_digit($classIdRaw) ? (int) $classIdRaw : 0;
        $isStudent = in_array($roleCode, [ROLE_STUDENT, ROLE_MONITOR], true);
        if ($isStudent) {
            if ($studentCode === '' || mb_strlen($studentCode) > 20 || !$classId || !Classroom::find($classId)) {
                return [null, 'Sinh viên cần có mã sinh viên tối đa 20 ký tự và một lớp hợp lệ.'];
            }
            $profile = $existing ? Student::findByUserId($existing['id']) : null;
            if ($profile && (int) $profile['class_id'] !== $classId && Student::hasEvaluations($profile['id'])) {
                return [null, 'Không thể chuyển lớp cho sinh viên đã có lịch sử đánh giá.'];
            }
            if ($roleCode === ROLE_MONITOR && Classroom::hasMonitorConflict($classId, $profile['id'] ?? null)) {
                return [null, 'Lớp đã có cán bộ lớp. Hãy chọn lớp chưa được phân công.'];
            }
            $data['student_code'] = $studentCode;
            $data['class_id'] = $classId;
        } elseif ($roleCode === ROLE_ADVISOR) {
            $advisorClass = $classIdRaw === '' ? 0 : $classId;
            if ($classIdRaw !== '' && (!$advisorClass || !Classroom::find($advisorClass))) {
                return [null, 'Lớp phân công GVCN không hợp lệ.'];
            }
            if ($advisorClass && Classroom::hasAdvisorConflict($advisorClass, $existing['id'] ?? null)) {
                return [null, 'Lớp đã có giáo viên chủ nhiệm được phân công.'];
            }
            $data['class_id'] = $advisorClass;
        }
        return [$data, null];
    }

    private function saveAssociations($userId, $data)
    {
        if (in_array($data['role_code'], [ROLE_STUDENT, ROLE_MONITOR], true)) {
            $profile = Student::findByUserId($userId);
            if ($profile) {
                if ($data['role_code'] === ROLE_MONITOR && (int) $profile['class_id'] !== (int) $data['class_id']) {
                    Classroom::clearMonitor($profile['id']);
                }
                Student::updateProfile($profile['id'], $data['student_code'], $data['class_id']);
            } else {
                $studentId = Student::createProfile($userId, $data['student_code'], $data['class_id']);
                $profile = ['id' => $studentId];
            }
            if ($data['role_code'] === ROLE_MONITOR) {
                Classroom::assignMonitor($data['class_id'], $profile['id']);
            }
        } elseif ($data['role_code'] === ROLE_ADVISOR && !empty($data['class_id'])) {
            Classroom::assignAdvisor($data['class_id'], $userId);
        }
    }

    private function findAccount($id)
    {
        $account = User::find($id);
        if (!$account) {
            $this->abort(404, 'Không tìm thấy tài khoản.');
        }
        return $account;
    }

    private function failAccount($message, $path)
    {
        $_SESSION['old_account'] = $_POST;
        unset($_SESSION['old_account']['password'], $_SESSION['old_account']['password_confirmation']);
        flash('danger', $message);
        $this->redirect($path);
    }

    private function queryFilter($key, $allowed)
    {
        $value = is_string($_GET[$key] ?? null) ? trim($_GET[$key]) : '';
        return in_array($value, $allowed, true) ? $value : '';
    }

    private function csvCell($value)
    {
        $value = (string) ($value ?? '');
        return preg_match('/^[\t\r ]*[=+\-@]/', $value) ? "'" . $value : $value;
    }
}
