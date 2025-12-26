<?php
session_start();
/**
 * Neu nguoi dung da dang nhap roi thi se khong cho phep ng dung tro ve trang register
 */
if (isset($_SESSION['customer_logged'])) {
    header("location:index.php");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/jquery-3.7.0.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" />
</head>

<body>
    <div class="bg">
        <section class="vh-100">
            <div class="container py-5 h-100">
                <div class="row d-flex align-items-center justify-content-center h-100">
                    <div class="col-7">
                        <a href="index.php"><img class="icon-babel" src="images/BABELicon.png"></a>
                    </div>
                    <div class="col-5">
                        <div class="overdussy">
                            <div class="fonty" style="padding-bottom: 5px;text-align:center;">REGISTER</div>
                            <form action="register-process.php" role="form" method="post">

                                <!-- username input -->
                                <div class="form-outline mb-4">
                                    <label class="form-label" for="form1Example13">Username</label>

                                    <input type="text" id="form1Example13" class="form-control form-control-lg" style="transform: translateZ(0);" name="username" autofocus />

                                    <?php
                                    if (isset($_SESSION['err_username'])) {
                                    ?>
                                        <div class="error-text text-danger">Username không được để trống</div>
                                    <?php
                                        unset($_SESSION['err_username']);
                                    }
                                    ?>

                                </div>

                                <!-- Email input -->
                                <div class="form-outline mb-4">
                                    <label class="form-label" for="form1Example13">Email address</label>

                                    <input style="transform: translateZ(0);" type="email" id="form1Example13" class="form-control form-control-lg" name="email" />

                                    <?php
                                    if (isset($_SESSION['err_user'])) {
                                    ?>
                                        <div class="error-text text-danger">Email không được để trống</div>
                                    <?php
                                        unset($_SESSION['err_user']);
                                    }
                                    ?>

                                    <?php
                                    if (isset($_SESSION['error']['invalid_account'])) {
                                        echo ($_SESSION['error']['invalid_account']);
                                        unset($_SESSION['error']['invalid_account']);
                                    }
                                    ?>
                                </div>

                                <!-- Phone number input -->
                                <div class="form-outline mb-4">
                                    <label class="form-label" for="phone">Phone number</label>
                                    <input style="transform: translateZ(0);" type="tel" id="phone" name="phone_number" class="form-control form-control-lg" placeholder="0123-456-789" pattern="[0-9]{4}[0-9]{3}[0-9]{3}">
                                    <small>Format: 0123-456-789</small>
                                    <?php
                                    if (isset($_SESSION['err_phone'])) {
                                    ?>
                                        <div class="error-text text-danger">Phone nummber required!</div>
                                    <?php
                                        unset($_SESSION['err_phone']);
                                    }
                                    ?>

                                </div>

                                <!-- Password input -->
                                <div class="form-outline mb-4">
                                    <label class="form-label" for="form1Example23">Password</label>
                                    <input style="transform: translateZ(0);" type="password" id="form1Example23" class="form-control form-control-lg" name="password" />
                                    <?php
                                    if (isset($_SESSION['err_pass'])) {
                                    ?>
                                        <div class="error-text text-danger">Password không được để trống</div>
                                    <?php
                                        unset($_SESSION['err_pass']);
                                    }
                                    ?>

                                </div>


                                <!-- Re Password input -->
                                <div class="form-outline mb-4">
                                    <label class="form-label" for="repassy">Re-enter password</label>
                                    <input style="transform: translateZ(0);" type="password" id="repassy" class="form-control form-control-lg" name="re_pass" />

                                    <!-- Blank re pass -->
                                    <?php
                                    if (isset($_SESSION['err_pass_re'])) {
                                    ?>
                                        <div class="error-text text-danger">Password nhập lại không được để trống</div>
                                    <?php
                                        unset($_SESSION['err_pass_re']);
                                    }
                                    ?>

                                    <!-- Wrong re pass -->
                                    <?php
                                    if (isset($_SESSION['err_pass_re_match'])) {
                                    ?>
                                        <div class="error-text text-danger">Password nhập lại sai!</div>
                                    <?php
                                        unset($_SESSION['err_pass_re_match']);
                                    }
                                    ?>

                                </div>

                                <div class="d-flex justify-content-around align-items-center mb-4">
                                    <!-- Checkbox -->
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="" id="form1Example3" checked />
                                        <label class="form-check-label" for="form1Example3"> Remember me </label>
                                    </div>
                                    <a href="login.php">Already have an account? Log in!</a>
                                </div>

                                <!-- Submit button -->
                                <button type="submit" name="sbm" class="btn btn-primary btn-lg btn-block">Sign in</button>

                                <!-- <div class="divider d-flex align-items-center my-4">
                                <p class="text-center fw-bold mx-3 mb-0 text-muted">OR</p>
                            </div>

                            <a class="btn btn-primary btn-lg btn-block" style="background-color: #3b5998" href="#!" role="button">
                                <i class="fab fa-facebook-f me-2"></i>Continue with Facebook
                            </a>
                            <a class="btn btn-primary btn-lg btn-block" style="background-color: #55acee" href="#!" role="button">
                                <i class="fab fa-twitter me-2"></i>Continue with Twitter</a> -->

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</body>

</html>