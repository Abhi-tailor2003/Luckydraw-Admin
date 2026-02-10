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
        <title>Winners List | Dashboard</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <!-- Third Party CSS -->
        <link href="assets/libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="text/css" />
        <link href="assets/libs/datatables.net-responsive-bs5/css/responsive.bootstrap5.min.css" rel="stylesheet" type="text/css" />
        <link href="assets/libs/datatables.net-buttons-bs5/css/buttons.bootstrap5.min.css" rel="stylesheet" type="text/css" />
        <link href="assets/libs/datatables.net-select-bs5/css//select.bootstrap5.min.css" rel="stylesheet" type="text/css" />
        <link href="assets/libs/bootstrap-datepicker/css/bootstrap-datepicker.min.css" rel="stylesheet" type="text/css" />

        <!-- App CSS -->
        <link href="assets/css/style.min.css" rel="stylesheet" type="text/css">
        <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css">
        <link href="assets/css/custom-loader.css" rel="stylesheet" type="text/css">
        <script src="assets/js/config.js"></script>
    </head>

    <body>
        <div class="layout-wrapper">
            <!-- Side Navigation -->
            <?php include 'side_nav.php';?>

            <div class="page-content">
                <!-- Top Bar -->
                <?php include 'top_bar.php';?>

                <div id="loader-overlay" class="loader-overlay">
                    <div class="loader"></div>
                </div>

                <div class="px-3">
                    <div class="container-fluid">
                        <div class="py-3 py-lg-4">
                            <div class="row">
                                <div class="col-lg-6">
                                    <h4 class="page-title mb-0">Winners List</h4>
                                </div>
                                <div class="col-lg-6">
                                    <div class="d-none d-lg-block">
                                        <ol class="breadcrumb m-0 float-end">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                            <li class="breadcrumb-item active">Winners</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="header-title">Winners Details</h4>
                                        <p class="text-muted font-size-13 mb-4">
                                            View winners by date, ordered by gift price high to low
                                        </p>

                                        <!-- Date Filter -->
                                        <div class="row mb-3">
                                            <div class="col-md-12 mb-4 d-flex align-items-end">
                                                <button id="downloadExcelBtn" class="btn btn-primary">Download Excel</button>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="datePicker" class="form-label">Select Date</label>
                                                <input type="text" class="form-control" id="datePicker" placeholder="Select date">
                                            </div>                                            
                                        </div>

                                        <table id="winners-datatable" class="table nowrap" style="max-width: 1287px;">
                                            <thead>
                                                <tr>
                                                    <th>Person Name</th>
                                                    <th>Person Address</th>
                                                    <th>Gift Name</th>
                                                    <th>Gift Price</th>
                                                    <th style="display: none;">Gift Price Sort</th>
                                                    <th>Date/Time</th>
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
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

        <!-- Vendor Scripts -->
        <script src="assets/js/vendor.min.js"></script>
        <script src="assets/js/app.js"></script>

        <!-- DataTables Scripts -->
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
        <script src="assets/libs/pdfmake/build/pdfmake.min.js"></script>
        <script src="assets/libs/pdfmake/build/vfs_fonts.js"></script>

        <!-- Bootstrap Datepicker -->
        <script src="assets/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>

        <!-- Page Specific Script -->
        <script>
        $(document).ready(function() {
            const showLoader = () => {
                document.getElementById('loader-overlay').style.display = 'flex';
            };

            const hideLoader = () => {
                document.getElementById('loader-overlay').style.display = 'none';
            };

            let table;

            // Initialize Datepicker
            $('#datePicker').datepicker({
                format: 'yyyy-mm-dd',
                autoclose: true,
                todayHighlight: true
            }).datepicker('setDate', new Date()); // Set default to today

            // Function to load table data
            function loadTable(date) {
                if ($.fn.DataTable.isDataTable('#winners-datatable')) {
                    $('#winners-datatable').DataTable().destroy();
                }
                showLoader();

                table = $('#winners-datatable').DataTable({
                    processing: true,
                    ajax: {
                        url: './API/api_get_winners_by_date.php',
                        data: { date: date },
                        dataSrc: '',
                        complete: hideLoader
                    },
                    columns: [
                        { data: 'person_name' },
                        { data: 'person_address' },
                        { data: 'gift_name' },
                        { data: 'gift_price_display' },
                        { data: 'gift_price', visible: false },
                        { data: 'time' }
                    ],
                    responsive: true,
                    autoWidth: false,
                    order: [[4, 'desc']] // Order by gift price descending
                });
            }

            // Load table with today's date initially
            const today = new Date().toISOString().split('T')[0];
            loadTable(today);

            // Reload table on date change
            $('#datePicker').on('changeDate', function() {
                const selectedDate = $(this).val();
                loadTable(selectedDate);
            });

            // Download Excel button
            $('#downloadExcelBtn').on('click', function() {
                const selectedDate = $('#datePicker').val();
                if (selectedDate) {
                    const url = `./API/api_download_winners_excel.php?date=${selectedDate}`;
                    window.open(url, '_blank');
                } else {
                    alert('Please select a date first.');
                }
            });
        });
        </script>
        <style>
            .loader-overlay {
                display: none;
                position: fixed;
                top: 80px;
                left: 240px;
                width: 100%;
                height: 100%;
                background: rgba(255, 255, 255, 0.8);
                z-index: 1050;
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

            /* .dataTables_scrollBody {
                max-height: none !important;
            } */
        </style>
    </body>
</html>
