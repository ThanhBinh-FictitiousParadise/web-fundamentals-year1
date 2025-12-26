<?php
Session_start();
include_once "../config/db.php";
ob_start();
/**
 * Nếu người dùng đã đăng nhập thì sẽ tồn tại $_SESSION['user_logged']
 * => isset($_SESSION['user_logged']) = TRUE
 * Nếu người dùng chưa đăng nhập thì sẽ ko tồn tại $_SESSION['user_logged']
 * => isset($_SESSION['user_logged']) = false
 */

/**
 * hàm dưới sẽ kiểm tra nếu như người dùng chưa đăng nhập tức là ko tồn tại $_SESSION['user_logged']
 * hay isset($_SESSION['user_logged']) = false thì sẽ chuyển về trang login.
 * Tức là biểu thức trong IF sẽ đc thực thi khi isset($_SESSION['user_logged']) = false
 * Mà để biểu thức trong IF đc thực thi thì codition sẽ phải là TRUE => ta phải phủ định kết quả
 * của isset($_SESSION['user_logged']) để trở thành TRUE => !isset($_SESSION['user_logged']) = TRUE
 */


if (!isset($_SESSION['user_logged'])) {
    header("Location:login.php");
}

$conn = initConnection();
if (isset($_SESSION['user_logged']['user_id'])) {
    $tempID = $_SESSION['user_logged']['user_id'];
    $sqlUserInfo = "SELECT * FROM users WHERE user_id = $tempID";
    $queryUserInfo = mysqli_query($conn, $sqlUserInfo);
    if (mysqli_num_rows($queryUserInfo) > 0) {
        $userId = mysqli_fetch_assoc($queryUserInfo);
    }
}
date_default_timezone_set('Asia/Ho_Chi_Minh');
$date = date('Y-m-d H:i:s');

$sqlPendingOrders = "SELECT * FROM orders WHERE status = 1";
$queryPendingOrders = mysqli_query($conn, $sqlPendingOrders);
$pending = 0;
while ($penny = mysqli_fetch_assoc($queryPendingOrders)) {
    $pending += 1;
}

$sqlNoticeBell = "SELECT * FROM notice WHERE notice_status != 3 AND isDeleted =0";
$queryNoticeBell = mysqli_query($conn, $sqlNoticeBell);


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Babel admin page</title>
    <link rel="stylesheet" href="../css/bootstrap.css">
    <link rel="stylesheet" href="css/admin-style.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">

</head>

