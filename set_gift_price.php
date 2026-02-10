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
        <title>Gift Price Verification | Dashtrap Admin</title>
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
            .mt-btn-15{
                margin: 0px 15px;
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
                                    <h4 class="page-title mb-0">Gift Price Verification</h4>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">  
                                    <div class="card-body">
                                        <h4 class="header-title">Gift Price Verification Form</h4>
                                        <p class="sub-header">Set prices and verification status for gifts</p>

                                        <button id="addGiftBtn" class="btn btn-success mb-3">Add Gift</button>
                                        <table id="giftPriceTable" class="table table-striped nowrap" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Gift Name</th>
                                                    <th>Gift Price (₹)</th>
                                                    <th>Verification Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>

                                        <!-- Modal for Add/Edit Gift -->
                                        <div class="modal fade" id="giftModal" tabindex="-1" aria-labelledby="giftModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form id="giftForm" novalidate>
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="giftModalLabel">Add/Edit Gift</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <input type="hidden" id="giftId" name="id" />
                                                            <div class="mb-3">
                                                                <label for="giftName" class="form-label">Gift Name</label>
                                                                <select class="form-control" id="giftName" name="gift_name" required>
                                                                    <option value="">Select Gift</option>
                                                                </select>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="giftPrice" class="form-label">Gift Price (₹)</label>
                                                                <input type="number" class="form-control" id="giftPrice" name="gift_price" min="0" required />
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="verifyStatus" class="form-label">Verification Status</label>
                                                                <select class="form-control" id="verifyStatus" name="verify_status" required>
                                                                    <option value="">Select Status</option>
                                                                    <option value="YES">Yes</option>
                                                                    <option value="NO">No</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-primary" id="saveGiftBtn">Save</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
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

            let table;

            // Initialize DataTable
            $(document).ready(function () {
                // Populate gift dropdown
                function populateGiftDropdown() {
                    $.ajax({
                        url: './API/api_fetch_gift_names.php',
                        method: 'GET',
                        success: function(response) {
                            if (response.status === 'success') {
                                const giftSelect = $('#giftName');
                                giftSelect.empty();
                                giftSelect.append('<option value="">Select Gift</option>');
                                response.data.forEach(function(gift) {
                                    giftSelect.append(`<option value="${gift.gift_name}">${gift.gift_name}</option>`);
                                });
                            } else {
                                console.error('Failed to fetch gift names for dropdown');
                            }
                        },
                        error: function() {
                            console.error('Error fetching gift names for dropdown');
                        }
                    });
                }

                populateGiftDropdown();

                table = $('#giftPriceTable').DataTable({
                    ajax: {
                        url: './API/api_fetch_gift_names.php',
                        dataSrc: 'data'
                    },
                    columns: [
                        { data: 'id' },
                        { data: 'gift_name' },
                        { data: 'gift_price' },
                        { data: 'verification_status' },
                        {
                            data: 'id',
                            render: function (data, type, row) {
                                return `<button class="btn btn-sm btn-primary edit-btn" data-id="${data}">Edit</button>
                                        <button class="btn btn-sm btn-danger mt-btn-15 delete-btn" data-id="${data}">Delete</button>`; 
                            }
                        }
                    ]
                });
            });

            // Add Gift Button
            document.getElementById('addGiftBtn').addEventListener('click', function () {
                document.getElementById('giftForm').reset();
                document.getElementById('giftId').value = '';
                document.getElementById('giftModalLabel').textContent = 'Add Gift';
                new bootstrap.Modal(document.getElementById('giftModal')).show();
            });

            // Edit Button
            $('#giftPriceTable').on('click', '.edit-btn', function () {
                const id = $(this).data('id');
                const row = table.row($(this).parents('tr')).data();
                document.getElementById('giftId').value = row.id;
                // Set dropdown selected option to current gift_name
                $('#giftName').val(row.gift_name);
                document.getElementById('giftPrice').value = row.gift_price;
                document.getElementById('verifyStatus').value = row.verification_status;
                document.getElementById('giftModalLabel').textContent = 'Edit Gift';
                new bootstrap.Modal(document.getElementById('giftModal')).show();
            });

            // Delete Button
            $('#giftPriceTable').on('click', '.delete-btn', function () {
                const id = $(this).data('id');
                if (confirm('Are you sure you want to delete this gift?')) {
                    deleteGift(id);
                }
            });

            // Submit Gift Form
            document.getElementById('giftForm').addEventListener('submit', async (e) => {
                e.preventDefault();

                const form = e.target;
                if (!form.checkValidity()) {
                    e.stopPropagation();
                    form.classList.add('was-validated');
                    return;
                }

                const formData = new FormData(form);
                const isEdit = formData.get('id') !== '';

                if (!isEdit) {
                    // For add, send as arrays
                    const giftName = formData.get('gift_name');
                    const giftPrice = formData.get('gift_price');
                    const verifyStatus = formData.get('verify_status');
                    formData.delete('gift_name');
                    formData.delete('gift_price');
                    formData.delete('verify_status');
                    formData.append('gift_name[]', giftName);
                    formData.append('gift_price[]', giftPrice);
                    formData.append('verify_status[]', verifyStatus);
                }

                try {
                    showLoader();

                    const url = isEdit ? './API/api_edit_gift_price.php' : './API/api_submit_gift_prices.php';
                    const response = await fetch(url, {
                        method: 'POST',
                        body: formData
                    });

                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }

                    const result = await response.json();

                    if (result.status === 'success') {
                        showAlert(result.message, 'success');
                        bootstrap.Modal.getInstance(document.getElementById('giftModal')).hide();
                        table.ajax.reload();
                    } else {
                        showAlert(result.message || 'Operation failed', 'danger');
                    }

                    hideLoader();
                } catch (error) {
                    console.error('Error:', error);
                    showAlert('Error processing request', 'danger');
                    hideLoader();
                }
            });

            // Delete Gift
            async function deleteGift(id) {
                try {
                    showLoader();

                    const response = await fetch('./API/api_delete_gift_price.php', {
                        method: 'POST',
                        body: new URLSearchParams({ id: id })
                    });

                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }

                    const result = await response.json();

                    if (result.status === 'success') {
                        showAlert(result.message, 'success');
                        table.ajax.reload();
                    } else {
                        showAlert(result.message || 'Delete failed', 'danger');
                    }

                    hideLoader();
                } catch (error) {
                    console.error('Error:', error);
                    showAlert('Error deleting gift', 'danger');
                    hideLoader();
                }
            }
        </script>
    </body>
</html>