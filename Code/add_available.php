<?php
$con = mysqli_connect('127.0.0.1', 'root', null, 'shoppingdb_clg');
if (!$con) {
    die('connection failed ' . mysqli_connect_error());
}
$query = "ALTER TABLE product ADD COLUMN available TINYINT(1) DEFAULT 1";
if (mysqli_query($con, $query)) {
    echo "Column added successfully";
} else {
    echo "Error: " . mysqli_error($con);
}
?>