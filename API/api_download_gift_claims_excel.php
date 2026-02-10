<?php
// Start output buffering at the very beginning
ob_start();

// Ensure no whitespace or other output before this point
require_once 'vendor/autoload.php';
require_once 'init.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

try {
    // Create database connection
    if (!isset($conn) || $conn->connect_error) {
        throw new Exception("Database connection failed");
    }

    $sql = "SELECT `Id`, `name`, `number`, `IMEI`, `address`, `email`, `gift_name`, 
                   `addhar_number`, `addhar_front`, `addhar_back`, 
                   `pan_number`, `pan_image`, `create_at`
            FROM `fan_club_gift_claim`";
    
    $result = $conn->query($sql);

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    
    // Set headers
    $headers = [
        'Id', 'Name', 'Number', 'IMEI', 'Address', 'Email', 'Gift Name', 
        'Aadhar Number', 'Aadhar Front', 'Aadhar Back', 
        'PAN Number', 'PAN Image', 'Created At'
    ];

    foreach ($headers as $key => $header) {
        $sheet->setCellValue(chr(65 + $key) . '1', $header);
    }

    // Add data
    if ($result && $result->num_rows > 0) {
        $rowIndex = 2;
        while ($row = $result->fetch_assoc()) {
            $sheet->setCellValue('A' . $rowIndex, $row['Id']);
            $sheet->setCellValue('B' . $rowIndex, $row['name']);
            $sheet->setCellValue('C' . $rowIndex, $row['number']);
            $sheet->setCellValue('D' . $rowIndex, $row['IMEI']);
            $sheet->setCellValue('E' . $rowIndex, $row['address']);
            $sheet->setCellValue('F' . $rowIndex, $row['email']);
            $sheet->setCellValue('G' . $rowIndex, $row['gift_name']);
            $sheet->setCellValue('H' . $rowIndex, $row['addhar_number']);
            $sheet->setCellValue('I' . $rowIndex, $row['addhar_front']);
            $sheet->setCellValue('J' . $rowIndex, $row['addhar_back']);
            $sheet->setCellValue('K' . $rowIndex, $row['pan_number']);
            $sheet->setCellValue('L' . $rowIndex, $row['pan_image']);
            $sheet->setCellValue('M' . $rowIndex, $row['create_at']);
            $rowIndex++;
        }
    }

    // Clear any output buffers before sending headers
    ob_end_clean();

    // Send headers
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="gift_claims.xlsx"');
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