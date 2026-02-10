<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bubugao Employee Anniversary Creative Portal</title>
    <link href='https://fonts.googleapis.com/css?family=Bodoni+MT' rel='stylesheet'>
    <style>
        :root {
            --primary-color: #6366f1;
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-color: #f59e0b;
            --accent-color: #ec4899;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --error-color: #ef4444;
            --border-radius: 16px;
            --border-radius-sm: 12px;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            --glass-bg: rgba(255, 255, 255, 0.25);
            --glass-border: rgba(255, 255, 255, 0.18);
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #57090d 0%, #a11a2d 100%);
            color: #1f2937;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        button {
            padding: 15px 32px;
            text-align: center;
        }

        th,
        tr {
            text-align: center;
        }

        .flex {
            display: flex;
        }

        .items-center {
            align-items: center;
            justify-content: center;
        }

        /* Form container */
        .container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f2f2f2;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
        }

        /* Form inputs */
        .form-input {
            width: 100%;
            padding: 12px 20px;
            margin: 8px 0;
            box-sizing: border-box;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        select.form-input {
            padding: 12px 20px;
            margin: 8px 0;
            width: 100%;
        }

        /* Buttons */
        .button {
            background-color: var(--primary-color);
            border: none;
            color: white;
            padding: 15px 32px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            margin: 4px 2px;
            cursor: pointer;
            border-radius: 4px;
            transition: background-color 0.3s;
        }

        .button:hover {
            background-color: #038857;
        }

        /* Preview container */
        .preview-container {
            max-width: 1000px;
            margin: 20px auto;
            background-color: #f2f2f2;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            display: none;
        }

        .preview-wrapper {
            position: relative;
            width: 1000px;
            height: 1000px;
            overflow: hidden;
            margin: 0 auto;
        }

        #capture {
            position: relative;
            width: 1000px;
            height: 1000px;
            margin: 0 auto;
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
        }

        /* Responsive adjustments for mobile */
        @media (max-width: 600px) {
            #capture {
                width: 100vw;
                height: 95vw;
                max-width: 100%;
                max-height: 100%;
                background-size: cover;
                background-position: center center;
                overflow: hidden;
            }

            .bottomright {
                width: 125px !important;
                height: 125px !important;
                top: 27% !important;
            }

            .bottomright1 {
                font-size: 22px !important;
                top: 61% !important;
            }

            .bottomright2 {
                font-size: 15px !important;
                top: 69% !important;
            }

            .bottomright3 {
                font-size: 12px !important;
                top: 85% !important;
            }

            .bottomright4 {
                font-size: 13px !important;
                top: 75% !important;
            }

            .preview-container {
                max-width: 100vw;
                padding: 0px;
                box-sizing: border-box;
            }
        }

        /* Employee image and text styling */
        .bottomright {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            top: 26%;
            width: 350px;
            height: 430px;
            /* border: 5px solid #DAA520; */
          /*  border-radius: 50%; */
            /* background-color: #FFFFFF; */
            object-fit: cover;
           background: linear-gradient(to right, #b1a60b, #8500ff);
            padding: 5px; /* border thickness */
        }

        .bottomright1 {
            position: absolute;
            left: 0;
            right: 0;
            top: 72%;
            width: 100%;
            color: #FFF;
            font-family: "Bodoni MT", serif;
            font-size: 50px;
            font-style: italic;
            font-weight: 600;
            line-height: 49px;
            text-align: center;
        }

        .bottomright2 {
            position: absolute;
            left: 0;
            right: 0;
            top: 77%;
            width: 100%;
            color: #FFF;
            font-family: "Bodoni MT", serif;
            font-size: 30px;
            font-weight: 200;
            line-height: 49px;
            text-align: center;
        }

        .bottomright3 {
            position: absolute;
            left: 0;
            right: 0;
            top: 88%;
            width: 100%;
            color: #FFF;
            letter-spacing: 4px;
            font-family: "Bodoni MT", serif;
            font-size: 27px;
            font-weight: 700;
            line-height: 49px;
            text-align: center;
        }

        .bottomright4 {
            position: absolute;
            left: 0;
            right: 0;
            top: 83%;
            width: 100%;
            color: #FFF;
            letter-spacing: 4px;
            font-family: "Bodoni MT", serif;
            font-size: 20px;
            font-weight: 700;
            line-height: 49px;
            text-align: center;
        }

        /* Crop container styles */
        .crop-container {
            display: none;
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background-color: #f2f2f2;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
        }

        .crop-area {
            max-width: 100%;
            height: 400px;
            margin: 0 auto;
            background-color: #e0e0e0;
        }

        .crop-buttons {
            margin: 20px 0;
        }

        /* Error messages */
        .error-message {
            color: #ff0000;
            font-size: 14px;
            margin-top: -5px;
            margin-bottom: 10px;
            text-align: left;
            display: none;
        }

        .form-note {
            color: #666;
            font-size: 13px;
            text-align: left;
            margin-top: -5px;
            margin-bottom: 10px;
        }

        /* Left-align title */
        .card-body h2 {
            text-align: left;
        }

        /* Make cropper fill the container */
        .cropper-container {
            width: 100% !important;
            height: 100% !important;
        }

        .cropper-view-box {
            box-shadow: 0 0 0 1px #39f;
            border: 1px solid #39f;
            border-radius: 5px;
        }



        /* Improve mobile responsiveness */
        @media (max-width: 768px) {
            .content-wrapper {
                padding: 0.5rem!important;
                 min-height: 100vh;
            }
            .card-title {
                font-size: 17px !important;
            }

            .card-body {
                padding: 1.5rem!important;
               
            }

            .page-header {
                padding: 1rem;
            }

            .page-title {
                font-size: 1.25rem;
            }

            .container {
                margin: 20px 0;
                padding: 15px!important;
            }

            .button {
                width: 100%;
                width: 100%;
                margin: 8px 7px;
                padding: 10PX !important;
                font-size: 15px !important;
            }

            .logo-section {
                gap: 0.5rem;
            }

            .logo-image {
                height: 2rem;
            }

            .footer-content {
                padding: 0 0.5rem;
            }
        }



        /* Page layout styles */
        .page-body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            margin: 0;
            font-family: Arial, sans-serif;
        }

        .page-header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: var(--shadow-lg);
            padding: 1rem 2rem;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .header-content {
            max-width: 95vw;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logo-image {
            height: 2rem;
            width: auto;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.1));
            transition: transform 0.3s ease;
        }

        .logo-image:hover {
            transform: scale(1.05);
        }

        .page-title {
            font-size: 1.75rem;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin: 0;
            letter-spacing: -0.025em;
        }

        .main-panel {
            flex: 1;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0.05) 100%);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            min-height: calc(100vh - 200px);
            position: relative;
        }

        .main-panel::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.03)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.03)"/><circle cx="50" cy="10" r="0.5" fill="rgba(255,255,255,0.02)"/><circle cx="90" cy="40" r="0.5" fill="rgba(255,255,255,0.02)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            pointer-events: none;
        }

        .content-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
            position: relative;
            z-index: 1;
        }

        .page-footer {
            background:linear-gradient(135deg, #57090d 0%, #a11a2d 100%);
            color: white;
            text-align: center;
            padding: 1rem 0;
            margin-top: 2rem;
            border-top: 1px solid #fff;
        }

        .footer-content {
            max-width: 95vw;
            margin: 0 auto;
            padding: 0 1rem;
        }

        .footer-text {
            font-size: 0.875rem;
            margin: 0;
            text-align: right;
        }

        /* Enhanced card styling */

        .card-body {
            padding: 2.5rem;
        }

        .card-title {
            color: #fff;
            margin-bottom: 2rem;
            font-size: 1.75rem;
            font-weight: 700;
            background-clip: text;
            letter-spacing: -0.025em;
        }

        /* Enhanced form styling */
        .container {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: var(--border-radius-sm);
            padding: 2.5rem;
            box-shadow: var(--shadow-lg);
            position: relative;
        }

        .container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--primary-gradient);
            border-radius: var(--border-radius-sm) var(--border-radius-sm) 0 0;
        }

        /* Enhanced button styling */
        .button {
            background: var(--primary-gradient);
            border: none;
            color: white;
            padding: 0.875rem 2rem;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 1rem;
            font-weight: 600;
            border-radius: var(--border-radius-sm);
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
            letter-spacing: 0.025em;
        }

        .button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .button:hover::before {
            left: 100%;
        }

        .button:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .button:active {
            transform: translateY(0);
            box-shadow: var(--shadow);
        }

        .button:focus {
            outline: none;
            box-shadow: var(--shadow), 0 0 0 3px rgba(99, 102, 241, 0.3);
        }

        /* Enhanced preview styling */
        .preview-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-xl);
            animation: fadeIn 0.5s ease-in-out;
            position: relative;
            overflow: hidden;
        }

        .preview-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--primary-gradient);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Enhanced form input styling */
        .form-input {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid rgba(0, 0, 0, 0.1);
            border-radius: var(--border-radius-sm);
            font-size: 1rem;
            font-weight: 500;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            transition: all 0.3s ease;
            color: #374151;
        }

        .form-input:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1), var(--shadow-sm);
            background: rgba(255, 255, 255, 0.95);
            transform: translateY(-1px);
        }

        .form-input:hover {
            border-color: rgba(99, 102, 241, 0.5);
        }

        .form-input::placeholder {
            color: #9ca3af;
            font-weight: 400;
        }

        /* Enhanced select styling */
        select.form-input {
            padding: 0.75rem 1rem;
            padding-right: 2.5rem;
        }

        /* Better form layout */
        .form-group {
            margin-bottom: 2rem;
            position: relative;
        }

        .form-label {
            display: block;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 0.75rem;
            font-size: 0.95rem;
            letter-spacing: 0.025em;
            text-transform: uppercase;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .vrs-logo-image{
            height: 100px;
            width: auto;
        }
        .top-box {
            display: flex;
            justify-content: center;
            flex-direction: column;
            align-items: center;
        }
    </style>
</head>

<body class="page-body">
    <header class="page-header">
        <div class="header-content">
            <div class="logo-section">
                <a href="/creative">
                    <img src="{{ asset('storage/logo.png') }}" alt="Logo" class="logo-image">
                </a>

            </div>
        </div>
    </header>

    <div class="main-panel">
        <div class="content-wrapper">
            <div class="row">
                <div class="col-md-12 grid-margin stretch-card">
                    <div class="top-box">
                        <img src="{{ asset('storage/vrs-logo-new.png') }}" alt="Logo" class="vrs-logo-image">
                    <h1 class="card-title">VRS CLUB CELEBRATIONS WISH CARD</h1> 
                    </div>
                    
                    <div class="container" id="form-container">
                        <div class="form-group">
                            <label class="form-label" for="name">VRS Partner Name</label>
                            <input type="text" id="name" class="form-input" placeholder="VRS Partner Name" required>
                            <div id="name-error" class="error-message">VRS Partner Name is required</div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="outletName">VRS Outlet Name Name</label>
                            <input type="text" id="outletName" class="form-input" placeholder="VRS Outlet Name" required>
                            <div id="outletName-error" class="error-message">VRS Outlet Name is required</div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="zone">Zone</label>
                            <select name="zone" id="zone" class="form-input">
                                <option value="1">Zone 1</option>
                                <option value="2">Zone 2</option>
                                <option value="3">Zone 3</option>
                                <option value="4">Zone 4</option>
                                <option value="5">Zone 5</option>
                                <option value="6">Zone 6</option>
                                <option value="7">Zone 7</option>
                                <option value="8">Zone 8</option>
                                <option value="9">Zone 9</option>
                            </select>
                            <div id="zone-error" class="error-message">Please select a zone</div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="backgroundImage">Choose Background Image</label>
                            <select name="backgroundImage" id="backgroundImage" class="form-input">
                                <option value="Birthday Wish 1.png">Birthday Wish 1</option>
                                <option value="Birthday Wish 2.png">Birthday Wish 2</option>
                                <option value="Birthday Wish 3.png">Birthday Wish 3</option>
                                <option value="Birthday Wish 4.png">Birthday Wish 4</option>
                                <option value="Wedding Anniversary.png">Wedding Anniversary</option>
                                <option value="Wedding Anniversary 2.png">Wedding Anniversary 2</option>
                            </select>
                            <div id="backgroundImage-error" class="error-message">Please select a background image</div>
                        </div>

                        <button class="button" onclick="validateAndCrop()">Generate Card</button>
                    </div>

                    <div class="preview-container" id="preview-container">
                        <div id="capture">
                            <div id="preview-name" class="bottomright1"></div>
                            <div id="preview-outletName" class="bottomright2"></div>
                            <div id="preview-zone" class="bottomright4"></div>
                        </div>
                        <div class="flex items-center">
                            <button class="button" id="downloadBtn">Download </button>
                            <button class="button" onclick="resetForm()" style="background-color: #666;">Create New</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
        <script>
            function validateAndCrop() {
                // Reset error messages
                document.getElementById('name-error').style.display = 'none';
                document.getElementById('outletName-error').style.display = 'none';
                document.getElementById('zone-error').style.display = 'none';
                document.getElementById('backgroundImage-error').style.display = 'none';

                // Get form values
                const name = document.getElementById('name').value.trim();
                const outletName = document.getElementById('outletName').value.trim();
                const zone = document.getElementById('zone').value;
                const backgroundImage = document.getElementById('backgroundImage').value;

                // Validate fields
                let isValid = true;

                if (!name) {
                    document.getElementById('name-error').style.display = 'block';
                    isValid = false;
                }

                if (!outletName) {
                    document.getElementById('outletName-error').style.display = 'block';
                    isValid = false;
                }

                if (!zone) {
                    document.getElementById('zone-error').style.display = 'block';
                    isValid = false;
                }

                if (!backgroundImage) {
                    document.getElementById('backgroundImage-error').style.display = 'block';
                    isValid = false;
                }

                if (isValid) {
                    showPreview();
                }
            }

            function showPreview() {
                const name = document.getElementById('name').value;
                const outletName = document.getElementById('outletName').value;
                const zone = document.getElementById('zone').value;
                const backgroundImage = document.getElementById('backgroundImage').value;

                // Set background image based on selected image
                document.getElementById('capture').style.backgroundImage = "url('/storage/creative/" + backgroundImage + "')";

                const previewName = document.getElementById('preview-name');
                const previewOutletName = document.getElementById('preview-outletName');
                const previewZone = document.getElementById('preview-zone');
                const previewContainer = document.getElementById('preview-container');
                const formContainer = document.getElementById('form-container');

                previewName.textContent = name;
                previewOutletName.textContent = outletName;
                previewZone.textContent = "Zone " + zone;
                previewContainer.style.display = 'block';
                formContainer.style.display = 'none';
            }

            function resetForm() {
                document.getElementById('name').value = '';
                document.getElementById('outletName').value = '';
                document.getElementById('zone').value = '1';
                document.getElementById('backgroundImage').value = 'Birthday Wish 1.png';
                document.getElementById('form-container').style.display = 'block';
                document.getElementById('preview-container').style.display = 'none';

                // Hide error messages
                document.getElementById('name-error').style.display = 'none';
                document.getElementById('outletName-error').style.display = 'none';
                document.getElementById('zone-error').style.display = 'none';
                document.getElementById('backgroundImage-error').style.display = 'none';
            }

            document.getElementById('downloadBtn').addEventListener('click', function() {
                const captureElement = document.getElementById('capture');

                // Wait for all images to load before capturing
                const backgroundImg = new Image();
                backgroundImg.src = captureElement.style.backgroundImage.replace(/url\(['"](.+)['"]\)/, '$1');

                backgroundImg.onload = function() {
                    const originalTransform = captureElement.style.transform;

                    // Reset any transforms temporarily
                    captureElement.style.transform = 'none';

                    html2canvas(captureElement, {
                        useCORS: true,
                        scale: 2,
                        allowTaint: true,
                        backgroundColor: null,
                        width: 1000,
                        height: 1000,
                        windowWidth: 1000,
                        windowHeight: 1000,
                        scrollX: 0,
                        scrollY: 0,
                        onclone: function(clonedDoc) {
                            // Ensure proper positioning in cloned element
                            const clonedCapture = clonedDoc.getElementById('capture');
                            clonedCapture.style.position = 'relative';
                            clonedCapture.style.transform = 'none';
                        }
                    }).then(canvas => {
                        // Restore original transform
                        captureElement.style.transform = originalTransform;

                        const link = document.createElement('a');
                        link.download = `${document.getElementById('backgroundImage').value.split(' ')[0].toLowerCase()}_creative_${document.getElementById('name').value.replace(/\s+/g, '_').toLowerCase()}.jpg`;
                        link.href = canvas.toDataURL('image/jpeg', 1.0);
                        link.click();
                    });
                };
            });
        </script>

        <footer class="page-footer">
            <div class="footer-content">
                <p class="footer-text">Copyright &copy; Bubugao communication private limited {{ date('Y') }}. All rights reserved.</p>
            </div>
        </footer>
</body>

</html>