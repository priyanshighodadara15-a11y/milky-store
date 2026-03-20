<?php
include "cart.php"; // define the class first
session_start();
if(isset($_POST['id'])) {
    $id = $_POST['id'];

    if(isset($_SESSION['products'])) {
        foreach($_SESSION['products'] as $key => $item) {
            // Now $item->id is accessible
            if($item->id == $id) {
                unset($_SESSION['products'][$key]);
            }
        }
        $_SESSION['products'] = array_values($_SESSION['products']);
    }

    echo "success";
}


exit;
?>
