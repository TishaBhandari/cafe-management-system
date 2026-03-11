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
    <!-- <link rel="stylesheet" type="text/css" href="style.css"> -->
    <link href="home_style.css" rel="stylesheet" type="text/css" />
    <script src='assets/angular.min.js'></script>
    <script src='assets/angular-route.min.js'></script>

</head>
<body>
    <div class="wrapper">
		<div class="wrapper_inner">
			<div class="vertical_wrap">
			<div class="backdrop">
                </div>
			<div class="vertical_bar bg-dark">
				<div class="profile_info">
					<div class="img_holder">
						<img src="../images/co.png" />
					</div>
				</div>
				<ul class="menu">
					<li><a href="#" class="active">
						<span class="icon"><i class="fas fa-home"></i></span>
						<span class="text">Dashboard</span>
					</a></li>
					<li><a href="category.aspx" >
						<span class="icon"><i class="fas fa-file-alt"></i></span>
						<span class="text">category</span>
					</a></li>
					<li><a href="product.aspx">
						<span class="icon"><i class="fas fa-chart-pie"></i></span>
						<span class="text">Products</span>
					</a></li>
					<li><a href="profile.aspx">
						<span class="icon"><i class="fas fa-user"></i></span>
						<span class="text">Profile</span>
					</a></li>
					<li><a href="admin_user.aspx">
						<span class="icon"><i class="fas fa-eye"></i></span>
						<span class="text">View User</span>
					</a></li>
				</ul>

				<ul class="social">
					<li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
					<li><a href="#"><i class="fab fa-twitter"></i></a></li>
					<li><a href="#"><i class="fab fa-instagram"></i></a></li>
				</ul>
			</div>
		</div>
		<div class="main_container">
			<div class="top_bar bg-dark">
				<div class="hamburger">
					<i class="fas fa-bars"></i>
				</div>
				<div class="logo">
					<h5 style="width:90%; padding-left:20px;">Welcome , 
                    <asp:Label ID="lblMsg" runat="server"></asp:Label>
                    </h5>
                    <div>
                <asp:Button text="Log Out" ID="btnLogout" runat="server" class="btn btn-light"/>
            </div>
            </div>

			</div>
            <div class="grey-bg container-fluid" >
            <section id="minimal-statistics" >
                <div class="row " style="width:100%; align:center;">
                    <div class="col-10 mt-3 mb-1">
                        <h4 class="text-uppercase" style=" text-align:center;">Minimal Statistics Cards</h4>
                        <p style=" text-align:center;">Statistics on minimal cards.</p>
                    </div>
                </div>
                <div class="row" style="display:flex; justify-content:center;" >
                    <div class="col-xl-3 col-sm-6 col-12">
                        <div class="card">
                            <div class="card-content">
                                <div class="card-body">
                                    <div class="media d-flex">
                                        <div class="align-self-center">
                                            <i class="icon-plus primary font-large-2 float-left"></i>
                                        </div>
                                        <div class="media-body text-right">
                                            <h3>278</h3>
                                            <span>New Product</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-sm-6 col-12">
                        <div class="card">
                            <div class="card-content">
                                <div class="card-body">
                                    <div class="media d-flex">
                                        <div class="align-self-center">
                                            <i class="icon-graph success font-large-2 float-left"></i>
                                        </div>
                                        <div class="media-body text-right">
                                            <h3>64.89 %</h3>
                                            <span>Fast services</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6 col-12">
                        <div class="card">
                            <div class="card-content">
                                <div class="card-body">
                                    <div class="media d-flex">
                                        <div class="align-self-center">
                                            <i class="icon-pointer danger font-large-2 float-left"></i>
                                        </div>
                                        <div class="media-body text-right">
                                            <h3>423</h3>
                                            <span>Total Visits</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row" style="display:flex; justify-content:center;">
                    <div class="col-xl-3 col-sm-6 col-12">
                        <div class="card">
                            <div class="card-content">
                                <div class="card-body">
                                    <div class="media d-flex">
                                        <div class="media-body text-left">
                                            <h3 class="danger">278</h3>
                                            <span>New Projects</span>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="icon-rocket danger font-large-2 float-right"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6 col-12">
                        <div class="card">
                            <div class="card-content">
                                <div class="card-body">
                                    <div class="media d-flex">
                                        <div class="media-body text-left">
                                            <h3 class="success">156</h3>
                                            <span>New Clients</span>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="icon-user success font-large-2 float-right"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-sm-6 col-12">
                        <div class="card">
                            <div class="card-content">
                                <div class="card-body">
                                    <div class="media d-flex">
                                        <div class="media-body text-left">
                                            <h3 class="warning">64.89 %</h3>
                                            <span>Conversion Rate</span>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="icon-clock warning font-large-2 float-right"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="row" style="display:flex; justify-content:center;">
                    <div class="col-xl-3 col-sm-6 col-12">
                        <div class="card">
                            <div class="card-content">
                                <div class="card-body">
                                    <div class="media d-flex">
                                        <div class="media-body text-left">
                                            <h3 class="primary">278</h3>
                                            <span>Total Product</span>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="icon-credit-card primary font-large-2 float-right"></i>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col-xl-3 col-sm-6 col-12">
                        <div class="card">
                            <div class="card-content">
                                <div class="card-body">
                                    <div class="media d-flex">
                                        <div class="media-body text-left">
                                            <h3 class="success">795</h3>
                                            <span>Total Clients</span>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fa fa-users success font-large-2 float-right"></i>  
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-sm-6 col-12">
                        <div class="card">
                            <div class="card-content">
                                <div class="card-body">
                                    <div class="media d-flex">
                                        <div class="media-body text-left">
                                            <h3 class="danger">423</h3>
                                            <span>Total Visits</span>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="icon-direction danger font-large-2 float-right"></i>
                                        </div>
                                    </div>
                                   
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
			</div>
		</div>
		</div>
	</div>
    <script>
        var hamburger = document.querySelector(".hamburger");
        var wrapper = document.querySelector(".wrapper");
        var backdrop = document.querySelector(".backdrop");
    
        hamburger.addEventListener("click", function () {
            wrapper.classList.add("active");
        })
    
        backdrop.addEventListener("click", function () {
            wrapper.classList.remove("active");
        })
    </script>
    
</body>
</html>