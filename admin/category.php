<?php
session_start();
include_once("conn.php");
if (!isset($_SESSION['uemail']))
    header("location:login.php");

if (isset($_REQUEST['btnLogout'])) {
    session_destroy();
    header("location:login.php");
}
if (isset($_REQUEST['btnAdd'])) {
    $cat = $_REQUEST['catname'];
    // $img = $_REQUEST['fup']['name'];
    // copy($_FILES['fup']['tmp_name'], "images/" . $img) or die("image mei locha hai");
    $qry = "insert into tblcategory values(null,'$cat')";
    mysqli_query($con, $qry) or die($qry);
    header("location:category.php");

}
if (isset($_REQUEST['did'])) {
    $id = $_REQUEST['did'];
    $qry = "delete from tblcategory where categoryid=$id";

    mysqli_query($con, $qry);
}
$res = mysqli_query($con, "select * from tblcategory");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categotry</title>
    <link rel="stylesheet" type="text/css" href="assets/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!--<script type="text/javascript" src="D:\AWD\minor project\jquery-3.7.1.min.js"></script>-->
    <script type="text/javascript" src="assets/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="assets/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" type="text/css" href="style.css">
    <link rel="stylesheet" href="assets/bootrstrap.min.css">



</head>

<body>
    <form method="post">
        <div class="bg-dark" style="min-height:70px;">
            <div class="row w-100">
                <h5 class="col-md-11 text-white mt-4">Welcome ,
                    <?php echo $_SESSION['uemail'] ?>
                </h5>
                <div class="col-md-1 w-20 mt-3">
                    <input name="btnLogout" id="" class="btn btn-light" type="submit" value="LogOut">
                </div>
            </div>
        </div>
    </form>

    <div style="width:100%;height:1px"></div>
    <nav style="justify-content: space-evenly;"
        class="bg-dark text-white p-3 d-flex align-items-center justify-content-between">
        <div>
            <span class="fs-1 name">
                <h3>LAZEEZO</h3>
            </span>
        </div>
        <div>
            <input type="search" class="bg-transparent border border-1 p-2" style="width:300px;border-radius: 10px;"
                id="" name="">
            <input type="button" class="btn btn-outline-light" value="search">

        </div>
    </nav>
    <section class="bg-secondary position-absolute" style="width:15rem;height: 45rem;">

        <div class=" text-center mt-5" style="font-family: serif;">
            <a href="dashboard.php" style="line-height: 50px;" class="d-block text-decoration-none text-white fs-4">
                <span style="font-size: 20px;">Dashboard</span>
            </a>
            <a href="category.php" style="line-height: 60px;" class="d-block text-decoration-none text-white fs-4">
                <span style="font-size: 20px;">Category</span>
            </a>
            <a href="products.php" style="line-height: 60px;" class=" d-block text-white fs-4">
                <span style="font-size: 20px;">Product</span>
            </a>
            <a href="users.php" style="line-height: 60px;" class=" d-block text-white fs-4">
                <span style="font-size: 20px;">View users</span>
            </a>
            <a href="profile.php" style="line-height:60px;" class=" d-block text-white fs-4">
                <span style="font-size: 20px;">profile</span>
            </a>

        </div>
    </section>
    <div class="mt-5 w-50 container">
        <form method="post" class=" border border-1 border-dark p-3 mt-5">
            <h3 class="text-center text-dark">Category</h3>
            <div class="mb-3">
                <label class="fs-4 mb-2" style="font-family:serif;font-size: 17px;">Enter Category ID:</label>
                <input type="text" class="form-control border border-secondary" name="catid" id="">
            </div>
            <div class="mb-3">
                <label class="fs-4 mb-2" style="font-family:serif;font-size: 17px;">Enter Category Name:</label>
                <input type="text" class="form-control border border-secondary" name="catname" id="">
            </div>

            <div class="d-flex justify-content-between">
                <input class="w-25 btn btn-dark" value="insert" type="submit" name="btnAdd" />
                <button class="w-25 btn btn-dark">Update</button>
                <button class="w-25 btn btn-dark">Delete</button>

            </div>
        </form>
    </div>
    <table border="1" cellpadding="5px" cellspacing="5px" class="w-50 container table table-light table-hover mt-5">
        <tr>
            <th>Category id</th>
            <th>Category Name</th>

            <th>Operations</th>
        </tr>
        <?php
        while ($x = mysqli_fetch_array($res)) {
            ?>
            <tr>
                <td><?= $x['categoryid'] ?></td>
                <td><?= $x['categoryname'] ?></td>

                <td>
                    <a href="category.php?did=<?= $x['categoryid'] ?>" class="btn btn-dark">Delete</a>
                    <a href="Cupdate.php?uid=<?= $x['categoryid'] ?>" class="btn btn-dark">Update</a>
                </td>
            </tr>
            <?php
        }
        ?>
    </table>
</body>

</html>