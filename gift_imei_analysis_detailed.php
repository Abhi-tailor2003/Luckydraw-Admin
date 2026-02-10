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
        <title>Gift IMEI Analysis Detailed | Dashtrap Admin</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
        <meta content="Myra Studio" name="author" />

        <!-- App favicon -->
        <link rel="shortcut icon" href="assets/images/favicon.ico">

        <!-- third party css -->
        <link href="assets/libs/datatables.net-bs5/css/dataTables.bootstrap5.min.css" rel="stylesheet" type="css" />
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
            .clickable {
                cursor: pointer;
                /* color: #007bff; */
                text-decoration: underline;
            }
            .modal {
                display: none;
                position: fixed;
                z-index: 10001;
                left: 0;
                top: 0;
                width: 100%;
                height: 100%;
                overflow: auto;
                background-color: rgba(0,0,0,0.4);
            }
            .modal-content {
                background-color: #181924;
                margin: 15% auto;
                padding: 20px;
                border: 1px solid #888;
                width: 80%;
                max-width: 600px;
            }
            .close {
                color: #aaa;
                float: right;
                font-size: 28px;
                font-weight: bold;
                cursor: pointer;
            }
            .close:hover,
            .close:focus {
                color: black;
                text-decoration: none;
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

        <!-- Modal for Series Breakdown -->
        <div id="seriesModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeModal()">&times;</span>
                <h4>Series Breakdown</h4>
                <div id="modal-content"></div>
            </div>
        </div>

        <!-- Modal for Change Gift -->
        <div id="changeModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeChangeModal()">&times;</span>
                <h4>Change Gift IMEIs</h4>
                <form id="changeForm">
                    <div class="mb-3">
                        <label for="currentGift" class="form-label">Current Gift Name</label>
                        <input type="text" id="currentGift" class="form-control" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Current Series Counts</label>
                        <div class="row">
                            <div class="col-md-4">
                                <label for="currentXCount" class="form-label">X Series</label>
                                <input type="number" id="currentXCount" class="form-control" readonly>
                            </div>
                            <div class="col-md-4">
                                <label for="currentVCount" class="form-label">V Series</label>
                                <input type="number" id="currentVCount" class="form-control" readonly>
                            </div>
                            <div class="col-md-4">
                                <label for="currentYCount" class="form-label">Y Series</label>
                                <input type="number" id="currentYCount" class="form-control" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="newGift" class="form-label">Move IMEIs to Gift</label>
                        <select id="newGift" class="form-select" required>
                            <!-- Options will be populated by JS -->
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="verifyStatus" class="form-label">Verify Status</label>
                        <select id="verifyStatus" class="form-select" required>
                            <option value="YES">YES</option>
                            <option value="NO">NO</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Series Counts to Move</label>
                        <div class="row">
                            <div class="col-md-4">
                                <label for="xCount" class="form-label">X Series</label>
                                <input type="number" id="xCount" class="form-control" min="0" value="0">
                            </div>
                            <div class="col-md-4">
                                <label for="vCount" class="form-label">V Series</label>
                                <input type="number" id="vCount" class="form-control" min="0" value="0">
                            </div>
                            <div class="col-md-4">
                                <label for="yCount" class="form-label">Y Series</label>
                                <input type="number" id="yCount" class="form-control" min="0" value="0">
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>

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
                                    <h4 class="page-title mb-0">Gift IMEI Analysis Detailed</h4>
                                    <p class="text-muted mt-1">Detailed breakdown of IMEI registrations by gift with series information</p>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="header-title">Gift IMEI Distribution</h4>
                                        <p class="sub-header">Click on Total IMEIs to view series breakdown</p>

                                        <table id="giftAnalysisTable" class="table table-striped nowrap" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>Gift Name</th>
                                                    <th>Total IMEIs</th>
                                                    <th>Percentage</th>
                                                    <th>Actions</th>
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

            // Open modal with series breakdown
            function openModal(giftName, seriesBreakdown) {
                const modal = document.getElementById('seriesModal');
                const content = document.getElementById('modal-content');
                content.innerHTML = `
                    <h5>${giftName}</h5>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Series</th>
                                <th>Count</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${seriesBreakdown.map(item => `<tr><td>${item.series}</td><td>${item.count}</td></tr>`).join('')}
                        </tbody>
                    </table>
                `;
                modal.style.display = 'block';
            }

            // Close modal
            function closeModal() {
                document.getElementById('seriesModal').style.display = 'none';
            }

            let table;
            let giftData = []; // Store gift data globally for modal access

            // Initialize DataTable
            $(document).ready(function () {
                loadGiftAnalysis();
            });

            // Load gift analysis data
            async function loadGiftAnalysis() {
                try {
                    showLoader();

                    // Fetch data from API
                    const response = await fetch('API/api_gift_imei_analysis-new.php');
                    const result = await response.json();

                    if (result.status === 'success') {
                        // Store gift data globally for modal access
                        giftData = result.data;

                        // Calculate percentage for each gift
                        result.data.forEach(gift => {
                            gift.percentage = result.total_imeis > 0 ? ((gift.total_imeis / result.total_imeis) * 100).toFixed(2) : 0;
                        });

                        // Initialize DataTable
                        if (!table) {
                            table = $('#giftAnalysisTable').DataTable({
                                data: result.data,
                                columns: [
                                    { data: 'gift_name' },
                                    {
                                        data: 'total_imeis',
                                        render: function(data, type, row) {
                                            return `<span class="clickable" data-gift-name="${row.gift_name}" data-series-breakdown="${encodeURIComponent(JSON.stringify(row.series_breakdown))}">${data}</span>`;
                                        }
                                    },
                                    { data: 'percentage', render: function(data) { return `${data}%`; } },
                                    {
                                        data: null,
                                        render: function(data, type, row) {
                                            return `<button class="btn btn-sm btn-primary" onclick="openChangeModal('${row.gift_name}')">Change</button>`;
                                        }
                                    }
                                ],
                                responsive: true,
                                pageLength: 25,
                                order: [[1, 'desc']] // Sort by Total IMEIs descending
                            });
                        } else {
                            // Reload table data
                            table.clear();
                            table.rows.add(result.data);
                            table.draw();
                        }

                        // Populate gift dropdown
                        const giftSelect = document.getElementById('newGift');
                        giftSelect.innerHTML = '';
                        result.data.forEach(gift => {
                            const option = document.createElement('option');
                            option.value = gift.gift_name;
                            option.textContent = gift.gift_name;
                            giftSelect.appendChild(option);
                        });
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

            // Handle click on clickable elements
            $(document).on('click', '.clickable', function() {
                const giftName = $(this).data('gift-name');
                const seriesBreakdown = JSON.parse(decodeURIComponent($(this).data('series-breakdown')));
                openModal(giftName, seriesBreakdown);
            });

            // Open change modal
            function openChangeModal(giftName) {
                const modal = document.getElementById('changeModal');

                // Set current gift
                document.getElementById('currentGift').value = giftName;
                document.getElementById('newGift').value = giftName; // Set current gift as default for new gift

                // Debug: Check if giftData is loaded
                console.log('giftData length:', giftData.length);
                console.log('Looking for gift:', giftName);
                console.log('Available gifts:', giftData.map(g => g.gift_name));

                // Find the gift data and populate current series counts
                const gift = giftData.find(g => g.gift_name === giftName);
                console.log('Found gift:', gift);

                if (gift && gift.series_breakdown && gift.series_breakdown.length > 0) {
                    // Initialize series counts
                    let xCount = 0, vCount = 0, yCount = 0;

                    // Extract counts from series breakdown
                    gift.series_breakdown.forEach(item => {
                        console.log('Processing series item:', item);
                        switch(item.series) {
                            case 'X-Series':
                                xCount = item.count;
                                break;
                            case 'V-Series':
                                vCount = item.count;
                                break;
                            case 'Y-Series':
                                yCount = item.count;
                                break;
                        }
                    });

                    // Populate current series count fields
                    document.getElementById('currentXCount').value = xCount;
                    document.getElementById('currentVCount').value = vCount;
                    document.getElementById('currentYCount').value = yCount;

                    console.log('Populated counts - X:', xCount, 'V:', vCount, 'Y:', yCount);
                } else {
                    // Clear fields if no data found
                    console.log('No series breakdown found for gift:', giftName);
                    document.getElementById('currentXCount').value = 0;
                    document.getElementById('currentVCount').value = 0;
                    document.getElementById('currentYCount').value = 0;
                }

                modal.style.display = 'block';
            }

            // Close change modal
            function closeChangeModal() {
                document.getElementById('changeModal').style.display = 'none';
            }

            // Handle form submission
            document.getElementById('changeForm').addEventListener('submit', async function(e) {
                e.preventDefault();
                const currentGift = document.getElementById('currentGift').value;
                const newGift = document.getElementById('newGift').value;
                const verifyStatus = document.getElementById('verifyStatus').value;
                const xCount = parseInt(document.getElementById('xCount').value) || 0;
                const vCount = parseInt(document.getElementById('vCount').value) || 0;
                const yCount = parseInt(document.getElementById('yCount').value) || 0;

                // Get current series counts for conversion logic
                const currentXCount = parseInt(document.getElementById('currentXCount').value) || 0;
                const currentVCount = parseInt(document.getElementById('currentVCount').value) || 0;
                const currentYCount = parseInt(document.getElementById('currentYCount').value) || 0;

                // Build series_counts object with automatic conversion logic
                const seriesCounts = {};

                // Handle X series - if user enters 0 for X, try to convert from Y or V
                if (xCount > 0) {
                    seriesCounts['X'] = xCount;
                } else {
                    // User entered 0 for X, try to convert from Y series
                    if (yCount > 0) {
                        seriesCounts['X'] = yCount;
                        console.log(`Converting ${yCount} Y-Series to X-Series`);
                    } else if (vCount > 0) {
                        // Y is also 0, try to convert from V series
                        seriesCounts['X'] = vCount;
                        console.log(`Converting ${vCount} V-Series to X-Series`);
                    }
                }

                // Handle V series - if user enters 0 for V, try to convert from Y
                if (vCount > 0) {
                    seriesCounts['V'] = vCount;
                } else {
                    // User entered 0 for V, try to convert from Y series
                    if (yCount > 0) {
                        seriesCounts['V'] = yCount;
                        console.log(`Converting ${yCount} Y-Series to V-Series`);
                    }
                }

                // Handle Y series - if user enters 0 for Y, try to convert from V
                if (yCount > 0) {
                    seriesCounts['Y'] = yCount;
                } else {
                    // User entered 0 for Y, try to convert from V series
                    if (vCount > 0) {
                        seriesCounts['Y'] = vCount;
                        console.log(`Converting ${vCount} V-Series to Y-Series`);
                    }
                }

                console.log('Final series counts to update:', seriesCounts);

                try {
                    showLoader();
                    const response = await fetch('API/api_update_gift_imeis.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            current_gift: currentGift,
                            new_gift: newGift,
                            verify_status: verifyStatus,
                            series_counts: seriesCounts
                        })
                    });
                    const result = await response.json();
                    if (result.status === 'success') {
                        showAlert('Gift IMEIs updated successfully', 'success');
                        loadGiftAnalysis(); // Reload the table
                        closeChangeModal();
                    } else {
                        showAlert(result.message || 'Failed to update gift IMEIs', 'danger');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    showAlert('Error updating gift IMEIs', 'danger');
                } finally {
                    hideLoader();
                }
            });

            // Close modal when clicking outside
            window.onclick = function(event) {
                const seriesModal = document.getElementById('seriesModal');
                const changeModal = document.getElementById('changeModal');
                if (event.target == seriesModal) {
                    seriesModal.style.display = 'none';
                }
                if (event.target == changeModal) {
                    changeModal.style.display = 'none';
                }
            }
        </script>
    </body>
</html>
