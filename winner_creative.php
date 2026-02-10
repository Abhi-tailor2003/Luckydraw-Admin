<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bubugao Employee Anniversary Creative Portal</title>
    <link href='https://fonts.googleapis.com/css?family=Bodoni+MT' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css">
    <link rel="shortcut icon" href="assets/images/favicon.ico">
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
                width: 75px !important;
                height: 75px !important;
                top: 36% !important;
                padding: 2px !important;
            }

            .bottomright1 {
                font-size: 22px !important;
                top: 54% !important;
            }

            .bottomright2 {
                font-size: 15px !important;
                top: 59% !important;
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
            top: 37%;
            width: 200px;
            height: 200px;
            /* border: 5px solid #DAA520; */
            /*  border-radius: 50%; */
            /* background-color: #FFFFFF; */
            object-fit: cover;
            background: linear-gradient(to right, #b1a60b, #8500ff);
            padding: 5px;
            /* border thickness */
        }

        .bottomright1 {
            position: absolute;
            left: 0;
            right: 0;
            top: 59%;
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
            top: 62.5%;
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
                padding: 0.5rem !important;
                min-height: 100vh;
            }

            .card-title {
                font-size: 17px !important;
            }

            .card-body {
                padding: 1.5rem !important;

            }

            .page-header {
                padding: 1rem;
            }

            .page-title {
                font-size: 1.25rem;
            }

            .container {
                margin: 20px 0;
                padding: 15px !important;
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
            background: linear-gradient(135deg, #57090d 0%, #a11a2d 100%);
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
            margin: 2rem;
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

        .vrs-logo-image {
            height: 60px;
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

    <div class="main-panel">
        <div class="content-wrapper">
            <div class="row">
                <div class="col-md-12 grid-margin stretch-card">
                    <div class="top-box">
                        <img src="assets/images/logo-light.png" alt="Logo" class="vrs-logo-image">
                        <h1 class="card-title">LUCKY DRAW WINNERS CREATIVE</h1>
                    </div>

                    <div class="container" id="form-container">
                        <div class="form-group">
                            <label class="form-label" for="name">Name</label>
                            <input type="text" id="name" class="form-input" placeholder="Name" required>
                            <div id="name-error" class="error-message">Name is required</div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="outletName">Store Name</label>
                            <input type="text" id="outletName" class="form-input" placeholder="Store Name" required>
                            <div id="outletName-error" class="error-message">Store Name is required</div>
                        </div>

                        <!--<div class="form-group">-->
                        <!--    <label class="form-label" for="distributor">Channel Partner</label>-->
                        <!--    <input type="text" id="distributor" class="form-input" placeholder="Enter Channel Partner" required>-->
                        <!--    <div id="distributor-error" class="error-message">Channel Partner is required</div>-->
                        <!--</div>-->

                        <!--<div class="form-group">-->
                        <!--    <label class="form-label" for="zone">Zone</label>-->
                        <!--    <select name="zone" id="zone" class="form-input">-->
                        <!--        <option value="1">Zone 1</option>-->
                        <!--        <option value="2">Zone 2</option>-->
                        <!--        <option value="3">Zone 3</option>-->
                        <!--        <option value="4">Zone 4</option>-->
                        <!--        <option value="5">Zone 5</option>-->
                        <!--        <option value="6">Zone 6</option>-->
                        <!--        <option value="7">Zone 7</option>-->
                        <!--        <option value="8">Zone 8</option>-->
                        <!--        <option value="9">Zone 9</option>-->
                        <!--    </select>-->
                        <!--    <div id="zone-error" class="error-message">Please select a zone</div>-->
                        <!--</div>-->

                        <div class="form-group">
                            <label class="form-label" for="backgroundImage">Choose Gift Image</label>
                            <select name="backgroundImage" id="backgroundImage" class="form-input">
                                <option value="Cashreward_200000.jpg">Cashreward 200000</option>
                                <option value="Cashreward_150000.jpg">Cashreward 150000</option>
                                <option value="Cashreward_100000.jpg">Cashreward 100000</option>
                                <option value="Cashreward_51000.jpg">Cashreward 51000</option>
                                <option value="Cashreward_31000.jpg">Cashreward 31000</option>
                                <option value="Cashreward_21000.jpg">Cashreward 21000</option>
                                <option value="Cashback_9999.jpg">Cashback 9999</option>
                                <option value="Cashback_5100.jpg">Cashback 5100</option>
                                <option value="Cashback_3100.jpg">Cashback 3100</option>
                                <option value="Cashback_2100.jpg">Cashback 2100</option>
                                <option value="Cashback_1100.jpg">Cashback 1100</option>
                                <option value="Cashback_500.jpg">Cashback 500</option>
                                <option value="Cashback_250.jpg">Cashback 250</option>
                                <option value="Cashback_100.jpg">Cashback 100</option>
                                <option value="International_Trip.jpg">International Trip</option>
                                <option value="Domestic_Trip.jpg">Domestic Trip</option>
                                <option value="Macbook.jpg">Macbook</option>
                                <option value="LED_TV.jpg">LED TV</option>
                                <option value="Refrigerator.jpg">Refrigerator</option>
                                <option value="Washing_Machine.jpg">Washing Machine</option>
                                <option value="Microwave.jpg">Microwave</option>
                                <option value="Airfryer.jpg">Airfryer</option>
                                <option value="Toster.jpg">Toster</option>
                                <option value="Steam_Iron.jpg">Steam Iron</option>
                                <option value="TWS_50.jpg">TWS 50</option>
                                <option value="TWS_FOC.jpg">TWS FOC</option>
                                <option value="X200FE_FOC.jpg">X200FE FOC</option>
                                <!-- <option value="V60e_FOC.jpg">V60e FOC</option> -->
                                <option value="V60_FOC.jpg">V60 FOC</option>
                                <option value="Y400_FOC.jpg">Y400 FOC</option>
                                <option value="Y31_FOC.jpg">Y31 FOC</option>
                                <option value="Y31Pro_FOC.jpg">Y31Pro FOC</option>
                                <option value="Voucher_9999.jpg">Voucher 9999</option>
                                <option value="Voucher_5100.jpg">Voucher 5100</option>
                                <option value="Voucher_3100.jpg">Voucher 3100</option>
                                <option value="Voucher_2100.jpg">Voucher 2100</option>
                                <option value="Voucher_1100.jpg">Voucher 1100</option>
                                <option value="Voucher_500.jpg">Voucher 500</option>
                                <option value="Voucher_250.jpg">Voucher 250</option>
                                <option value="Voucher_100.jpg">Voucher 100</option>
                                <option value="Vshield_100.jpg">Vshield 100</option>
                                <option value="Vshield_50.jpg">Vshield 50</option>
                                <!-- <option value="Vshield_30.jpg">Vshield 30</option> -->
                                <option value="Tea_set.jpg">Tea set</option>
                                <option value="Tableware.jpg">Tableware</option>
                                <option value="Neck_Pillow.jpg">Neck Pillow</option>
                                <option value="Charger.jpg">Charger</option>
                                <option value="Speaker.jpg">Speaker</option>
                                <option value="3in1_Lamp.jpg">3in1 Lamp</option>
                                <option value="Coffee_Mug.jpg">Coffee Mug</option>
                                <option value="LED_Speaker.jpg">LED Speaker</option>
                                <option value="Lunch_Box.jpg">Lunch Box</option>
                                <option value="Kettle.jpg">Kettle</option>
                                <option value="Back_Pack_vivo.jpg">Back Pack vivo</option>
                                <option value="Opple_Lamp.jpg">Opple Lamp</option>
                                <option value="Trolley_Bag.jpg">Trolley Bag</option>
                                <option value="Kamiliant_Backpack.jpg">Kamiliant Backpack</option>
                                <option value="x200FE_Cover.jpg">x200FE Cover</option>
                                <option value="V50e_FOC.jpg">V50e FOC</option>

                                <!--<option value="Birthday Wish 2.png">Birthday Wish 2</option>-->
                                <!--<option value="Birthday Wish 3.png">Birthday Wish 3</option>-->
                                <!--<option value="Birthday Wish 4.png">Birthday Wish 4</option>-->
                                <!--<option value="Wedding Anniversary.png">Wedding Anniversary</option>-->
                                <!--<option value="Wedding Anniversary 2.png">Wedding Anniversary 2</option>-->
                            </select>
                            <div id="backgroundImage-error" class="error-message">Please select a background image</div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="image">Upload Photo</label>
                            <input type="file" id="image" class="form-input" accept="image/jpeg,image/jpg,image/png" required>
                            <div id="image-error" class="error-message">Please select an image</div>
                            <div class="form-note">Upload JPG, JPEG or PNG image only. Square images (1:1 ratio) will produce the best results.</div>
                        </div>

                        <button class="button" onclick="validateAndCrop()">Upload and Crop</button>
                    </div>

                    <!-- New cropping container -->
                    <div class="crop-container" id="crop-container">
                        <div class="crop-area">
                            <img id="crop-image" src="" alt="Image to crop">
                        </div>
                        <div class="crop-buttons">
                            <button class="button" onclick="zoomIn()">Zoom In</button>
                            <button class="button" onclick="zoomOut()">Zoom Out</button>
                            <button class="button" onclick="applyCrop()">Apply Crop</button>
                            <button class="button" onclick="cancelCrop()" style="background-color: #666;">Cancel</button>
                        </div>
                    </div>

                    <div class="preview-container" id="preview-container">
                        <div id="capture">
                            <img id="preview-image" class="bottomright" alt="Employee Photo">
                            <div id="preview-name" class="bottomright1"></div>
                            <div id="preview-outletName" class="bottomright2"></div>
                            <!--<div id="preview-distributor" class="bottomright3"></div>-->
                            <!--<div id="preview-zone" class="bottomright4"></div>-->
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
        <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.js"></script>
        <script>
            let cropper = null;

            function validateAndCrop() {
                // Reset error messages
                document.getElementById('name-error').style.display = 'none';
                document.getElementById('outletName-error').style.display = 'none';
                // document.getElementById('distributor-error').style.display = 'none';
                // document.getElementById('zone-error').style.display = 'none';
                document.getElementById('backgroundImage-error').style.display = 'none';
                document.getElementById('image-error').style.display = 'none';

                // Get form values
                const name = document.getElementById('name').value.trim();
                const outletName = document.getElementById('outletName').value.trim();
                // const distributor = document.getElementById('distributor').value.trim();
                // const zone = document.getElementById('zone').value;
                const backgroundImage = document.getElementById('backgroundImage').value;
                const fileInput = document.getElementById('image');
                const file = fileInput.files[0];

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

                // if (!distributor) {
                //     document.getElementById('distributor-error').style.display = 'block';
                //     isValid = false;
                // }

                // if (!zone) {
                //     document.getElementById('zone-error').style.display = 'block';
                //     isValid = false;
                // }

                if (!backgroundImage) {
                    document.getElementById('backgroundImage-error').style.display = 'block';
                    isValid = false;
                }

                if (!file) {
                    document.getElementById('image-error').style.display = 'block';
                    isValid = false;
                }

                // If all fields are valid, proceed with cropping
                if (isValid) {
                    startCropping();
                }
            }

            function startCropping() {
                const fileInput = document.getElementById('image');
                const file = fileInput.files[0];

                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        const cropImage = document.getElementById('crop-image');
                        cropImage.src = event.target.result;

                        document.getElementById('form-container').style.display = 'none';
                        document.getElementById('crop-container').style.display = 'block';

                        // Initialize cropper
                        if (cropper) {
                            cropper.destroy();
                        }

                        cropper = new Cropper(cropImage, {
                            aspectRatio: 1, // 1:1 ratio for circular image
                            viewMode: 1,
                            cropBoxResizable: false,
                            cropBoxMovable: true,
                            background: true,
                            responsive: true,
                            minCropBoxWidth: 350,
                            minCropBoxHeight: 430,
                            zoomable: true,
                            zoomOnWheel: true,
                            autoCropArea: 1,
                            restore: true,
                            guides: true,
                            center: true,
                            highlight: true,
                            checkOrientation: true
                        });
                    };
                    reader.readAsDataURL(file);
                }
            }

            function zoomIn() {
                if (cropper) {
                    cropper.zoom(0.1);
                }
            }

            function zoomOut() {
                if (cropper) {
                    cropper.zoom(-0.1);

                    // Ensure the crop area is still visible after zooming out
                    const canvasData = cropper.getCanvasData();
                    const containerData = cropper.getContainerData();

                    // Make sure the canvas still fills the container
                    if (canvasData.width < containerData.width || canvasData.height < containerData.height) {
                        // Reset zoom to ensure image fits in container
                        cropper.reset();
                    }
                }
            }

            function applyCrop() {
                if (cropper) {
                    const croppedCanvas = cropper.getCroppedCanvas({
                        width: 350,
                        height: 430
                    });

                    const croppedImage = croppedCanvas.toDataURL();
                    showPreview(croppedImage);

                    // Clean up
                    cropper.destroy();
                    cropper = null;
                    document.getElementById('crop-container').style.display = 'none';
                }
            }

            function cancelCrop() {
                if (cropper) {
                    cropper.destroy();
                    cropper = null;
                }
                document.getElementById('crop-container').style.display = 'none';
                document.getElementById('form-container').style.display = 'block';
            }

            function showPreview(imageData) {
                const name = document.getElementById('name').value;
                const outletName = document.getElementById('outletName').value;
                // const distributor = document.getElementById('distributor').value;
                // const zone = document.getElementById('zone').value;
                const backgroundImage = document.getElementById('backgroundImage').value;

                // Set background image based on selected image
                document.getElementById('capture').style.backgroundImage = "url('assets/images/creative/" + backgroundImage + "')";

                const previewImage = document.getElementById('preview-image');
                const previewName = document.getElementById('preview-name');
                const previewOutletName = document.getElementById('preview-outletName');
                // const previewDistributor = document.getElementById('preview-distributor');
                // const previewZone = document.getElementById('preview-zone');
                const previewContainer = document.getElementById('preview-container');

                previewImage.src = imageData;
                previewName.textContent = name;
                previewOutletName.textContent = outletName;
                // previewDistributor.textContent = distributor;
                // previewZone.textContent = "Zone " + zone;
                previewContainer.style.display = 'block';
            }

            function resetForm() {
                if (cropper) {
                    cropper.destroy();
                    cropper = null;
                }
                document.getElementById('name').value = '';
                document.getElementById('outletName').value = '';
                // document.getElementById('distributor').value = '';
                // document.getElementById('zone').value = '1';
                document.getElementById('backgroundImage').value = 'gift out creative-02.jpg';
                document.getElementById('image').value = '';
                document.getElementById('form-container').style.display = 'block';
                document.getElementById('crop-container').style.display = 'none';
                document.getElementById('preview-container').style.display = 'none';

                // Hide error messages
                document.getElementById('name-error').style.display = 'none';
                document.getElementById('outletName-error').style.display = 'none';
                // document.getElementById('distributor-error').style.display = 'none';
                // document.getElementById('zone-error').style.display = 'none';
                document.getElementById('backgroundImage-error').style.display = 'none';
                document.getElementById('image-error').style.display = 'none';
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