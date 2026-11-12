<?php
// Bảng complaints: khiếu nại / phúc khảo điểm rèn luyện (US-04).
// item_id NULL = khiếu nại về cả bài; không NULL = khiếu nại tiêu chí cụ thể.
class Complaint extends Model
{
    // Gửi khiếu nại mới
    public static function create($evaluationId, $itemId, $content, $userId)
    {
        return self::insert(
            'INSERT INTO complaints (evaluation_id, item_id, content, status, created_at)
             VALUES (?, ?, ?, ?, ?)',
            [$evaluationId, $itemId ?: null, $content, 'pending', now_str()]
        );
    }

    // Các khiếu nại của một bài đánh giá, kèm tên item nếu có
    public static function byEvaluation($evaluationId)
    {
        return self::all(
            'SELECT c.*, i.code AS item_code, i.content AS item_content, u.full_name AS handled_name
               FROM complaints c
               LEFT JOIN criteria_items i ON i.id = c.item_id
               LEFT JOIN users u ON u.id = c.handled_by
              WHERE c.evaluation_id = ?
              ORDER BY c.created_at DESC',
            [$evaluationId]
        );
    }

    // Các khiếu nại của một sinh viên, kèm thông tin đợt và tiêu chí
    public static function byStudent($studentId)
    {
        return self::all(
            'SELECT c.*, e.period_id, p.name AS period_name, i.code AS item_code, i.content AS item_content,
                    u.full_name AS handled_name
               FROM complaints c
               JOIN evaluations e ON e.id = c.evaluation_id
               JOIN evaluation_periods p ON p.id = e.period_id
               LEFT JOIN criteria_items i ON i.id = c.item_id
               LEFT JOIN users u ON u.id = c.handled_by
              WHERE e.student_id = ?
              ORDER BY c.created_at DESC',
            [$studentId]
        );
    }

    // Tìm theo id
    public static function find($id)
    {
        return self::one(
            'SELECT c.*, e.student_id, e.period_id, e.status AS evaluation_status, s.class_id, cl.advisor_id,
                    i.code AS item_code, i.content AS item_content
               FROM complaints c
               JOIN evaluations e ON e.id = c.evaluation_id
               JOIN students s ON s.id = e.student_id
               JOIN classes cl ON cl.id = s.class_id
               LEFT JOIN criteria_items i ON i.id = c.item_id
              WHERE c.id = ?',
            [$id]
        );
    }

    // Kiểm tra sinh viên đã có khiếu nại đang chờ xử lý cho khoản này (hoặc toàn bài) chưa
    public static function hasPending($evaluationId, $itemId = null)
    {
        if ($itemId) {
            return self::one(
                'SELECT 1 AS found FROM complaints WHERE evaluation_id = ? AND item_id = ? AND status = ? LIMIT 1',
                [$evaluationId, $itemId, 'pending']
            ) !== null;
        }
        return self::one(
            'SELECT 1 AS found FROM complaints WHERE evaluation_id = ? AND item_id IS NULL AND status = ? LIMIT 1',
            [$evaluationId, 'pending']
        ) !== null;
    }

    // Tất cả khiếu nại đang chờ xử lý (cho admin)
    public static function pending()
    {
        return self::all(
            'SELECT c.*, u.full_name AS student_name, s.student_code, cl.code AS class_code,
                    p.name AS period_name, i.code AS item_code
               FROM complaints c
               JOIN evaluations e ON e.id = c.evaluation_id
               JOIN students s ON s.id = e.student_id
               JOIN users u ON u.id = s.user_id
               JOIN classes cl ON cl.id = s.class_id
               JOIN evaluation_periods p ON p.id = e.period_id
               LEFT JOIN criteria_items i ON i.id = c.item_id
              WHERE c.status = ?
              ORDER BY c.created_at DESC',
            ['pending']
        );
    }

    // Tất cả khiếu nại (cho admin) với bộ lọc
    public static function listAll($status = null)
    {
        $where = $status ? 'WHERE c.status = ?' : '';
        $params = $status ? [$status] : [];
        return self::all(
            "SELECT c.*, e.id AS evaluation_id, e.status AS evaluation_status,
                    e.self_total, e.class_total, e.advisor_total, e.final_total, e.rating,
                    u.full_name AS student_name, s.student_code, cl.code AS class_code,
                    p.name AS period_name, i.code AS item_code, h.full_name AS handled_name
               FROM complaints c
               JOIN evaluations e ON e.id = c.evaluation_id
               JOIN students s ON s.id = e.student_id
               JOIN users u ON u.id = s.user_id
               JOIN classes cl ON cl.id = s.class_id
               JOIN evaluation_periods p ON p.id = e.period_id
               LEFT JOIN criteria_items i ON i.id = c.item_id
               LEFT JOIN users h ON h.id = c.handled_by
              $where
              ORDER BY c.created_at DESC",
            $params
        );
    }

    // Xử lý khiếu nại (approve/reject)
    public static function handle($id, $status, $response, $userId)
    {
        return self::run(
            'UPDATE complaints SET status = ?, response = ?, handled_by = ?, handled_at = ? WHERE id = ? AND status = ?',
            [$status, $response, $userId, now_str(), $id, 'pending']
        );
    }

    public static function lockPending($id)
    {
        return self::one('SELECT id FROM complaints WHERE id = ? AND status = ? FOR UPDATE', [$id, 'pending']) !== null;
    }

    // Đếm khiếu nại đang chờ
    public static function countPending()
    {
        $row = self::one('SELECT COUNT(*) AS n FROM complaints WHERE status = ?', ['pending']);
        return $row ? (int)$row['n'] : 0;
    }
}
