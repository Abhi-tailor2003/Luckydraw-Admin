<?php

include 'init.php';

// Set timezone
date_default_timezone_set("Asia/Kolkata");

// Initialize response
$response = array();

// Check database connection
if (mysqli_connect_errno()) {
    $response['status'] = false;
    $response['message'] = "Failed to connect to MySQL: " . mysqli_connect_error();
    echo json_encode($response);
    exit();
}

// Get JSON input
$json = json_decode(file_get_contents('php://input'), true);

$name = isset($json["name"]) ? trim($json["name"]) : '';
$number = isset($json["number"]) ? trim($json["number"]) : '';
$imei_no = isset($json["imeiNo"]) ? trim($json["imeiNo"]) : '';
$address = isset($json["address"]) ? trim($json["address"]) : '';
$gift_detail = isset($json["gift_detail"]) ? trim($json["gift_detail"]) : '';
$email = isset($json["email"]) ? trim($json["email"]) : '';
$aadhar_number = isset($json["aadharNumber"]) ? trim($json["aadharNumber"]) : '';
$pan_number = isset($json["panNumber"]) ? trim($json["panNumber"]) : '';
$aadhar_front_image_name = isset($json["aadharFrontImageName"]) ? trim($json["aadharFrontImageName"]) : '';
$aadhar_back_image_name = isset($json["aadharBackImageName"]) ? trim($json["aadharBackImageName"]) : '';
$pan_image_name = isset($json["panImageName"]) ? trim($json["panImageName"]) : '';
$aadhar_front_image = isset($json["aadharFrontImage"]) ? $json["aadharFrontImage"] : '';
$aadhar_back_image = isset($json["aadharBackImage"]) ? $json["aadharBackImage"] : '';
$pan_image = isset($json["panImage"]) ? $json["panImage"] : '';

// Validate required fields
if (empty($name) || empty($number) || empty($imei_no) || empty($address) || empty($gift_detail) || empty($email)) {
    $response['status'] = false;
    $response['message'] = "All required fields must be provided.";
    echo json_encode($response);
    exit();
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $response['status'] = false;
    $response['message'] = "Invalid email address.";
    echo json_encode($response);
    exit();
}

// Check if email already exists
$check_email_sql = "SELECT * FROM fan_club_gift_claim WHERE email = ?";
$stmt = $conn->prepare($check_email_sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $response['status'] = false;
    $response['message'] = "This email id is already registered.";
    echo json_encode($response);
    exit();
}
$stmt->close();

// Define folder and image URL
$folder = __DIR__ . "/images/";
$image_link = "https://3sprotect.com/fanclub_api/images/";

// Check if folder exists and is writable
if (!is_dir($folder) || !is_writable($folder)) {
    $response['status'] = false;
    $response['message'] = "Upload folder does not exist or is not writable.";
    echo json_encode($response);
    exit();
}

// Function to save base64 image safely
function save_image($folder, $filename, $base64data) {
    $decoded = base64_decode($base64data);
    if ($decoded === false) {
        return false;
    }
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_buffer($finfo, $decoded);
    finfo_close($finfo);
    if (!in_array($mime, ['image/jpeg', 'image/png'])) {
        return false;
    }
    return file_put_contents($folder . $filename, $decoded) !== false;
}

// Save each image and store URLs if successful
$aadharFrontImg = "";
$aadharBackImg = "";
$panImg = "";

if (!empty($aadhar_front_image) && save_image($folder, $aadhar_front_image_name, $aadhar_front_image)) {
    $aadharFrontImg = $image_link . $aadhar_front_image_name;
}

if (!empty($aadhar_back_image) && save_image($folder, $aadhar_back_image_name, $aadhar_back_image)) {
    $aadharBackImg = $image_link . $aadhar_back_image_name;
}

if (!empty($pan_image) && save_image($folder, $pan_image_name, $pan_image)) {
    $panImg = $image_link . $pan_image_name;
}

// Insert into database using prepared statement
$insert_sql = "INSERT INTO fan_club_gift_claim 
    (name, number, IMEI, address, email, gift_name, addhar_number, addhar_front, addhar_back, pan_number, pan_image, create_at) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($insert_sql);
$time = date('Y-m-d H:i:s');
$stmt->bind_param("ssssssssssss", $name, $number, $imei_no, $address, $email, $gift_detail, $aadhar_number, $aadharFrontImg, $aadharBackImg, $pan_number, $panImg, $time);

if ($stmt->execute()) {
    $response['status'] = true;

    // Map of gift names
    $gift_names = [
        'Domestic_Trip' => 'Domestic Trip',
        'International_Trip' => 'International Trip',
        'Bike'=>'Bike',
        'Cashreward_100000'=>'Cash Reward 1,00,000',
        'Cashreward_50000'=>'Cash Reward 50,000',
        'Cashreward_25000'=>'Cash Reward 25,000',
        'Macbook'=>'Mac Book',
        'PS5'=>'PS5',
        'Refrigerator' => 'Refrigerator',
        'Microwave' => 'Microwave Oven',
        'Washing_Machine' => 'Washing Machine',
        'LED_TV' => '55 Inch LED TV',
        'Griller' => 'Griller',
        'Steam_Iron' => 'Steam Iron',
        'Heater' => 'Room Heater',
        'Smartwatch_999' => 'Smart Watch at Rs 999/-',
        'Smartwatch_FOC' => 'Smart Watch Free',
        'TWS_50' => 'TWS 3e 50% Off',
        'TWS_FOC' => 'TWS 3e Free',
        'Cashback_5100' => '5100 Cashback',
        'Cashback_9999' => '9999 Cashback',
        'Cashback_3100' => '3100 Cashback',
        'Cashback_2100' => '2100 Cashback',
        'Cashback_1100' => '1100 Cashback',
        'Cashback_500' => '500 Cashback',
        'Cashback_250' => '250 Cashback',
        'Cashback_100' => '100 Cashback',
        'Vshield_100' => 'V-Shield CDP Free',
        'Vshield_50' => 'V-Shield CDP 50% Off',
        'Vshield_20' => 'V-Shield CDP 20% Off',
        'Vshield_10' => 'V-Shield CDP 10% Off',
        'OTT' => 'WATCHO OTT Rs.299'
    ];

    $user_friendly_gift_name = isset($gift_names[$gift_detail]) ? $gift_names[$gift_detail] : $gift_detail;

    $response['message'] = "Congratulations! You have won $user_friendly_gift_name. Your gift has been successfully claimed! You will receive a notification with details on your registered email address within 30 working days.";
} else {
    $response['status'] = false;
    $response['message'] = "Unable to save claim data.";
}

$stmt->close();
$conn->close();

echo json_encode($response);

?>
