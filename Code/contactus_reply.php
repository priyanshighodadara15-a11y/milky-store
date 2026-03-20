<?php
include_once "adminheader2.php";
?>
<style>
/* ✨ Match ContactUs Query Panel Design ✨ */
body {
    background-color: #f8fafc;
    font-family: 'Poppins', sans-serif;
}

.container {
    margin-top: 40px;
}

.card-body {
    background: #ffffff;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 2px 15px rgba(0,0,0,0.08);
}

.card-body h3 {
    color: #004aad;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    text-shadow: 1px 1px 1px rgba(0,0,0,0.1);
}

form {
    background: #ffffff;
    border-radius: 12px;
    padding: 35px;
    margin-top: 20px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
}

.form-group {
    margin-bottom: 20px;
    font-weight: 500;
    color: #004aad;
}

.form-group input[type="text"],
.form-group textarea {
    width: 100%;
    border: 1px solid #ced4da;
    border-radius: 10px;
    padding: 10px 12px;
    font-size: 15px;
    transition: all 0.3s ease;
    background-color: #f9fbff;
}

.form-group input[readonly],
.form-group textarea[readonly] {
    background-color: #f1f5ff;
    color: #555;
}

.form-group input:focus,
.form-group textarea:focus {
    border-color: #004aad;
    box-shadow: 0 0 6px rgba(0,74,173,0.2);
    outline: none;
}

label {
    color: #004aad;
    font-weight: 600;
    margin-bottom: 6px;
    display: inline-block;
}

.btn-info {
    background-color: #004aad;
    border: none;
    color: #fff;
    font-weight: 600;
    border-radius: 10px;
    transition: 0.3s ease;
    padding: 10px;
    width: 100%;
}

.btn-info:hover {
    background-color: #00398f;
    transform: scale(1.03);
}

textarea {
    resize: none;
    min-height: 120px;
}

</style>

<div class="container">
    <div class="card-body text-center">
        <br>
        <h3><b>Reply to Customer's Query</b></h3>
        <br>
    </div>
</div>

<?php
$email = $_GET['emailid'];
$queryid = $_GET['queryid'];
$query = $_GET['query'];
?>

<div class="container">
    <form method="post" action="manage_contactus.php" enctype="multipart/form-data">
        <div class="form-group">
            Customer's Email Id :
            <input type="text" name="email" value="<?php echo $email; ?>" readonly>
        </div>

        <div class="form-group">
            Query Id :
            <input type="text" name="querynum" value="<?php echo $queryid; ?>" readonly>
        </div>

        <div class="form-group">
            <label for="query" class="form-control-label">Query By Customer</label>
            <textarea name="query" class="form-control" readonly><?php echo $query; ?></textarea>
        </div>

        <div class="form-group">
            <label for="solved" class="form-control-label">Reply To <strong><?php echo $email; ?></strong></label>
            <textarea name="solved" class="form-control" placeholder="Reply To Customer"></textarea>
        </div>

        <div class="form-group">
            <input type="hidden" name="action" value="update" id="action">
            <input type="submit" value="UPDATE" class="btn btn-lg btn-info btn-block">
        </div>
    </form>
</div>
