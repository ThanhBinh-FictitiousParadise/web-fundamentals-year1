<?php
$conn = initConnection();
if ($login == 0) {
    header("location:index.php");
}
$cusId = $_SESSION['customer_logged']['customer_id'];
$sqlCustomerProfile = "SELECT * FROM customers WHERE customer_id = $cusId";
$queryCustomerProfile = mysqli_query($conn, $sqlCustomerProfile);
$cus = mysqli_fetch_assoc($queryCustomerProfile);
?>
<div class="row g-0" id="overview" style="padding-top: 0px;">
    <div style="margin-top: 20px;">

        <div>
            <div class="overlay-background">
                <img class="background-pic" src="images/user_background/<?php echo $cus['user_background'] ?>">
            </div>
            <div class="over-user">
                <img src="images/upload/<?php echo $cus['user_img'] ?>" id="user-pic">
            </div>
            <div class="user-bar">
                <div id="usernamey" style="color: black;"><?php echo $cus['username'] ?></div>
                <div class="over-user">
                    <a href="index.php?page=customer-profile&mini_page=profile" class="profile-butt <?php if (isset($_GET['mini_page']) && ($_GET['mini_page'] == 'profile' || $_GET['mini_page'] == 'profile-fix')) {
                                                                                                        echo "active-butt";
                                                                                                    } ?>">Profile</a>
                    <a href="index.php?page=customer-profile&mini_page=history" class="profile-butt <?php if (isset($_GET['mini_page']) && ($_GET['mini_page'] == 'history' || $_GET['mini_page'] == 'order-detail')) {
                                                                                                        echo "active-butt";
                                                                                                    } ?>">History</a>
                    <a href="index.php?page=customer-profile&mini_page=wish-list" class="profile-butt <?php if (isset($_GET['mini_page']) && $_GET['mini_page'] == 'wish-list') {
                                                                                                            echo "active-butt";
                                                                                                        } ?>">Wish list</a>
                </div>

            </div>


            <div class="bg-smol">

                <?php
                if (isset($_GET['mini_page'])) {
                    $page = $_GET['mini_page'];
                    switch ($page) {
                        case "profile":
                            include_once "module/pages/profile-pages/profile.php";
                            break;
                        case "history":
                            include_once "module/pages/profile-pages/history.php";
                            break;
                        case "order-detail":
                            include_once "module/pages/profile-pages/order-detail.php";
                            break;
                        case "wish-list":
                            include_once "module/pages/profile-pages/wish-list.php";
                            break;
                        case "profile-fix":
                            include_once "module/pages/profile-pages/profile-fix.php";
                            break;
                        case "password-fix":
                            include_once "module/pages/profile-pages/password-fix.php";
                            break;
                        case "security-question":
                            include_once "module/pages/profile-pages/security-question.php";
                            break;
                    }
                } else {
                    // Main page
                    include_once "module/pages/profile-pages/profile.php";
                }
                ?>

            </div>

        </div>
    </div>