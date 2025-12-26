<?php
ob_start();
if (isset($_POST['sbm'])) {
    $prd_name = $_POST['prd_name'];
    $prd_price = $_POST['prd_price'];
    $prd_quantity = $_POST['prd_quantity'];
    $sales = $_POST['sales'];
    $page = $_POST['pages'];
    $language = $_POST['language'];

    $prd_description = mysqli_real_escape_string($conn, $_POST['prd_description']);

    $conn = initConnection();
    $sqlCheckExist = "SELECT * FROM products WHERE prd_name = '$prd_name' ";
    $queryCheckExist = mysqli_query($conn, $sqlCheckExist);
    if (mysqli_num_rows($queryCheckExist) > 0) {
        $errorProduct = '<div class ="alert alert-danger">Product already exist</div>';
    } else {

        $sqliInsertProduct = "INSERT INTO products(prd_name,prd_price,sales,prd_quantity,prd_description,language,pages,created_at) 
                                    VALUES ('$prd_name','$prd_price','$sales','$prd_quantity','$prd_description','$language','$page','$date')";
        //Thuc thi cau truy van
        $queryInsertProduct = mysqli_query($conn, $sqliInsertProduct);

        $sqliAgain = "SELECT * FROM products WHERE prd_name = '$prd_name'";
        $queryAgain = mysqli_query($conn, $sqliAgain);

        $productId = mysqli_fetch_assoc($queryAgain);
        $pepega = (int) $productId['prd_id'];

        foreach ($_POST['category'] as $caty) {
            $sqlInsertCaty = "INSERT INTO prd_cat(prd_id,cat_id) VALUES ('$pepega','$caty')";
            $queryInsertCaty = mysqli_query($conn, $sqlInsertCaty);
        }


        if (isset($_FILES["uploadImageFile"]["name"])) {
            for ($i = 0; $i < count($_FILES["uploadImageFile"]["name"]); $i++) {
                $peepee = $_FILES["uploadImageFile"]["name"][$i];
                $uploadfile = $_FILES["uploadImageFile"]["tmp_name"][$i];
                $folder = "../images/prd_img/";
                move_uploaded_file($_FILES["uploadImageFile"]["tmp_name"][$i], "$folder" . $_FILES["uploadImageFile"]["name"][$i]);

                $sqliInsertImages = "INSERT INTO prd_images(img_name,prd_id) VALUES ('$peepee','$pepega')";
                $queryInsertImages = mysqli_query($conn, $sqliInsertImages);
            }
        } else {
            $peepee = "no-prd-img.jpg";
            $sqliInsertImages = "INSERT INTO prd_images(img_name,prd_id) VALUES ('$peepee','$pepega')";
            $queryInsertImages = mysqli_query($conn, $sqliInsertImages);
        }


        //Chuyen huong ve trang danh sach
        if ($queryInsertProduct) {
            ob_end_flush();
            header("location:index.php?page=Product");
        } else {
            ob_end_flush();
            $insertCatFailed = '<div class ="danger alert-danger">Add Product unsuccessful</div>';
        }
    }
}

?>
<style>
    .cardfff {
        float: left;
    }