<body>
    <!--	Header	-->
    <div id="header">
        <div class="row">
            <div class="col-lg-2 col-md-2 col-sm-12">
                <div id="logo">
                    <h1><a href="#"><img class="img-fluid" style="height:38px; width:202px;" src="../images/BABELicon.png"></a></h1>
                </div>
            </div>
            <div class="col-lg-1 col-md-1 col-sm-12">
                <ul class="nav menu">
                    <li class="menu-item" style="padding-left: 10px;"><a onclick="myFunction3()" class="fa-sharp fa-solid fa-bars fa-xl" style="color: white;" href="#"></a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-3 col-sm-12">
                <!-- <form role="search" style="margin-top: 20px;">
                    <div class="form-group">
                        <input type="text" class="form-control" placeholder="Search">
                    </div>
                </form> -->
            </div>

            <div class="col-lg-6 col-md-6 col-sm-12">
                <div class="row">
                    <ul class="nav menu">

                        <?php
                        if (mysqli_num_rows($queryNoticeBell) == 0) {
                        ?>
                            <li class="menu-item" style="padding-left: 30px;"><a class="fa fa-light fa-bell fa-xl" style="color: white;" href="index.php?page=notice">&nbsp;<span style="font-size: 12px !important;">NOTICE</span></a></li>
                        <?php
                        } else {
                            $laplus = 0;
                            while ($bet = mysqli_fetch_assoc($queryNoticeBell)) {
                                $laplus += 1;
                            }
                        ?>
                            <li class="menu-item" style="padding-left: 30px;"><a class="fa fa-light fa-bell fa-xl" style="color: red;" href="index.php?page=notice">&nbsp;<span style="font-size: 12px !important;color:red;">NOTICE (<?php echo $laplus ?>)</span></a></li>
                        <?php
                        }
                        ?>


                        <li class="menu-item" style="padding-left: 30px;"><a class="fa-solid fa-trash-can fa-xl" style="color: white;" href="index.php?page=trash-bin-products">&nbsp;<span style="font-size: 12px !important;">DELETED</span></a></li>
                        <li class="menu-item" style="padding-left: 30px;">
                            <div class="dropdownp">
                                <img class="user-smol dropimg" src="../images/upload/<?php echo $userId['user_img'] ?>">
                                <span style="color: white;"><?php echo $_SESSION['user_logged']['username'] ?></span>
                                <div class="dropdownp-content">
                                    <a href="#">Profile</a>
                                    <a href="logout.php">Logout</a>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="row g-0 " style="height: 589px;">
        <div class="col-2" id="col1" style="overflow:hidden;">
            <div id="navbar">
                <div class="row" style="background-color: black;">
                    <div class="col-lg-6 col-md-6 col-sm-12 userpfp">
                        <img class="user" src="../images/upload/<?php echo $userId['user_img'] ?>">
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-12 nameuser">
                        <h2 class="lament"><?php echo $userId['username'] ?></h2>
                    </div>
                </div>
                <ul class="navi">
                    <li class="navi <?php if (!isset($_GET['page'])) echo 'active'; ?>">
                        <a href="index.php" id="acontent">
                            <i class="fa-sharp fa-solid fa-gauge fa-xl" style="color: #005eff;"></i>
                            &emsp;Dashboard&emsp;
                        </a>
                    </li>

                    <li class="navi <?php if (isset($_GET['page']) && $_GET['page'] == 'user') echo 'active'; ?>"><a href="index.php?page=user" id="acontent"><i class="fa fa-solid fa-user-tie fa-xl" style="color: #005eff;"></i>&emsp;Users</a></li>

                    <li class="navi <?php if (isset($_GET['page']) && $_GET['page'] == 'customer') echo 'active'; ?>"><a href="index.php?page=customer" id="acontent"><i class="fa-solid fa-user fa-xl" style="color: #005eff;"></i>&emsp;Customers</a></li>

                    <li class="navi <?php if (isset($_GET['page']) && $_GET['page'] == 'category') echo 'active'; ?>"><a href="index.php?page=category" id="acontent"><i class="fa-solid fa-folder fa-xl" style="color: #005eff;"></i>&emsp;Categories</a></li>

                    <li class="navi <?php if (isset($_GET['page']) && $_GET['page'] == 'product') echo 'active'; ?>"><a href="index.php?page=product" id="acontent"><i class="fa fa-duotone fa-book fa-xl" style="color: #005eff;"></i>&emsp;Books</a></li>

                    <li class="navi <?php if (isset($_GET['page']) && $_GET['page'] == 'comment') echo 'active'; ?>"><a href="index.php?page=comment" id="acontent"><i class="fa fa-solid fa-comments fa-xl" style="color: #005eff;"></i>&emsp;Comments</a></li>

                    <?php
                    if ($pending == 0) {
                    ?>
                        <li class="navi <?php if (isset($_GET['page']) && $_GET['page'] == 'orders') echo 'active'; ?>"><a href="index.php?page=orders" id="acontent"><i class="fa fa-solid fa-cart-shopping fa-xl" style="color: #005eff;"></i>&emsp;Orders</a></li>

                    <?php } else if ($pending > 0) { ?>
                        <li class="navi <?php if (isset($_GET['page']) && $_GET['page'] == 'orders') echo 'active'; ?>"><a href="index.php?page=orders" id="acontent"><i class="fa fa-solid fa-cart-shopping fa-xl" style="color: red;"></i>&emsp;Orders (<?php echo $pending ?>)</a></li>
                    <?php } ?>

                </ul>
            </div>
        </div>
        <?php
        if (isset($_GET['page'])) {
            $page = strtolower($_GET['page']); // chuyển sang chữ thường
            switch ($page) {

                case 'user':
                    include_once "module/user/user.php";
                    break;
                case 'add_user':
                    include_once "module/user/add_user.php";
                    break;
                case 'edit_user':
                    include_once "module/user/edit_user.php";
                    break;
                case 'delete_user':
                    include_once "module/user/delete_user.php";
                    break;


                case 'product':
                    include_once "module/product/product.php";
                    break;
                case 'add_product':
                    include_once "module/product/add_product.php";
                    break;
                case 'edit_product':
                    include_once "module/product/edit_product.php";
                    break;
                case 'edit_product_delete_img':
                    include_once "module/product/edit_product_delete_img.php";
                    break;
                case 'delete_product':
                    include_once "module/product/delete_product.php";
                    break;


                case 'category':
                    include_once "module/category/category.php";
                    break;
                case 'add_category':
                    include_once "module/category/add_category.php";
                    break;
                case 'delete_category':
                    include_once "module/category/delete_category.php";
                    break;
                case 'delete_category':
                    include_once "module/user/delete_category.php";
                    break;


                case 'sales':
                    include_once "module/sales/sales.php";
                    break;


                case 'author':
                    include_once "module/author/author.php";
                    break;
                case 'add_author':
                    include_once "module/author/add_author.php";
                    break;
                case 'delete_author':
                    include_once "module/author/delete_author.php";
                    break;
                case 'edit_author':
                    include_once "module/author/edit_author.php";
                    break;
                case 'add_author_prd':
                    include_once "module/author/add_author_prd.php";
                    break;


                case 'trash-bin-user':
                    include_once "module/trash-bin/trash-bin-user.php";
                    break;
                case 'trash-bin-products':
                    include_once "module/trash-bin/trash-bin-products.php";
                    break;
                case 'trash-bin-cate':
                    include_once "module/trash-bin/trash-bin-cate.php";
                    break;
                case 'trash-bin-author':
                    include_once "module/trash-bin/trash-bin-author.php";
                    break;
                case 'trash-bin-customer':
                    include_once "module/trash-bin/trash-bin-customer.php";
                    break;
                case 'trash-bin-restore':
                    include_once "module/trash-bin/restore.php";
                    break;

                case 'customer':
                    include_once "module/customer/customer.php";
                    break;
                case 'add_customer':
                    include_once "module/customer/add_customer.php";
                    break;
                case 'edit_customer':
                    include_once "module/customer/edit_customer.php";
                    break;
                case 'delete_customer':
                    include_once "module/customer/delete_customer.php";
                    break;

                case 'orders':
                    include_once "module/orders/orders.php";
                    break;
                case 'order_detail':
                    include_once "module/orders/order_detail.php";
                    break;

                case 'comment':
                    include_once "module/comment/comment.php";
                    break;
                case 'delete_comment':
                    include_once "module/comment/delete_comment.php";
                    break;

                case 'notice':
                    include_once "module/notice/notice_page.php";
                    break;
            }
        } else {
            include_once "module/admin.php";
        }

        ?>
    </div>

    <?php
    ob_end_flush();
    ?>
</body>
<script src="../js/jquery-3.3.1.js"></script>
<script src="../js/bootstrap.js"></script>
<script src="js/admin-style.js"></script>

</html>