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
        <title>Check IMEI by Gift | Dashtrap Admin</title>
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
                                    <h4 class="page-title mb-0">Check IMEI by Gift</h4>
                                    <p class="text-muted mt-1">Select a gift to view all associated IMEI records</p>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="header-title">Select Gift</h4>
                                        <p class="sub-header">Choose a gift from the dropdown to view IMEI records</p>

                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <label for="storeSelect" class="form-label">Store Name</label>
                                                <select class="form-select" id="storeSelect">
                                                    <option value="">Select a Store</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="giftSelect" class="form-label">Gift Name</label>
                                                <select class="form-select" id="giftSelect" disabled>
                                                    <option value="">Select a Gift</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div id="imeiTableContainer" style="display: none;">
                                            <h5>IMEI Records</h5>
                                            <table id="imeiTable" class="table table-striped nowrap" style="width:100%">
                                                <thead>
                                                    <tr>
                                                        <th>Model</th>
                                                        <th>IMEI Number</th>
                                                        <th>Gift Name</th>
                                                        <th>Store Name</th>
                                                        <th>Zone</th>
                                                        <th>Verify Status</th>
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

            let imeiTable;

            // Initialize
            $(document).ready(function () {
                loadStoreNames();
                loadGiftNames(); // Load all gifts initially
                initializeTable();
            });

            // Load store names into dropdown
            async function loadStoreNames() {
                try {
                    const response = await fetch('./API/api_fetch_store_names.php');
                    const result = await response.json();

                    if (result.status === 'success') {
                        const select = document.getElementById('storeSelect');
                        result.data.forEach(store => {
                            const option = document.createElement('option');
                            option.value = store;
                            option.textContent = store;
                            select.appendChild(option);
                        });
                    } else {
                        showAlert('Failed to load store names', 'danger');
                    }
                } catch (error) {
                    console.error('Error loading store names:', error);
                    showAlert('Error loading store names', 'danger');
                }
            }

            // Load gift names into dropdown based on selected store
            async function loadGiftNames(storeName = '') {
                try {
                    const response = await fetch(`./API/api_fetch_gift_names_for_imei.php?store_name=${encodeURIComponent(storeName)}`);
                    const result = await response.json();

                    if (result.status === 'success') {
                        const select = document.getElementById('giftSelect');
                        select.innerHTML = '<option value="">Select a Gift</option>';
                        result.data.forEach(data => {
                            const option = document.createElement('option');
                            option.value = data;
                            option.textContent = data;
                            select.appendChild(option);
                        });
                        select.disabled = false;
                    } else {
                        showAlert('Failed to load gift names', 'danger');
                    }
                } catch (error) {
                    console.error('Error loading gift names:', error);
                    showAlert('Error loading gift names', 'danger');
                }
            }

            // Initialize DataTable
            function initializeTable() {
                imeiTable = $('#imeiTable').DataTable({
                    responsive: true,
                    pageLength: 25,
                    columns: [
                        { data: 'model' },
                        { data: 'imei_no' },
                        { data: 'gift_name' },
                        { data: 'store_name' },
                        { data: 'zone' },
                        { data: 'verify_status' },
                        {
                            data: null,
                            orderable: false,
                            searchable: false,
                            render: function(data, type, row) {
                                return `<button class="btn btn-sm btn-primary edit-btn" data-id="${row.id}" data-imei="${row.imei_no}" data-gift="${row.gift_name}">Edit Gift</button>`;
                            }
                        }
                    ]
                });
            }

            // Handle store selection change
            document.getElementById('storeSelect').addEventListener('change', function() {
                const selectedStore = this.value;
                if (selectedStore) {
                    loadGiftNames(selectedStore);
                } else {
                    loadGiftNames(); // Load all gifts when no store is selected
                    document.getElementById('imeiTableContainer').style.display = 'none';
                }
            });

            // Handle gift selection change
            document.getElementById('giftSelect').addEventListener('change', function() {
                const selectedGift = this.value;
                const selectedStore = document.getElementById('storeSelect').value;
                if (selectedGift || selectedStore) {
                    loadImeiRecords(selectedGift, selectedStore);
                } else {
                    document.getElementById('imeiTableContainer').style.display = 'none';
                }
            });

            // Handle store selection change for IMEI loading
            document.getElementById('storeSelect').addEventListener('change', function() {
                const selectedStore = this.value;
                const selectedGift = document.getElementById('giftSelect').value;
                if (selectedStore || selectedGift) {
                    loadImeiRecords(selectedGift, selectedStore);
                } else {
                    document.getElementById('imeiTableContainer').style.display = 'none';
                }
            });

            // Load IMEI records for selected gift and store
            async function loadImeiRecords(giftName, storeName) {
                try {
                    showLoader();

                    const response = await fetch('./API/api_fetch_imeis_by_gift.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ gift_name: giftName, store_name: storeName })
                    });
                    const result = await response.json();

                    if (result.status === 'success') {
                        // Clear and reload table
                        imeiTable.clear();
                        if (result.data.length > 0) {
                            imeiTable.rows.add(result.data);
                            document.getElementById('imeiTableContainer').style.display = 'block';
                        } else {
                            document.getElementById('imeiTableContainer').style.display = 'none';
                            showAlert('No IMEI records found for this gift', 'info');
                        }
                        imeiTable.draw();
                    } else {
                        showAlert(result.message || 'Failed to load IMEI records', 'danger');
                        document.getElementById('imeiTableContainer').style.display = 'none';
                    }

                    hideLoader();
                } catch (error) {
                    console.error('Error loading IMEI records:', error);
                    showAlert('Error loading IMEI records', 'danger');
                    hideLoader();
                    document.getElementById('imeiTableContainer').style.display = 'none';
                }
            }

            // Handle edit button click
            $(document).on('click', '.edit-btn', function() {
                const id = $(this).data('id');
                const imei = $(this).data('imei');
                const currentGift = $(this).data('gift');
                openEditModal(id, imei, currentGift);
            });

            // Open edit modal
            function openEditModal(id, imei, currentGift) {
                // Create modal HTML
                const modalHtml = `
                    <div class="modal fade" id="editGiftModal" tabindex="-1" aria-labelledby="editGiftModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="editGiftModalLabel">Edit Gift for IMEI: ${imei}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label for="newGiftSelect" class="form-label">Select New Gift</label>
                                        <select class="form-select" id="newGiftSelect">
                                            <option value="">Select a Gift</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="verifyStatusSelect" class="form-label">Verify Status</label>
                                        <select class="form-select" id="verifyStatusSelect">
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="button" class="btn btn-primary" id="saveGiftBtn">Save Changes</button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;

                // Remove existing modal if any
                $('#editGiftModal').remove();

                // Append modal to body
                $('body').append(modalHtml);

                // Load gift names
                loadGiftNamesForModal();

                // Show modal
                const modal = new bootstrap.Modal(document.getElementById('editGiftModal'));
                modal.show();

                // Handle save button click
                document.getElementById('saveGiftBtn').addEventListener('click', function() {
                    const newGift = document.getElementById('newGiftSelect').value;
                    const verifyStatus = document.getElementById('verifyStatusSelect').value;
                    if (newGift && newGift !== currentGift) {
                        updateGift(id, imei, newGift, verifyStatus, modal);
                    } else if (newGift === currentGift) {
                        showAlert('Please select a different gift', 'warning');
                    } else {
                        showAlert('Please select a gift', 'warning');
                    }
                });
            }

            // Load gift names for modal
            async function loadGiftNamesForModal() {
                try {
                    const response = await fetch('./API/api_fetch_gift_names.php');
                    const result = await response.json();

                    if (result.status === 'success') {
                        const select = document.getElementById('newGiftSelect');
                        select.innerHTML = '<option value="">Select a Gift</option>';
                        result.data.forEach(gift => {
                            const option = document.createElement('option');
                            option.value = gift.gift_name;
                            option.textContent = gift.gift_name;
                            select.appendChild(option);
                        });
                    } else {
                        showAlert('Failed to load gift names', 'danger');
                    }
                } catch (error) {
                    console.error('Error loading gift names:', error);
                    showAlert('Error loading gift names', 'danger');
                }
            }

            // Update gift for IMEI
            async function updateGift(id, imei, newGift, verifyStatus, modal) {
                try {
                    showLoader();

                    const response = await fetch('./API/api_update_imei_gift.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ id: id, imei_no: imei, gift_name: newGift, verify_status: verifyStatus })
                    });
                    const result = await response.json();

                    if (result.status === 'success') {
                        showAlert('Gift and verify status updated successfully', 'success');
                        modal.hide();
                        // Reload current IMEI records
                        const selectedGift = document.getElementById('giftSelect').value;
                        const selectedStore = document.getElementById('storeSelect').value;
                        loadImeiRecords(selectedGift, selectedStore);
                    } else {
                        showAlert(result.message || 'Failed to update gift', 'danger');
                    }

                    hideLoader();
                } catch (error) {
                    console.error('Error updating gift:', error);
                    showAlert('Error updating gift', 'danger');
                    hideLoader();
                }
            }
        </script>
    </body>
</html>