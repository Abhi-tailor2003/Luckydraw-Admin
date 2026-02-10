<?php
// Start output buffering at the very beginning
ob_start();

// Ensure no whitespace or other output before this point
require_once 'vendor/autoload.php';
require_once 'init.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Increase memory limit and execution time for large datasets
ini_set('memory_limit', '1024M');
ini_set('max_execution_time', 300); // 5 minutes

try {
    // Create database connection
    if (!isset($conn) || $conn->connect_error) {
        throw new Exception("Database connection failed");
    }

    $sql = "SELECT  `name`, `mobile`, `rating`, `remark`, `created_at` FROM `customer_rating` WHERE 1;";

    // Use unbuffered query to save memory for large result sets
    $result = $conn->query($sql, MYSQLI_USE_RESULT);

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    
    // Set headers
    $headers = [
         'Name', 'Number', 'Rating', 'Remark', 'Date'
    ];

    foreach ($headers as $key => $header) {
        $sheet->setCellValue(chr(65 + $key) . '1', $header);
    }

    // Add data
    $rowIndex = 2;
    while ($row = $result->fetch_assoc()) {
        $sheet->setCellValue('A' . $rowIndex, $row['name']);
        $sheet->setCellValue('B' . $rowIndex, $row['mobile']);
        $sheet->setCellValue('C' . $rowIndex, $row['rating']);
        $sheet->setCellValue('D' . $rowIndex, $row['remark']);
        $sheet->setCellValue('E' . $rowIndex, $row['created_at']);
        $rowIndex++;
    }

    // Clear any output buffers before sending headers
    ob_end_clean();

    // Send headers
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="registration_data.xlsx"');
    header('Cache-Control: max-age=0');
    header('Cache-Control: no-cache, must-revalidate');
    header('Pragma: public');

    // Save file
    $writer = new Xlsx($spreadsheet);
    $writer->setPreCalculateFormulas(false);
    $writer->setUseDiskCaching(true);
    ob_end_clean(); // Clear the output buffer again just to be safe
    $writer->save('php://output');

    // Free the result set
    $result->free_result();
    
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