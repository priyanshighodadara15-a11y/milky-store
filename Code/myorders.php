<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>View Orders</title>

    <style>
    /* ✨ Modern MilkyStore Order Page Design ✨ */
    body {
        background-color: #f8fafc;
        font-family: 'Poppins', sans-serif;
    }

    .container-fluid {
        margin-top: 40px;
        padding: 20px;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
    }

    .table th {
        background-color: #004aad;
        color: white;
        text-align: center;
        padding: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .table td {
        padding: 10px 14px;
        text-align: center;
        color: #333;
        font-size: 15px;
        vertical-align: middle;
    }

    .table tr:nth-child(even) {
        background-color: #f3f7ff;
    }

    .table tr:hover {
        background-color: #eaf2ff;
        transform: scale(1.01);
        transition: all 0.3s ease;
    }

    .alert {
        border-radius: 10px;
        padding: 12px 15px;
        margin: 15px auto;
        width: 80%;
        box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    }

    .alert-danger {
        background-color: #ffe8e8;
        border-left: 5px solid #d93025;
        color: #b71c1c;
    }

    .alert a.close {
        text-decoration: none;
        color: #555;
        font-weight: bold;
    }

    h2, h3 {
        color: #004aad;
        text-align: center;
        margin-bottom: 25px;
        font-weight: 700;
        text-transform: uppercase;
    }

    a i.fa-info-circle {
        font-size: 20px;
        color: #004aad;
        transition: all 0.3s ease;
    }

    a i.fa-info-circle:hover {
        color: #002e6e;
        transform: scale(1.2);
    }

    .table td:first-child {
        font-weight: 600;
        color: #004aad;
    }

    </style>
</head>

<body onload="getCartCount()">
<?php
session_start();
include_once 'usernavbar2.php';
?>
<br>

<div>
<?php 
    if(isset($_GET['msg'])) {
        if($_GET['msg'] == "cancelledorder") {
            ?>
            <div style="margin-top: 15px;">
                <div class="alert alert-danger">
                    <a href="#" data-dismiss="alert" class="close">&times;</a>
                    <small>The order you selected for cancellation is</small> <strong>Cancelled Successfully</strong>
                </div>
            </div>
            <?php
        }
    }
    
    // Show SMS content if available
    if(isset($_SESSION['sms_content']) && isset($_SESSION['sms_mobile'])) {
        ?>
        <div style="margin-top: 15px;">
            <div class="alert alert-info">
                <a href="#" data-dismiss="alert" class="close">&times;</a>
                <strong>SMS Sent to <?php echo $_SESSION['sms_mobile']; ?>:</strong><br>
                <?php echo $_SESSION['sms_content']; ?>
            </div>
        </div>
        <?php
        unset($_SESSION['sms_content']);
        unset($_SESSION['sms_mobile']);
    }
?>
</div>

<div class="container-fluid">
    <h3><b>Your Orders</b></h3>
    <table class="table table-responsive">
        <thead>
        <tr>
            <th>Sr No.</th>
            <th>Bill ID</th>
            <th>Bill Date</th>
            <th>Address</th>
            <th>Payment Method</th>
            <th>Grand Total</th>
            <th>Status</th>
            <th>View Detail</th>
        </tr>
        </thead>
        <tbody>
        <?php
        $k = 0;
        $order = "SELECT * FROM `bill` where email='$email'";
        $result = mysqli_query($con, $order);
        while ($bill = mysqli_fetch_array($result)) {
            $k++;
            ?>
            <tr>
                <td><?php echo $k; ?></td>
                <td><?php echo $bill["billid"]; ?></td>
                <td><?php echo $bill["datetime"]; ?></td>
                <td><?php echo $bill["address"] . " " . $bill["city"] . " " . $bill["zipcode"]; ?></td>
                <td><?php echo $bill["paymentmethod"]; ?></td>
                <td>₹<?php echo $bill["grandtotal"]; ?></td>
                <td>
                    <?php 
                    if($bill["status"] == "cancelled") {
                        echo "<span style='color:#d93025; font-weight:600;'>Cancelled</span>";
                    } else {
                        echo "<span style='color:#009432; font-weight:600;'>".$bill["status"]."</span>";
                    }
                    ?>
                </td>
                <?php
                if($bill["status"] != "cancelled") {
                ?>
                <td>
                    <a href="billdetail.php?q=<?php echo $bill["billid"];?>&a=<?php echo $bill["status"]; ?>">
                        <i class="fa fa-s15 fa-info-circle"></i>
                    </a>
                </td>
                <?php
                } else {
                    echo "<td>—</td>";
                }
                ?>
            </tr>
            <?php
        }
        ?>
        </tbody>
    </table>
</div>

<br>
<?php
include_once 'adminfooter.php';
?>

<script src="AdditionalFiles/js/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.3/jquery.validate.min.js"></script>
<script src="AdditionalFiles/js/popper.min.js"></script>
<script src="AdditionalFiles/js/bootstrap.js"></script>
<script src="AdditionalFiles/js/script.js"></script>

</body>
</html>
