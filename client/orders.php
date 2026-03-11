<?php
session_start();
include_once("conn.php");
if (!isset($_SESSION['uemail']))
    header("location:login1.php");

if (isset($_REQUEST['btnLogout'])) {
    session_destroy();
    header("location:login1.php");
}
$id = $_SESSION['uid'];

 $res = mysqli_query($con, "select * from tblorder o,tblproduct p,tbluser u where o.productid=p.productid and o.userid=u.userid and o.userid=$id");
$cunt = mysqli_query($con, "select sum(p.price) as totalPrice from tblorder o,tblproduct p,tbluser u where o.productid=p.productid and o.userid=u.userid and o.userid=$id");
if (isset($_REQUEST['did'])) {
    $id = $_REQUEST['did'];
    $qry = "delete from tblorder where orderid=$id";

    mysqli_query($con, $qry);
}
$res = mysqli_query($con, "select * from tblorder o,tblproduct p,tbluser u where o.productid=p.productid and o.userid=u.userid and o.userid=$id");


?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>
    <link rel="stylesheet" type="text/css" href="assets/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script type="text/javascript" src="D:\AWD\minor project\jquery-3.7.1.min.js"></script>
    <script type="text/javascript" src="assets/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="assets/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" type="text/css" href="style.css">
    <style>
        .card {
            overflow: hidden;
            transition: linear 2s;
            height: 370px;
            width: 340px;

        }

        .img1 {
            border-style: inset;
            /*border-color: darkgrey;*/
            transition: linear 2s;
            height: 370px;
            width: 340px;

        }

        .img1:hover {

            transform: scale(1.2);
            overflow: hidden;

        }

        .nave {
            text-decoration: underline;

        }
    </style>
</head>

