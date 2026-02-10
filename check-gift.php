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
        <title>Check Gift | Dashtrap</title>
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
                                    <h4 class="page-title mb-0">Gift check form</h4>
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
                                        <h4 class="header-title">Check Customer Gift</h4>
                                        <p class="sub-header">
                                            User can check customer gift earn in Luckydraw.
                                        </p>
                                        <form id="imeiForm"  class="row row-cols-lg-auto g-8 align-items-center">
                                            <div class="col-12">
                                                <label for="giftType">Select Gift Type</label>
                                                <select class="form-control" id="giftType" name="giftType" style="appearance: auto; background-image: url('data:image/svg+xml;charset=UTF-8,%3csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 24 24%22 fill=%22none%22 stroke=%22currentColor%22 stroke-width=%222%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22%3e%3cpolyline points=%226,9 12,15 18,9%22%3e%3c/polyline%3e%3c/svg%3e'); background-repeat: no-repeat; background-position: right 0.75rem center; background-size: 1rem; padding-right: 2.5rem;">
                                                    <option value="diwali">Diwali Gift</option>
                                                    <option value="navratri">Navratri Gift</option>
                                                </select>
                                            </div>
                                            <div class="col-12 mt-4">
                                                <label for="IMEI" class="visually-hidden">imeiNo</label>
                                                <input type="number" class="form-control" id="imei" name="imei" placeholder="Please Enter IMEI" oninput="this.value = this.value.slice(0,15)">
                                            </div>
                                            <br>
                                            <br>
                                            <button type="submit" class="btn btn-primary mt-4">Check Gift</button>
                                        </form>
                                        <br>
                                        <br>
                                        <div id="resultContainer"></div>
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
            document.getElementById('imeiForm').addEventListener('submit', function(e) 
            {
              e.preventDefault();
        
              const imeiNo = document.getElementById('imei').value;
        
             if (!imeiNo) 
             {
               resultContainer.textContent = "Please enter an IMEI number.";
               return;
             }
        
        // Create FormData object
        const formData = new FormData();
        formData.append('imei', imeiNo);
        const giftType = document.getElementById('giftType').value;
        formData.append('gift_type', giftType);
        
        // Use fetch with POST method
        fetch('./API/api_check_gift.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(result => {
            
            const container = document.getElementById('resultContainer');
            
            if (result.success) {
                // Create table
                let tableHtml = `
                    <table class="table w-100 nowrap" style="width:100%">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Number</th>
                                <th>IMEI Number</th>
                                <th>Gift Detail</th>
                                <th>Verify Status</th>
                            </tr>
                        </thead>
                        <tbody>
                `;
                
                result.data.forEach(row => {
                    tableHtml += `
                        <tr>
                            <td>${row.name}</td>
                            <td>${row.number}</td>
                            <td>${row.imei_no}</td>
                            <td>${row.gift_detail}</td>
                            <td>${row.verify_status}</td>
                        </tr>
                    `;
                });
                
                tableHtml += `</tbody></table>`;
                container.innerHTML = tableHtml;
            } 
            else 
            {
                container.innerHTML = `<p style="color: red;">${result.message}</p>`;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('resultContainer').innerHTML = 
                '<p style="color: red;">this imei has no gift in the lucky draw.</p>';
        });
    });
    </script>

            
        
        
        
    </body>
</html>