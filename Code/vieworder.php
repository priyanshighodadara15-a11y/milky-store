<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Milky Store</title>

    <link rel="icon" href="dairy image set/logo.jpg">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8fafc;
            font-family: "Poppins", sans-serif;
        }

        h1, h2 {
            font-weight: 700;
            color: #0d6efd;
        }

        .order-section {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            padding: 25px;
            margin-bottom: 50px;
        }

        .table {
            border-radius: 12px;
            overflow: hidden;
            background-color: #fff;
        }

        .table thead {
            background-color: #0d6efd;
            color: white;
        }

        .table-hover tbody tr:hover {
            background-color: #f1f6ff;
        }

        .btn-info {
            background: #17a2b8;
            border: none;
            transition: 0.3s;
        }

        .btn-info:hover {
            background: #138496;
        }

        .btn-success {
            transition: 0.3s;
        }

        .btn-success:hover {
            background: #198754;
        }

        .text-dark {
            font-weight: 500;
        }

        .section-title {
            font-size: 1.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 25px;
            color: #333;
            text-shadow: 0 1px 1px rgba(0, 0, 0, 0.1);
        }

        .modal-content {
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        }
    </style>

    <script>
        function showmodal(bid) {
            document.getElementById("billid").value = bid;
            $("#deliverorder").modal("show");
        }
    </script>
</head>
<body>
<?php
include_once 'adminheader2.php';
?>

