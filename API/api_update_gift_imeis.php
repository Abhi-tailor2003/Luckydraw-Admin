<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Database connection
include 'init.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }

    $input = json_decode(file_get_contents('php://input'), true);
    $current_gift = $input['current_gift'] ?? '';
    $new_gift = $input['new_gift'] ?? '';
    $verify_status = $input['verify_status'] ?? 'NO';
    $series_counts = $input['series_counts'] ?? [];

    if (empty($current_gift) || empty($new_gift) || empty($series_counts)) {
        throw new Exception('Missing required parameters');
    }

    $updated_count = 0;

    foreach ($series_counts as $series => $count) {
        if ($count > 0) {
            $like_pattern = '';
            switch (strtoupper($series)) {
                case 'X':
                    $like_pattern = 'X%';
                    break;
                case 'V':
                    $like_pattern = 'V%';
                    break;
                case 'Y':
                    $like_pattern = 'Y%';
                    break;
                default:
                    continue 2;
            }

            // Select random IMEIs
            $select_sql = "
                SELECT id FROM fan_club_gift_imei_table
                WHERE gift_name = ? AND model LIKE ?
                ORDER BY RAND()
                LIMIT ?
            ";
            $stmt = $conn->prepare($select_sql);
            $stmt->bind_param("ssi", $current_gift, $like_pattern, $count);
            $stmt->execute();
            $result = $stmt->get_result();

            $ids = [];
            while ($row = $result->fetch_assoc()) {
                $ids[] = $row['id'];
            }

            if (!empty($ids)) {
                // Update gift_name and verify_status
                $placeholders = implode(',', array_fill(0, count($ids), '?'));
                $update_sql = "
                    UPDATE fan_club_gift_imei_table
                    SET gift_name = ?, verify_status = ?
                    WHERE id IN ($placeholders)
                ";
                $types = 'ss' . str_repeat('i', count($ids));
                $params = array_merge([$new_gift, $verify_status], $ids);
                $update_stmt = $conn->prepare($update_sql);
                $update_stmt->bind_param($types, ...$params);
                $update_stmt->execute();
                $updated_count += $update_stmt->affected_rows;
            }
        }
    }

    echo json_encode([
        'status' => 'success',
        'message' => "Updated $updated_count IMEIs successfully"
    ]);

} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
} finally {
    if (isset($conn) && $conn) {
        $conn->close();
    }
}
