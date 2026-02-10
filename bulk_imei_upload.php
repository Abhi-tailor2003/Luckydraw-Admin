<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) 
{
    header('Location: pages-login.php');
    exit();
}
// Include your database configuration
include 'init.php'; // Adjust the path as necessary

// Include necessary PhpSpreadsheet files
require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

function isTableEmpty($conn) {
    $query = "SELECT COUNT(*) as count FROM fan_club_gift_imei_table";
    $result = $conn->query($query);
    $row = $result->fetch_assoc();
    return $row['count'] == 0;
}

// New function to clear the table
function clearTable($conn) {
    // Check connection
    if ($conn->connect_error) {
        error_log('Database connection error: ' . $conn->connect_error);
        return false;
    }

    $query = "TRUNCATE TABLE fan_club_gift_imei_table";
    $result = $conn->query($query);
    
    if ($result === false) {
        error_log('TRUNCATE query failed: ' . $conn->error);
    }
    
    return $result;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
     error_reporting(E_ALL);
    ini_set('display_errors', 1);

  if (isset($_POST['action']) && $_POST['action'] === 'clear_table') {
    // Add more detailed logging
    error_log('Clear table action received');
    error_log('POST data: ' . print_r($_POST, true));
    error_log('Server request method: ' . $_SERVER['REQUEST_METHOD']);

    try {
        if (clearTable($conn)) {
            error_log('Attempting to send success response');
            $response = ['status' => 'success', 'message' => 'Table cleared successfully.'];
            echo json_encode($response);
            error_log('Success response sent: ' . json_encode($response));
        } else {
            $errorMessage = 'Failed to clear table: ' . $conn->error;
            error_log($errorMessage);
            $response = ['status' => 'error', 'message' => $errorMessage];
            echo json_encode($response);
        }
    } catch (Exception $e) {
        $errorMessage = 'Exception clearing table: ' . $e->getMessage();
        error_log($errorMessage);
        $response = ['status' => 'error', 'message' => $errorMessage];
        echo json_encode($response);
    }
    exit; // Ensure script stops after processing
}
    if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {

        if (!isTableEmpty($conn)) {
            echo json_encode([
                'status' => 'error', 
                'message' => 'Table is not empty. Please clear the existing data before uploading a new file.'
            ]);
            exit;
        }
        $fileTmpPath = $_FILES['file']['tmp_name'];
        $fileName = $_FILES['file']['name'];
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));

        // Allow only specific file types
        $allowedfileExtensions = array('xls', 'xlsx', 'csv');

        if (in_array($fileExtension, $allowedfileExtensions)) {
            try {
                // Set batch size for processing large files
                $batchSize = 10000;
                $sheetData = [];

                // Read the file content based on its extension
                if ($fileExtension === 'xls' || $fileExtension === 'xlsx') {
                    $spreadsheet = IOFactory::load($fileTmpPath);
                    $sheetData = $spreadsheet->getActiveSheet()->toArray();
                } elseif ($fileExtension === 'csv') {
                    if (($handle = fopen($fileTmpPath, 'r')) !== false) {
                        while (($data = fgetcsv($handle, 1000, ",")) !== false) {
                            $sheetData[] = $data;
                        }
                        fclose($handle);
                    }
                }

                // Validate the entire sheet before proceeding
                validateSheetData($conn, $sheetData);

                // Start transaction
                $conn->begin_transaction();

              
                // Insert the data in batches
                $rowsProcessed = 0;
                $batch = [];

                foreach ($sheetData as $row) {
                    $batch[] = $row;
                    if (count($batch) === $batchSize) {
                        insertDataBatch($conn, $batch);
                        $batch = [];
                    }
                }

                // Insert remaining rows
                if (!empty($batch)) {
                    insertDataBatch($conn, $batch);
                }

                // Commit the transaction
                $conn->commit();
                echo json_encode(['status' => 'success', 'message' => 'File uploaded successfully.']);
            } catch (Exception $e) {
                // Rollback transaction in case of error
                $conn->rollback();
                echo json_encode(['status' => 'error', 'message' => 'Error processing file: ' . $e->getMessage()]);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid file format. Only .xls, .xlsx, and .csv files are allowed.']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'No file uploaded or there was an upload error.']);
    }
    exit;
}

