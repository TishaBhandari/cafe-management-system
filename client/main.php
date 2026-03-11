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
    <link rel="stylesheet" type="text/css" href="style.css">
    <script src='assets/angular.min.js'></script>
    <script src='assets/angular-route.min.js'></script>


       
     <style>
       
         .nav
        {
            font-family: mrs-eaves-xl-serif-narrow, serif;
                /*          font-size: 16px;*/
            display: flex;
            align-items: center;
            justify-content: space-around;
            font-family: cursive;
            /* padding: 10px; */

        }
        
        .logo{
            font-size: 30px;
                /*          padding-top: 10px;*/

        }

        
        .nav-link{
            cursor: pointer;
            padding-bottom: 10px;
            font-size: 18px;
            color: black;
        }
       
       
        .nave
        {
            text-decoration: underline;

        }
        .nav-link:hover
        {

            color: #A02334;
            
        }
      

        </style> 
    
</head>
<body ng-app="myapp">
    
    <nav class="bg-dark p-2">
		<span class="text-white">nixon@gmail.com</span>
	</nav>
    <nav class="nav w-100">
    <h5 class="logo mt-2">NIXON</h5>
    <div class="">
    <ul class="nav p-2 bg-white  custom-nav ul">
        <li class="nav-item ">
            <a class="nav-link" href="#!/">Home</a>
        </li>
        <li class="nav-item ">
            <a class="nav-link" href="#!login1" >Login</a>
        </li>
        <li class="nav-item ">
            <a class="nav-link" href="#!registration" >Register</a>
        </li>
        <li class="nav-item ">
            <a class="nav-link" href="#!about" >About</a>
        </li>
        <li class="nav-item ">
            <a class="nav-link" href="#!contact">contact</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle cursor-pointer" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Categories
          </a>
          <ul class="dropdown-menu ">
            <li><a class="dropdown-item" href="#!men">Men</a></li>
            <li><a class="dropdown-item" href="#!Women">Women</a></li>
          
            <li><a class="dropdown-item" href="#!smartwatch">Smartwatch</a></li>
            <li><a class="dropdown-item" href="#!kids">Kids</a></li>
          </ul>
        </li>
    </ul>
    </div>
    <div>

       
        <div class="d-flex justify-content-center align-items-baseline mt-3  m-3">
            <a href="https://www.instagram.com/?hl=en" class="text-dark">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"  viewBox="0 0 448 512">
            <!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z"/></svg></a>&nbsp;&nbsp;&nbsp;
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-cart-fill" viewBox="0 0 16 16">
<path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2"/>
</svg>&nbsp;&nbsp;&nbsp;
            <a href="https://www.facebook.com/" class="text-dark">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-facebook" viewBox="0 0 16 16">
<path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951"/>
</svg></a>&nbsp;&nbsp;&nbsp;
            <a href="login1.html" class="text-dark">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person" viewBox="0 0 16 16">
<path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10s-3.516.68-4.168 1.332c-.678.678-.83 1.418-.832 1.664z"/>
</svg></a>&nbsp;&nbsp;&nbsp;
            <a href="https://mail.google.com/mail/u/0/#inbox" class="text-dark">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-envelope-fill" viewBox="0 0 16 16">
<path d="M.05 3.555A2 2 0 0 1 2 2h12a2 2 0 0 1 1.95 1.555L8 8.414zM0 4.697v7.104l5.803-3.558zM6.761 8.83l-6.57 4.027A2 2 0 0 0 2 14h12a2 2 0 0 0 1.808-1.144l-6.57-4.027L8 9.586zm3.436-.586L16 11.801V4.697z"/>
</svg></a>
        </div>
    
    </div>
    </nav>
    <div class="ng-view"></div>
    <script>
        var app=angular.module("myapp",["ngRoute"]);
        app.config(function($routeProvider){
            $routeProvider.when("/",{
                templateUrl:"home.html"
            })
            .when("/about",{
                templateUrl:"about.html"
            })
            .when("/registration",{
                templateUrl:"registration.html"
            })
            .when("/login1",{
                templateUrl:"login1.html"
            })
             .when("/contact",{
                templateUrl:"contact.html"
            })
             .when("/men",{
                templateUrl:"men.html"
            })
            .when("/Women",{
                templateUrl:"Women.html"
            })
            .when("/smartwatch",{
                templateUrl:"smartwatch.html"
            })
            .when("/kids",{
                templateUrl:"kids.html"
            })
            
        })
    </script>
    
</body>
</html>