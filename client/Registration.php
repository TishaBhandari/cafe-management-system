<?php
session_start();
include_once("conn.php");
// if (!isset($_SESSION['uemail']))
// 	header("location:login1.php");

// if (isset($_REQUEST['btnLogout'])) {
// 	session_destroy();
// 	header("location:login1.php");
// }
if (isset($_REQUEST['btnReg'])) {
	$uname = $_REQUEST['username'];
	$email = $_REQUEST['email'];
	$pass = $_REQUEST['password'];
	$gen=$_REQUEST['gen'];
	// $img = $_REQUEST['fup']['name'];
	// copy($_FILES['fup']['tmp_name'], "images/" . $img) or die("image mei locha hai");
	$qry = "insert into tbluser values(null,'$uname','$pass','$email','$gen')";
	mysqli_query($con, $qry) or die($qry);
	header("location:login1.php");

}
?>
<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
	<link rel="stylesheet" type="text/css" href="assets/bootstrap.min.css">
	<!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"> -->
	<!-- <script type="text/javascript" src="D:\AWD\minor project\jquery-3.7.1.min.js"></script> -->
	<script type="text/javascript" src="assets/js/bootstrap.min.js"></script>
	<script type="text/javascript" src="assets/js/bootstrap.bundle.min.js"></script>
	<link rel="stylesheet" type="text/css" href="style.css">
	<script src='angular.min.js'>   </script>
	<style>
		* {
			box-sizing: border-box;
		}

		body {
			background-size: cover;
			font-family: arial;
			color: #333;
			font-size: 20px;
			margin: 0;
		}

		input.select,
		button {
			font-family: arial bold;
			color: #333;
			font-size: 18px;
		}

		h3,
		h4 {
			margin: 0;
		}

		img {
			width: 105%;
			height: 500px;
		}

		:focus {
			outline: none
		}

		.wrapper {
			min-height: 100vh;
			background-size: cover;
			background-repeat: no-repeat;
			display: flex;
			align-items: center;
			justify-content: center;
			background-color: #6969693b;
		}

		.inner {
			padding: 15px;
			background-color: white;
			max-width: 850px;
			margin: auto;
			display: flex;
			< !-- background-color: #838383;
			-->
		}

		.inner,
		.image-holder {
			width: 55%;
		}

		.inner form {
			width: 50%;
			padding-top: 35px;
			padding-left: 45px;
			padding-right: 45px;
		}

		.inner h3 {
			font-size: 25px;
			color: black;
			text-transform: uppercase;
			text-align: center;
			margin-bottom: 10px;
			font-family: fangsong;
		}

		.form-group {
			display: flex;
		}

		.form-group input {
			width: 50%
		}

		.form-group input:first-child {
			margin-right: 20px;
		}

		.form-wrapper {
			position: relative;
		}

		.form-control {
			border: 1px solid #333;
			border: none;
			border-bottom: 1px solid #333;
			display: block;
			width: 60% height:30px;
			padding-right: 0;
		}

		select {
			cursor: pointer;
		}

		select option[value=""][disabled] {
			display: none;
		}

		button {
			border: none;
			width: 160px;
			height: 40px;
			cursor: pointer;
			display: flex;
			align-items: center;
			justify-content: center;
			padding-left: 0;
			margin-left: 45px;
		}

		@media(max-width:750px) {
			.inner {
				display: block;
			}

			.inner .image-holder {
				width: 100%;
			}

			.inner form {
				width: 100%;
				padding: 40px 0 30px;
			}
		}
	</style>
</head>

<body>
	<div class="wrapper">
		<div class="inner">
			<div class="image-holder">
				<img src="images\foodi.png" alt="IMAGE">
			</div>
			<form>
				<h3>Registration</h3>


				<div class="form-wrapper">
					<input type="text" name="username" placeholder="UserName" class="form-control">
				</div>
				<br>

				<div class="form-wrapper">
					<input type="text" name="email" placeholder="Email-ID" class="form-control">
				</div>
				<br>

				<div class="form-wrapper">
					<span style="font-size:17px">Select Gender:</span>
					<input style="font-size:17px" value="Male" type="radio" name="gen" id=""> Male
					<input style="font-size:17px" value="Female" type="radio" name="gen" id=""> Female
				</div>
				<br>

				<div class="form-wrapper">
					<input type="password" name="password" placeholder="Password" class="form-control">
				</div>
				<br>
				<br>

				<input class="btn btn-dark" type="submit" value="Register" name="btnReg"/>
			</form>
		</div>
	</div>
</body>

</html>