// Helper function to validate the sheet data before proceeding
function validateSheetData($conn, $sheetData) {
    foreach ($sheetData as $row) {
        $model = $conn->real_escape_string($row[0]);
        $imei_no = $conn->real_escape_string($row[1]);
        $gift_name = $conn->real_escape_string($row[2]);
        $verify_status = strtoupper($conn->real_escape_string($row[3]));
        $store_name = isset($row[4]) ? $conn->real_escape_string($row[4]) : null;
        $zone = isset($row[5]) ? $conn->real_escape_string($row[5]) : null;

        // Ensure no empty fields for required columns
        if (empty($model) || empty($imei_no) || empty($gift_name) || empty($verify_status)) {
            throw new Exception('Error: One or more required fields are empty. Validation failed.');
        }
    }
}

// Helper function to insert data in batches
function insertDataBatch($conn, $dataBatch) {
    $values = [];
    foreach ($dataBatch as $row) {
        $model = $conn->real_escape_string($row[0]);
        $imei_no = $conn->real_escape_string($row[1]);
        $gift_name = $conn->real_escape_string($row[2]);
        $verify_status = strtoupper($conn->real_escape_string($row[3]));
        $store_name = isset($row[4]) ? $conn->real_escape_string($row[4]) : null;
        $zone = isset($row[5]) ? $conn->real_escape_string($row[5]) : null;

        $values[] = "('$model', '$imei_no', '$gift_name', '$verify_status', '$store_name', '$zone')";
    }

    // Insert the data into the table
    $sql = "INSERT INTO fan_club_gift_imei_table (model, imei_no, gift_name, verify_status, store_name, zone) VALUES " . implode(', ', $values);

    if (!$conn->query($sql)) {
        throw new Exception('Error inserting data: ' . $conn->error);
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light" data-menu-color="brand" data-topbar-color="light">
    <head>
        <meta charset="utf-8" />
        <title>IMEI Data Upload | Dashboard</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="IMEI Data Upload Management" name="description" />
        <meta content="Your Company" name="author" />

        <!-- App favicon -->
        <link rel="shortcut icon" href="assets/images/favicon.ico">

        <!-- Plugins css -->
        <link href="assets/libs/dropzone/min/dropzone.min.css" rel="stylesheet" type="text/css" />

		<!-- App css -->
		<link href="assets/css/style.min.css" rel="stylesheet" type="text/css">
		<link href="assets/css/icons.min.css" rel="stylesheet" type="text/css">
		<script src="assets/js/config.js"></script>

    </head>

    <body>
        <!-- Begin page -->
        <div class="layout-wrapper">
            <!-- ========== Left Sidebar ========== -->
            <?php include 'side_nav.php';?>
      
            <!-- Start Page Content here -->
            <div class="page-content">
                <!-- ========== Topbar Start ========== -->
                <?php include 'top_bar.php';?>
                <!-- ========== Topbar End ========== -->

                <div class="px-3">
                    <!-- Start Content-->
                    <div class="container-fluid">
                        <!-- start page title -->
                        <div class="py-3 py-lg-4">
                            <div class="row">
                                <div class="col-lg-6">
                                    <h4 class="page-title mb-0">IMEI Data Upload</h4>
                                </div>
                                <div class="col-lg-6">
                                   <div class="d-none d-lg-block">
                                    <ol class="breadcrumb m-0 float-end">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Uploads</a></li>
                                        <li class="breadcrumb-item active">IMEI Data</li>
                                    </ol>
                                   </div>
                                </div>
                            </div>
                        </div>
                        <!-- end page title -->

                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="header-title">IMEI Data Upload</h4>
                                        <p class="sub-header">
                                           Upload Excel/CSV files containing IMEI data for processing. The file should have columns: Model, IMEI No, Gift Name, Verify Status, Store Name, Zone.
                                        </p>
            
                                        <form action="/" method="post" class="dropzone" id="imeiUploadDropzone" data-plugin="dropzone" 
                                            data-previews-container="#file-previews"
                                            data-upload-preview-template="#uploadPreviewTemplate">
                                            <div class="fallback">
                                                <input name="file" type="file" multiple />
                                            </div>

                                            <div class="dz-message needsclick">
                                                <i class="h1 text-muted ri-upload-cloud-2-line"></i>
                                                <h3>Drop files here or click to upload.</h3>
                                                <span class="text-muted font-size-13">(Only .xls, .xlsx, and .csv files are allowed)</span>
                                            </div>
                                            <div class="row mt-3">
    <div class="col-12">
        <button id="clearTableBtn" class="btn btn-danger">Clear Existing Data</button>
    </div>
</div>


                                        </form>

                                        <!-- Preview -->
                                        <div class="dropzone-previews mt-3" id="file-previews"></div>  

                                    </div> <!-- end card-body-->
                                </div> <!-- end card-->
                            </div><!-- end col -->
                        </div>
                        <!-- end row -->

                        <!-- file preview template -->
                        <div class="d-none" id="uploadPreviewTemplate">
                            <div class="card mt-1 mb-0 shadow-none border">
                                <div class="p-2">
                                    <div class="row align-items-center">
                                        <div class="col-auto">
                                            <img data-dz-thumbnail src="#" class="avatar-sm rounded bg-light" alt="">
                                        </div>
                                        <div class="col ps-0">
                                            <a href="javascript:void(0);" class="text-muted fw-bold" data-dz-name></a>
                                            <p class="mb-0" data-dz-size></p>
                                        </div>
                                        <div class="col-auto">
                                            <!-- Button -->
                                            <a href="" class="btn btn-link btn-lg text-muted" data-dz-remove>
                                                <i class="fe-x"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div> <!-- container -->
                </div> <!-- content -->

                <!-- Footer Start -->
                <footer class="footer">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-6">
                                <div><script>document.write(new Date().getFullYear())</script> © Dashtrap</div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-none d-md-flex gap-4 align-item-center justify-content-md-end">
                                    <p class="mb-0">Design & Develop by <a href="#" target="_blank">BUBUGAO</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </footer>
                <!-- end Footer -->
            </div>
            <!-- End Page content -->
        </div>
        <!-- END wrapper -->

        <!-- Vendor js -->
        <script src="assets/js/vendor.min.js"></script>
        <script src="assets/js/app.js"></script>

        <!-- Plugins js -->
        <script src="assets/libs/dropzone/min/dropzone.min.js"></script>

        <script>
        // Custom Dropzone configuration
        Dropzone.options.imeiUploadDropzone = {
            url: window.location.href,
            maxFilesize: 50, // MB
            acceptedFiles: '.xls,.xlsx,.csv',
            addRemoveLinks: true,
            dictDefaultMessage: 'Drop files here or click to upload',
            dictFallbackMessage: 'Your browser does not support drag\'n\'drop file uploads.',
            dictFileTooBig: 'File is too big ({{filesize}}MiB). Max filesize: {{maxFilesize}}MiB.',
            dictInvalidFileType: 'You can only upload Excel or CSV files.',
            
            init: function() {
                this.on('success', function(file, response) {
                    var responseObj = JSON.parse(response);
                    if (responseObj.status === 'success') {
                        alert('File uploaded successfully!');
                    } else {
                        alert('Error: ' + responseObj.message);
                    }
                });

                this.on('error', function(file, errorMessage) {
                    alert('Upload error: ' + errorMessage);
                });
            }
        };
document.getElementById('clearTableBtn').addEventListener('click', function(e) {
    e.preventDefault(); // <-- stop the form from submitting

    if (confirm('Are you sure you want to clear all existing IMEI data? This action cannot be undone.')) {
        const formData = new FormData();
        formData.append('action', 'clear_table');

        fetch(window.location.href, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin' // ensure session cookie is sent
        })
        .then(response => {
            if (!response.ok) {
                return response.text().then(text => {
                    throw new Error(`HTTP error! status: ${response.status}, text: ${text}`);
                });
            }
            return response.json();
        })
        .then(data => {
            if (data.status === 'success') {
                alert('Table cleared successfully');
            } else {
                alert('Error: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Fetch error:', error);
            alert('An error occurred while clearing the table: ' + error.message);
        });
    }
});

        </script>
    </body>
</html>