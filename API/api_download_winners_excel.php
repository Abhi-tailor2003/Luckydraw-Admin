<?php
// Start output buffering at the very beginning
ob_start();

// Ensure no whitespace or other output before this point
require_once 'vendor/autoload.php';
require_once 'init.php';
require_once 'gift_name_mapping.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

try {
    // Create database connection
    if (!isset($conn) || $conn->connect_error) {
        throw new Exception("Database connection failed");
    }

    // Get date parameter, default to today
    $date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

    // Validate date format
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        throw new Exception("Invalid date format. Use YYYY-MM-DD.");
    }

    // Query to get winners for the selected date with gift details and prices, ordered by price high to low
    $sql = "
       SELECT
    fc.name AS person_name,
    fc.address AS person_address,
    fc.gift_detail AS gift_name,
    COALESCE(gp.price, 0) AS gift_price,
    gp.price AS gift_price_display,
    fc.time
FROM
    fan_club_data fc
LEFT JOIN
    fan_club_gift_price_details gp
    ON fc.gift_detail = gp.gift_name
WHERE
    fc.gift_detail IS NOT NULL
    AND fc.gift_detail != ''
    AND DATE(fc.time) = ?
ORDER BY
    COALESCE(gp.price, 0) DESC, fc.name ASC
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $date);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check for query execution errors
    if (!$result) {
        throw new Exception("Query failed: " . $conn->error);
    }

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Set headers
    $headers = [
        'Person Name', 'Person Address', 'Gift Name', 'Gift Price', 'Date/Time'
    ];

    foreach ($headers as $key => $header) {
        $sheet->setCellValue(chr(65 + $key) . '1', $header);
    }

    // Add data
    if ($result && $result->num_rows > 0) {
        $rowIndex = 2;
        while ($row = $result->fetch_assoc()) {
            $normalized_gift_name = GiftNameMapper::normalizeForLookup($row['gift_name']);
            $gift_price_display = '₹0.00';

            // Try to get price with normalized name
            if ($normalized_gift_name !== $row['gift_name']) {
                $price_query = "SELECT `price` FROM fan_club_gift_price_details WHERE `gift_name` = '" . $conn->real_escape_string($normalized_gift_name) . "'";
                $price_result = $conn->query($price_query);
                if ($price_result && $price_result->num_rows > 0) {
                    $price_row = $price_result->fetch_assoc();
                    $gift_price_display = '₹' . number_format($price_row['price'], 2);
                }
            } else {
                $gift_price_display = '₹' . number_format($row['gift_price_display'], 2);
            }

            $sheet->setCellValue('A' . $rowIndex, $row['person_name']);
            $sheet->setCellValue('B' . $rowIndex, $row['person_address']);
            $sheet->setCellValue('C' . $rowIndex, $row['gift_name']);
            $sheet->setCellValue('D' . $rowIndex, $gift_price_display);
            $sheet->setCellValue('E' . $rowIndex, $row['time']);
            $rowIndex++;
        }
    }

    // Clear any output buffers before sending headers
    ob_end_clean();

    // Send headers
    $filename = "winners_" . $date . ".xlsx";
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Cache-Control: max-age=0');
    header('Cache-Control: no-cache, must-revalidate');
    header('Pragma: public');

    // Save file
    $writer = new Xlsx($spreadsheet);
    ob_end_clean(); // Clear the output buffer again just to be safe
    $writer->save('php://output');

    // End the script
    exit();

} catch (Exception $e) {
    // Log the error
    error_log("Excel generation error: " . $e->getMessage());

    // Clear any output buffers
    ob_end_clean();

    // Send error response
    header('HTTP/1.1 500 Internal Server Error');
    echo json_encode(['error' => 'Failed to generate Excel file']);
    exit();
}

// Close the database connection
if (isset($conn)) {
    $conn->close();
}
?>
