<?php
include 'API/init.php';

try {
    // Check total records
    $sql = "SELECT COUNT(*) as total FROM fan_club_gift_imei_table";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    echo "Total records: " . $row['total'] . "\n";

    // Check distinct models
    $sql2 = "SELECT DISTINCT model FROM fan_club_gift_imei_table LIMIT 10";
    $result2 = $conn->query($sql2);
    if ($result2->num_rows > 0) {
        echo "Sample models found:\n";
        while ($row2 = $result2->fetch_assoc()) {
            echo $row2['model'] . "\n";
        }
    } else {
        echo "No models found in database\n";
    }

    // Check models starting with X, V, Y
    $sql3 = "SELECT model, COUNT(*) as count FROM fan_club_gift_imei_table WHERE model LIKE 'X%' OR model LIKE 'V%' OR model LIKE 'Y%' GROUP BY model";
    $result3 = $conn->query($sql3);
    if ($result3->num_rows > 0) {
        echo "Models starting with X, V, Y:\n";
        while ($row3 = $result3->fetch_assoc()) {
            echo $row3['model'] . ": " . $row3['count'] . "\n";
        }
    } else {
        echo "No models starting with X, V, or Y found\n";
    }

    $conn->close();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
