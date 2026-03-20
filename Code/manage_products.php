<?php
include_once "connection.php";
// include_once "adminhome.php";
$action = $_POST['action'];
switch ($action) {
    case 'add':

        $productname = $_POST['productname'];
        $price = $_POST['price'];
        $discount = $_POST['discount'];
        $stock= $_POST['stock'];
        // $photo= $_POST['photo'];
        $description= $_POST['description'];
        $subcategoryid=$_POST['subcategory'];
        $categoy=$_POST['categories'];
        $available = $_POST['available'];

        $temp_path = $_FILES['photo']['tmp_name'];
        $org_path = $_FILES['photo']['name'];
        $filesize=round( $_FILES['photo']['size']/1024,2);
        $ext = strtolower(pathinfo($org_path, PATHINFO_EXTENSION));
        if ($ext != "jpg" && $ext != "png") {
            echo "please select jpg or png file only";
        }

        else {
            move_uploaded_file($temp_path, "uploads/$org_path");

            // INSERT INTO `product`(`productid`, `productname`, `price`, `discount`, `stock`, `photo`, `description`, `subcategoryid`) VALUES ()

            $insertQuery = "INSERT INTO `product`(`productname`, `price`, `discount`, `stock`, `photo`, `description`, `subcategoryid`,`categoryname`,`available`) VALUES ('$productname','$price','$discount','$stock','uploads/$org_path','$description','$subcategoryid','$categoy','$available')";
            // echo $insertQuery;
            $result = mysqli_query($con, $insertQuery);

                if ($result) {
                    $msg="added";
                    header("location:products.php?msg=$msg");
                } else {
                    $msg="notadded";
                    header("location:products.php?msg=$msg");
                }
            }
                break;

    case 'delete':
            $id = $_POST['productid'];

            $deleteQuery = "delete from `product` where productid='$id'";
            // echo $deleteQuery;
            if (mysqli_query($con, $deleteQuery)) {
                $msg="success";
                header("location:products.php?msg=$msg");
            } else {
                $msg="failed";
                header("location:products.php?msg=$msg");
                // echo $deleteQuery;
            }
            break;

    case 'update':
        $productid = $_POST['productid'];
        $productname = $_POST['productname'];
        $price = $_POST['price'];
        $discount = $_POST['discount'];
        $stock = $_POST['stock'];
        $description = $_POST['description'];
        $subcategoryid = $_POST['subcategory'];
        $categoryname = $_POST['categories'];
        $available = $_POST['available'];

        $setParts = [
            "`productname`='$productname'",
            "`price`='$price'",
            "`discount`='$discount'",
            "`stock`='$stock'",
            "`description`='$description'",
            "`subcategoryid`='$subcategoryid'",
            "`categoryname`='$categoryname'",
            "`available`='$available'"
        ];

        if ($_FILES['photo']['error'] == 0) {
            $temp_path = $_FILES['photo']['tmp_name'];
            $org_path = $_FILES['photo']['name'];
            $filesize = round($_FILES['photo']['size']/1024, 2);
            $ext = strtolower(pathinfo($org_path, PATHINFO_EXTENSION));
            if ($ext != "jpg" && $ext != "png") {
                echo "please select jpg or png file only";
                exit();
            } else {
                move_uploaded_file($temp_path, "uploads/$org_path");
                $setParts[] = "`photo`='uploads/$org_path'";
            }
        }

        $setClause = implode(', ', $setParts);
        $updateQuery = "UPDATE `product` SET $setClause WHERE `productid`='$productid'";
        $result = mysqli_query($con, $updateQuery);
        if ($result) {
            $msg = "updated";
            header("location:products.php?msg=$msg");
        } else {
            $msg = "notupdated";
            header("location:products.php?msg=$msg");
        }
        break;

    case 'toggle_available':
        $productid = $_POST['productid'];
        $toggleQuery = "UPDATE `product` SET `available` = 1 - `available` WHERE `productid` = '$productid'";
        if (mysqli_query($con, $toggleQuery)) {
            $msg="updated";
            header("location:products.php?msg=$msg");
        } else {
            $msg="notupdated";
            header("location:products.php?msg=$msg");
        }
        break;

}