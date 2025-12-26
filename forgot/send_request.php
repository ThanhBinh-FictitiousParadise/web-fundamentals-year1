<?php
session_start();
//xu li thong tin
include_once "../config/db.php";


if (empty($_POST['mail'])) {

    header('location:forgot_password.php'); //neu email chua dc nhap thi chuyen ve trang login
    $_SESSION['err_user'] = 1;
} else {
    $mail = $_POST['mail'];
    $_SESSION['err_user'] = null;
}

if (empty($_POST['phone_number'])) {
    header("location:forgot_password.php"); //neu phone number chua dc nhap thi chuyen ve trang login
    $_SESSION['err_phone'] = 1;
} else {
    $phone_number = $_POST['phone_number'];
    $_SESSION['err_phone'] = null;
}

//thuc hien gui yeu cau:
if (isset($mail) && isset($phone_number)) {
    //Thiet lap ket noi den CSDL
    $conn = initConnection();

    //Chuan bi truy van kiem tra tai khoan
    $sqlLogin1 = "SELECT * FROM customers WHERE email = '$mail' AND isDeleted = 0";
    //Thuc hien truy van den CSDL
    $queryLogin1 = mysqli_query($conn, $sqlLogin1);

    $sqlLogin2 = "SELECT * FROM customers WHERE email = '$mail' AND phone_number = '$phone_number' AND isDeleted = 0";
    //Thuc hien truy van den CSDL
    $queryLogin2 = mysqli_query($conn, $sqlLogin2);

    //Kiem tra du lieu
    if (mysqli_num_rows($queryLogin1) == 0) {
        $_SESSION['error']['invalid_account'] = '<div class="alert alert-danger">Account does not exist!</div>';
        header("location:forgot_password.php");
    } else if (mysqli_num_rows($queryLogin2) == 0) {
        $_SESSION['error']['invalid_password'] = '<div class="alert alert-danger">Phone number does not exist!</div>';
        header("location:forgot_password.php");
    } else if (mysqli_num_rows($queryLogin2) > 0){
        $request = "Customer mail:" .  $mail  ." And Customer phone number:" . $phone_number . ", forgot password.";
        $sqlSendRequest = "INSERT INTO notice(notice_type,notice_detail) VALUES (1,'$request')";
        $querySendRequest = mysqli_query($conn,$sqlSendRequest);
        header("location:waiting.php");
    }
    closeConnection();
}

?>