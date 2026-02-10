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
        <title>Update IMEI| Dashtrap Admin</title>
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
                                        <form id="imeiForm" class="row row-cols-lg-auto g-8 align-items-center">
                                            <div class="col-12">
                                                <label for="IMEI" class="visually-hidden">IMEI Number</label>
                                                <input type="number" class="form-control" id="imei" name="imei" placeholder="Please Enter IMEI" required maxlength="15" minlength="15" oninput="this.value = this.value.slice(0,15)">
                                            </div>
                                            <div class="col-12 mt-2">
                                                <button type="submit" class="btn btn-primary">Check Gift</button>
                                            </div>
                                        </form>
                                        <div id="resultContainer" class="mt-3"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end row -->
                    </div> <!-- container -->
                </div> <!-- content -->

                <!-- Edit Modal -->
                <div class="modal fade" id="editModal" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Gift Details</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" id="editRowIndex">
                                <div class="mb-3">
                                    <label class="form-label">Gift Detail</label>
                                    <select class="form-select" id="editGiftDetail" required>
                                        <option value="">Select Gift</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Verify Status</label>
                                    <select class="form-select" id="editVerifyStatus">
                                        <option value="YES">YES</option>
                                        <option value="NO">NO</option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="button" class="btn btn-primary" id="submitEdit">Update</button>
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
                                    <p class="mb-0">Design & Develop by <a href="#" target="_blank">BUBUGAO</a></p>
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
            document.addEventListener('DOMContentLoaded', function() {
                const imeiForm = document.getElementById('imeiForm');
                const resultContainer = document.getElementById('resultContainer');
                const editModal = new bootstrap.Modal(document.getElementById('editModal'));
                let globalData = []; 

                // Function to populate gift dropdown
                function populateGiftDropdown() {
                    fetch('./API/api_fetch_gift_names.php')
                        .then(response => response.json())
                        .then(data => {
                            if (data.status === 'success') {
                                const giftSelect = document.getElementById('editGiftDetail');
                                giftSelect.innerHTML = '<option value="">Select Gift</option>';
                                data.data.forEach(gift => {
                                    const option = document.createElement('option');
                                    option.value = gift.gift_name;
                                    option.textContent = gift.gift_name;
                                    giftSelect.appendChild(option);
                                });
                            } else {
                                console.error('Failed to fetch gift names for dropdown');
                            }
                        })
                        .catch(error => {
                            console.error('Error fetching gift names for dropdown:', error);
                        });
                }

                populateGiftDropdown();

            imeiForm.addEventListener('submit', function(e) {
                e.preventDefault();
        
                const imeiNo = document.getElementById('imei').value;
        
                if (!imeiNo) {
                    resultContainer.innerHTML = '<p style="color: red;">Please enter an IMEI number.</p>';
                    return;
                }
        
                // Create FormData object
                const formData = new FormData();
                formData.append('imei', imeiNo);
                formData.append('limit', 15); // Add limit parameter to restrict results to 15
        
                // Use fetch with POST method
                fetch('./API/api_get_gift_details.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        globalData = result.data;
                        let tableHtml = `
                            <table class="table w-100 nowrap" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Model Name</th>
                                        <th>IMEI Number</th>
                                        <th>Gift Detail</th>
                                        <th>Verify Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                        `;
                
                        result.data.forEach((row, index) => {
                            tableHtml += `
                                <tr>
                                    <td>${row.model}</td>
                                    <td>${row.imei_no}</td>
                                    <td>${row.gift_name}</td>
                                    <td>${row.verify_status}</td>
                                    <td>
                                        <button class="btn btn-sm btn-primary edit-btn" data-index="${index}">Edit</button>
                                    </td>
                                </tr>
                            `;
                        });
                
                        tableHtml += `</tbody></table>`;
                        resultContainer.innerHTML = tableHtml;
                
                        // Add event listeners to edit buttons
                        document.querySelectorAll('.edit-btn').forEach(btn => {
                            btn.addEventListener('click', function() {
                                const index = this.getAttribute('data-index');
                                const row = globalData[index];

                                    // Populate modal with current row data
                                    document.getElementById('editRowIndex').value = index;
                                    document.getElementById('editGiftDetail').value = row.gift_name;
                                    document.getElementById('editVerifyStatus').value = row.verify_status;

                                    // Show the modal
                                    editModal.show();
                                });
                            });
                        } 
                        else {
                            resultContainer.innerHTML = `<p style="color: red;">${result.message}</p>`;
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        resultContainer.innerHTML = 
                            '<p style="color: red;">An error occurred while fetching data.</p>';
                    });
                });
        
                document.getElementById('submitEdit').addEventListener('click', function() {
                    const index = document.getElementById('editRowIndex').value;
                    const newGiftDetail = document.getElementById('editGiftDetail').value;
                    const newVerifyStatus = document.getElementById('editVerifyStatus').value;

                    // Prepare data for API
                    const updateData = {
                        imei: globalData[index].imei_no,
                        gift_name: newGiftDetail,
                        verify_status: newVerifyStatus
                    };

                    // Send update to backend
                    fetch('./API/api_update_gift_details.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(updateData)
                    })
                    .then(response => response.json())
                    .then(result => {
                        if (result.success) {
                            // Update local data
                            globalData[index].gift_name = newGiftDetail;
                            globalData[index].verify_status = newVerifyStatus;

                            // Re-render table
                            let tableHtml = `
                                <table class="table w-100 nowrap" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>Model Name</th>
                                            <th>IMEI Number</th>
                                            <th>Gift Detail</th>
                                            <th>Verify Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                            `;
                    
                            globalData.forEach((row, index) => {
                                tableHtml += `
                                    <tr>
                                        <td>${row.model}</td>
                                        <td>${row.imei_no}</td>
                                        <td>${row.gift_name}</td>
                                        <td>${row.verify_status}</td>
                                        <td>
                                            <button class="btn btn-sm btn-primary edit-btn" data-index="${index}">Edit</button>
                                        </td>
                                    </tr>
                                `;
                            });
                    
                            tableHtml += `</tbody></table>`;
                            resultContainer.innerHTML = tableHtml;

                            // Close modal
                            editModal.hide();

                            // Optional: Show success message
                            alert('Record updated successfully!');
                        } 
                        else {
                            alert(result.message || 'Failed to update the record');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Failed to update the record');
                    });
                });
            });
        </script>
    </body>
</html>