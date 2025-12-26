<?php

$conn = initConnection();
$id = $_SESSION['customer_logged']['customer_id'];
$sqlOldUser = "SELECT * FROM customers WHERE customer_id = $id";
$queryOldUser = mysqli_query($conn, $sqlOldUser);
$cus = mysqli_fetch_assoc($queryOldUser);
$old_pass = $cus['password'];
if (mysqli_num_rows($queryOldUser) > 0) {
    $user = mysqli_fetch_assoc($queryOldUser);

    $err_old_new = 0;
    $err_old_pass = 0;
    $err_re_pass = 0;

    if (isset($_POST['submit_change'])) {
        $old_password = $_POST['old_password'];
        $password = $_POST['password'];
        $re_password = $_POST['re_password'];

        if ($old_password === $old_pass) {

            if ($old_password === $password) {
                $err_old_new = 1;
            } else {
                if ($password != $re_password) {
                    $err_re_pass = 1;
                } else {
                    $sqlUpdateUser = "UPDATE customers SET
                password = '$password' WHERE customer_id = $id";
                    mysqli_query($conn, $sqlUpdateUser);
                    header("location:user-fix-success.php");
                    closeConnection();
                }
            }
        } else {
            $err_old_pass = 1;
        }
    }
} else {
    closeConnection();
    header("location: index.php?page=customer-profile&mini_page=profile");
}
?>

<div class="over-user" style="text-align: center;padding:40px 0;">
    <h1>Profile edit</h1>
</div>
<form role="form" method="post" enctype="multipart/form-data">
    <div class="row">

        <div class="col-7">
            <div style="padding: 20px;">
                <div class="infor">Email: <?php echo $cus['email'] ?></div>

                <div class="form-outline mb-4">
                    <label class="form-label infor" for="UserOldPassInput">Old password:</label>
                    <input name="old_password" type="password" class="form-control form-control-lg" id="UserOldPassInput" placeholder="Enter user old password" required>

                    <?php
                    if ($err_old_pass == 1) {
                    ?>
                        <div class="error-text text-danger">Wrong old password!</div>
                    <?php
                        $err_old_pass = 0;
                    }
                    ?>
                </div>

                <div class="form-outline mb-4">
                    <label class="form-label infor" for="UserPassInput">New password:</label>
                    <input name="password" type="password" class="form-control form-control-lg" id="UserPassInput" aria-describedby="passyHelp" placeholder="Enter user new password" required>

                    <?php
                    if ($err_old_new == 1) {

                    ?>
                        <div class="error-text text-danger">New password must be different from old one!</div>
                    <?php
                        $err_old_new = 0;
                    }
                    ?>

                </div>


                <div class="form-outline mb-4">
                    <label class="form-label infor" for="UserReNewPassInput">Re enter new password:</label>
                    <input name="re_password" type="password" class="form-control form-control-lg" id="UserReNewPassInput" aria-describedby="passoHelp" placeholder="Re enter user new password" required>

                    <?php
                    if ($err_re_pass == 1) {
                    ?>
                        <div class="error-text text-danger">Re password wrong!</div>
                    <?php
                        $err_re_pass = 0;
                    }
                    ?>

                </div>
            </div>
        </div>

        <div class="col-5">

        </div>

    </div>
    <div class="row">
        <div class="over-user" style="margin-bottom:10px;">
            <button type="submit" name="submit_change" class="button-17" style="width:100px;margin:10px;">Update</button>
            <button type="reset" class="button-17" style="width:100px;margin:10px;">Reload</button>
        </div>
    </div>
</form>