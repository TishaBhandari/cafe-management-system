<?php
session_start();
@include_once("conn.php");

if (isset($_SESSION['uemail'])) {
    header("location:home.php");
}

if (isset($_REQUEST['btnLog'])) {
    $email = $_REQUEST['email'];
    $pwd = $_REQUEST['password'];

    $qry = "select * from tbluser where email='$email' and password='$pwd'";

    $res = mysqli_query($con, $qry) or die($qry);

    if (mysqli_num_rows($res) > 0) {
        $userdata = mysqli_fetch_array($res);
        $_SESSION['uid'] = $userdata['userid'];
        $_SESSION['uemail'] = $userdata['email'];
        $_SESSION['pss'] = $userdata['password'];
        header("location:home.php");
    } else {
        echo "Invalid username or password";
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Design by foolishdeveloper.com -->
    <title>login</title>
    <link rel="stylesheet" type="text/css" href="assets/bootstrap.min.css">

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">
    <script type="text/javascript" src="assets/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="assets/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" type="text/css" href="style.css">
    <script src='angular.min.js'>   </script>

    <!--Stylesheet-->
    <style media="screen">
        *,
        *:before,
        *:after {
            padding: 0;
            margin: 0;
            box-sizing: border-box;
        }

        form {
            height: 520px;
            width: 400px;

            color: black;
            position: absolute;
            transform: translate(-50%, -50%);
            top: 50%;
            left: 50%;
            border-radius: 10px;
            backdrop-filter: blur(30px);
            border: 2px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 0 40px rgba(8, 7, 16, 0.6);
            padding: 50px 35px;
        }

        form * {
            font-family: 'Poppins', sans-serif;
            /*color: black;*/
            color: #ffffff;
            letter-spacing: 0.5px;
            outline: none;
            border: none;
        }

        form h3 {
            font-size: 32px;
            font-weight: 500;
            line-height: 42px;
            text-align: center;
        }

        label {

            display: block;
            margin-top: 30px;
            font-size: 16px;
            font-weight: 500;
        }

        input {
            display: block;
            height: 50px;
            width: 100%;
            background-color: white;
            background-color: rgba(255, 255, 255, 0.07);
            border-radius: 3px;
            padding: 0 10px;
            margin-top: 8px;
            font-size: 14px;
            font-weight: 300;
        }

        ::placeholder {
            color: #e5e5e5;
        }

        button {
            margin-top: 50px;
            width: 100%;
            background-color: #ffffff;
            color: #080710;
            padding: 15px 0;
            font-size: 18px;
            font-weight: 600;
            border-radius: 5px;
            cursor: pointer;
        }

        .social {
            margin-top: 30px;
            display: flex;
        }

        .social div {
            background: red;
            width: 150px;
            border-radius: 3px;
            padding: 5px 10px 10px 5px;
            background-color: rgba(255, 255, 255, 0.27);
            color: #eaf0fb;
            text-align: center;
        }

        .social div:hover {
            background-color: rgba(255, 255, 255, 0.47);
        }

        .social .fb {
            margin-left: 25px;
        }

        .social i {
            margin-right: 4px;
        }
    </style>
</head>

<body>
    <img src="images/foodi.png" class="w-100" height="730px">
    <form class="mt-5 ">
        <h3>Login Here</h3>

        <label for="username">Email:</label>
        <input type="text" name="email" placeholder="Email" id="username">


        <label for="password">Password:</label>
        <input type="password" name="password" placeholder="Password" id="password">

        <input type="submit" name="btnLog" class="btn btn-light mt-4" value="Log In">
    </form>
</body>

</html>