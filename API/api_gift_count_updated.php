<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

// Database connection
include 'init.php';

$method = $_SERVER['REQUEST_METHOD'];

try {
    if ($method === 'GET') {
        // Check if gift_name is provided for series-wise IMEI count
        $gift_name = $_GET['gift_name'] ?? '';

        if (!empty($gift_name)) {
            // Fetch series-wise IMEI counts for the specific gift
            $sql = "SELECT model, COUNT(*) as imei_count FROM fan_club_gift_imei_table WHERE gift_name = ? GROUP BY model";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $gift_name);
            $stmt->execute();
            $result = $stmt->get_result();

            $series_data = [];
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $series_data[] = $row;
                }
            }

            // Subtract IMEIs from fan_club_data
            $subtract_sql = "SELECT model, COUNT(*) as subtract_count FROM fan_club_data WHERE gift_detail = ? GROUP BY model";
            $stmt2 = $conn->prepare($subtract_sql);
            $stmt2->bind_param("s", $gift_name);
            $stmt2->execute();
            $subtract_result = $stmt2->get_result();

            $subtract_data = [];
            if ($subtract_result->num_rows > 0) {
                while ($row = $subtract_result->fetch_assoc()) {
                    $subtract_data[$row['model']] = $row['subtract_count'];
                }
            }

            // Calculate net counts
            foreach ($series_data as &$series) {
                $model = $series['model'];
                $subtract = $subtract_data[$model] ?? 0;
                $series['net_count'] = $series['imei_count'] - $subtract;
            }

            echo json_encode(['status' => 'success', 'data' => $series_data]);
        } else {
            // Fetch gift count data
            $sql = "SELECT * FROM gift_count ORDER BY id DESC";
            $result = $conn->query($sql);

            if (!$result) {
                throw new Exception("Query failed: " . $conn->error);
            }

            $data = [];
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $data[] = $row;
                }
            }

            echo json_encode(['status' => 'success', 'data' => $data]);
        }

    } elseif ($method === 'POST') {
        // Add new gift count
        $gift_name = $_POST['gift_name'] ?? '';
        $gift_limit = $_POST['gift_limit'] ?? '';

        if (empty($gift_name) || $gift_limit === '') {
            throw new Exception('Gift name and gift limit are required');
        }

        // Check if gift_name already exists
        $check_sql = "SELECT id FROM gift_count WHERE gift_name = ?";
        $stmt = $conn->prepare($check_sql);
        $stmt->bind_param("s", $gift_name);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            throw new Exception('Gift name already exists');
        }

        // Insert new record
        $insert_sql = "INSERT INTO gift_count (gift_name, gift_limit) VALUES (?, ?)";
        $stmt = $conn->prepare($insert_sql);
        $stmt->bind_param("si", $gift_name, $gift_limit);

        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Gift count added successfully']);
        } else {
            throw new Exception('Failed to add gift count');
        }

    } elseif ($method === 'PUT') {
        // Update gift count record
        $input = json_decode(file_get_contents('php://input'), true);
        $id = $input['id'] ?? '';
        $gift_limit = $input['gift_limit'] ?? '';

        if (empty($id) || $gift_limit === '') {
            throw new Exception('ID and gift limit are required for update');
        }

        // Check if record exists
        $check_sql = "SELECT id FROM gift_count WHERE id = ?";
        $stmt = $conn->prepare($check_sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            throw new Exception('Gift count record not found');
        }

        // Update record
        $update_sql = "UPDATE gift_count SET gift_limit = ? WHERE id = ?";
        $stmt = $conn->prepare($update_sql);
        $stmt->bind_param("ii", $gift_limit, $id);

        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Gift count updated successfully']);
        } else {
            throw new Exception('Failed to update gift count');
        }

    } elseif ($method === 'DELETE') {
        // Delete gift count record
        $id = $_GET['id'] ?? $_POST['id'] ?? '';

        if (empty($id)) {
            throw new Exception('ID is required for deletion');
        }

        // Check if record exists
        $check_sql = "SELECT id FROM gift_count WHERE id = ?";
        $stmt = $conn->prepare($check_sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            throw new Exception('Gift count record not found');
        }

        // Delete record
        $delete_sql = "DELETE FROM gift_count WHERE id = ?";
        $stmt = $conn->prepare($delete_sql);
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Gift count deleted successfully']);
        } else {
            throw new Exception('Failed to delete gift count');
        }

    } else {
        throw new Exception('Invalid request method');
    }

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
} finally {
    if (isset($conn) && $conn) {
        $conn->close();
    }
}
?>
