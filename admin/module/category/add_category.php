<?php
ob_start();
if (isset($_POST['sbm'])) {
    $catname = $_POST['catname'];
    $conn = initConnection();
    $sqlCheckExist = "SELECT * FROM categories WHERE cat_name = '$catname' ";
    $queryCheckExist = mysqli_query($conn, $sqlCheckExist);
    if (mysqli_num_rows($queryCheckExist) > 0) {
        $errorCategory = '<div class ="alert alert-danger">Category already exist</div>';
    } else {
        //Them danh muc vao csdl
        //1. Chuan bi cau truy van                                

        $sqliInsertCategory = "INSERT INTO categories(cat_name,created_at) 
                                    VALUES ('$catname','$date')";
        //Thuc thi cau truy van
        $queryInsertCategory = mysqli_query($conn, $sqliInsertCategory);
        //Chuyen huong ve trang danh sach
        if ($queryInsertCategory) {
            ob_end_flush();
            header("location:index.php?page=category");
        } else {
            ob_end_flush();
            $insertCatFailed = '<div class ="danger alert-danger">Add category unsuccessful</div>';
        }
    }
}

?>
<div class="col-10" id="col2" style="overflow: hidden;">
    <div>
        <ul class="breadcrumb">
            <li><a class="fa-solid fa-house fa-sm house" name="home" style="color: #2868d7;" href="index.html"></a></li>
            <li><a class="crumbs" href="#">Categories</a></li>
            <li><a class="crumbs" href="#">addCategory</a></li>
        </ul>
        <div class="container">
            <h1 style="text-align: center;">Categories</h1>
            <div id="adder">
                <h3 style="color: white;">Add category</h3>
            </div>
            <div class="editProduct" id="addercontent">
                <form role="form" method="post">
                    <div class="form-group" style="padding-top: 20px;">
                        <label for="BookNameInput">Category name</label>
                        <input type="text" name="catname" class="form-control" id="BookNameInput" aria-describedby="emailHelp" placeholder="Enter category name">
                    </div>
                    <?php
                    if (isset($errorCategory)) {
                        echo $errorCategory;
                    }?>

                    <?php
                    if (isset($insertCatFailed)) {
                        echo $insertCatFailed;
                    }
                    ?>
                    <button name="sbm" type="submit" class="btn btn-success">Submit</button>
                    <button href="addCategory.html" class="btn btn-secondary">Reload</button>
                </form>
            </div>

        </div>

    </div>
</div>