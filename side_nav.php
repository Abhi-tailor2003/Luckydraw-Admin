<?php
  include 'init.php';
  $role= $_SESSION['role'];

  // Get last viewed times
  $last_feedback = isset($_SESSION['last_viewed_feedback']) ? $_SESSION['last_viewed_feedback'] : '2000-01-01 00:00:00';
  $last_rating = isset($_SESSION['last_viewed_rating']) ? $_SESSION['last_viewed_rating'] : '2000-01-01 00:00:00';

//   print_r($last_feedback);
  // Query new feedback count
  $sql_feedback = "SELECT COUNT(*) as count FROM customer_feedback WHERE created_at > '$last_feedback'";
  $result_feedback = $conn->query($sql_feedback);
  $row_feedback = $result_feedback->fetch_assoc();
  $new_feedback_count = $row_feedback['count'];

  // Query new rating count
  $sql_rating = "SELECT COUNT(*) as count FROM customer_rating WHERE created_at > '$last_rating'";
  $result_rating = $conn->query($sql_rating);
  $row_rating = $result_rating->fetch_assoc();
  $new_rating_count = $row_rating['count'];

  if($role == "admin")
    {
 ?>

  <div class="main-menu">
        <!-- Brand Logo -->
        <div class="logo-box">
            <!-- Brand Logo Light -->
            <a href="index.php" class="logo-light">
                <img src="assets/images/logo-light.png" alt="logo" class="logo-lg" height="28">
                <img src="assets/images/logo-sm.png" alt="small logo" class="logo-sm" height="28">
            </a>

            <!-- Brand Logo Dark -->
            <a href="index.php" class="logo-dark">
                <img src="assets/images/logo-dark.png" alt="dark logo" class="logo-lg" height="28">
                <img src="assets/images/logo-sm.png" alt="small logo" class="logo-sm" height="28">
            </a>
        </div>

        <!--- Menu -->
        <div data-simplebar>
            <ul class="app-menu">
                 <li class="menu-title">Menu</li>
                  <li class="menu-item">
                    <a href="index.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="bx bx-home-smile"></i></span>
                        <span class="menu-text">Dashboard</span>
                       <!-- <span class="badge bg-primary rounded ms-auto">01</span> -->
                    </a>
                </li>
                 <li class="menu-item">
                    <a href="budget.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="mdi mdi-cash-multiple"></i></span>
                        <span class="menu-text">Budget Management</span>
                    </a>
                </li>

                <li class="menu-title">Users Section</li>

                <li class="menu-item">
                    <a href="create-user.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="bx bxs-eraser"></i></span>
                        <span class="menu-text"> Create User </span>
                       <!-- <span class="badge bg-primary rounded ms-auto">01</span> -->
                    </a>
                </li>
                <li class="menu-item">
                    <a href="User-list.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="bx bx-file"></i></span>
                        <span class="menu-text"> Users List </span>
                       <!-- <span class="badge bg-primary rounded ms-auto">01</span> -->
                    </a>
                </li>
                <li class="menu-item">
                    <a href="set_gift_price.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="bx bx-file"></i></span>
                        <span class="menu-text"> Gift List </span>
                       <!-- <span class="badge bg-primary rounded ms-auto">01</span> -->
                    </a>
                </li>

                <li class="menu-title">Graphics Section</li>

                <li class="menu-item">
                    <a href="banner-upload.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="mdi mdi-image-edit-outline"></i></span>
                        <span class="menu-text">  Add Banner </span>
                    </a>
                </li>

                <li class="menu-item">
                    <a href="#menuExpages" data-bs-toggle="collapse" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="bx bx-file"></i></span>
                        <span class="menu-text">Edit Home Gifts </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="menuExpages">
                        <ul class="sub-menu">
                            <li class="menu-item">
                                <a href="#" class="menu-link">
                                    <span class="menu-text">Mega gift</span>
                                    <span class="menu-arrow"></span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="#" class="menu-link">
                                    <span class="menu-text"> Firt Gift</span>
                                    <span class="menu-arrow"></span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="#" class="menu-link">
                                    <span class="menu-text">second Gift</span>
                                    <span class="menu-arrow"></span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="#" class="menu-link">
                                    <span class="menu-text">Third Gift</span>
                                    <span class="menu-arrow"></span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="#" class="menu-link">
                                    <span class="menu-text">Fourth Gift</span>
                                    <span class="menu-arrow"></span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="#" class="menu-link">
                                    <span class="menu-text">fifth Gift</span>
                                    <span class="menu-arrow"></span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="#" class="menu-link">
                                    <span class="menu-text">Sixth Gift</span>
                                    <span class="menu-arrow"></span>
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="#" class="menu-link">
                                    <span class="menu-text">Seventh Gift</span>
                                    <span class="menu-arrow"></span>
                                </a>
                            </li>
                             <li class="menu-item">
                                <a href="#" class="menu-link">
                                    <span class="menu-text">Eight Gift</span>
                                    <span class="menu-arrow"></span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="menu-title">Message Section</li>

                 <li class="menu-item">
                    <a href="claim-message.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="mdi mdi-message-bookmark-outline"></i></span>
                        <span class="menu-text"> Claim Message </span>
                    </a>
                </li>
                <li class="menu-title">Gift Section</li>

                 <li class="menu-item">
                    <a href="imei-check.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="mdi mdi-circle-edit-outline"></i></span>
                        <span class="menu-text"> Check IMEI</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="check-gift.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="mdi mdi-text-box-check-outline"></i></span>
                        <span class="menu-text"> Check customer Gift</span>
                    </a>
                </li>                
                <li class="menu-item">
                    <a href="page_check_imei_by_gift.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="mdi mdi-magnify"></i></span>
                        <span class="menu-text"> Check IMEI by Gift </span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="gift_count.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="mdi mdi-counter"></i></span>
                        <span class="menu-text"> Gift Shuffling </span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="gift_imei_analysis_detailed.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="mdi mdi-chart-bar"></i></span>
                        <span class="menu-text"> Gift IMEI Analysis </span>
                    </a>
                </li>
                <li class="menu-title"> Live Data Section</li>

                 <li class="menu-item">
                    <a href="registration-list.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="mdi mdi-database-search-outline"></i></span>
                        <span class="menu-text"> Registration Data </span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="claim-list.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="mdi mdi-database-search-outline"></i></span>
                        <span class="menu-text"> Claim Data </span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="winners_list.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="mdi mdi-trophy"></i></span>
                        <span class="menu-text"> Winners List </span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="customer-feedback.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="mdi mdi-message-text-outline"></i></span>
                        <span class="menu-text"> Customer Enquiry </span>
                        <?php if($new_feedback_count > 0) echo '<span class="badge bg-primary rounded ms-auto">' . $new_feedback_count . '</span>'; ?>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="customer-rating.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="mdi mdi-message-text-outline"></i></span>
                        <span class="menu-text"> Customer Feedback </span>
                        <?php if($new_rating_count > 0) echo '<span class="badge bg-primary rounded ms-auto">' . $new_rating_count . '</span>'; ?>
                    </a>
                </li>
                 <li class="menu-title">Data Upload Section</li>

                 <li class="menu-item">
                    <a href="single_imei_upload.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="mdi mdi-pencil-plus-outline"></i></span>
                        <span class="menu-text"> Add Single IMEI </span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="bulk_imei_upload.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="mdi mdi-pencil-plus-outline"></i></span>
                        <span class="menu-text"> Upload Bulk IMEI Sheet </span>
                    </a>
                </li>
                <li class="menu-title">Creative Section</li>
                 <li class="menu-item">
                    <a href="winner_creative.php" class="menu-link waves-effect waves-light" target="blank">
                        <span class="menu-icon"><i class="mdi mdi-image-multiple-outline"></i></span>
                        <span class="menu-text"> Winner Creative </span>
                    </a>
                </li>
                 <li class="menu-title">App Functionality</li>
                  <li class="menu-item">
                    <a href="page_registration_toggle.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="mdi mdi-lock-off-outline"></i></span>
                        <span class="menu-text">Close Registration</span>
                    </a>
                </li>
                 <li class="menu-item">
                    <a href="page_claim_toggle.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="mdi mdi-lock-off-outline"></i></span>
                        <span class="menu-text">Close Claim Process</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="terms_condition.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="mdi mdi-file-document-outline"></i></span>
                        <span class="menu-text">Terms and Conditions</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="page_update_imei_gift.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="mdi mdi-database-edit-outline"></i></span>
                        <span class="menu-text"> Debuging </span>
                    </a>
                </li>
            </ul>
        </div>
</div>

<?php


    }

     else if ($role == "viewer")
    {

?>

      <div class="main-menu">
        <!-- Brand Logo -->
        <div class="logo-box">
            <!-- Brand Logo Light -->
            <a href="index.php" class="logo-light">
                <img src="assets/images/logo-light.png" alt="logo" class="logo-lg" height="28">
                <img src="assets/images/logo-sm.png" alt="small logo" class="logo-sm" height="28">
            </a>

            <!-- Brand Logo Dark -->
            <a href="index.php" class="logo-dark">
                <img src="assets/images/logo-dark.png" alt="dark logo" class="logo-lg" height="28">
                <img src="assets/images/logo-sm.png" alt="small logo" class="logo-sm" height="28">
            </a>
        </div>

        <!--- Menu -->
        <div data-simplebar>
            <ul class="app-menu">
                 <li class="menu-title">Menu</li>
                  <li class="menu-item">
                    <a href="index.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="bx bx-home-smile"></i></span>
                        <span class="menu-text">Dashboard</span>
                       <!-- <span class="badge bg-primary rounded ms-auto">01</span> -->
                    </a>
                </li>

                 <li class="menu-item">
                    <a href="imei-check.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="mdi mdi-circle-edit-outline"></i></span>
                        <span class="menu-text"> Check IMEI</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="check-gift.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="mdi mdi-text-box-check-outline"></i></span>
                        <span class="menu-text"> Check customer Gift</span>
                    </a>
                </li>

                <li class="menu-title"> Live Data Section</li>

                 <li class="menu-item">
                    <a href="registration-list.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="mdi mdi-database-search-outline"></i></span>
                        <span class="menu-text"> Registration Data </span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="claim-list.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="mdi mdi-database-search-outline"></i></span>
                        <span class="menu-text"> Claim Data </span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="customer-feedback.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="mdi mdi-message-text-outline"></i></span>
                        <span class="menu-text"> Customer Data </span>
                        <?php if($new_feedback_count > 0) echo '<span class="badge bg-primary rounded ms-auto">' . $new_feedback_count . '</span>'; ?>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="customer-rating.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="mdi mdi-message-text-outline"></i></span>
                        <span class="menu-text"> Customer Rating</span>
                        <?php if($new_rating_count > 0) echo '<span class="badge bg-primary rounded ms-auto">' . $new_rating_count . '</span>'; ?>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="gift_imei_analysis.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="mdi mdi-chart-bar"></i></span>
                        <span class="menu-text"> Gift IMEI Analysis </span>
                    </a>
                </li>
                 <li class="menu-title">Data Upload Section</li>

                 <li class="menu-item">
                    <a href="single_imei_upload.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="mdi mdi-pencil-plus-outline"></i></span>
                        <span class="menu-text"> Add Single IMEI </span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="bulk_imei_upload.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="mdi mdi-pencil-plus-outline"></i></span>
                        <span class="menu-text"> Upload Bulk IMEI Sheet </span>
                    </a>
                </li>
                <li class="menu-title">Creative Section</li>
                 <li class="menu-item">
                    <a href="winner_creative.php" class="menu-link waves-effect waves-light">
                        <span class="menu-icon"><i class="mdi mdi-image-multiple-outline"></i></span>
                        <span class="menu-text"> Winner Creative </span>
                    </a>
                </li>
            </ul>
        </div>
</div>
<?php

    }
    else
    {
      echo "something went wrong please login again";
    }
?>