<div class="container mt-5 mb-5">
    <h2 class="text-center mb-5"><b>🧾 Orders Management Panel</b></h2>

    <!-- ✅ PENDING ORDERS -->
    <div class="order-section">
        <h3 class="section-title text-center text-warning"><i class="fa-solid fa-hourglass-half"></i> Pending Orders</h3>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle text-center">
                <thead>
                <tr>
                    <th>Sr No.</th>
                    <th>Order No.</th>
                    <th>Date Time</th>
                    <th>Grand Total</th>
                    <th>Payment Mode</th>
                    <th colspan="2">User Detail</th>
                    <th>Order Remarks</th>
                    <th colspan="2">Controls</th>
                </tr>
                </thead>
                <tbody>
                <?php
                $k = 0;
                include_once "connection.php";
                $sql1 = "SELECT * FROM `bill` INNER JOIN users ON bill.email = users.email WHERE bill.status ='pending'";
                $result = mysqli_query($con, $sql1);
                while ($order = mysqli_fetch_array($result)) {
                    $k++;
                    ?>
                    <tr>
                        <td><?php echo $k; ?></td>
                        <td><?php echo $order["billid"]; ?></td>
                        <td><?php echo $order["datetime"]; ?></td>
                        <td>₹<?php echo $order["grandtotal"]; ?></td>
                        <td><?php echo $order["paymentmethod"]; ?></td>
                        <td colspan="2">
                            <div><?php echo $order["fullname"]; ?></div>
                            <div><?php echo $order["email"]; ?></div>
                            <div><?php echo $order["mobile"]; ?></div>
                        </td>
                        <td><?php echo $order["remarks"]; ?></td>
                        <td><a class="btn btn-outline-primary btn-sm"
                               href="vieworderdetail.php?q=<?php echo $order['billid']; ?>&r=<?php echo $order['fullname']; ?>&s=<?php echo $order['mobile']; ?>">View</a></td>
                        <td><a class="btn btn-success btn-sm"
                               href="shiporder.php?q=<?php echo $order['billid']; ?>">Ship</a></td>
                    </tr>
                    <?php
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ✅ SHIPPED ORDERS -->
    <div class="order-section">
        <h3 class="section-title text-center text-info"><i class="fa-solid fa-truck"></i> Shipped Orders</h3>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle text-center">
                <thead>
                <tr>
                    <th>Sr No.</th>
                    <th>Order No.</th>
                    <th>Date Time</th>
                    <th>Grand Total</th>
                    <th>Payment Mode</th>
                    <th>User Detail</th>
                    <th colspan="2">Controls</th>
                </tr>
                </thead>
                <tbody>
                <?php
                $k = 0;
                $sql1 = "SELECT * FROM `bill` INNER JOIN users ON bill.email = users.email WHERE bill.status ='shipped'";
                $result = mysqli_query($con, $sql1);
                while ($order = mysqli_fetch_array($result)) {
                    $k++;
                    ?>
                    <tr>
                        <td><?php echo $k; ?></td>
                        <td><?php echo $order["billid"]; ?></td>
                        <td><?php echo $order["datetime"]; ?></td>
                        <td>₹<?php echo $order["grandtotal"]; ?></td>
                        <td><?php echo $order["paymentmethod"]; ?></td>
                        <td>
                            <div><?php echo $order["fullname"]; ?></div>
                            <div><?php echo $order["email"]; ?></div>
                            <div><?php echo $order["mobile"]; ?></div>
                        </td>
                        <td><button class="btn btn-info btn-sm" onclick="showmodal(<?php echo $order['billid']; ?>)">Deliver</button></td>
                        <td><a class="btn btn-outline-primary btn-sm"
                               href="vieworderdetail.php?q=<?php echo $order['billid']; ?>&r=<?php echo $order['fullname']; ?>&s=<?php echo $order['mobile']; ?>">View</a></td>
                    </tr>
                    <?php
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ✅ DELIVERED ORDERS -->
    <div class="order-section">
        <h3 class="section-title text-center text-success"><i class="fa-solid fa-circle-check"></i> Delivered Orders</h3>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle text-center">
                <thead>
                <tr>
                    <th>Sr No.</th>
                    <th>Order No.</th>
                    <th>Date Time</th>
                    <th>Grand Total</th>
                    <th>Payment Mode</th>
                    <th>User Detail</th>
                    <th>Controls</th>
                </tr>
                </thead>
                <tbody>
                <?php
                $k = 0;
                $sql1 = "SELECT * FROM `bill` INNER JOIN users ON bill.email = users.email WHERE bill.status ='delievered'";
                $result = mysqli_query($con, $sql1);
                while ($order = mysqli_fetch_array($result)) {
                    $k++;
                    ?>
                    <tr>
                        <td><?php echo $k; ?></td>
                        <td><?php echo $order["billid"]; ?></td>
                        <td><?php echo $order["datetime"]; ?></td>
                        <td>₹<?php echo $order["grandtotal"]; ?></td>
                        <td><?php echo $order["paymentmethod"]; ?></td>
                        <td>
                            <div><?php echo $order["fullname"]; ?></div>
                            <div><?php echo $order["email"]; ?></div>
                            <div><?php echo $order["mobile"]; ?></div>
                        </td>
                        <td><a class="btn btn-outline-primary btn-sm"
                               href="vieworderdetail.php?q=<?php echo $order['billid']; ?>&r=<?php echo $order['fullname']; ?>&s=<?php echo $order['mobile']; ?>">View</a></td>
                    </tr>
                    <?php
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ✅ CANCELLED ORDERS -->
    <div class="order-section">
        <h3 class="section-title text-center text-danger"><i class="fa-solid fa-ban"></i> Cancelled Orders</h3>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle text-center">
                <thead>
                <tr>
                    <th>Sr No.</th>
                    <th>Order No.</th>
                    <th>Date Time</th>
                    <th>Grand Total</th>
                    <th>Payment Mode</th>
                    <th>User Detail</th>
                    <th>Remarks</th>
                    <th>Controls</th>
                </tr>
                </thead>
                <tbody>
                <?php
                $k = 0;
                $sql1 = "SELECT * FROM `bill` INNER JOIN users ON bill.email = users.email WHERE bill.status ='cancelled'";
                $result = mysqli_query($con, $sql1);
                while ($order = mysqli_fetch_array($result)) {
                    $k++;
                    ?>
                    <tr>
                        <td><?php echo $k; ?></td>
                        <td><?php echo $order["billid"]; ?></td>
                        <td><?php echo $order["datetime"]; ?></td>
                        <td>₹<?php echo $order["grandtotal"]; ?></td>
                        <td><?php echo $order["paymentmethod"]; ?></td>
                        <td>
                            <div><?php echo $order["fullname"]; ?></div>
                            <div><?php echo $order["email"]; ?></div>
                            <div><?php echo $order["mobile"]; ?></div>
                        </td>
                        <td><?php echo $order["returnremarks"]; ?></td>
                        <td><a class="btn btn-outline-primary btn-sm"
                               href="vieworderdetail.php?q=<?php echo $order['billid']; ?>&r=<?php echo $order['fullname']; ?>&s=<?php echo $order['mobile']; ?>">View</a></td>
                    </tr>
                    <?php
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL -->
<div class="modal fade" id="deliverorder" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">Order Received By</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="orderreceivedaction.php" method="post">
                <div class="modal-body">
                    <div class="mb-3">
                        <input type="text" name="person" id="person" placeholder="Enter receiver name" class="form-control">
                    </div>
                    <input type="hidden" name="billid" id="billid">
                    <input type="hidden" name="fullname" id="fullname">
                    <input type="hidden" name="mobile" id="mobile">
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-info">Add</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php
include_once 'footerfiles.php';
?>
</body>
</html>
