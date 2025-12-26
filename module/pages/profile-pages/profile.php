<div class="over-user" style="text-align: center;padding:40px 0;">
    <h1>Profile</h1> <a href="index.php?page=customer-profile&mini_page=profile-fix" style="margin-bottom: 9px;padding-left:10px;color:white;"><i class="fa-solid fa-pen fa-xl"></i></a>
</div>
<div class="row">

    <div class="col-7">
        <div style="padding: 20px;">
            <div class="infor">Username: <?php echo $cus['username']; ?></div>
            <div class="infor">Email: <?php echo $cus['email']; ?></div>
            <div class="infor">Phone numbers: <?php echo $cus['phone_number']; ?></div>
            <div class="infor">Full name: <?php echo $cus['fullname']; ?></div>
            <div class="infor">Birthday: <?php echo $cus['birthday']; ?></div>
            <div class="infor">Joined since: <?php echo $cus['created_at']; ?></div>
            <div class="infor">Note: <?php echo $cus['user_note']; ?></div>
        </div>
    </div>

    <div class="col-5">
        <div class="over-user">
            <img class="in-profile" src="images/upload/<?php echo $cus['user_img'] ?>">
            <a href="logout.php" class="button-17" style="margin: 10px;text-decoration:none;">Log out</a>
            <a href="index.php?page=customer-profile&mini_page=password-fix" class="button-17" style="margin: 10px;text-decoration:none;">Change password</a>

        </div>

    </div>
</div>