</style>
<div class="col-10" id="col2" style="overflow: hidden;">
    <div>
        <ul class="breadcrumb">
            <li><a class="fa-solid fa-house fa-sm house" name="home" style="color: #2868d7;" href="index.html"></a></li>
            <li><a class="crumbs" href="#">Book</a></li>
            <li><a class="crumbs" href="#">Add product</a></li>
        </ul>
        <div class="container">
            <h1 style="text-align: center;">ADD PRODUCT</h1>
            <div class="row g-0" style="margin: 10px 10px 0 10px;">
                <div class="col-6" id="adder1">
                    adding stuff
                </div>

                <div class="col-6" id="adder2">
                    stuff to add
                </div>
            </div>

            <div class="row g-0" style="margin: 0 10px 10px 10px;">
                <div class="col-6" id="adder1content">
                    <form role="form" id="InputForm" method="post" enctype="multipart/form-data">

                        <div class="form-group" style="padding-top: 20px;">
                            <label for="BookNameInput">Book name</label>
                            <input name="prd_name" type="text" class="form-control" id="BookNameInput" aria-describedby="emailHelp" placeholder="Enter book name" required>
                        </div>

                        <div class="form-group">
                            <label>Category (hold ctrl for multiple select)</label>

                            <?php
                            $sqlCategories = "SELECT * FROM categories ORDER BY cat_id";
                            $queryCategory = mysqli_query($conn, $sqlCategories);

                            ?>
                            <select multiple name="category[]" class="form-select" aria-label="Default select example" style="width: 300px;" required>
                                <?php
                                while ($row = mysqli_fetch_assoc($queryCategory)) {
                                    echo '<option value=' . $row['cat_id'] . '>' . $row['cat_name'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>

                        <label style="margin-left: 30px;">Price</label>

                        <div class="form-group" style="display: flex;">

                            <input step="any" name="prd_price" type="number" style="width: 80%;" class="form-control" aria-label="Amount (to the nearest dollar)">
                            <div class="input-group-append" style="width: 10%;display:flex">
                                <span class="input-group-text">$</span>
                            </div>
                        </div>

                        <label style="margin-left: 30px;">Pages:</label>

                        <div class="form-group" style="display: flex;">

                            <input name="pages" type="number" style="width: 40%;" class="form-control" aria-label="Amount">
                            <div class="input-group-append" style="width: 10%;display:flex">
                                <span class="input-group-text">Pages</span>
                            </div>
                        </div>

                        <!-- sales -->

                        <label style="margin-left: 30px;">sale?</label>

                        <div class="form-group" style="display: flex;">

                            <input name="sales" type="number" style="width: 40%;" class="form-control" aria-label="Amount (to the nearest dollar)" value="0" step="any">
                            <div class="input-group-append" style="width: 10%;display:flex">
                                <span class="input-group-text">%</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="comment">Description:</label>
                            <textarea name="prd_description" class="form-control" rows="5" id="comment"></textarea>
                        </div>



                </div>

                <div class="col-6" id="adder2content">

                    <div class="containerfff mt-5">

                        <div class="form-group">
                            <label>Language</label>
                            <select name="language" class="form-control">


                                <option selected value="English">English</option>
                                <option value="Vietnamese">Vietnamese</option>
                                <option value="Japanese">Japanese</option>
                                <option value="Chinese">Chinese</option>
                                <option value="Korean">Korean</option>

                            </select>
                        </div>

                        <div class="custom-file">


                            <input type="file" id="uploadImageFile" class="form-control form-control-lg" name="uploadImageFile[]" onchange="showImageHereFunc();" multiple />
                            <label class="custom-file-label" for="chooseFile">Select file</label>
                        </div>
                        <!-- <input type="submit" name="uploadImage" class="btn btn-primary btn-block mt-4" value="Upload" /> -->

                        <div class="user-image mb-3 text-center">
                            <div id="showImageHere">
                                <div class="card-group">
                                    <div class="row">
                                        <!-- Image preview -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>



                    <div class="form-group">
                        <label>In stock</label>
                        <input name="prd_quantity" type="number" style="width: 80%;" class="form-control" aria-label="Amount (to the nearest dollar)">
                    </div>

                    <div style="margin: 20px; margin-left:200px">
                        <button name="sbm" type="submit" value="UPLOAD" class="btn btn-success" style="height: 40px; width: 80px;">Submit</button>
                        <button type="reset" class="btn btn-secondary" style="height: 40px; width: 80px;">Reload</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        $('#InputForm').ajaxForm(function() {
            alert("Uploaded!");
        });
    });

    function showImageHereFunc() {
        var total_file = document.getElementById("uploadImageFile").files.length;
        for (var i = 0; i < total_file; i++) {
            $('#showImageHere').append("<div class='cardfff col-md-4'><img class='card-img-top' src='" + URL.createObjectURL(event.target.files[i]) + "'></div>");
        }
    }
</script>