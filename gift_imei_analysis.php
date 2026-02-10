<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id']))
{
    header('Location: pages-login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light" data-menu-color="brand" data-topbar-color="light">
    <head>
        <meta charset="utf-8" />
        <title>Gift IMEI Analysis | Dashtrap Admin</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
        <meta content="Myra Studio" name="author" />

        <!-- App favicon -->
        <link rel="shortcut icon" href="assets/images/favicon.ico">

        <!-- third party css -->
        <link href="assets/libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
        <link href="assets/libs/datatables.net-responsive-bs5/css/responsive.bootstrap5.min.css" rel="stylesheet" type="text/css" />
        <link href="assets/libs/datatables.net-buttons-bs5/css/buttons.bootstrap5.min.css" rel="stylesheet" type="text/css" />
        <link href="assets/libs/datatables.net-select-bs5/css/select.bootstrap5.min.css" rel="stylesheet" type="text/css" />
        <!-- third party css end -->

        <!-- App css -->
        <link href="assets/css/style.min.css" rel="stylesheet" type="text/css">
        <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css">
        <script src="assets/js/config.js"></script>
        <style>
            .error-message {
                color: red;
                text-align: center;
                margin-top: 10px;
            }
            .loader-overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(255, 255, 255, 0.8);
                z-index: 9999;
                justify-content: center;
                align-items: center;
            }
            .loader {
                border: 6px solid #f3f3f3;
                border-top: 6px solid #3498db;
                border-radius: 50%;
                width: 50px;
                height: 50px;
                animation: spin 1s linear infinite;
            }
            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
            .alert {
                position: fixed;
                top: 20px;
                left: 50%;
                transform: translateX(-50%);
                z-index: 10000;
                display: none;
                padding: 15px;
                border-radius: 5px;
                width: 300px;
                text-align: center;
            }
            .alert-success {
                background-color: #dff0d8;
                color: #3c763d;
                border: 1px solid #d6e9c6;
            }
            .alert-danger {
                background-color: #f2dede;
                color: #a94442;
                border: 1px solid #ebccd1;
            }
            .percentage-badge {
                background-color: #e3f2fd;
                color: #1976d2;
                padding: 4px 8px;
                border-radius: 12px;
                font-size: 12px;
                font-weight: bold;
            }
            .status-badge {
                padding: 4px 12px;
                border-radius: 12px;
                font-size: 12px;
                font-weight: bold;
            }
            .status-active {
                background-color: #d4edda;
                color: #155724;
            }
            .status-inactive {
                background-color: #f8d7da;
                color: #721c24;
            }
        </style>
    </head>

    <body>
        <!-- Loader Overlay -->
        <div id="loader-overlay" class="loader-overlay">
            <div class="loader"></div>
        </div>

        <!-- Alert Message -->
        <div id="alert-message" class="alert"></div>

        <div class="layout-wrapper">
            <!-- Left Sidebar -->
            <?php include 'side_nav.php';?>

            <!-- Start Page Content -->
            <div class="page-content">
                <!-- Topbar Start -->
                <?php include 'top_bar.php';?>
                <!-- Topbar End -->

                <div class="px-3">
                    <div class="container-fluid">
                        <!-- Page Title -->
                        <div class="py-3 py-lg-4">
                            <div class="row">
                                <div class="col-lg-12">
                                    <h4 class="page-title mb-0">Gift IMEI Analysis</h4>
                                    <p class="text-muted mt-1">View gift distribution and IMEI registration statistics</p>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="header-title">Gift IMEI Distribution</h4>
                                        <p class="sub-header">Detailed breakdown of IMEI registrations by gift</p>

                                        <table id="giftAnalysisTable" class="table table-striped nowrap" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>Gift Name</th>
                                                    <th>IMEI Count</th>
                                                    <!-- <th>IMEI from IMEI Table</th>
                                                    <th>IMEI from Data</th> -->
                                                    <th>Percentage</th>
                                                    <!-- <th>Status</th> -->
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                </div>

                <!-- Footer Start -->
                <footer class="footer">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-6">
                                <div><script>document.write(new Date().getFullYear())</script> © Dashtrap</div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-none d-md-flex gap-4 align-item-center justify-content-md-end">
                                    <p class="mb-0">Design & Develop by <a href="#" target="_blank">BUBUGAO</a> </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>

        <!-- Vendor js -->
        <script src="assets/js/vendor.min.js"></script>
        <script src="assets/js/app.js"></script>

        <!-- third party js -->
        <script src="assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
        <script src="assets/libs/datatables.net-bs5/js/dataTables.bootstrap5.min.js"></script>
        <script src="assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
        <script src="assets/libs/datatables.net-responsive-bs5/js/responsive.bootstrap5.min.js"></script>
        <script src="assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
        <script src="assets/libs/datatables.net-buttons-bs5/js/buttons.bootstrap5.min.js"></script>
        <script src="assets/libs/datatables.net-buttons/js/buttons.html5.min.js"></script>
        <script src="assets/libs/datatables.net-buttons/js/buttons.flash.min.js"></script>
        <script src="assets/libs/datatables.net-buttons/js/buttons.print.min.js"></script>
        <script src="assets/libs/datatables.net-keytable/js/dataTables.keyTable.min.js"></script>
        <script src="assets/libs/datatables.net-select/js/dataTables.select.min.js"></script>
        <!-- third party js ends -->

        <!-- Datatables js -->
        <script src="assets/js/pages/datatables.js"></script>

        <script>
            // Show loader
            function showLoader() {
                document.getElementById('loader-overlay').style.display = 'flex';
            }

            // Hide loader
            function hideLoader() {
                document.getElementById('loader-overlay').style.display = 'none';
            }

            // Show alert message
            function showAlert(message, type) {
                const alertMessage = document.getElementById('alert-message');
                alertMessage.textContent = message;
                alertMessage.className = `alert alert-${type}`;
                alertMessage.style.display = 'block';

                // Hide alert after 5 seconds
                setTimeout(() => {
                    alertMessage.style.display = 'none';
                }, 5000);
            }

            let table;

            // Initialize DataTable
            $(document).ready(function () {
                loadGiftAnalysis();
            });

            // Load gift analysis data
            async function loadGiftAnalysis() {
                try {
                    showLoader();

                    const response = await fetch('./API/api_gift_imei_analysis.php');
                    const result = await response.json();

                    if (result.status === 'success') {
                        // Update summary cards
                        // document.getElementById('total-gifts-limit').textContent = result.total_imeis;

                        // const totalImeiCount = result.data.reduce((sum, gift) => sum + gift.imei_count, 0);

                        // document.getElementById('total-imei-registered').textContent = totalImeiCount;
                        // document.getElementById('total-remaining-imei').textContent = 0; // Not applicable anymore
                        // document.getElementById('active-gifts-count').textContent = result.data.length;

                        // Initialize DataTable if not already initialized
                        if (!table) {
                            table = $('#giftAnalysisTable').DataTable({
                                data: result.data,
                                columns: [
                                    { data: 'gift_name' },
                                    { data: 'imei_count' },
                                    {
                                        data: 'percentage',
                                        render: function(data, type, row) {
                                            return '<span class="percentage-badge">' + data + '%</span>';
                                        }
                                    },
                                ],
                                responsive: true,
                                pageLength: 25,
                                order: [[1, 'desc']] // Sort by IMEI count descending
                            });
                        } else {
                            // Reload table data
                            table.clear();
                            table.rows.add(result.data);
                            table.draw();
                        }
                    } else {
                        showAlert(result.message || 'Failed to load gift analysis data', 'danger');
                    }

                    hideLoader();
                } catch (error) {
                    console.error('Error:', error);
                    showAlert('Error loading gift analysis data', 'danger');
                    hideLoader();
                }
            }

            // Refresh data every 30 seconds
            setInterval(loadGiftAnalysis, 30000);
        </script>
    </body>
</html>
