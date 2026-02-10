<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) 
{
    header('Location: pages-login.php');
    exit();
}
?>
<?php
// Database connection configuration
include "init.php";

// Function to get current registration status
function getRegistrationStatus($conn) {
    // Fetch the current status from ProcessStatus table
    $sql = "SELECT `Register` FROM `ProcessStatus` WHERE 1";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['Register'];
    } else {
        // If no record exists, create one with default value (ON)
        $insertSql = "INSERT INTO `ProcessStatus` (`Register`) VALUES (1)";
        $conn->query($insertSql);
        return 1; // Default to ON
    }
}

// Handle AJAX request for status update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newStatus = isset($_POST['status']) ? intval($_POST['status']) : null;
    
    if ($newStatus !== null) {
        // Prepare and execute update statement
        $updateSql = "UPDATE `ProcessStatus` SET `Register` = ? WHERE 1";
        $stmt = $conn->prepare($updateSql);
        $stmt->bind_param("i", $newStatus);
        
        $response = [
            'success' => $stmt->execute(),
            'message' => $stmt->execute() ? 'Status updated successfully' : 'Failed to update status'
        ];
        
        echo json_encode($response);
        exit;
    }
}

// Get initial registration status
$initialStatus = getRegistrationStatus($conn);
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light" data-menu-color="brand" data-topbar-color="light">
<head>
    <meta charset="utf-8" />
    <title>Registration Process | Dashtrap Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Admin dashboard for registration process" name="description" />
    <meta content="Your Company" name="author" />

    <!-- App favicon -->
    <link rel="shortcut icon" href="assets/images/favicon.ico">

    <!-- Plugins css -->
    <link href="assets/libs/mohithg-switchery/switchery.min.css" rel="stylesheet" type="text/css" />

    <!-- App css -->
    <link href="assets/css/style.min.css" rel="stylesheet" type="text/css">
    <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css">
    <script src="assets/js/config.js"></script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
                                <h4 class="page-title mb-0">Registration Process Control</h4>
                            </div>
                            <div class="col-lg-6">
                               <div class="d-none d-lg-block">
                                <ol class="breadcrumb m-0 float-end">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Forms</a></li>
                                    <li class="breadcrumb-item active">Registration Toggle</li>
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
                                    <h4 class="header-title">Registration Process</h4>
                                    <p class="sub-header">
                                       Control the registration process status
                                    </p>

                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="switchery-demo">
                                                <input 
                                                    type="checkbox" 
                                                    id="registrationToggle" 
                                                    data-plugin="switchery" 
                                                    data-color="#1bb99a"
                                                    <?php echo $initialStatus ? 'checked' : ''; ?>
                                                />
                                            </div>
                                        </div>
                                    </div>
                                </div> <!-- end card-body -->
                            </div> <!-- end card-->
                        </div> <!-- end col -->
                    </div>
                    <!-- end row -->
                </div> <!-- container -->
            </div> <!-- content -->

            <!-- Footer Start -->
            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-6">
                            <div><?php echo date("Y"); ?> © Dashtrap</div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-none d-md-flex gap-4 align-item-center justify-content-md-end">
                                <p class="mb-0">Design & Develop by <a href="#" target="_blank">BUBUGAO</a> </p>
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

    <!-- Plugins Js -->
    <script src="assets/libs/mohithg-switchery/switchery.min.js"></script>

    <!-- Custom Toggle Script -->
    <script>
    $(document).ready(function() {
        // Initialize Switchery
        var switcheryElem = document.getElementById('registrationToggle');
        var switchery = new Switchery(switcheryElem, {
            color: '#1bb99a'
        });

        // Toggle event handler
        $(switcheryElem).on('change', function() {
            var isChecked = $(this).is(':checked');
            var status = isChecked ? 1 : 0;

            // Show confirmation dialog
            if (confirm('Are you sure you want to update the registration status?')) {
                $.ajax({
                    url: '',  // Same page
                    method: 'POST',
                    data: { status: status },
                    dataType: 'json',
                    success: function(response) {
                        if (!response.success) {
                            // Revert toggle if update fails
                            switchery.setPosition(!isChecked);
                            alert('Failed to update registration status');
                        }
                    },
                    error: function() {
                        // Revert toggle on AJAX error
                        switchery.setPosition(!isChecked);
                        alert('Error updating registration status');
                    }
                });
            } else {
                // Revert toggle on cancel
                switchery.setPosition(!isChecked);
            }
        });
    });
    </script>
</body>
</html>

<?php
// Close database connection
$conn->close();
?>
