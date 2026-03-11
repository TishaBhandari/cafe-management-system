<?php
session_start();
@include_once("conn.php");

if (isset($_SESSION['uemail'])) {
    header("location:category.php");
}

if (isset($_REQUEST['btnLog'])) {
    $email = $_REQUEST['email'];
    $pwd = $_REQUEST['password'];

    $qry = "select * from tbladmin where email='$email' and password='$pwd'";

    $res = mysqli_query($con, $qry) or die($qry);

    if (mysqli_num_rows($res) > 0) {
        $userdata = mysqli_fetch_array($res);
        $_SESSION['uemail'] = $userdata['email'];
        $_SESSION['pss'] = $userdata['password'];
        header("location:category.php");
    } else {
        echo "Invalid username or password";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <link rel="stylesheet" type="text/css" href="assets/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!--<script type="text/javascript" src="D:\AWD\minor project\jquery-3.7.1.min.js"></script>-->
    <script type="text/javascript" src="assets/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="assets/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" type="text/css" href="style.css">
    <script src='assets/angular.min.js'></script>
    <script src='assets/angular-route.min.js'></script>
    <link href="admin_login.css" rel="stylesheet" type="text/css" />

</head>

<body>
    <form method="post" class="w-25 border border-dark p-3 mt-4 container">
        <h3 class="text-info text-center">Login Page</h3>
        <div class="mt-4">
            <label>Enter An Email:</label>
            <input type="email" name="email" class="form-control" placeholder="Email" id="">
        </div>
        <div class="mt-4">
            <label>Enter Password:</label>
            <input type="password" name="password" placeholder="Password" class="form-control" id="">
        </div>
        <div class="mt-4">
            <input type="submit" name="btnLog" value="Login" class="btn btn-dark w-25">
        </div>
    </form>

</body>

</html>