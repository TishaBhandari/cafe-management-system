<?php
session_start();
include_once("conn.php");
if (!isset($_SESSION['uemail']))
    header("location:login.php");

if (isset($_REQUEST['btnLogout'])) {
    session_destroy();
    header("location:login.php");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" type="text/css" href="assets/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!--<script type="text/javascript" src="D:\AWD\minor project\jquery-3.7.1.min.js"></script>-->
    <script type="text/javascript" src="assets/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="assets/js/bootstrap.bundle.min.js"></script>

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
    <!-- <div> -->
        <div class="container mt-5">
            <div class="row" style="display:flex; justify-content:space-evenly;">
                <div class="col-md-3 p-3 p-md-1">
                    <div class="card" style="min-width:18rem">
                        <div class="bg-dark shadow-primary border-radius-lg py-3 pe-1">
                            <img src="images/download1.png" id="chart-bars" class="chart-canvas" height="212"
                                width="450"
                                style="display: block; box-sizing: border-box; height: 170px; width: 360.7px;object-fit:cover"
                                alt="">
                        </div>

                        <div class="card-body">
                            <h5>Website views</h5>
                            <p>Last Campaign Performance</p>
                        </div>
                        <div class="card-footer">
                            <span>schedule
                                campaign sent 2 days ago</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3  p-3 p-md-1">
                    <div class="card"  style="min-width:18rem">
                        <div class="bg-secondary shadow-primary border-radius-lg py-3 pe-1">
                            <img src="images/daily.png" id="chart-bars" class="chart-canvas" height="212" width="450"
                                style="display: block; box-sizing: border-box; height: 170px; width: 360.7px;" alt="">
                        </div>

                        <div class="card-body">
                            <h5>Daily Sales</h5>
                            <p>(+15%) increase in today sales.</p>
                        </div>
                        <div class="card-footer">
                            <span>schedule
                                updated 4 min ago</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3  p-3 p-md-1">
                    <div class="card" style="min-width:18rem">
                        <div class="bg-dark shadow-primary border-radius-lg py-3 pe-1">
                            <img src="images/task.png" id="chart-bars" class="chart-canvas" height="212" width="450"
                                style="display: block; box-sizing: border-box; height: 170px; width: 360.7px;" alt="">
                        </div>

                        <div class="card-body">
                            <h5>Website views</h5>
                            <p>Last Campaign Performance</p>
                        </div>
                        <div class="card-footer">
                            <span>schedule
                                campaign sent 2 days ago</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <!-- </div> -->
</body>
<script async defer src="https://buttons.github.io/buttons.js"></script>
<script src="assets/js/material-dashboard.min.js?v=3.0.0"></script>

</html>