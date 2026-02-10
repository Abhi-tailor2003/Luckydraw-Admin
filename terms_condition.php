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
    <title>Terms and Conditions | Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- App CSS -->
    <link href="assets/css/style.min.css" rel="stylesheet" type="text/css">
    <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css">
    <link href="assets/css/custom-loader.css" rel="stylesheet" type="text/css">
    <script src="assets/js/config.js"></script>

    <!-- CKEditor -->
    <script src="https://cdn.ckeditor.com/ckeditor5/40.2.0/classic/ckeditor.js"></script>
</head>

<body>
<div class="layout-wrapper">
    <!-- Side Navigation -->
    <?php include 'side_nav.php';?>

    <div class="page-content">
        <!-- Top Bar -->
        <?php include 'top_bar.php';?>

        <!-- Loader Overlay -->
        <div id="loader-overlay" class="loader-overlay">
            <div class="loader"></div>
        </div>

        <div class="px-3">
            <div class="container-fluid">
                <div class="py-3 py-lg-4">
                    <div class="row">
                        <div class="col-lg-6">
                            <h4 class="page-title mb-0">Terms and Conditions</h4>
                        </div>
                        <div class="col-lg-6">
                            <div class="d-none d-lg-block">
                                <ol class="breadcrumb m-0 float-end">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Settings</a></li>
                                    <li class="breadcrumb-item active">Terms and Conditions</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="header-title">Manage Terms and Conditions</h4>
                                <p class="text-muted font-size-13 mb-4">
                                    Edit and save the terms and conditions content.
                                </p>

                                <form id="termsForm">
                                    <div class="mb-3">
                                        <label for="termsContent" class="form-label">Terms and Conditions Content</label>
                                        <textarea id="termsContent" name="content"></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary" id="saveBtn">Save Changes</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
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

<!-- Vendor Scripts -->
<script src="assets/js/vendor.min.js"></script>
<script src="assets/js/app.js"></script>

<!-- Page Specific Script -->
<script>
$(document).ready(function() {
    const showLoader = () => {
        document.getElementById('loader-overlay').style.display = 'flex';
    };

    const hideLoader = () => {
        document.getElementById('loader-overlay').style.display = 'none';
    };

    // Initialize CKEditor
    let editor;
    ClassicEditor
        .create(document.querySelector('#termsContent'), {
            toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote'],
            height: '700px',
            // Add comprehensive content style to make all text black
            contentStyle: `
                body { color: black !important; }
                h1, h2, h3, h4, h5, h6 { color: black !important; }
                p { color: black !important; }
                span { color: black !important; }
                div { color: black !important; }
                strong, b { color: black !important; }
                em, i { color: black !important; }
                ul, ol { color: black !important; }
                li { color: black !important; }
            `
        })
        .then(newEditor => {
            editor = newEditor;
        })
        .catch(error => {
            console.error(error);
        });

    // Fetch current terms and conditions
    const fetchTerms = () => {
        showLoader();
        fetch('./API/api_terms_condition.php')
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    if (editor) {
                        editor.setData(data.content);
                    }
                }
                hideLoader();
            })
            .catch(error => {
                console.error('Error fetching terms:', error);
                hideLoader();
            });
    };

    // Load terms on page load
    fetchTerms();

    // Submit form
    document.getElementById('termsForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const content = editor ? editor.getData() : '';

        if (!content.trim()) {
            alert('Please enter some content for the terms and conditions.');
            return;
        }

        showLoader();
        fetch('./API/api_terms_condition.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ content: content })
        })
        .then(response => response.json())
        .then(data => {
            hideLoader();
            if (data.status === 'success') {
                alert(data.message);
            } else {
                alert(data.message || 'An error occurred while saving.');
            }
        })
        .catch(error => {
            console.error('Error saving terms:', error);
            hideLoader();
            alert('An error occurred while saving.');
        });
    });
});
</script>

<!-- Custom Loader CSS -->
<style>
.loader-overlay {
    display: none;
    position: fixed;
    top: 80px;
    left: 240px;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.8);
    z-index: 1050;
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
.ck.ck-editor__main>.ck-editor__editable {
    background: #00000000 !important;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>
</body>
</html>
