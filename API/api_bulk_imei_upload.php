<?php
require_once '../init.php'; // Use the new init.php file for database connection
require_once '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

class IMEIUploadHandler {
    private $conn;
    
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    public function handleRequest() {
        $input = json_decode(file_get_contents('php://input'), true);
        
        // Clear table action
        if (isset($input['action']) && $input['action'] === 'clearTable') {
            return $this->clearTable();
        }
        
        // Check file upload
        if (!isset($_FILES['excelFile'])) {
            return $this->sendResponse(false, 'No file uploaded');
        }
        
        return $this->processUpload($_FILES['excelFile']);
    }
    
    private function processUpload($file) {
        try {
            if ($file['error'] !== UPLOAD_ERR_OK) {
                throw new Exception('File upload error: ' . $file['error']);
            }
            
            // Validate file type
            $allowedTypes = [
                'application/vnd.ms-excel',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'text/csv'
            ];
            
            if (!in_array($file['type'], $allowedTypes)) {
                throw new Exception('Invalid file type. Only Excel and CSV files are allowed.');
            }
            
            // Load the spreadsheet
            $spreadsheet = IOFactory::load($file['tmp_name']);
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();
            
            // Remove header row
            array_shift($rows);
            
            // Begin transaction
            $this->conn->begin_transaction();
            
            // Prepare insert statement based on table structure
            $stmt = $this->conn->prepare("INSERT INTO fan_club_gift_imei_table (imei_no, model, gift_name, verify_status, time) VALUES (?, ?, ?, 'pending', NOW())");
            
            $insertedCount = 0;
            foreach ($rows as $row) {
                if (empty($row[0]) || empty($row[1]) || empty($row[2])) continue;
                
                // Validate IMEI format
                if (!$this->validateIMEI($row[0])) {
                    continue;
                }
                
                // Bind IMEI, model, and gift name
                $stmt->bind_param("sss", $row[0], $row[1], $row[2]);
                $stmt->execute();
                $insertedCount++;
            }
            
            // Commit transaction
            $this->conn->commit();
            
            return $this->sendResponse(true, "Successfully uploaded $insertedCount IMEI records");
            
        } catch (Exception $e) {
            if ($this->conn->in_transaction) {
                $this->conn->rollback();
            }
            return $this->sendResponse(false, 'Error processing file: ' . $e->getMessage());
        }
    }
    
    private function clearTable() {
        try {
            $this->conn->query('TRUNCATE TABLE fan_club_gift_imei_table');
            return $this->sendResponse(true, 'IMEI table cleared successfully');
        } catch (Exception $e) {
            return $this->sendResponse(false, 'Error clearing table: ' . $e->getMessage());
        }
    }
    
    private function validateIMEI($imei) {
        $imei = preg_replace('/\D/', '', $imei);
        if (strlen($imei) !== 15) {
            return false;
        }
        
        $sum = 0;
        $length = strlen($imei);
        $parity = $length % 2;
        
        for ($i = $length - 1; $i >= 0; $i--) {
            $digit = (int)$imei[$i];
            if ($i % 2 === $parity) {
                $digit *= 2;
                if ($digit > 9) {
                    $digit -= 9;
                }
            }
            $sum += $digit;
        }
        
        return ($sum % 10 === 0);
    }
    
    private function sendResponse($status, $message) {
        header('Content-Type: application/json');
        echo json_encode([
            'status' => $status,
            'message' => $message
        ]);
        return true;
    }
}

// Initialize database connection using init.php
try {
    if (!$conn) {
        throw new Exception('Database connection failed');
    }
    
    $handler = new IMEIUploadHandler($conn);
    $handler->handleRequest();
    
} catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode([
        'status' => false,
        'message' => 'System error: ' . $e->getMessage()
    ]);
}
