<?php
session_start();
/**
 * Neu nguoi dung da dang nhap roi thi se khong cho phep ng dung tro ve trang login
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
              <div class="fonty" style="padding-bottom: 5px;text-align:center;">LOGIN</div>
              <form action="login-process.php" role="form" method="post">
                <!-- Email input -->
                <div class="form-outline mb-4">
                  <label class="form-label" for="form1Example13">Email address</label>

                  <input type="email" id="form1Example13" class="form-control form-control-lg" value="<?php if (isset($_SESSION['customer']['old_mail'])) {
                                                                                                        echo $_SESSION['customer']['old_mail'];
                                                                                                      } ?>" name="mail" autofocus />

                  <?php
                  if (isset($_SESSION['err_user'])) {
                  ?>
                    <div class="error-text text-danger">Email khong duoc de trong</div>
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

                <!-- Password input -->
                <div class="form-outline mb-4">
                  <label class="form-label" for="form1Example23">Password</label>
                  <input type="password" id="form1Example23" class="form-control form-control-lg" value='' name="pass" />
                  <?php
                  if (isset($_SESSION['err_pass'])) {
                  ?>
                    <div class="error-text text-danger">Password khong duoc de trong</div>
                  <?php
                    unset($_SESSION['err_pass']);
                  }
                  ?>

                  <?php
                  if (isset($_SESSION['error']['invalid_password'])) {
                    echo ($_SESSION['error']['invalid_password']);
                    unset($_SESSION['error']['invalid_password']);
                  }
                  ?>

                </div>

                <div class="d-flex justify-content-around align-items-center mb-4">
                  <!-- Checkbox -->
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="" id="form1Example3" checked />
                    <label class="form-check-label" for="form1Example3"> Remember me </label>
                  </div>
                  <a href="register.php">Haven't got an account? Register!</a>

                </div>
                <div style="margin-left: 300px;">
                  <a href="forgot/forgot_password.php">Forgot your password?</a>
                </div>
                <!-- Submit button -->
                <button type="submit" class="btn btn-primary btn-lg btn-block">Sign in</button>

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