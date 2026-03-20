<?php
session_start();

include_once 'connection.php';
include_once 'usernavbar2.php';
if (isset($_SESSION["email"])) {
    $email = $_SESSION["email"];

    $user = "select * from users where email='$email'";
    $user_result = mysqli_query($con, $user);
    $user_row = mysqli_fetch_array($user_result);
}

date_default_timezone_set("Asia/Kolkata");
$billid = $_POST["billid"];
$remarks = $_POST["remarks"];
$currentDateTime = date('Y-m-d H:i:s');

// Check current status
$statusQuery = "SELECT `status` FROM `bill` WHERE `billid`='$billid'";
$statusResult = mysqli_query($con, $statusQuery);
$statusRow = mysqli_fetch_assoc($statusResult);
$currentStatus = $statusRow['status'];

$refund = false;
if ($currentStatus == 'paid' || $currentStatus == 'completed') {
    $refund = true;
    $newStatus = 'cancelled_refund';
    $msg = "Dear " . $user_row["fullname"] . ",\nYour Order is Cancelled with following reason .\n " . $remarks . "\n Your payment will be refunded within 3-5 business days.\n Date/Time " . $currentDateTime;
} else {
    $newStatus = 'cancelled';
    $msg = "Dear " . $user_row["fullname"] . ",\nYour Order is Cancelled with following reason .\n " . $remarks . "\n Date/Time " . $currentDateTime;
}

$update = "UPDATE `bill` SET `status`='$newStatus', `returnremarks`='$remarks' WHERE `billid`='$billid'";

if (mysqli_query($con, $update)) {
    // Restore stock
    $detailsQuery = "SELECT `productid`, `quantity` FROM `bill_details` WHERE `billid`='$billid'";
    $detailsResult = mysqli_query($con, $detailsQuery);
    while ($detail = mysqli_fetch_assoc($detailsResult)) {
        $productid = $detail['productid'];
        $quantity = $detail['quantity'];
        $updateStock = "UPDATE `product` SET `stock` = `stock` + $quantity WHERE `productid` = '$productid'";
        mysqli_query($con, $updateStock);
    }

    // Process refund if paid
    if ($refund) {
        // TODO: Integrate with payment gateway for actual refund
        // Example for Razorpay:
        // $api = new Api($key_id, $key_secret);
        // $api->refund->create(array('payment_id' => $payment_id, 'amount' => $grandTotal * 100));
        
        // For now, log the refund request
        $refundLog = "Refund initiated for Bill ID: $billid, Amount: " . $statusRow['grandtotal'] . ", Date: $currentDateTime\n";
        file_put_contents('refunds.log', $refundLog, FILE_APPEND);
    }

    $ch = curl_init();
    $mobile = $user_row["mobile"];
    
    // Ensure mobile number has country code (assuming India +91)
    if (!preg_match('/^\+/', $mobile)) {
        $mobile = '+91' . $mobile;
    }

    $_SESSION['sms_content'] = $msg;
    $_SESSION['sms_mobile'] = $mobile;
    
    // Send the actual SMS
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "http://server1.vmm.education/VMMCloudMessaging/AWS_SMS_Sender?");
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS,
        "username=JulyBatchPHP2019&password=PHFDUD2Y&message=" . urlencode($msg) . "&phone_numbers=" . $mobile);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $server_output = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    // Log for debugging
    error_log("SMS to $mobile: $msg | Response: $server_output | HTTP Code: $http_code");
    
    echo "Update Success";

    $msgged = "cancelledorder";
    header("location:myorders.php?msg=$msgged");
} else {
    echo "Update Failed";
    header("location:myorders.php");
}

