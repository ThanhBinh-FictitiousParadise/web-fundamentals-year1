<?php
$conn = initConnection();
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sqlOldUser = "SELECT * FROM users WHERE user_id = $id";
    $queryOldUser = mysqli_query($conn, $sqlOldUser);
    if (mysqli_num_rows($queryOldUser) > 0) {
        $user = mysqli_fetch_assoc($queryOldUser);

        if (isset($_POST['sbm'])) {
            $username = $_POST['username'];
            $fullname = $_POST['fullname'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $level = $_POST['level'];
            $birthday = $_POST['birthday'];
            $user_note = $_POST['user_note'];

            if (isset($_FILES['user_img']['name']) && $_FILES['user_img']['name'] != null) {
                $file_tmp_name = $_FILES['user_img']['tmp_name'];
                $file_name = $_FILES['user_img']['name'];
                move_uploaded_file($file_tmp_name, '../images/upload/' . $file_name);
            } else {
                $file_name = $user['user_img'];
            }
            $sqlUpdateUser = "UPDATE users SET
                            username = '$username',
                            fullname = '$fullname',
                            email = '$email',
                            password = '$password',
                            level = '$level',
                            birthday = '$birthday',
                            user_note = '$user_note', 
                            user_img = '$file_name' WHERE user_id = $id";
            mysqli_query($conn, $sqlUpdateUser);
            header("location:index.php?page=user&id=$id");
        }
    } else {
        header("location: index.php?page=user");
    }
} else {
    header("location: index.php?page=user");
}
?>
<div class="col-10" id="col2" style="overflow: hidden;">
    <div>
        <ul class="breadcrumb">
            <li><a class="fa-solid fa-house fa-sm house" name="home" style="color: #2868d7;" href="index.html"></a></li>
            <li><a class="crumbs" href="#">Users</a></li>
            <li><a class="crumbs" href="#">Edit user</a></li>
        </ul>
        <div class="container fadeload">
            <h1 style="text-align: center;">Users</h1>
            <div id="adder">
                <h3 style="color: white;">Edit User number: <?php echo $_GET['id'] ?></h3>
            </div>
            <div class="editProduct" id="addercontent">
                <div class="row">
                    <div class="col-6">
                        <form role="form" method="post" enctype="multipart/form-data">
                            <div class="form-group" style="padding-top: 20px;">
                                <label for="UserNameInput">User name</label>
                                <input name="username" type="text" class="form-control" id="UserNameInput" aria-describedby="emailHelp" placeholder="Enter user name" required value="<?php echo $user['username'] ?>">
                            </div>
                            <div class="form-group" style="padding-top: 20px;">
                                <label for="UserNameInput">User full name</label>
                                <input name="fullname" type="text" class="form-control" id="UserNameInput" aria-describedby="emailHelp" placeholder="Enter user name" required value="<?php echo $user['username'] ?>">
                            </div>
                            <div class="form-group">
                                <label for="UserEmailInput">User email</label>
                                <input name="email" type="text" class="form-control" id="UserEmailInput" aria-describedby="emailHelp" placeholder="Enter user email" required value="<?php echo $user['email'] ?>">
                            </div>
                            <div class="form-group">
                                <label for="inputPassword" class="form-label">Password</label>
                                <input name="password" type="password" id="inputPassword" class="form-control" aria-describedby="passwordHelpBlock" required value="<?php echo $user['password'] ?>">
                                <div id="passwordHelpBlock" class="form-text" style="color: white;">
                                    Your password must be 8-20 characters long, contain letters and numbers, and
                                    must
                                    not
                                    contain spaces, special characters, or emoji.
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Authority</label>
                                <select required name="level" class="form-select" aria-label="Default select example" style="width: 300px;">
                                    <option selected value="<?php echo $user['level'] ?>">
                                        <?php
                                        if ($user['level'] == 1) {
                                            echo "User";
                                        } else {
                                            echo "Admin";
                                        }
                                        ?>
                                    </option>
                                    <?php
                                    if ($user['level'] == 1) {
                                    ?>
                                        <option value="2">Admin</option>
                                    <?php
                                    } else {
                                    ?>
                                        <option value="1">User</option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>

                    </div>
                    <div class="col-6">

                        <div class="form-group" style="padding-top: 20px;">
                            <label>User profile picture</label>
                            <input type="file" name="user_img" onchange="preview();">
                            <br>
                            <div>
                                <img id="user_image" src="../images/upload/<?php echo $user['user_img'] ?>" style="width:200px;height:200px;">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="birthday">Birthday:</label>
                            <input value="<?php echo $user['birthday'] ?>" name="birthday" type="date" id="birthday" name="birthday">
                        </div>
                        <div class="form-group">
                            <label for="comment">About your self:</label>
                            <textarea name="user_note" class="form-control" rows="5" id="comment"><?php echo $user['user_note']; ?></textarea>
                        </div>
                        <div style="margin-left: 200px;">
                            <button type="submit" name="sbm" class="btn btn-success" style="height: 40px; width: 80px;">Submit</button>
                            <button type="reset" class="btn btn-secondary" style="height: 40px; width: 80px;">Reload</button>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    function preview() {
        user_image.src = URL.createObjectURL(event.target.files[0]);
    }
</script>