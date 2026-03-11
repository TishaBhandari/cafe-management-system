<?php
session_start();
include_once("conn.php");
if (!isset($_SESSION['uemail']))
	header("location:login1.php");

if (isset($_REQUEST['btnLogout'])) {
	session_destroy();
	header("location:login1.php");
}
$res = mysqli_query($con, "select * from tblcategory");
?>

<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
	<link rel="stylesheet" type="text/css" href="assets/bootstrap.min.css">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
	<!--<script type="text/javascript" src="D:\AWD\minor project\jquery-3.7.1.min.js"></script>-->
	<script type="text/javascript" src="assets/js/bootstrap.min.js"></script>
	<script type="text/javascript" src="assets/js/bootstrap.bundle.min.js"></script>
	<script src='angular.min.js'>   </script>
	<!--<link rel="stylesheet" type="text/css" href="style.css">-->
	<style>
		.nav {
			font-family: mrs-eaves-xl-serif-narrow, serif;
			/*			font-size: 16px;*/
			display: flex;
			align-items: center;
			justify-content: space-around;
			font-family: cursive;

		}

		.logo {
			font-size: 30px;
			/*			padding-top: 10px;*/
		}

		.nav-link {
			cursor: pointer;
			padding-bottom: 10px;
			font-size: 18px;
			color: black;
		}

		.nav-link:hover {

			color: #A02334;

		}

		* {
			margin: 0px;
			padding: 0px;
			box-sizing: border-box;
			/*font-family:sans-serif;*/
		}

		.contact {
			min-height: 100vh;
			background-color: lightgrey
				/*#c6bbbb/*#ed899847*/
			;
			padding: 50px;
			text-align: center;
		}

		.container {
			max-width: 800px;
			margin: 0 auto;
		}

		.container h2 {
			font-size: 36px;
			margin-bottom: 40px;
			color: #333;
		}

		.contact-wrapper {
			display: grid;
			grid-template-columns: repeat(2, 1fr);
			grid-gap: 30px;
		}

		.contact-form {
			text-align: left;
		}

		.contact-form h3 {
			font-size: 24px;
			margin-bottom: 20px;
			color: #333;
		}

		.form-group {
			margin-bottom: 20px;
		}

		input,
		textarea {
			width: 100%;
			padding: 12px;
			border-radius: 8px;
			border: none;
			background-color: #f8f9fa;
			color: #333;
		}

		input:focus,
		textarea:focus {
			outline: none;
			box-shadow: 0 0 8px #b1b;
		}

		button {
			display: inline-block;
			padding: 12px 20px;
			background-color: #4caf51;
			color: #fff;
			border: none;
			cursor: pointer;
			transition: 0.3s ease;
		}

		button:hover {
			background-color: #45a049;
		}

		.contact-info {
			text-align: left;
		}

		.contact-info h3 {
			font-size: 24px;
			margin-bottom: 20px;
			color: #333;
		}

		.contact-info p {
			margin-bottom: 10px;
			color: #555;
		}

		.contact-info i {
			color: #4caf50;
			margin-right: 10px;
		}

		@media screen and (max-width:750px) {
			.container {
				padding: 20px;
			}

			.contact-wrapper {
				grid-template-columns: 1fr;
			}
		}
	</style>
</head>

