<?php
session_start();
include_once("conn.php");
if (!isset($_SESSION['uemail']))
    header("location:login.php");

if (isset($_REQUEST['btnLogout'])) {
    session_destroy();
    header("location:login.php");
}

$res = mysqli_query($con, "select * from tbladmin");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>User Profile</title>
    <link rel="stylesheet" type="text/css" href="assets/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!--<script type="text/javascript" src="D:\AWD\minor project\jquery-3.7.1.min.js"></script>-->
    <script type="text/javascript" src="assets/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="assets/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" type="text/css" href="style.css">
    <script src='assets/angular.min.js'></script>
    <script src='assets/angular-route.min.js'></script>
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
    <section class="bg-secondary position-absolute" style="width:15rem;height: 100rem;">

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
    <div class="w-50 container mt-5" style="background-color: lightgray;">
        <h2 class="pt-3 text-center">Admin Profile</h2>
        <?php
        while ($x = mysqli_fetch_array($res)) {
            ?>
            <div class="row">
                <div class="col-md-6 mt-3">
                    <img width="70%" class="object-fit-cover" src="images/profileimg1.jpeg">

                </div>
                <div class="col-md-6 mt-5">
                    <label style="font-weight: bold;" class="fs-3 ">Name:</label>
                    <span class="fs-4"><?= $x['name']?></span>
                    <br>
                    <label style="font-weight: bold;" class="fs-3 fw-bold">Email Adress:</label>
                    <span class="fs-4"><?= $x['email']?></span>
                    <br>
                    <label style="font-weight: bold;" class="fs-3 fw-bold">Contact No:</label>
                    <span class="fs-4"><?= $x['contact']?></span>
                </div>

            </div>
            <?php
        }
        ?>


    </div>
</body>

</html>