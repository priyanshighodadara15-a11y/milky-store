<?php
include_once "adminheader2.php";
?>
<style>
/* 🌟 Modernized Design Styling */
body {
    background: linear-gradient(to bottom right, #f0f9ff, #e0f2fe);
    font-family: 'Poppins', sans-serif;
}

.container {
    margin-top: 40px;
}

.card-body h2 {
    color: #0d6efd;
    text-transform: uppercase;
    font-weight: 700;
    letter-spacing: 1px;
    text-shadow: 1px 1px 2px #a8c5ff;
}

.table thead {
    background: linear-gradient(90deg, #007bff, #00c6ff);
    color: white;
}

.table {
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.table tbody tr:hover {
    background-color: #f1f7ff;
    transition: 0.3s;
}

.btn-warning {
    background-color: #ffc107;
    border: none;
    font-weight: 600;
}

.btn-warning:hover {
    background-color: #e0a800;
    transform: scale(1.05);
    transition: all 0.3s ease;
}

.btn-danger {
    background-color: #dc3545;
    border: none;
    font-weight: 600;
}

.btn-danger:hover {
    background-color: #bb2d3b;
    transform: scale(1.05);
    transition: all 0.3s ease;
}

.alert {
    border-radius: 10px;
    font-weight: 500;
}

.card-body {
    background: white;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
}

th, td {
    vertical-align: middle !important;
    text-align: center;
}
</style>

<div class="container">
    <div class="card-body">
        <br>
        <h2 class="text-center"><b>CUSTOMER'S QUERIES PANEL</b></h2>
        <br>
    </div>

    <div>
        <?php 
        if(isset($_GET['msg'])) {
            if($_GET['msg'] == "query answer sent") { ?>
                <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
                    <strong>✔ Query Answer Sent Successfully!</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
        <?php } elseif($_GET['msg'] == "query answer not sent") { ?>
                <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
                    <strong>✖ Query Answer Not Sent!</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
        <?php } elseif($_GET['msg'] == "delsuccess") { ?>
                <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
                    <strong>🗑 Query Deleted Successfully!</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
        <?php } elseif($_GET['msg'] == "delfailed") { ?>
                <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
                    <strong>⚠ Query Not Deleted!</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
        <?php } } ?>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Query No.</th>
                        <th>Email Id</th>
                        <th>Query</th>
                        <th>Replied By Admin</th>
                        <th colspan="2">Controls</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $nrt = "Not Replied Yet";
                    include_once "connection.php";
                    $srno = 1;
                    $selectpro = "select * from contactus";
                    $result = mysqli_query($con, $selectpro);
                    while ($row = mysqli_fetch_array($result)) {
                    ?>
                    <tr>
                        <td><?php echo $srno; ?></td>
                        <td><?php echo $row[0]; ?></td>
                        <td><?php echo $row[1]; ?></td>
                        <td><?php echo $row[2]; ?></td>
                        <td>
                            <?php 
                            if($row[3]=='noooo'){
                                echo "<span class='badge bg-danger'>Not Replied Yet</span>";
                            }else{
                                echo "<span class='badge bg-success'>".$row[3]."</span>";
                            }
                            ?>
                        </td>
                        <td>
                            <a href='contactus_reply.php?queryid=<?php echo $row[0]; ?>&emailid=<?php echo $row[1]; ?>&query=<?php echo $row[2]; ?>' class='btn btn-warning btn-sm'>
                                <i class='fas fa-edit'></i> Reply
                            </a>
                        </td>
                        <td>
                            <form onsubmit="return confirm('Are you sure you want to delete this query?')" action="manage_contactus.php" method="post" style="display:inline-block;">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="queryid" value="<?php echo $row[0]; ?>" id="queryid">
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class='fas fa-trash-alt'></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php
                    $srno++;
                    }
                    ?>
                </tbody>             
            </table>
        </div>
    </div>
</div>