<body>
	<nav class="bg-dark p-2">
		<span class="text-white">lazeezo@gmail.com</span>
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
	
	<section class="py-3 py-md-5">
		<div class="container-fluid">
			<div class="row gy-3 gy-md-4 gy-lg-0 align-items-lg-center">
				<div class="col-12 col-lg-6" style="height:800px;width:500px">
					<img class="img-fluid rounded" loading="lazy" src="images/contact.jpeg"
						alt="Get in touch"  style="height:90%;object-fit:cover">
				</div>
				<div class="col-12 col-lg-6">
					<div class="row justify-content-xl-center">
						<div class="col-12 col-xl-11">
							<h2 class="h1 mb-3">Get in touch</h2>
							<p class="lead fs-4 text-secondary mb-5">You can order food from this website and 
							We're always on the lookout to work with new
								interns. If you're interested in working with us, please get in touch in one of the
								following ways.</p>
							<div class="d-flex mb-4">
								<div class="me-4 text-primary">
									<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor"
										class="bi bi-geo" viewBox="0 0 16 16">
										<path fill-rule="evenodd"
											d="M8 1a3 3 0 1 0 0 6 3 3 0 0 0 0-6zM4 4a4 4 0 1 1 4.5 3.969V13.5a.5.5 0 0 1-1 0V7.97A4 4 0 0 1 4 3.999zm2.493 8.574a.5.5 0 0 1-.411.575c-.712.118-1.28.295-1.655.493a1.319 1.319 0 0 0-.37.265.301.301 0 0 0-.057.09V14l.002.008a.147.147 0 0 0 .016.033.617.617 0 0 0 .145.15c.165.13.435.27.813.395.751.25 1.82.414 3.024.414s2.273-.163 3.024-.414c.378-.126.648-.265.813-.395a.619.619 0 0 0 .146-.15.148.148 0 0 0 .015-.033L12 14v-.004a.301.301 0 0 0-.057-.09 1.318 1.318 0 0 0-.37-.264c-.376-.198-.943-.375-1.655-.493a.5.5 0 1 1 .164-.986c.77.127 1.452.328 1.957.594C12.5 13 13 13.4 13 14c0 .426-.26.752-.544.977-.29.228-.68.413-1.116.558-.878.293-2.059.465-3.34.465-1.281 0-2.462-.172-3.34-.465-.436-.145-.826-.33-1.116-.558C3.26 14.752 3 14.426 3 14c0-.599.5-1 .961-1.243.505-.266 1.187-.467 1.957-.594a.5.5 0 0 1 .575.411z" />
									</svg>
								</div>
								<div>
									<h4 class="mb-3">Address</h4>
									<address class="mb-0 text-secondary">8014 Edith Blvd NE, Albuquerque, New York,
										United States</address>
								</div>
							</div>
							<div class="d-flex mb-4">
								<div class="me-4 text-primary">
									<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor"
										class="bi bi-telephone-outbound" viewBox="0 0 16 16">
										<path
											d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511zM11 .5a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 .5.5v4a.5.5 0 0 1-1 0V1.707l-4.146 4.147a.5.5 0 0 1-.708-.708L14.293 1H11.5a.5.5 0 0 1-.5-.5z" />
									</svg>
								</div>
								<div>
									<h4 class="mb-3">Phone</h4>
									<p class="mb-0">
										<a class="link-secondary text-decoration-none" href="tel:+15057922430">(505)
											792-2430</a>
									</p>
								</div>
							</div>
							<div class="d-flex">
								<div class="me-4 text-primary">
									<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor"
										class="bi bi-envelope-at" viewBox="0 0 16 16">
										<path
											d="M2 2a2 2 0 0 0-2 2v8.01A2 2 0 0 0 2 14h5.5a.5.5 0 0 0 0-1H2a1 1 0 0 1-.966-.741l5.64-3.471L8 9.583l7-4.2V8.5a.5.5 0 0 0 1 0V4a2 2 0 0 0-2-2H2Zm3.708 6.208L1 11.105V5.383l4.708 2.825ZM1 4.217V4a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v.217l-7 4.2-7-4.2Z" />
										<path
											d="M14.247 14.269c1.01 0 1.587-.857 1.587-2.025v-.21C15.834 10.43 14.64 9 12.52 9h-.035C10.42 9 9 10.36 9 12.432v.214C9 14.82 10.438 16 12.358 16h.044c.594 0 1.018-.074 1.237-.175v-.73c-.245.11-.673.18-1.18.18h-.044c-1.334 0-2.571-.788-2.571-2.655v-.157c0-1.657 1.058-2.724 2.64-2.724h.04c1.535 0 2.484 1.05 2.484 2.326v.118c0 .975-.324 1.39-.639 1.39-.232 0-.41-.148-.41-.42v-2.19h-.906v.569h-.03c-.084-.298-.368-.63-.954-.63-.778 0-1.259.555-1.259 1.4v.528c0 .892.49 1.434 1.26 1.434.471 0 .896-.227 1.014-.643h.043c.118.42.617.648 1.12.648Zm-2.453-1.588v-.227c0-.546.227-.791.573-.791.297 0 .572.192.572.708v.367c0 .573-.253.744-.564.744-.354 0-.581-.215-.581-.8Z" />
									</svg>
								</div>
								<div>
									<h4 class="mb-3">E-Mail</h4>
									<p>
										<a class="link-secondary text-decoration-none"
											href="mailto:demo@yourdomain.com">demo@yourdomain.com</a>
									</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
</body>

</html>