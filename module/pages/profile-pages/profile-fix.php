<?php
$conn = initConnection();
$id = $_SESSION['customer_logged']['customer_id'];
$sqlOldUser = "SELECT * FROM customers WHERE customer_id = $id";
$queryOldUser = mysqli_query($conn, $sqlOldUser);
if (mysqli_num_rows($queryOldUser) > 0) {
    $user = mysqli_fetch_assoc($queryOldUser);

    if (isset($_POST['submit_change'])) {
        $username = $_POST['username'];
        $fullname = $_POST['fullname'];
        $phone_number = $_POST['phone_number'];
        $email = $_POST['email'];
        $birthday = $_POST['birthday'];
        $user_note = $_POST['user_note'];

        // profile picture
        if (isset($_FILES['user_img']['name']) && $_FILES['user_img']['name'] != null) {
            if (($_FILES["user_img"]["type"] == "image/gif")
                || ($_FILES["user_img"]["type"] == "image/jpeg")
                || ($_FILES["user_img"]["type"] == "image/jpg")
                || ($_FILES["user_img"]["type"] == "image/png")
            ) {
                //upload file
                $file_tmp_name = $_FILES['user_img']['tmp_name'];
                $file_name = $_FILES['user_img']['name'];
                move_uploaded_file($file_tmp_name, 'images/upload/' . $file_name);
            } else {
                //error
                $file_name = $user['user_img'];
                $_SESSION['user_img_err'] = 1;
                header("location:index.php?page=customer-profile&mini_page=profile-fix");
            }
        } else {
            $file_name = $user['user_img'];
        }

        // background picture
        if (isset($_FILES['background_img']['name']) && $_FILES['background_img']['name'] != null) {
            $file_tmp_name_bg = $_FILES['background_img']['tmp_name'];
            $file_background = $_FILES['background_img']['name'];
            move_uploaded_file($file_tmp_name_bg, 'images/user_background/' . $file_background);
        } else {
            $file_background = $user['user_background'];
        }

        $sqlUpdateUser = "UPDATE customers SET
                        username = '$username',
                        fullname = '$fullname',
                        email = '$email',
                        phone_number = '$phone_number',
                        birthday = '$birthday',
                        user_note = '$user_note', 
                        user_background = '$file_background',
                        user_img = '$file_name' WHERE customer_id = $id";
        mysqli_query($conn, $sqlUpdateUser);
        header("location:user-fix-success.php");
    }
} else {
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
                <div class="infor">Username: <input name="username" type="text" class="form-control" id="UserNameInput" aria-describedby="emailHelp" placeholder="Enter user name" required value="<?php echo $cus['username'] ?>"></div>
                <div class="infor">Email: <input name="email" type="text" class="form-control" id="UserEmailInput" aria-describedby="emailHelp" placeholder="Enter user email" required value="<?php echo $cus['email'] ?>"></div>
                <div class="infor">Phone number: <input name="phone_number" type="tel" class="form-control" id="UserPhoneInput" aria-describedby="phone" placeholder="Enter user phone number" placeholder="0123-456-789" pattern="[0-9]{4}[0-9]{3}[0-9]{3}" required value="<?php echo $cus['phone_number'] ?>"></div>
                <small>Format: 0123-456-789</small>
                <div class="infor">Full name: <input name="fullname" type="text" class="form-control" id="UserNameInput" aria-describedby="emailHelp" placeholder="Enter user name" required value="<?php echo $cus['fullname'] ?>"></div>
                <div class="infor">Birthday: <input value="<?php echo $cus['birthday'] ?>" name="birthday" type="date" id="birthday" name="birthday"></div>
                <div class="infor">Joined since: <?php echo $cus['created_at']; ?></div>
                <div class="infor">Note: <textarea name="user_note" class="form-control" rows="5" id="comment"><?php echo $cus['user_note']; ?></textarea></div>
            </div>
        </div>

        <div class="col-5">

            <div class="over-user">
                <div class="form-group" style="padding-top: 20px;">
                    <label style="font-size: 20px;">Customer profile picture</label>
                    <?php
                    if (isset($_SESSION['user_img_err'])) {
                    ?>
                        <div style="color: red;font-size:large;">WRONG FILE TYPE, must be image file</div>
                    <?php
                        unset($_SESSION['user_img_err']);
                    }
                    ?>
                    <br>
                    <input type="file" name="user_img" onchange="preview();">
                    <br>
                    <div>
                        <img class="in-profile" id="user_image" src="images/upload/<?php echo $cus['user_img'] ?>">
                    </div>
                </div>
            </div>

            <div class="over-user">
                <div class="form-group" style="padding-top: 20px;">
                    <label style="font-size: 20px;">Customer profile picture</label>
                    <br>
                    <input type="file" name="background_img" onchange="preview2();">
                    <br>
                    <div>
                        <img class="in-profile-2" id="background_image" src="images/user_background/<?php echo $cus['user_background'] ?>">
                    </div>
                </div>
            </div>

        </div>

    </div>
    <div class="row">
        <div class="over-user" style="margin-bottom:10px;">
            <button type="submit" name="submit_change" class="button-17" style="width:100px;margin:10px;">Update</button>
            <button type="reset" class="button-17" style="width:100px;margin:10px;">Reload</button>
        </div>
    </div>
</form>
<script>
    function preview() {
        user_image.src = URL.createObjectURL(event.target.files[0]);
    }

    function preview2() {
        background_image.src = URL.createObjectURL(event.target.files[0]);
    }
</script>