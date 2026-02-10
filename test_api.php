<?php
include 'API/init.php';

try {
    // Test the API logic with sample data
    $current_gift = 'Vshield_30';
    $new_gift = 'Test_Gift';
    $series_counts = ['X' => 5, 'V' => 5, 'Y' => 5];

    echo "Testing API with:\n";
    echo "Current gift: $current_gift\n";
    echo "New gift: $new_gift\n";
    echo "Series counts: " . json_encode($series_counts) . "\n\n";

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

            echo "Processing series: $series with pattern: $like_pattern, count: $count\n";

            // Select random IMEIs
            $select_sql = "
                SELECT id, model, gift_name FROM fan_club_gift_imei_table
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
                echo "Found IMEI: " . $row['model'] . " (ID: " . $row['id'] . ")\n";
            }

            echo "Found " . count($ids) . " IMEIs for series $series\n";

            if (!empty($ids)) {
                // Update gift_name
                $placeholders = implode(',', array_fill(0, count($ids), '?'));
                $update_sql = "
                    UPDATE fan_club_gift_imei_table
                    SET gift_name = ?
                    WHERE id IN ($placeholders)
                ";
                $types = 's' . str_repeat('i', count($ids));
                $params = array_merge([$new_gift], $ids);
                $update_stmt = $conn->prepare($update_sql);
                $update_stmt->bind_param($types, ...$params);
                $update_stmt->execute();
                $updated_count += $update_stmt->affected_rows;
                echo "Updated $update_stmt->affected_rows records\n";
            }
            echo "\n";
        }
    }

    echo "Total updated: $updated_count\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
} finally {
    if (isset($conn) && $conn) {
        $conn->close();
    }
}
?>
