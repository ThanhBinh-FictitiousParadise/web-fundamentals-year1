<?php
session_start();
//xu li dang nhap
include_once "../config/db.php";

// $mail = $_POST['mail'];
// $pass = $_POST['pass'];

if (empty($_POST['mail'])) {

    header('location: login.php'); //neu email chua dc nhap thi chuyen ve trang login
    $_SESSION['err_user'] = 1;
} else {
    $mail = $_POST['mail'];
    $_SESSION['err_user'] = null;
    $_SESSION['old_mail'] = $mail;
}

if (empty($_POST['pass'])) {
    $_SESSION['err_pass'] = 1;
    header('location: login.php'); //neu password chua dc nhap thi chuyen ve trang login
} else {
    $pass = $_POST['pass'];
    $_SESSION['err_pass'] = null;
}

//thuc hien dang nhap:
if (isset($mail) && isset($pass)) {
    //Thiet lap ket noi den CSDL
    $conn = initConnection();

    //Chuan bi truy van kiem tra tai khoan
    $sqlLogin1 = "SELECT * FROM users WHERE email = '$mail' AND isDeleted = 0";
    //Thuc hien truy van den CSDL
    $queryLogin1 = mysqli_query($conn, $sqlLogin1);

    //Chuan bi truy van kiem tra tai khoan
    $sqlLogin2 = "SELECT * FROM users WHERE email = '$mail' AND password = '$pass' AND isDeleted = 0";
    //Thuc hien truy van den CSDL
    $queryLogin2 = mysqli_query($conn, $sqlLogin2);

    //Kiem tra du lieu
    if (mysqli_num_rows($queryLogin1) == 0) {
        $_SESSION['error']['invalid_account'] = '<div class="alert alert-danger">Invalid account!</div>';
        header("location:login.php");
    } else if (mysqli_num_rows($queryLogin2) == 0) {
        $_SESSION['error']['invalid_password'] = '<div class="alert alert-danger">Invalid password!</div>';
        header("location:login.php");
    } else if (mysqli_num_rows($queryLogin2) > 0) {
        $result = mysqli_fetch_assoc($queryLogin2);

        //Luu tru thong tin vao session:
        $_SESSION['user_logged']['user_id'] = $result['user_id'];
        $_SESSION['user_logged']['username'] = $result['username'];
        $_SESSION['user_logged']['email'] = $result['email'];
        $_SESSION['user_logged']['level'] = $result['level'];
        header("location:index.php");
    }
    closeConnection();
}

?>