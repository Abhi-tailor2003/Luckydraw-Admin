<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: pages-login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light" data-menu-color="brand" data-topbar-color="light">

<head>
    <meta charset="utf-8" />
    <title>Gift Shuffling Management | Dashtrap Admin</title>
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
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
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

        .edit-input {
            width: 80px;
            padding: 4px 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
        }

        .edit-buttons {
            display: inline-block;
            margin-left: 5px;
        }

        .edit-buttons button {
            padding: 2px 6px;
            margin: 0 2px;
            font-size: 12px;
        }

        .mt-btn-15 {
            margin: 0px 15px;
        }

        .light-yellow-bg {
            background-color: #e3d88d !important;
            color: #000 !important;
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
        <?php include 'side_nav.php'; ?>

        <!-- Start Page Content -->
        <div class="page-content">
            <!-- Topbar Start -->
            <?php include 'top_bar.php'; ?>
            <!-- Topbar End -->

            <div class="px-3">
                <div class="container-fluid">
                    <!-- Page Title -->
                    <div class="py-3 py-lg-4">
                        <div class="row">
                            <div class="col-lg-12">
                                <h4 class="page-title mb-0">Gift Shuffling Management</h4>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="header-title">Add New Gift Shuffling</h4>
                                    <p class="sub-header">Add gift Shuffling details</p>

                                    <form id="giftCountForm" novalidate>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <label for="giftName" class="form-label">Gift Name</label>
                                                <select class="form-control" id="giftName" name="gift_name" required>
                                                    <option value="">Select Gift</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="giftLimit" class="form-label">Gift Limit</label>
                                                <input type="number" class="form-control" id="giftLimit" name="gift_limit" min="0" required />
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary mt-3" id="addGiftCountBtn">Add Gift Count</button>
                                    </form>

                                    <hr>

                                    <h4 class="header-title">Gift Count List</h4>
                                    <table id="giftCountTable" class="table table-striped nowrap" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Gift Name</th>
                                                <th>Gift Limit</th>
                                                <th>Gift Availed</th>
                                                <th>Today's Gift</th>
                                                <th>Total Gift Registred</th>
                                                <th>Total Gift Claimed</th>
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
                                <div>
                                    <script>
                                        document.write(new Date().getFullYear())
                                    </script> © Dashtrap
                                </div>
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

            // Load gift names for dropdown
            async function loadGiftNames() {
                try {
                    const response = await fetch('./API/api_fetch_gift_names.php');
                    const result = await response.json();
                    if (result.status === 'success') {
                        const select = document.getElementById('giftName');
                        result.data.forEach(gift => {
                            const option = document.createElement('option');
                            option.value = gift.gift_name;
                            option.textContent = gift.gift_name;
                            select.appendChild(option);
                        });
                    }
                } catch (error) {
                    console.error('Error loading gift names:', error);
                }
            }

            // Initialize DataTable
            $(document).ready(function() {
                loadGiftNames();

                table = $('#giftCountTable').DataTable({
                    ajax: {
                        url: './API/api_gift_count.php',
                        dataSrc: 'data'
                    },
                    columns: [{
                            data: 'id'
                        },
                        {
                            data: 'gift_name'
                        },
                        {
                            data: 'gift_limit',
                            render: function(data, type, row, meta) {
                                if (type === 'display') {
                                    return '<span class="gift-limit-display" data-id="' + row.id + '">' + data + '</span>';
                                }
                                return data;
                            }
                        },
                        {
                            data: 'gift_avail'
                        },
                        {
                            data: 'gift_available',
                            className: 'light-yellow-bg'
                        },
                        {
                            data: 'gift_registered',
                            className: 'light-yellow-bg'
                        },
                        {
                            data: 'gift_claimed',
                            className: 'light-yellow-bg'
                        },
                        {
                            data: null,
                            render: function(data, type, row) {
                                return '<button class="btn btn-primary btn-sm mt-btn-15 edit-btn" data-id="' + row.id + '"><i class="mdi mdi-pencil"></i> Edit</button>' + '<button class="btn btn-danger btn-sm delete-btn" data-id="' + row.id + '"><i class="mdi mdi-delete"></i> Delete</button>';
                            }
                        }
                    ]
                });
            });

            // Submit Gift Count Form
            document.getElementById('giftCountForm').addEventListener('submit', async (e) => {
                e.preventDefault();

                const form = e.target;
                if (!form.checkValidity()) {
                    e.stopPropagation();
                    form.classList.add('was-validated');
                    return;
                }

                const formData = new FormData(form);

                try {
                    showLoader();

                    const response = await fetch('./API/api_gift_count.php', {
                        method: 'POST',
                        body: formData
                    });

                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }

                    const result = await response.json();

                    if (result.status === 'success') {
                        showAlert(result.message, 'success');
                        form.reset();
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

            // Delete Gift Count Function
            async function deleteGiftCount(id) {
                if (!confirm('Are you sure you want to delete this gift count record?')) {
                    return;
                }

                try {
                    showLoader();

                    const response = await fetch('./API/api_gift_count.php?id=' + encodeURIComponent(id), {
                        method: 'DELETE'
                    });

                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }

                    const result = await response.json();

                    if (result.status === 'success') {
                        showAlert(result.message, 'success');
                        table.ajax.reload();
                    } else {
                        showAlert(result.message || 'Delete operation failed', 'danger');
                    }

                    hideLoader();
                } catch (error) {
                    console.error('Error:', error);
                    showAlert('Error processing delete request', 'danger');
                    hideLoader();
                }
            }

            // Edit Gift Count Function
            async function editGiftCount(id, newLimit) {
                try {
                    showLoader();

                    const response = await fetch('./API/api_gift_count.php', {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            id: id,
                            gift_limit: parseInt(newLimit)
                        })
                    });

                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }

                    const result = await response.json();

                    if (result.status === 'success') {
                        showAlert(result.message, 'success');
                        table.ajax.reload();
                    } else {
                        showAlert(result.message || 'Edit operation failed', 'danger');
                    }

                    hideLoader();
                } catch (error) {
                    console.error('Error:', error);
                    showAlert('Error processing edit request', 'danger');
                    hideLoader();
                }
            }

            // Event delegation for delete buttons
            $(document).on('click', '.delete-btn', function() {
                const id = $(this).data('id');
                deleteGiftCount(id);
            });

            // Event delegation for edit buttons
            $(document).on('click', '.edit-btn', function() {
                const id = $(this).data('id');
                const $display = $(`.gift-limit-display[data-id="${id}"]`);
                const currentValue = $display.text();

                // Replace display with input
                $display.replaceWith(`
                    <div class="edit-container" data-id="${id}">
                        <input type="number" class="edit-input" value="${currentValue}" min="0" data-original="${currentValue}">
                        <div class="edit-buttons">
                            <button class="btn btn-success btn-sm save-edit" data-id="${id}">Save</button>
                            <button class="btn btn-secondary btn-sm cancel-edit" data-id="${id}">Cancel</button>
                        </div>
                    </div>
                `);

                // Focus on the input
                $(`.edit-container[data-id="${id}"] .edit-input`).focus();
            });

            // Event delegation for save edit buttons
            $(document).on('click', '.save-edit', function() {
                const id = $(this).data('id');
                const $container = $(`.edit-container[data-id="${id}"]`);
                const newValue = $container.find('.edit-input').val();

                if (newValue !== '' && !isNaN(newValue)) {
                    editGiftCount(id, newValue);
                } else {
                    showAlert('Please enter a valid number', 'danger');
                }
            });

            // Event delegation for cancel edit buttons
            $(document).on('click', '.cancel-edit', function() {
                const id = $(this).data('id');
                const $container = $(`.edit-container[data-id="${id}"]`);
                const originalValue = $container.find('.edit-input').data('original');

                $container.replaceWith(`<span class="gift-limit-display" data-id="${id}">${originalValue}</span>`);
            });

            // Handle Enter key in edit input
            $(document).on('keypress', '.edit-input', function(e) {
                if (e.which === 13) { // Enter key
                    const id = $(this).closest('.edit-container').data('id');
                    const newValue = $(this).val();

                    if (newValue !== '' && !isNaN(newValue)) {
                        editGiftCount(id, newValue);
                    } else {
                        showAlert('Please enter a valid number', 'danger');
                    }
                }
            });
        </script>
</body>

</html>