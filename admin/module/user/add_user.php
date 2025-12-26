<?php
ob_start();

if (isset($_POST['sbm'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $level = $_POST['level'];
    $conn = initConnection();
    $sqlCheckExist = "SELECT * FROM users WHERE username = '$username' OR email = '$email' ";
    $queryCheckExist = mysqli_query($conn, $sqlCheckExist);
    if (mysqli_num_rows($queryCheckExist) > 0) {
        $errorUser = '<div class ="alert alert-danger">Username hoac email da ton tai</div>';
    } else {
        //Them danh muc vao csdl
        //1. Chuan bi cau truy van                                
        if ($_POST['user_re_pass'] != $password) {
            $PassWordError = '<div class ="alert alert-danger">Password nhap lai sai</div>';
        } else {

            $sqliInsertUser = "INSERT INTO users(username,email,password,level,created_at) 
                                VALUES ('$username','$email','$password','$level','$date')";
            //Thuc thi cau truy van
            $queryInsertUser = mysqli_query($conn, $sqliInsertUser);
            //Chuyen huong ve trang danh sach
            if ($queryInsertUser) {
                ob_end_flush();
                header("location:index.php?page=user");
            } else {
                ob_end_flush();
                $insertUserFailed = '<div class ="danger alert-danger">Them user khong thanh cong</div>';
            }
        }
    }
}


?>
<div class="col-10" id="col2" style="overflow: hidden;">
    <div>
        <ul class="breadcrumb">
            <li><a class="fa-solid fa-house fa-sm house" name="home" style="color: #2868d7;" href="index.html"></a></li>
            <li><a class="crumbs" href="#">Users</a></li>
            <li><a class="crumbs" href="#">Add user</a></li>
        </ul>
        <div class="container fadeload">
            <h1 style="text-align: center;">Users</h1>
            <div id="adder">
                <h3 style="color: white;">Add User</h3>
            </div>
            <div class="editProduct" id="addercontent">
                <form role="form" method="post">
                    <div class="form-group" style="padding-top: 20px;">
                        <label for="UserNameInput">User name</label>
                        <input name="username" type="text" class="form-control" id="UserNameInput" aria-describedby="emailHelp" placeholder="Enter user name">
                    </div>
                    <div class="form-group">
                        <label for="UserEmailInput">User email</label>
                        <input name="email" type="text" class="form-control" id="UserEmailInput" aria-describedby="emailHelp" placeholder="Enter user email">
                    </div>
                    <?php
                    if (isset($errorUser)) {
                        echo $errorUser;
                    }

                    if (isset($insertUserFailed)) {
                        echo $insertUserFailed;
                    }
                    ?>
                    <div class="form-group">
                        <label for="inputPassword" class="form-label">Password</label>
                        <input name="password" type="password" id="inputPassword" class="form-control" aria-describedby="passwordHelpBlock">
                        <div id="passwordHelpBlock" class="form-text" style="color: white;">
                            Your password must be 8-20 characters long, contain letters and numbers, and must
                            not
                            contain spaces, special characters, or emoji.
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="reInputPassword" class="form-label">Repeat Password</label>
                        <input name="user_re_pass" type="password" id="reInputPassword5" class="form-control" aria-describedby="passwordHelpBlock">
                        <div id="passwordHelpBlock" class="form-text" style="color: white;">
                            Your password must be 8-20 characters long, contain letters and numbers, and must
                            not
                            contain spaces, special characters, or emoji.
                        </div>
                    </div>
                    <?php
                    if (isset($PassWordError)) {
                        echo $PassWordError;
                    }
                    ?>
                    <div class="form-group">
                        <label>Authority</label>
                        <select name="level" class="form-select" aria-label="Default select example" style="width: 300px;">
                            <option value="1">user</option>
                            <option value="2">Admin</option>
                        </select>
                    </div>
                    <div style="margin-left: 700px;">
                        <button name="sbm" type="submit" class="btn btn-success" style="height: 40px; width: 80px;">Submit</button>
                        <button type="reset" class="btn btn-secondary" style="height: 40px; width: 80px;">Reload</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>