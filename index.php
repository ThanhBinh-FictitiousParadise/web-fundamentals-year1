<?php

session_start();
include_once "config/db.php";
ob_start();

$conn = initConnection();

date_default_timezone_set('Asia/Ho_Chi_Minh');
$date = date('Y-m-d H:i:s');

if (!isset($_SESSION['customer_logged'])) {
    $login = 0;
} else {
    $login = 1;
    $cusId = $_SESSION['customer_logged']['customer_id'];
}

?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Home</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/home.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" />
</head>

<body>

    <!--	Header	-->

    <div id="header">
        <div class="container-fluid">
            <div class="row">
                <div id="logo" class="col-lg-3 col-md-3 col-sm-12">
                    <h1><a href="index.php"><img class="img-fluid" style="height:38px; width:202px;" src="images/BABELicon.png"></a></h1>
                </div>

                <div id="search" class="col-lg-4 col-md-4 col-sm-12">
                    <form action="index.php?page=search-result" method="POST" class="d-flex align-items-center flex-nowrap">
                        <input class="form-control mt-3" type="search" name="q" placeholder="search" aria-label="Search">
                        <button class="btn mt-3" type="submit"> <i class="fa fa-search mag-glass" style="color:black;"></i></button>
                    </form>
                </div>

                <div id="cart" class="col-lg-5 col-md-5 col-sm-12">

                    <?php
                    if ($login == 1) {
                        $sqlWishy = "SELECT * FROM wish_list INNER JOIN products ON wish_list.prd_id = products.prd_id WHERE products.sales > 0 AND products.isDeleted = 0 AND wish_list.customer_id = $cusId";
                        $queryWishy = mysqli_query($conn, $sqlWishy);

                        if (mysqli_num_rows($queryWishy) == 0) {
                    ?>
                            <a class="mt-4 mr-2 px-2 menu-butt" href="index.php?page=customer-profile&mini_page=wish-list" style="margin: 0px 12px;">
                                <i class="fa-solid fa-bell fa-2xl" id="bell" style="color: #ffffff;"></i>
                                Notice
                            </a>
                        <?php
                        } else {
                            $lap = 0;
                            while ($loopWish = mysqli_fetch_assoc($queryWishy)) {
                                $lap += 1;
                            }
                        ?>
                            <a class="mt-4 mr-2 px-2 menu-butt" href="index.php?page=customer-profile&mini_page=wish-list" style="margin: 0px 12px;color:red;">
                                <i class="fa-solid fa-bell fa-2xl" id="bell" style="color: white;"></i>
                                Notice(<?php echo $lap ?>)
                            </a>
                    <?php
                        }
                    }
                    ?>




                    <a class="mt-4 mr-2 px-2 menu-butt" href="index.php?page=cart" style="margin: 0px 12px;">
                        <i class="fa-solid fa-cart-arrow-down fa-2xl" style="color: #ffffff;"></i>
                        Cart
                    </a>

                    <a class="mt-4 mr-2 px-2 menu-butt" href="#" style="margin: 0px 12px;font-size:12px;" onclick="myFunctionLogin()">

                        <?php if ($login == 0) { ?>
                            <i class="fa-solid fa-user fa-2xl" style="color: #ffffff;"></i>
                            Hello,sign in
                        <?php } else if ($login == 1) { ?>
                            <img class="smol-user" src="images/upload/<?php echo $_SESSION['customer_logged']['user_img'] ?>">
                            <?php echo $_SESSION['customer_logged']['username'] ?>

                        <?php } ?>

                    </a>

                    <?php if ($login == 0) { ?>
                        <div style="margin-left: 200px;" class="dropdown-login testy" id="dropdown-login" onclick="myFunctionLogin()">
                            <a class="login-btn" href="login.php">login</a>
                            <a class="signup-btn" href="register.php" style="color: black; padding-bottom: 50px;">sign up</a>
                        </div>
                    <?php } ?>

                    <?php if ($login != 0) { ?>
                        <div style="margin-left: 200px;" class="dropdown-login testy" id="dropdown-login" onclick="myFunctionLogin()">
                            <a class="login-btn" href="index.php?page=customer-profile&mini_page=profile">Profile</a>
                            <a class="logout-btn" href="logout.php">logout</a>
                        </div>
                    <?php } ?>

                </div>

            </div>
        </div>
    </div>
    <!--	End Header	-->

    <!--	Body	-->
    <div id="body">
        <div id="navbar">
            <a class="natem" style="margin-left: 60px;" href="index.php">Home</a>
            <?php if ($login == 0) { ?>
                <a class="natem" href="login.php">Sign in</a>
            <?php }else { ?>
                <a class="natem" href="index.php?page=customer-profile&mini_page=profile">Profile</a>
            <?php } ?>
            <a class="natem" href="#">Contact</a>
        </div>
        <div id="menu">
            <ul class="nav menu">
                <li class="menu-item fromCenter"><i class="fa-solid fa-bars fa-lg" style="color: white;"></i><span style="color:white" href="#"> ALL</span></li>
                <li class="menu-item fromCenter"><a href="#" style="color: white;">New books</a></li>
                <li class="menu-item fromCenter"><a href="#" style="color: white;">For you</a></li>
                <li class="menu-item fromCenter"><a href="#" style="color: white;">Category</a></li>
                <li class="menu-item fromCenter"><a href="#" style="color: white;">Community</a></li>

            </ul>
        </div>

        <!-- CUT HERE -->
        <div class="bg" style="color: white;">
            <div style="height: 100%; width: 100%;">
                <ul class="breadcrumb" style="float: inline-start;background-color: rgba(48, 57, 76, 0.603);">
                    <li><a class="fa-solid fa-house fa-sm house" name="home" style="color: #2868d7;" href="index.php">HOME</a></li>

                </ul>

                <?php
                if (isset($_GET['page'])) {
                    $page = $_GET['page'];
                    switch ($page) {
                        case "search-result":
                            include_once "module/pages/search-result.php";
                            break;
                        case "product-detail":
                            include_once "module/pages/product-detail.php";
                            break;
                        case "cart":
                            include_once "module/cart/cart.php";
                            break;
                        case "product-detail":
                            include_once "module/pages/product-detail.php";
                            break;
                        case "success":
                            include_once "module/cart/success.php";
                            break;
                        case "process-cart";
                            include_once "module/cart/process-cart.php";
                            break;
                        case "category";
                            include_once "module/categories/categories-page.php";
                            break;
                        case "new-book";
                            include_once "module/pages/new-book.php";
                            break;
                        case "sales-book";
                            include_once "module/pages/sales-book.php";
                            break;
                        case "high-rate-book";
                            include_once "module/pages/high-rate-book.php";
                            break;
                        case "customer-profile";
                            include_once "module/pages/customer-profile.php";
                            break;
                        case "add_to_wish_list";
                            include_once "module/pages/add_to_wish_list.php";
                            break;
                        case "remove_from_wish_list";
                            include_once "module/pages/remove_from_wish_list.php";
                            break;
                    }
                } else {
                    // Main page
                    include_once "module/main_page.php";
                }
                ?>

            </div>
        </div>

        <!-- TO HERE -->
    </div>
    <!--	End Body	-->
    <div class="container sepparator" style="width: 100%; max-width: 100%;">
    </div>
    <div id="footer-top">
        <div class="container">
            <div class="row">
                <div id="logo-2" class="col-lg-3 col-md-6 col-sm-12">
                    <h2><a href="#"><img src="images/BABELicon.png" style="height: 38px; width: 202px;"></a></h2>
                    <p>
                        <strong>Know more about us</strong>
                    </p>
                </div>
                <div id="address" class="col-lg-3 col-md-6 col-sm-12">
                    <h3>Adresses</h3>
                    <p>no where</p>
                    <p>not any place</p>
                </div>
                <div id="hotline" class="col-lg-3 col-md-6 col-sm-12">
                    <h3>Contact</h3>
                    <p>Hotline: 0339883403</p>
                    <p>NotSoHotLine: 69420</p>
                    <p>Email: Nguyentranthanhbinh123@gmail.com</p>
                </div>
                <div id="hotline" class="col-lg-3 col-md-6 col-sm-12">
                    <h3>Want to read more books?</h3>

                </div>
            </div>
        </div>
    </div>

    <!--	Footer	-->
    <div id="footer-bottom">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <p>
                        2023 © BABEL book store. All rights reserved. Developed by Binhs.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!--	End Footer	-->
</body>

</html>
<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/jquery-3.7.0.min.js"></script>
<script src="js/index-style.js"></script>