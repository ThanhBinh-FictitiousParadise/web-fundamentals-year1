<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>

    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" />
</head>

<body>
    <div class="bg">
        <section class="vh-100">
            <div class="container py-5 h-100">
                <div class="row d-flex align-items-center justify-content-center h-100">
                    <div class="col-4">

                    </div>

                    <div class="col-8">
                        <div class="overdussy">
                            <div class="fonty" style="padding-bottom: 5px;text-align:center;">PLEASE FILL OUT THIS FIELD!</div>
                            <form action="send_request.php" role="form" method="post">

                                <!-- Email input -->
                                <div class="form-outline mb-4">
                                    <label class="form-label" for="form1Example13">Email address</label>

                                    <input type="email" id="form1Example13" class="form-control form-control-lg" name="mail" autofocus />

                                    <?php
                                    if (isset($_SESSION['err_user'])) {
                                    ?>
                                        <div class="error-text text-danger">Email required!</div>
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
                                    <label class="form-label" for="phone">Phone number associated with this account</label>
                                    <input type="tel" id="phone" name="phone_number" class="form-control form-control-lg" placeholder="0123-456-789" pattern="[0-9]{4}[0-9]{3}[0-9]{3}">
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



                                <div class="d-flex justify-content-around align-items-center mb-4">

                                    <a href="../login.php">Remembered your account? Login!</a>
                                </div>
                                <!-- Submit button -->
                                <button type="submit" class="btn btn-primary btn-lg btn-block">Request</button>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</body>

</html>
<script src="../js/bootstrap.bundle.min.js"></script>
<script src="../js/jquery-3.7.0.min.js"></script>
<script src="../js/bootstrap.min.js"></script>