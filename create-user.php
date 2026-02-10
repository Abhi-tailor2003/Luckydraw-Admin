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
        <title>Create User | Dashboard</title>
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
    <style>
     .error-message {
            color: red;
            text-align: center;
            margin-top: 10px;
        }
    </style>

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
                                    <h4 class="page-title mb-0">Create User Page</h4>
                                </div>
                               
                            </div>
                        </div>
                        <!-- end page title -->

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="header-title">Add New User</h4>
                                        <p class="sub-header">"Create New User" form allows adding a new user with options to set view and update permissions.</p>

                                        <form id="CreateUserForm" class="needs-validation" novalidate>
                                            <div class="mb-3">
                                                <label for="validationCustom01" class="form-label">Name</label>
                                                <input type="text" class="form-control"  id="fname" name="fname"  placeholder="Name"  required>
                                                <div class="valid-feedback">
                                                    Looks good!
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label for="validationCustomUsername" class="form-label">Username</label>
                                                <div class="input-group">
                                                    <span class="input-group-text" id="inputGroupPrepend">BBG ID</span>
                                                    <input type="text" class="form-control"  id="username" name="username" placeholder="Please Enter Your BBG ID" aria-describedby="inputGroupPrepend"
                                                        required>
                                                    <div class="invalid-feedback">
                                                        Please choose a username.
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label for="validationCustom03" class="form-label">Password</label>
                                                <input type="text" class="form-control"  id="password"  name="password"  placeholder="Create Your Password" required>
                                                <div class="invalid-feedback">
                                                    Please provide a valid Password.
                                                </div>
                                            </div>
                                           
                                                <div class="mb-3">
                                                <div>
                                                    <label class="form-label" for="select-code-language">Permissions</label>
                                                    <select class="form-control"  id="permission" name="permission"  placeholder="Select a permissions...">
                                                        <option value="Admin">admin</option>
                                                        <option value="Viewer">viewer</option>
                                                       
                                                    </select>
                                                </div>
                                                </div>

                                                
                                           
                                            <button class="btn btn-primary" type="submit">Submit form</button>
                                        </form>
                                        <div id="message"></div>
                                        
                                        
                                            <script>
                                                    document.getElementById('CreateUserForm').addEventListener('submit', async (e) => {
                                                        e.preventDefault();
                                                        // const formData = new FormData(e.target);
                                                        // console.log(formData);
                                                        
                                                        const formData = new FormData(e.target);
                                                        const values = Object.fromEntries(formData.entries());
                                                        // console.log(values.fname);
                                                        // console.log(values.username);
                                                        // console.log(values.password);
                                                        // console.log(values.permission);
                                                        // console.log(values.zone);
                                                        // Basic client-side validation
                                                        if (!values.fname || !values.username || !values.password || !values.permission)
                                                        {
                                                            //alert('All fields are required.');
                                                            return;
                                                        }
                                                        
                                                        const response = await fetch('./API/create_user.php', {
                                                            method: 'POST',
                                                            body: formData
                                                        });
                                            
                                                        const result = await response.json();
                                                       // alert(result.message);
                                                        const messageDiv = document.getElementById('message');
                                                        if (result.status === 'success') 
                                                            {
                                                                messageDiv.style.color = 'green';
                                                                messageDiv.textContent = result.message;
                                                                e.target.reset(); // Clear form    
                                                                document.getElementById('CreateUserForm').classList.remove('was-validated');
                                                            } 
                                                            else 
                                                            {
                                                                messageDiv.style.color = 'red';
                                                                if (result.errors) 
                                                                {
                                                                    // Display validation errors
                                                                    messageDiv.textContent = Object.values(result.errors).join(', ');
                                                                } 
                                                                
                                                                else 
                                                                {
                                                                    messageDiv.textContent = result.message;
                                                                }
                                                            }
                                                        

                                                    });
                                            </script>
                                                                                    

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
        <!-- App js -->
        <script src="assets/js/vendor.min.js"></script>
        <script src="assets/js/app.js"></script>

        <!-- Validation Demo js-->
        <script src="assets/js/pages/form-validation.js"></script>
      
    </body>
</html>