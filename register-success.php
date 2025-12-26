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
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" />
</head>

<body>
    <div class="bg centery dabg">
        <div class="success-box">
            <div class="centery">
                <div class="success-icon"><img class="imgbabey" src="images/checky.png" ></div>
            </div>
            <div class="success-item">
                <div class="fonty" style="margin-top: 50px;"><h1>REGISTER SUCCESSFUL</h1></div>
                <div class="fonty" style="margin-top: 50px;"><a href="login.php" class="button-30" style="text-decoration: none;" role="button">Go to login</a></div>
            </div>
        </div>
    </div>
</body>

</html>
<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/jquery-3.7.0.min.js"></script>