<?php
include_once "usernavbar2.php";
?>

<?php 
    if(isset($_GET['msg'])) {
        if($_GET['msg'] == "query answer sent") {
            $email = $_GET['mail'];
            ?>
            <?php
        }
    }
    ?>

<style>
/* ✨ Modern MilkyStore User Query Reply Design ✨ */
body {
    background-color: #f8fafc;
    font-family: 'Poppins', sans-serif;
}

.container {
    margin-top: 30px;
}

.card-body {
    background: #ffffff;
    border-radius: 12px;
    padding: 25px;
    margin-bottom: 20px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
}

.card-body:hover {
    transform: scale(1.01);
    box-shadow: 0 5px 20px rgba(0,74,173,0.15);
}

.text-center b {
    color: #004aad;
    text-transform: uppercase;
    letter-spacing: 1px;
}

h5 b, h6 b {
    color: #004aad;
    font-weight: 600;
}

h5 {
    font-size: 17px;
}

h6 {
    font-size: 15px;
    color: #333;
}

strong {
    color: #00398f;
}

.alert-success {
    background-color: #e7f5ff;
    border: 1px solid #a3d0ff;
    color: #004aad;
    border-radius: 10px;
    padding: 10px 15px;
}

</style>

<div class="container">
    <div class="card-body text-center">
        <br>
        <h3><b>Query's Answers Replied To '<?php echo $email ?>' :</b></h3>
        <br>
    </div>
</div>

<?php
$srno = 1;
$sql = "SELECT * FROM contactus where `email`='$email'";
$result = mysqli_query($con, $sql);
while ($detail = mysqli_fetch_array($result)) {
?>
    <div class="container">
        <div class="card-body">
            <h5><b>'<?php echo $srno ?>'. <?php echo $detail[2] ?></b></h5>
            <hr style="border: 1px solid #e1e8ff;">
            <h6><b>Replied By MilkyStore.com :</b> <br> <?php echo $detail[3] ?></h6>
        </div>
    </div>
<?php
$srno++;
}
?>

<div class="container">
<?php
include_once "footerfiles.php";
?>
</div>
