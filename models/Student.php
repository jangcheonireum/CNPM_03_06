<?php
// Bảng students (kèm lớp, khoa).
class Student extends Model
{
    public static function findByUserId($userId)
    {
        return self::one(
            'SELECT s.*, c.code AS class_code, c.cohort, f.name AS faculty_name
               FROM students s
               JOIN classes c   ON c.id = s.class_id
               JOIN faculties f ON f.id = c.faculty_id
              WHERE s.user_id = ?',
            [$userId]
        );
    }

    public static function find($id)
    {
        return self::one(
            'SELECT s.*, u.full_name, u.username, c.code AS class_code, c.cohort, f.name AS faculty_name
               FROM students s
               JOIN users u ON u.id = s.user_id
               JOIN classes c ON c.id = s.class_id
               JOIN faculties f ON f.id = c.faculty_id
              WHERE s.id = ?',
            [$id]
        );
    }

    public static function createProfile($userId, $studentCode, $classId)
    {
        return self::insert(
            'INSERT INTO students (user_id, student_code, class_id) VALUES (?, ?, ?)',
            [$userId, $studentCode, $classId]
        );
    }

    public static function updateProfile($studentId, $studentCode, $classId)
    {
        self::run(
            'UPDATE students SET student_code = ?, class_id = ? WHERE id = ?',
            [$studentCode, $classId, $studentId]
        );
    }

    public static function hasEvaluations($studentId)
    {
        return self::one('SELECT 1 AS found FROM evaluations WHERE student_id = ? LIMIT 1', [$studentId]) !== null;
    }

    // Tìm kiếm sinh viên (cho admin)
    public static function search($keyword = '', $classId = null, $facultyId = null)
    {
        $where = ['1=1'];
        $params = [];
        if ($keyword) {
            $where[] = '(s.student_code LIKE ? OR u.full_name LIKE ?)';
            $like = '%' . $keyword . '%';
            $params[] = $like; $params[] = $like;
        }
        if ($classId) {
            $where[] = 's.class_id = ?'; $params[] = $classId;
        }
        if ($facultyId) {
            $where[] = 'c.faculty_id = ?'; $params[] = $facultyId;
        }
        return self::all(
            'SELECT s.*, u.full_name, u.username, u.status AS user_status, c.code AS class_code, f.name AS faculty_name
               FROM students s
               JOIN users u ON u.id = s.user_id
               JOIN classes c ON c.id = s.class_id
               JOIN faculties f ON f.id = c.faculty_id
              WHERE ' . implode(' AND ', $where) . ' ORDER BY s.student_code',
            $params
        );
    }

    // Thống kê xếp loại theo lớp trong một đợt
    public static function ratingStats($periodId)
    {
        return self::all(
            'SELECT cl.code AS class_code, f.name AS faculty_name, cl.cohort,
                    COUNT(DISTINCT s.id) AS student_count,
                    COUNT(e.id) AS total,
                    COALESCE(SUM(CASE WHEN e.status IN (\'advisor_approved\',\'final\') AND e.rating = \'Xuất sắc\' THEN 1 ELSE 0 END), 0) AS excellent,
                    COALESCE(SUM(CASE WHEN e.status IN (\'advisor_approved\',\'final\') AND e.rating = \'Tốt\' THEN 1 ELSE 0 END), 0) AS good,
                    COALESCE(SUM(CASE WHEN e.status IN (\'advisor_approved\',\'final\') AND e.rating = \'Khá\' THEN 1 ELSE 0 END), 0) AS above_avg,
                    COALESCE(SUM(CASE WHEN e.status IN (\'advisor_approved\',\'final\') AND e.rating = \'Trung bình\' THEN 1 ELSE 0 END), 0) AS avg,
                    COALESCE(SUM(CASE WHEN e.status IN (\'advisor_approved\',\'final\') AND e.rating = \'Yếu\' THEN 1 ELSE 0 END), 0) AS weak,
                    COALESCE(SUM(CASE WHEN e.status IN (\'advisor_approved\',\'final\') AND e.rating = \'Kém\' THEN 1 ELSE 0 END), 0) AS poor,
                    COALESCE(SUM(CASE WHEN e.status IN (\'advisor_approved\',\'final\') THEN 1 ELSE 0 END), 0) AS finalized,
                    AVG(CASE WHEN e.status IN (\'advisor_approved\',\'final\') THEN e.final_total END) AS avg_score
               FROM classes cl
               JOIN faculties f ON f.id = cl.faculty_id
               LEFT JOIN students s ON s.class_id = cl.id AND s.status = \'studying\'
               LEFT JOIN evaluations e ON e.student_id = s.id AND e.period_id = ?
              GROUP BY cl.id, cl.code, f.name, cl.cohort
              ORDER BY f.name, cl.code',
            [$periodId]
        );
    }
}
