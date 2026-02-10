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
        <title>IMEI Check| Dashboard</title>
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
        .success-animation {
            display: none;
            color: green;
        }
        .error-animation {
            display: none;
            color: red;
        }
    </style>

    <body>

           <!-- Begin page -->
    <div class="layout-wrapper">
     
     <?php include 'side_nav.php';?>
         <!-- ========== Left Sidebar ========== -->
 
 <!-- ============================================================== -->
 <!-- Start Page Content here -->
 <!-- ============================================================== -->
 
         <div class="page-content">
 
             <!-- ========== Topbar Start ========== -->
             <?php include 'top_bar.php';?>

                <div class="px-3">

                    <!-- Start Content-->
                    <div class="container-fluid">
                        
                        <!-- start page title -->
                        <div class="py-3 py-lg-4">
                            <div class="row">
                                <div class="col-lg-6">
                                    <h4 class="page-title mb-0">Search Form</h4>
                                </div>
                                <div class="col-lg-6">
                                   <div class="d-none d-lg-block">
                                    <ol class="breadcrumb m-0 float-end">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Forms</a></li>
                                        <li class="breadcrumb-item active">Form Elements</li>
                                    </ol>
                                   </div>
                                </div>
                            </div>
                        </div>
                        <!-- end page title -->

                        <!-- Inline Form -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="header-title">Check IMEI form</h4>
                                        <p class="sub-header">
                                            User can check is IMEI available in Database.
                                        </p>
                                        <form id="imeiform" class="row row-cols-lg-auto g-8 align-items-center">
                                            
                                            <div class="col-12">
                                               
                                                <input type="number" class="form-control" id="imei" name ="imei"placeholder="Please Enter IMEI" oninput="this.value = this.value.slice(0,15)">
                                            </div>
                                            <br>
                                            <br>
                                            <button type="submit" class="btn btn-primary">Check IMEI</button>
                                        </form>
                                        <br>
                                        <br>
                                    <div id="dataview"></div>
                                     <div id="successAnimation" class="success-animation">🎉 IMEI Found in Database !</div>
                                     <div id="errorAnimation" class="error-animation">❌ IMEI Not Found in Database! Please add IMEI  .</div>
                                    </div>
                                </div>
                            </div>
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

        <!-- App js -->
        <script src="assets/js/vendor.min.js"></script>
        <script src="assets/js/app.js"></script>
        
        <script>
        const form = document.getElementById('imeiform');
        const responseMessage = document.getElementById('dataview');
        const successAnimation = document.getElementById('successAnimation');
        const errorAnimation = document.getElementById('errorAnimation');

         // Clear previous results
            responseMessage.textContent = '';
            successAnimation.style.display = 'none';
            errorAnimation.style.display = 'none';


         form.addEventListener('submit', function(event) {
            event.preventDefault(); // Prevent default form submission


            const formData = new FormData(form);

            // Send POST request to the API
            fetch('./API/api_imei_check.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
        //         .then(data => {
        //             // Display response message
        //             responseMessage.textContent = data.message;
        //             responseMessage.style.color = data.success ? 'red' : 'green';
        //         })
                   .then(data => {
                    if (data.status === "success") {
                        successAnimation.style.display = 'block';
                       // responseMessage.textContent = `IMEI Found: ${data.data.imei_no}`;
                    } else {
                        errorAnimation.style.display = 'block';
                       // responseMessage.textContent = data.message;
                    }
                })
        
        
                .catch(error => {
                    responseMessage.textContent = 'Error: ' + error.message;
                    responseMessage.style.color = 'red';
                });
         });
        
    </script>
        
        
    </body>
</html>