<body>
    <nav class="bg-dark p-2 d-flex justify-content-between">
        <span class="text-white">lazeezo@gmail.com</span>
        <form method="post">

            <input type="submit" class="btn btn-outline-light" name="btnLogOut" value="Log Out">
        </form>
    </nav>
    <nav class="nav w-100">
        <h5 class="logo mt-2">LAZEEZO</h5>
        <div class="">
            <ul class="nav p-2 bg-white  custom-nav ul">
                <li class="nav-item ">
                    <a class="nav-link" href="home.php">Home</a>
                </li>
                <li class="nav-item ">
                    <a class="nav-link" href="about.php">About</a>
                </li>
                <li class="nav-item ">
                    <a class="nav-link" href="contact.php">contact</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle cursor-pointer" href="#" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        Menu
                    </a>
                    <ul class="dropdown-menu ">
                        <li><a class="dropdown-item" href="veg.php">Veg</a></li>
                        <li><a class="dropdown-item" href="nonveg.php">Non-veg</a></li>
                        <li><a class="dropdown-item" href="baverages.php">Baverages</a></li>
                        <li><a class="dropdown-item" href="desserts.php">Desserts</a></li>
                    </ul>
                </li>
            </ul>
        </div>
        <div>
            <div class="d-flex justify-content-center align-items-baseline mt-3  m-3">
                <a href="https://www.instagram.com/?hl=en" class="text-dark">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                        viewBox="0 0 448 512">
                        <!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                        <path
                            d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z" />
                    </svg></a>&nbsp;&nbsp;&nbsp;
                <a href="orders.php" class="text-dark">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                        class="bi bi-cart-fill" viewBox="0 0 16 16">
                        <path
                            d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2" />
                    </svg>
                </a>
                &nbsp;&nbsp;&nbsp;
                <a href="https://www.facebook.com/" class="text-dark">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                        class="bi bi-facebook" viewBox="0 0 16 16">
                        <path
                            d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951" />
                    </svg></a>&nbsp;&nbsp;&nbsp;
                <a href="login1.html" class="text-dark">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                        class="bi bi-person" viewBox="0 0 16 16">
                        <path
                            d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10s-3.516.68-4.168 1.332c-.678.678-.83 1.418-.832 1.664z" />
                    </svg></a>&nbsp;&nbsp;&nbsp;
                <a href="https://mail.google.com/mail/u/0/#inbox" class="text-dark">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                        class="bi bi-envelope-fill" viewBox="0 0 16 16">
                        <path
                            d="M.05 3.555A2 2 0 0 1 2 2h12a2 2 0 0 1 1.95 1.555L8 8.414zM0 4.697v7.104l5.803-3.558zM6.761 8.83l-6.57 4.027A2 2 0 0 0 2 14h12a2 2 0 0 0 1.808-1.144l-6.57-4.027L8 9.586zm3.436-.586L16 11.801V4.697z" />
                    </svg></a>
            </div>

        </div>
    </nav>
    <div class="mt-5" align="center" style="color:black;/*#707478*/;font-family: serif;">
        <h2>Your Orders</h2>
    </div>
    <div class="container w-100 h-100">
        <div class="row p-3">
            <table border="1" style="max-width:1000px" cellpadding="5px" cellspacing="5px"
                class="container table table-light table-hover mt-5">
                <tr>
                    <th>Order Id</th>
                    <th>product Name</th>
                    <th>product Image</th>
                    <th>Product Price</th>
                    <th>Order Date</th>
                    <th>Operations</th>
                </tr>
                <?php
                while ($x = mysqli_fetch_array($res)) {
                    ?>
                    <tr>
                        <td><?= $x['orderid'] ?></td>
                        <td><?= $x['title'] ?></td>


                        <td><img height="100px" width="100px" src="images/<?= $x['img'] ?>"
                                style="background-size:cover;object-fit:cover;" alt="">
                        </td>
                        <td><?= $x['price'] ?></td>
                        <td><?= $x['odate'] ?></td>
                        <td>
                            <form method="post">
                                <input type="hidden" name="did" value="<?= $x['orderid'] ?>">
                                <input type="submit" class="btn btn-dark" value="Delete" name="btnDel" />
								
                            </form>


                        </td>
                    </tr>
                    <?php
                }
                ?>
                <tr>
                    <td colspan="3" class="text-center" style="font-size:30px">Total Price</td>

                    <?php
                    while ($y = mysqli_fetch_array($cunt)) {
                        ?>
                        <td colspan="3" class="text-center" style="font-size:30px"><?= $y['totalPrice'] ?></td>
                        <?php
                    }
                    ?>
                </tr>
            </table>

        </div>
    </div>
    <footer class=" footer p-3 bg-dark text-white" style="height:230px;">
        <div class="footer-main">
            <div class="container">
                <div class="row footer-navs">
                    <div class="col-lg-4">
                        <div class="footer-widget p-2 m-1">
                           <h4 class="widget-title">LAZEEZO</h4><br>
                            <nav class="navi flex-column">
                                <P>Here you can order food form LAZEEZO<br>
                                    and veg and nonveg both<br> and also Desserts and Baverages.
                                </P>
                            </nav>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="footer-widget p-2 m-1">
                            <h6 class="widget-title">ABOUT US</h6>
                            <nav class="navi flex-column ">

                                <a class="nav-link text-white nave" href="privacy.html">Privacy Policy</a>

                                <a class="nav-link text-white nave" href="about.html">AboutUs</a>
                                <a class="nav-link text-white nave" href="about.html">Terms Of Use</a>

                            </nav>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="footer-widget p-2 m-1">
                            <h6 class="widget-title">CONTACT</h6>
                            <nav class="navi flex-column">
                                <div class="d-flex justify-content-evenly align-items-baseline ">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                        class="bi bi-geo-alt" viewBox="0 0 16 16">
                                        <path
                                            d="M12.166 8.94c-.524 1.062-1.234 2.12-1.96 3.07A32 32 0 0 1 8 14.58a32 32 0 0 1-2.206-2.57c-.726-.95-1.436-2.008-1.96-3.07C3.304 7.867 3 6.862 3 6a5 5 0 0 1 10 0c0 .862-.305 1.867-.834 2.94M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10" />
                                        <path d="M8 8a2 2 0 1 1 0-4 2 2 0 0 1 0 4m0 1a3 3 0 1 0 0-6 3 3 0 0 0 0 6" />
                                    </svg>&nbsp;&nbsp;&nbsp;

                                    <p class="mt-2">London Ny 10002, UK</p>
                                </div>
                                <div class="d-flex justify-content-evenly align-items-baseline">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                        class="fa-regular fa-envelope"
                                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                        <path
                                            d="M64 112c-8.8 0-16 7.2-16 16l0 22.1L220.5 291.7c20.7 17 50.4 17 71.1 0L464 150.1l0-22.1c0-8.8-7.2-16-16-16L64 112zM48 212.2L48 384c0 8.8 7.2 16 16 16l384 0c8.8 0 16-7.2 16-16l0-171.8L322 328.8c-38.4 31.5-93.7 31.5-132 0L48 212.2zM0 128C0 92.7 28.7 64 64 64l384 0c35.3 0 64 28.7 64 64l0 256c0 35.3-28.7 64-64 64L64 448c-35.3 0-64-28.7-64-64L0 128z" />
                                    </svg>&nbsp;&nbsp;&nbsp;
                                    <a>info@gmail.com</a>
                                </div>
                                <div class="d-flex justify-content-evenly align-items-baseline">
                                    <svg xmlns="call.png" width="16" height="16" fill="currentColor"
                                        class="bi bi-telephone" viewBox="0 0 16 16">
                                        <path
                                            d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.6 17.6 0 0 0 4.168 6.608 17.6 17.6 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.68.68 0 0 0-.58-.122l-2.19.547a1.75 1.75 0 0 1-1.657-.459L5.482 8.062a1.75 1.75 0 0 1-.46-1.657l.548-2.19a.68.68 0 0 0-.122-.58zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.68.68 0 0 0 .178.643l2.457 2.457a.68.68 0 0 0 .644.178l2.189-.547a1.75 1.75 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.6 18.6 0 0 1-7.01-4.42 18.6 18.6 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877z" />
                                    </svg>
                                    <a class="nav-link text-white mt-2" href="contact.html">+9122334455</a>
                                </div>

                            </nav>
                        </div>
                    </div>

                </div>
            </div>

    </footer>


</body>

</html>