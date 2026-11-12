<?php
// Bảng classes (kèm khoa).
class Classroom extends Model
{
    public static function find($id)
    {
        return self::one(
            'SELECT c.*, f.name AS faculty_name FROM classes c JOIN faculties f ON f.id = c.faculty_id WHERE c.id = ?',
            [$id]
        );
    }

    // Các lớp mà một giáo viên chủ nhiệm phụ trách
    public static function forAdvisor($userId)
    {
        return self::all(
            'SELECT c.*, f.name AS faculty_name FROM classes c JOIN faculties f ON f.id = c.faculty_id
              WHERE c.advisor_id = ? ORDER BY c.code',
            [$userId]
        );
    }

    public static function listForAdmin()
    {
        return self::all(
            'SELECT c.*, f.name AS faculty_name, a.full_name AS advisor_name, s.student_code AS monitor_code
               FROM classes c
               JOIN faculties f ON f.id = c.faculty_id
               LEFT JOIN users a ON a.id = c.advisor_id
               LEFT JOIN students s ON s.id = c.monitor_id
              ORDER BY f.name, c.code'
        );
    }

    public static function assignAdvisor($classId, $userId)
    {
        self::run('UPDATE classes SET advisor_id = ? WHERE id = ?', [$userId, $classId]);
    }

    public static function assignMonitor($classId, $studentId)
    {
        self::run('UPDATE classes SET monitor_id = ? WHERE id = ?', [$studentId, $classId]);
    }

    public static function clearMonitor($studentId)
    {
        self::run('UPDATE classes SET monitor_id = NULL WHERE monitor_id = ?', [$studentId]);
    }

    public static function hasAdvisorConflict($classId, $userId = null)
    {
        return self::one(
            'SELECT 1 AS found FROM classes WHERE id = ? AND advisor_id IS NOT NULL AND advisor_id <> ? LIMIT 1',
            [$classId, $userId ?: 0]
        ) !== null;
    }

    public static function hasMonitorConflict($classId, $studentId = null)
    {
        return self::one(
            'SELECT 1 AS found FROM classes WHERE id = ? AND monitor_id IS NOT NULL AND monitor_id <> ? LIMIT 1',
            [$classId, $studentId ?: 0]
        ) !== null;
    }
}
