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
        <title>claim Message | Dashboard</title>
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
                                <div class="col-lg-6">
                                    <h4 class="page-title mb-0">Claim Message Tab</h4>
                                </div>
                                <div class="col-lg-6">
                                   <div class="d-none d-lg-block">
                                    <ol class="breadcrumb m-0 float-end">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);"> Message Update</a></li>
                                        <li class="breadcrumb-item active">Dashboard</li>
                                    </ol>
                                   </div>
                                </div>
                            </div>
                        </div>
                        <!-- end page title -->
                        
                            
                        
                        <div class="row">
                            <div class="col-xl-1">
                            </div> 

                            <div class="col-xl-10">
                                <div class="card">
                                    
                                    <div class="card-body" >
                                        <h4 class="header-title">Last Message Used</h4>
                                        <p class="sub-header">We can edit message used in Luckydraw.</p>
                                        <div class="card-body">
                                        <ul id="messageList" class="list-group">
                                            <!--<li id="cc" class="list-group-item"><i class="mdi mdi-message-outline me-1"></i> Claim page Messenger</li>-->
                                        </ul> 
                                        </div>
                                        <br>
                                        <button type="button" class="btn btn-soft-success waves-effect waves-light" onclick="myFunction()"><i class="mdi mdi-rotate-45 mdi-account" ></i>  Edit </button>
                                    </div> <!-- end card-body -->

                                    <div class="row" style="display: none;" Id="form" style="text-align:center;"> 
                                        
                                                <div class="col-lg-3">
                                                    <div class="grid-container">
                                                        
                                                    </div>
                                                </div>
                                                        <div class="col-lg-6" >
                                                            <div class="grid-container">
                                                            <h4 class="header-title">Add New Message</h4>
                                                            <br>
                                                        <form id="updateForm" class="needs-validation" novalidate>
                                                                    
                                                                    <div class="form-floating mb-2">
                        
                                                                    <textarea class="form-control" placeholder="Leave a message here" name="message" id="message" style="height: 100px" ></textarea>
                                                                    <label for="floatingTextarea">Please Add your New Message Here</label>
                                                                    </div>
                                                                        
                                                                    <button class="btn btn-primary" type="submit">Submit form</button>
                                                        </form>
                                                        
                                                        <p id="responseMessage"></p>
                                                        <br>
                                                    </div>
                                                </div>
                                                <div class="col-lg-3">
                                                    <div class="grid-container">
                                                        
                                                    </div>
                                                </div>
                                            </div>

                                    </div>  
                                </div>    

                                </div> <!-- end card-->
                            </div> <!-- end col -->
                            <div class="col-xl-1"></div> 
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


        function myFunction() {
            var x = document.getElementById("form");
            if (x.style.display === "none") {
                x.style.display = "block flex";
                
            } else {
                x.style.display = "none";
            }
            }
         </script>
         <!---------------------------------------------------------  message get script   -->
    
      
        <script>
        // Fetch data from the API
        fetch('./API/api_claim_message.php')
            .then(response => response.json())
            .then(data => {
                const messageList = document.getElementById('messageList');

                // Loop through the data and create list items
                data.forEach(item => {
                    const li = document.createElement('li');
                    li.textContent =  `${item.claim_form_message}`;
                    messageList.appendChild(li);
                });
            })
            .catch(error => console.error('Error fetching data:', error));
    </script>
     <!---------------------------------------------------------   form submit script      -->
   <script>
        const form = document.getElementById('updateForm');
        const responseMessage = document.getElementById('responseMessage');

        form.addEventListener('submit', function(event) {
            event.preventDefault(); // Prevent default form submission


            const formData = new FormData(form);
            
            if (confirm('Are you sure you want to update old message')) 
                {

            // Send POST request to the API
            fetch('./API/api_update_claim_message.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    // Display response message
                    responseMessage.textContent = data.message;
                    responseMessage.style.color = data.success ? 'red' : 'green';
                })
                .catch(error => {
                    responseMessage.textContent = 'Error: ' + error.message;
                    responseMessage.style.color = 'red';
                });
                }
        });
    </script>
               

         
        
    </body>
</html>