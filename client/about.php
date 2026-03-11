<?php
session_start();
include_once("conn.php");
if (!isset($_SESSION['uemail']))
	header("location:login1.php");

if (isset($_REQUEST['btnLogout'])) {
	session_destroy();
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
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
	<script type="text/javascript" src="D:\AWD\minor project\jquery-3.7.1.min.js"></script>
	<script type="text/javascript" src="assets/js/bootstrap.min.js"></script>
	<script type="text/javascript" src="assets/js/bootstrap.bundle.min.js"></script>
	<link rel="icon" type="image/png"
		href="//timzee-demo.myshopify.com/cdn/shop/files/favicon_1.png?crop=center&amp;height=32&amp;v=1645518005&amp;width=32">
	<link rel="stylesheet" type="text/css" href="style.css">
	<style>
		.breadcrumb.text-center {
			text-align: center;

		}

		.breadcrumb {
			padding-top: 80px;
			padding-bottom: 80px;
			margin-bottom: 80px;
			position: relative;
			z-index: 1;



		}

		.breadcrumb {
			background: url(images/home.jpg);
			background-repeat: no-repeat;
			background-size: cover;


		}

		*,
		*::before,
		*::after {
			box-sizing: border-box;
		}

		.breadcrumb .breadcrumb_title {
			margin: 0;
			color: white
				/* var(--gradient-background)*/
			;
			text-transform: uppercase;
			letter-spacing: 2px;

		}

		h1 {
			font-family: serif;
			font-style: var(--font-heading-style);
			font-weight: var(--font-heading-weight);
			word-break: break-word;

		}


		.page-width {
			max-width: var(--DT_Lap_Container);
			margin: 0 auto;
			padding: 0 1.5rem;

		}

		.breadcrumb:before {
			position: absolute;
			content: "";
			display: block;
			width: 100%;
			height: 100%;
			left: 0;
			top: 0;
			z-index: -1;
			background: black;
			/*rgba(var(--color-base-accent-3))*/
			;
			opacity: .80;
		}

		.image-title {
			font-family: sans-serif;
			color: white;
			width: fit-content;
			font-size: 2.6rem;
			padding-right: 4rem;
			position: relative;
			z-index: 1;
			display: inline-flex;
			font-family: var(--font-heading-family);
			font-weight: var(--font-heading-weight);
			line-height: calc(1 + .5 / max(1, var(--font-heading-scale)));
		}

		.image-title:after {
			content: "";
			position: absolute;
			bottom: 10px;
			left: 0;
			width: 100%;
			height: 5px;
			background: #cca471;
			z-index: -1;
		}

		.sub-title {
			color: grey;
		}

		p {
			display: block;
			margin-block-start: 1em;
			margin-block-end: 1em;
			margin-inline-start: 0px;
			margin-inline-end: 0px;
			unicode-bidi: isolate;
			color: grey;
			font-style: oblique;
			font-size: 1.2rem;
			font-family: sans-serif;
		}

		.additional-links {
			display: flex;
			flex-direction: column;
			column-gap: 30px;
			row-gap: 20px;
			margin-top: 20px;

		}

		.additional-links .grid-list-item {
			margin-top: 0;
			margin-bottom: 0;
			font-family: var(--font-body-family);
			font-weight: 400;

		}

		.additional-links .grid-list-item a {
			color: grey;
			display: inline-flex;
			align-items: center;
			text-decoration: none;
			font-size: 1.2rem;
			cursor: pointer;

		}

		.additional-links .grid-list-item a:hover {
			color: #f0d992;
			/*var(--gradient-base-accent-2)*/
			;
		}





		h6 {
			display: block;
			font-size: 0.67em;
			margin-block-start: 2.33em;
			margin-block-end: 2.33em;
			margin-inline-start: 0px;
			margin-inline-end: 0px;
			font-weight: bold;
			unicode-bidi: isolate;

		}

		.specification-block-image {
			width: 100%;
			position: absolute;
			height: 100%;
		}

		.main-title {
			font-family: sans-serif;
			color: white;
			width: fit-content;
			font-size: 2.3rem;
			padding-right: 4rem;
			position: relative;
			z-index: 1;
			display: inline-flex;
			font-family: var(--font-heading-family);
			font-weight: var(--font-heading-weight);
			line-height: calc(1 + .5 / max(1, var(--font-heading-scale)));

		}

		.main-title:after {
			content: "";
			position: absolute;
			bottom: 10px;
			left: 0;
			width: 100%;
			height: 5px;
			background: #cca471;
			z-index: -1;
		}

		.dt-sc-heading-description {
			/*margin: 15px;*/
			/*padding-left: 74px;
		 margin-bottom: rem;*/

			font-size: 1.2rem;
			font-family: sans-serif;

		}

		.specification-block-support-content {
			padding-left: 20px;
		}

		.specification-block-support-heading {
			margin: 0;
			font-family: sans-serif;
			font-weight: 400;
		}

		a {
			text-decoration: none;

		}

		.dt-sc-additional-grids .specification-block-support-heading a {
			color: white
				/*var(--gradient-base-accent-3)*/
			;
			font-family: var(--font-heading-family);
			font-size: 2.4rem;
		}

		.specification-block-support-heading a {
			margin: 0;
			font-family: serif;
			font-weight: 400;
			color: white;
			display: inline-flex;
			align-items: center;
			text-decoration: none;
			font-size: 1.7rem;
			cursor: pointer;
			margin-right: 50px;
		}

		.specification-block-support-heading a:hover {
			color: #f0d992;
		}

		.specification-block-support-description {
			margin: 0;
		}

		.specfication-block-support-block {
			display: flex;
			flex-wrap: wrap;
			height: 100%;
			align-items: flex-start;
			justify-content: space-evenly;
		}

		.title {
			text-align: center;
			font-family: serif;
			color: white;
		}

		.mable-title {
			font-family: serif;
			text-align: center;
			font-size: 25px;
			color: white;

		}

		.nave {
			text-decoration: underline;

		}
	</style>


	</style>
</head>
</body>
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
				<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-person"
					viewBox="0 0 16 16">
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
<div style="background-color:#2f2b2b;">
	<nav class="breadcrumb text-center" arial-label="breadcrumbs">
		
		<div class="page-width">
			<div class="row">
				<h1 class="breadcrumb_title">ABOUT US</h1>

			</div>
		</div>

	</nav>

	<div class="container">

		<div class="row">
			<div class="col-md-6">

				<h4 class="image-title">Extraordinary Food items

				</h4><br><br>
				<h5 class="sub-title">EAT GOOD FEEL GOOD</h5><br>
				<p class="description">Delicious meals are tasty, appetizing, 
				scrumptious, yummy, luscious, delectable,
				mouth-watering,fit for a king, delightful, lovely, 
				wonderful, pleasant, enjoyable, appealing, enchanting, 
				charming and hihgly pleasant to the taste.</p>
				<div class="additional-links">
					<div class="d-flex justify-content-left align-items-baseline" style="color: grey;">

						<h6 class="grid-list-item ">
							<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
								class="bi bi-stopwatch" viewBox="0 0 16 16">
								<path d="M8.5 5.6a.5.5 0 1 0-1 0v2.9h-3a.5.5 0 0 0 0 1H8a.5.5 0 0 0 .5-.5z" />
								<path
									d="M6.5 1A.5.5 0 0 1 7 .5h2a.5.5 0 0 1 0 1v.57c1.36.196 2.594.78 3.584 1.64l.012-.013.354-.354-.354-.353a.5.5 0 0 1 .707-.708l1.414 1.415a.5.5 0 1 1-.707.707l-.353-.354-.354.354-.013.012A7 7 0 1 1 7 2.071V1.5a.5.5 0 0 1-.5-.5M8 3a6 6 0 1 0 .001 12A6 6 0 0 0 8 3" />
							</svg>&nbsp;&nbsp;
							<a href="/collections"><!--<i class="fa fa-clock-o" aria-hidden="true"></i>--> 
								Services</a>
						</h6>
					</div>
					<div class="d-flex justify-content-left align-items-baseline" style="color: grey;">
						<h6 class="grid-list-item">
							<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
								class="bi bi-stopwatch" viewBox="0 0 16 16">
								<path d="M8.5 5.6a.5.5 0 1 0-1 0v2.9h-3a.5.5 0 0 0 0 1H8a.5.5 0 0 0 .5-.5z" />
								<path
									d="M6.5 1A.5.5 0 0 1 7 .5h2a.5.5 0 0 1 0 1v.57c1.36.196 2.594.78 3.584 1.64l.012-.013.354-.354-.354-.353a.5.5 0 0 1 .707-.708l1.414 1.415a.5.5 0 1 1-.707.707l-.353-.354-.354.354-.013.012A7 7 0 1 1 7 2.071V1.5a.5.5 0 0 1-.5-.5M8 3a6 6 0 1 0 .001 12A6 6 0 0 0 8 3" />
							</svg>&nbsp;&nbsp;
							<a href="/collections"> Taste that Matter</a>
						</h6>
					</div>
					<div c style="color: grey;">
						<h6 class="grid-list-item">
							<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
								class="bi bi-stopwatch" viewBox="0 0 16 16">
								<path d="M8.5 5.6a.5.5 0 1 0-1 0v2.9h-3a.5.5 0 0 0 0 1H8a.5.5 0 0 0 .5-.5z" />
								<path
									d="M6.5 1A.5.5 0 0 1 7 .5h2a.5.5 0 0 1 0 1v.57c1.36.196 2.594.78 3.584 1.64l.012-.013.354-.354-.354-.353a.5.5 0 0 1 .707-.708l1.414 1.415a.5.5 0 1 1-.707.707l-.353-.354-.354.354-.013.012A7 7 0 1 1 7 2.071V1.5a.5.5 0 0 1-.5-.5M8 3a6 6 0 1 0 .001 12A6 6 0 0 0 8 3" />
							</svg>&nbsp;&nbsp;
							<a href="/collections"> Quality that Inspires</a>
						</h6>
					</div>
				</div>
			</div>
			<div class="col-md-6">
				<img src="images/about2.jpeg" height="500px" width="516px">
			</div>

		</div>
	</div>
	<!--<div class="container">-->
	<div class="row">
		<div class="col-md-6">
			<div class="specification-block-image m-5 p-5 ">
				<img src="images/about1.jpeg" height="600px" width="676px">
			</div>
		</div>
		<div class="col-md-6">
			<div class="specification-block-data m-5 p-5">
				<h4 class="main-title">Nothing brings people together like GOOD FOOD </h4>
				<p class="dt-sc-heading-description">Tasty and by association… yummy! It is delicious, flavorsome, 
				full of flavor, appetizing, scrumptious, probably fresh and juicy, making a succulent meal, 
				a kid would say finger licking good. Apply to food and dishes full of bite, piquancy, zing, zest and relish. 
				It will never be dull or tasteless, disgusting, gross or nauseating.</p>

				<div class="specification-block-support-block">
					<div class="specification-block-support-content">
						<h5 class="specification-block-support-heading">
							<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
								class="bi bi-magic text-white" viewBox="0 0 16 16">
								<path
									d="M9.5 2.672a.5.5 0 1 0 1 0V.843a.5.5 0 0 0-1 0zm4.5.035A.5.5 0 0 0 13.293 2L12 3.293a.5.5 0 1 0 .707.707zM7.293 4A.5.5 0 1 0 8 3.293L6.707 2A.5.5 0 0 0 6 2.707zm-.621 2.5a.5.5 0 1 0 0-1H4.843a.5.5 0 1 0 0 1zm8.485 0a.5.5 0 1 0 0-1h-1.829a.5.5 0 0 0 0 1zM13.293 10A.5.5 0 1 0 14 9.293L12.707 8a.5.5 0 1 0-.707.707zM9.5 11.157a.5.5 0 0 0 1 0V9.328a.5.5 0 0 0-1 0zm1.854-5.097a.5.5 0 0 0 0-.706l-.708-.708a.5.5 0 0 0-.707 0L8.646 5.94a.5.5 0 0 0 0 .707l.708.708a.5.5 0 0 0 .707 0l1.293-1.293Zm-3 3a.5.5 0 0 0 0-.706l-.708-.708a.5.5 0 0 0-.707 0L.646 13.94a.5.5 0 0 0 0 .707l.708.708a.5.5 0 0 0 .707 0z" />
							</svg>
							<a href="">
								Visit LAZEEZO
							</a>
						</h5>
						<p class="specification-block-support-description"> Do visit our cafe and invite your 
						Friends and Family and enjoy our food</p>
					</div>


				</div><br><br>

				<div class="specification-block-support-block">
					<div class="specification-block-support-content">
						<h5 class="specification-block-support-heading">
							<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
								class="bi bi-house-door-fill text-white" viewBox="0 0 16 16">
								<path
									d="M6.5 14.5v-3.505c0-.245.25-.495.5-.495h2c.25 0 .5.25.5.5v3.5a.5.5 0 0 0 .5.5h4a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4a.5.5 0 0 0 .5-.5" />
							</svg>
							<a href="">
								Add To Cart
							</a>
						</h5>
						<p class="specification-block-support-description"> Order food from your table and enjoy the food !!</p>
					</div>
				</div>

			</div>








		</div>


	</div>
	<div class="container">
		<h2 class="title">Our Team</h2>
		<p class="description text-center">When we take care of our employees, knowing very well, they will feel the
			same towards<br> the customers and would do everything in their power to take care of them!</p>
		<div class="row">
			<div class="col-lg-3 col-md-6">
				<div>
					<img src="images/aboutimg5.jpg" height="373" width="245">
				</div>
				<h4 class="mable-title mt-3">Foziya hakim</h4><br>
				<p>Owner</p>

			</div>
			
			<div class="col-lg-3 col-md-6">
				<div>
					<img src="images/aboutimg7.jpg" height="373" width="245">
				</div>
				<h4 class="mable-title mt-3">Tisha Anajwala</h4><br>
				<p>Owner</p>

			</div>
			<div class="col-lg-3 col-md-6">
				<div>
					<img src="images/aboutimg6.jpg" height="373" width="245">
				</div>
				<h4 class="mable-title mt-3">Kunal Patel</h4><br>
				<p>Barista</p>

			</div>
			<div class="col-lg-3 col-md-6">
				<div>
					<img src="images/aboutimg8.jpg" height="373" width="245">
				</div>
				<h4 class="mable-title mt-3">Gabriel John</h4><br>
				<p>Chef</p>

			</div>
		</div>
	</div><br><br>
</div>


<footer class=" footer p-3 text-white" style="height:230px;background-color: #030d1d;">
	<div class="footer-main">
		<div class="container">
			<div class="row footer-navs">
				<div class="col-lg-4">
					<div class="footer-widget p-2 m-1">
						<h4 class="widget-title">LAZEEZO</h4><br>
						<nav class="navi flex-column">
							<P>Here you can order Food form Lazeezo<br>
								and veg and nonveg both<br> and also Desserts and Baverages.
							</P>
						</nav>
					</div>
				</div>
				<div class="col-lg-4">
					<div class="footer-widget p-2 m-1">
						<h5 class="widget-title">ABOUT US</h5>
						<nav class="navi flex-column ">

							<a class="nav-link text-white nave" href="privacy.html">Privacy Policy</a>

							<a class="nav-link text-white nave" href="about.html">AboutUs</a>
							<a class="nav-link text-white nave" href="about.html">Terms Of Use</a>

						</nav>
					</div>
				</div>
				<div class="col-lg-4">
					<div class="footer-widget p-2 m-1">
						<h5 class="widget-title">CONTACT</h5>
						<nav class="navi flex-column">
							<div class="d-flex justify-content-evenly align-items-baseline ">
								<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
									class="bi bi-geo-alt" viewBox="0 0 16 16">
									<path
										d="M12.166 8.94c-.524 1.062-1.234 2.12-1.96 3.07A32 32 0 0 1 8 14.58a32 32 0 0 1-2.206-2.57c-.726-.95-1.436-2.008-1.96-3.07C3.304 7.867 3 6.862 3 6a5 5 0 0 1 10 0c0 .862-.305 1.867-.834 2.94M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10" />
									<path d="M8 8a2 2 0 1 1 0-4 2 2 0 0 1 0 4m0 1a3 3 0 1 0 0-6 3 3 0 0 0 0 6" />
								</svg>&nbsp;&nbsp;&nbsp;

								<pre class="mt-2 text-white">London Ny 10002, UK</pre>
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
								<svg xmlns="call.png" width="16" height="16" fill="currentColor" class="bi bi-telephone"
									viewBox="0 0 16 16">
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