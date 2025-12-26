<?php
ob_start();

if (isset($_POST['sbm'])) {
    $author_name = $_POST['author_name'];

    $conn = initConnection();
    $sqlCheckExist = "SELECT * FROM author WHERE author_name = '$author_name'";
    $queryCheckExist = mysqli_query($conn, $sqlCheckExist);
    if (mysqli_num_rows($queryCheckExist) > 0) {
        $errorUser = '<div class ="alert alert-danger">AUTHOR ALREADY EXIST!</div>';
    } else {
        //Them danh muc vao csdl
        //1. Chuan bi cau truy van

            $sqliInsertUser = "INSERT INTO author(author_name,created_at)
                                VALUES ('$author_name','$date')";
            //Thuc thi cau truy van
            $queryInsertUser = mysqli_query($conn, $sqliInsertUser);
            //Chuyen huong ve trang danh sach
            if ($queryInsertUser) {
                ob_end_flush();
                header("location:index.php?page=author");
            } else {
                ob_end_flush();
                $insertUserFailed = '<div class ="danger alert-danger">Them author khong thanh cong</div>';
            }
        
    }
}


?>
<div class="col-10" id="col2" style="overflow: hidden;">
    <div>
        <ul class="breadcrumb">
            <li><a class="fa-solid fa-house fa-sm house" name="home" style="color: #2868d7;" href="index.html"></a></li>
            <li><a class="crumbs" href="index.php?page=product">Products</a></li>
            <li><a class="crumbs" href="index.php?page=author">Authors</a></li>
            <li><a class="crumbs" href="index.php?page=add_author">Add author</a></li>
        </ul>
        <div class="container fadeload">
            <h1 style="text-align: center;">Authors</h1>
            <div id="adder">
                <h3 style="color: white;">Add author</h3>
            </div>
            <div class="editProduct" id="addercontent">
                <form role="form" method="post">
                    <div class="form-group" style="padding-top: 20px;">
                        <label for="UserNameInput">Author name</label>
                        <input name="author_name" type="text" class="form-control" id="UserNameInput" aria-describedby="emailHelp" placeholder="Enter user name">
                    </div>
                    <?php
                    if (isset($errorUser)) {
                        echo $errorUser;
                    }

                    if (isset($insertUserFailed)) {
                        echo $insertUserFailed;
                    }
                    ?>

                    <div style="margin-left: 700px;">
                        <button name="sbm" type="submit" class="btn btn-success" style="height: 40px; width: 80px;">Submit</button>
                        <button type="reset" class="btn btn-secondary" style="height: 40px; width: 80px;">Reload</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>