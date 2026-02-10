<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) 
{
    header('Location: pages-login.php');
    exit();
}

include 'init.php'; // Adjust the path as necessary

// Include necessary PhpSpreadsheet files
require 'vendor/autoload.php';

 $query = "SELECT gift_name FROM fan_club_gift_price_details";
    $result = $conn->query($query);
    // $row = $result->fetch_assoc();
    
    $events = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $events[] = $row;
    }
}
 
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light" data-menu-color="brand" data-topbar-color="light">
    <head>
        <meta charset="utf-8" />
        <title>IMEI Add | Dashtrap Admin</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
        <meta content="Myra Studio" name="author" />

        <!-- App favicon -->
        <link rel="shortcut icon" href="assets/images/favicon.ico">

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
                                <div class="col-lg-12">
                                    <h4 class="page-title mb-0">Add New IMEI</h4>
                                </div>
                            </div>
                        </div>
                        <!-- end page title -->

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="header-title">Add New IMEI</h4>
                                        <p class="sub-header">"Add New IMEI" form allows adding a new IMEI to the database after add user can participate in Lucky draw with this IMEI.</p>

                                        <form id="imeiForm" class="needs-validation" novalidate>
                                            <div class="mb-3">
                                                <label for="imei_no" class="form-label">IMEI Number</label>
                                                <input type="number" class="form-control" id="imei_no" name="imei_no" placeholder="Enter IMEI Number" required oninput="this.value = this.value.slice(0,15)">
                                                <div class="invalid-feedback">
                                                    Please provide a valid IMEI number.
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label for="model" class="form-label">Phone Model</label>
                                                <div class="input-group">
                                                    <span class="input-group-text" id="inputGroupPrepend">Model</span>
                                                    <input type="text" class="form-control" id="model" name="model" 
                                                        placeholder="Please Enter Phone Model" aria-describedby="inputGroupPrepend" required>
                                                    <div class="invalid-feedback">
                                                        Please enter a phone model.
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label for="gift_name" class="form-label">Gift Name</label>
                                                <div class="input-group">
                                                    <span class="input-group-text" id="inputGroupPrepend">Gift Name</span>
                                                    <!--<input type="text" class="form-control" id="gift_name" name="gift_name" -->
                                                    <!--    placeholder="Please Enter Gift Name" aria-describedby="inputGroupPrepend" required>-->
                                                    <select class="form-control" id="gift_name" name="gift_name" required>
                                                         <option value="">Select Gift Name</option>
                                                        <?php 
                                                        foreach($events as $gift)
                                                        { ?>
                                                    <option value="<?php echo $gift['gift_name'] ?>"> <?php echo $gift['gift_name'] ?></option>
                                                       <?php }
                                                    ?>
                                                </select>
                                                    <div class="invalid-feedback">
                                                        Please enter a gift name.
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label" for="verify_status">Verification Status</label>
                                                <select class="form-control" id="verify_status" name="verify_status" required>
                                                    <option value="">Select Verification Status</option>
                                                    <option value="YES">Yes</option>
                                                    <option value="NO">No</option>
                                                </select>
                                                <div class="invalid-feedback">
                                                    Please select a verification status.
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label for="store_name" class="form-label">Store Name</label>
                                                <input type="text" class="form-control" id="store_name" name="store_name" placeholder="Enter Store Name">
                                            </div>

                                            <div class="mb-3">
                                                <label for="zone" class="form-label">Zone</label>
                                                <input type="text" class="form-control" id="zone" name="zone" placeholder="Enter Zone">
                                            </div>

                                            <button class="btn btn-primary" type="submit">Submit form</button>
                                        </form>
                                                        
                                    </div> <!-- end card-body-->
                                </div> <!-- end card-->
                            </div> <!-- end col-->
                        </div>
                        <!-- end row -->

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

        <!-- Form handling script -->
        <script>
        document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('imeiForm');
    
    // Create a Bootstrap alert container
    let alertContainer = document.createElement('div');
    alertContainer.className = 'alert-container mt-3';
    alertContainer.style.display = 'none';
    form.appendChild(alertContainer);

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Check form validation
        if (!form.checkValidity()) {
            e.stopPropagation();
            form.classList.add('was-validated');
            return;
        }

        const submitButton = form.querySelector('button[type="submit"]');
        submitButton.disabled = true;
        submitButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Submitting...';
        
        const formData = new FormData(form);
        
        fetch('./API/api_single_imei_add.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            alertContainer.style.display = 'block';
            
            if (data.success) {
                // Create success alert with more details
                alertContainer.innerHTML = `
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Success!</strong> ${data.message || 'IMEI has been successfully added to the database.'}
                        <ul class="mb-0 mt-2">
                            <li>IMEI: ${formData.get('imei_no')}</li>
                            <li>Model: ${formData.get('model')}</li>
                            <li>Gift: ${formData.get('gift_name')}</li>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `;
                form.reset();
                form.classList.remove('was-validated');
            } else {
                // Create error alert with detailed message
                alertContainer.innerHTML = `
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Error!</strong> ${data.message || 'Failed to add IMEI. Please check the details and try again.'}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `;
            }
        })
        .catch(error => {
            alertContainer.style.display = 'block';
            alertContainer.innerHTML = `
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>System Error!</strong> An unexpected error occurred. Please try again or contact support.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            `;
        })
        .finally(() => {
            submitButton.disabled = false;
            submitButton.innerHTML = 'Submit form';
            // Remove the automatic timeout for message disappearance
            // Let user dismiss the message manually
        });
    });

    // Reset validation state when form is cleared
    // form.addEventListener('reset', function() {
    //     form.classList.remove('was-validated');
    //     alertContainer.style.display = 'none';
    // });
});
        </script>
    </body>
</html>