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
        <title>Budget Management | Dashtrap Admin</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
        <meta content="Myra Studio" name="author" />

        <!-- App favicon -->
        <link rel="shortcut icon" href="assets/images/favicon.ico">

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
                                    <h4 class="page-title mb-0">Budget Management</h4>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-6">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="header-title">Total Budget</h4>
                                        <p class="sub-header">View and update the total budget amount</p>

                                        <div class="mb-3">
                                            <label for="currentBudget" class="form-label">Current Budget (₹)</label>
                                            <input type="text" class="form-control" id="currentBudget" readonly />
                                        </div>

                                        <form id="budgetForm" novalidate>
                                            <div class="mb-3">
                                                <label for="newBudget" class="form-label">New Budget Amount (₹)</label>
                                                <input type="number" class="form-control" id="newBudget" name="total_budget" min="0" step="0.01" required />
                                            </div>
                                            <button type="submit" class="btn btn-primary" id="updateBudgetBtn">Update Budget</button>
                                        </form>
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

        <!-- Vendor js -->
        <script src="assets/js/vendor.min.js"></script>
        <script src="assets/js/app.js"></script>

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

            // Load current budget on page load
            document.addEventListener('DOMContentLoaded', function() {
                loadBudget();
            });

            // Load budget
            async function loadBudget() {
                try {
                    showLoader();
                    const response = await fetch('./API/api_budget.php');
                    const result = await response.json();

                    if (result.status === 'success') {
                        document.getElementById('currentBudget').value = result.data.total_budget || '0';
                        document.getElementById('newBudget').value = result.data.total_budget || '';
                    } else {
                        showAlert('Failed to load budget', 'danger');
                    }
                    hideLoader();
                } catch (error) {
                    console.error('Error:', error);
                    showAlert('Error loading budget', 'danger');
                    hideLoader();
                }
            }

            // Submit Budget Form
            document.getElementById('budgetForm').addEventListener('submit', async (e) => {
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

                    const response = await fetch('./API/api_budget.php', {
                        method: 'POST',
                        body: formData
                    });

                    const result = await response.json();

                    if (result.status === 'success') {
                        showAlert(result.message, 'success');
                        loadBudget(); // Reload budget
                    } else {
                        showAlert(result.message || 'Update failed', 'danger');
                    }

                    hideLoader();
                } catch (error) {
                    console.error('Error:', error);
                    showAlert('Error updating budget', 'danger');
                    hideLoader();
                }
            });
        </script>
    </body>
</html>
