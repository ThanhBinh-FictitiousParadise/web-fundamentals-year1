<?php
session_start();
//xu li dang nhap
include_once "config/db.php";
date_default_timezone_set('Asia/Ho_Chi_Minh');
$date = date('Y-m-d H:i:s');

if (empty($_POST['username'])) {
    header("location: register.php"); //neu username chua dc nhap thi chuyen ve trang login
    $_SESSION['err_username'] = 1;
} else {
    $username = $_POST['username'];
    $_SESSION['err_username'] = null;
}

if (empty($_POST['email'])) {
    header("location: register.php"); //neu email chua dc nhap thi chuyen ve trang login
    $_SESSION['err_user'] = 1;
} else {
    $email = $_POST['email'];
    $_SESSION['err_user'] = null;
}

if (empty($_POST['phone_number'])) {
    header("location: register.php"); //neu phone number chua dc nhap thi chuyen ve trang login
    $_SESSION['err_phone'] = 1;
} else {
    $phone_number = $_POST['phone_number'];
    $_SESSION['err_phone'] = null;
}

if (empty($_POST['password'])) {
    $_SESSION['err_pass'] = 1;
    header("location: register.php"); //neu password chua dc nhap thi chuyen ve trang login
} else {
    $password = $_POST['password'];
    $_SESSION['err_pass'] = null;
}

$repassy = 0;

if (empty($_POST['re_pass'])) {
    $_SESSION['err_pass_re'] = 1;
    header("location: register.php"); //neu password chua dc nhap thi chuyen ve trang login
} else if ($password != $_POST['re_pass']) {
    $_SESSION['err_pass_re_match'] = 1;
    header("location: register.php");
} else {
    $re_pass = $_POST['re_pass'];
    $repassy = true;
    $_SESSION['err_pass_re'] = null;
}

//thuc hien dang nhap:
if (isset($email) && isset($password) && $repassy == true) {
    //Thiet lap ket noi den CSDL
    $conn = initConnection();
    //Chuan bi truy van kiem tra tai khoan
    $sqlLogin = "SELECT * FROM customers WHERE email = '$email' || phone_number = '$phone_number'";
    //Thuc hien truy van den CSDL
    $queryLogin = mysqli_query($conn, $sqlLogin);
    //Kiem tra du lieu
    $conn = initConnection();
    if (mysqli_num_rows($queryLogin) == 0) {


        $sqliInsertUser = "INSERT INTO customers(username,email,password,phone_number,created_at) 
                                            VALUES ('$username','$email','$password','$phone_number','$date')";
        //Thuc thi cau truy van
        $queryInsertUser = mysqli_query($conn, $sqliInsertUser);


        header("location:register-success.php");
    } else {
        $_SESSION['error']['invalid_account'] = '<div class="alert alert-danger">Email or phone number already exist!</div>';
        header("location:register.php");
    }
    closeConnection();
}
?>
