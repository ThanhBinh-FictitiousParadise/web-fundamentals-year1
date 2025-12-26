<?php
$conn = initConnection();
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $sqlOldProduct = "SELECT * FROM products WHERE prd_id = $id";
    $queryOldProduct = mysqli_query($conn, $sqlOldProduct);
    if (mysqli_num_rows($queryOldProduct) > 0) {
        $prd = mysqli_fetch_assoc($queryOldProduct);

        if (isset($_POST['sbm'])) {

            $prd_name = $_POST['prd_name'];
            $prd_price = $_POST['prd_price'];
            $sales = $_POST['sales'];
            $prd_quantity = $_POST['prd_quantity'];
            $prd_description = $_POST['prd_description'];
            $prd_pages = $_POST['pages'];


            $sqlUpdateProduct = "UPDATE products SET
                            prd_name = '$prd_name',
                            prd_price = '$prd_price',
                            sales = '$sales',
                            prd_quantity = '$prd_quantity',
                            pages = '$prd_pages',
                            prd_description = '$prd_description',
                            created_at = '$date' WHERE prd_id = $id";
            mysqli_query($conn, $sqlUpdateProduct);
            header("location:index.php?page=product");

            foreach ($_POST['category'] as $caty) {
                $sqlInsertCaty = "UPDATE prd_cat SET prd_id = '$id', cat_id = '$caty' WHERE prd_id = $id";
                $queryInsertCaty = mysqli_query($conn, $sqlInsertCaty);
            }
        }

        // Add images:
        if (isset($_POST['uploadImages'])) {
            if ($_POST['uploadImages'] == NULL || $_FILES["uploadImageFile"]["name"] == NULL) {
                header("location:index.php?page=edit_product&id=".$i);
            } else {
                if (isset($_FILES["uploadImageFile"]["name"])) {
                    $sqlImages = "SELECT * FROM prd_images";
                    $queryImages = mysqli_query($conn, $sqlImages);
                    for ($i = 0; $i < count($_FILES["uploadImageFile"]["name"]); $i++) {
                        $peepee = $_FILES["uploadImageFile"]["name"][$i];
                        $uploadfile = $_FILES["uploadImageFile"]["tmp_name"][$i];
                        $folder = "../images/prd_img/";
                        move_uploaded_file($_FILES["uploadImageFile"]["tmp_name"][$i], "$folder" . $_FILES["uploadImageFile"]["name"][$i]);

                        $sqliInsertImages = "INSERT INTO prd_images(img_name,prd_id) VALUES ('$peepee','$id')";
                        $queryInsertImages = mysqli_query($conn, $sqliInsertImages);
                        header("location:index.php?page=product");
                    }
                }
            }
        }

        // Fix images:
        // if (isset($_POST['fixImage'])) {

        // }
    } else {
        header("location: index.php?page=product");
    }
} else {
    header("location: index.php?page=product");
}
?>
<div class="col-10" id="col2" style="overflow: hidden;">
    <div>
        <ul class="breadcrumb">
            <li><a class="fa-solid fa-house fa-sm house" name="home" style="color: #2868d7;" href="index.html"></a></li>
            <li><a class="crumbs" href="#">Books</a></li>
            <li><a class="crumbs" href="#">editProduct</a></li>
        </ul>
        <div class="container">
            <h1 style="text-align: center;">PRODUCTS</h1>
            <div id="adder">
                <h3 style="color: white;">Edit product: <?php echo $prd['prd_name'] ?></h3>
            </div>
            <div class="editProduct" id="addercontent">
                <form role="form" method="post" enctype="multipart/form-data">

                    <!-- Book name -->

                    <div class="form-group" style="padding-top: 20px;">
                        <label for="BookNameInput">Book name</label>
                        <input type="text" name="prd_name" class="form-control" id="BookNameInput" aria-describedby="emailHelp" placeholder="Enter book name" value="<?php echo $prd['prd_name'] ?>">
                    </div>

                    <!-- Category -->

                    <div class="form-group">
                        <label>Category</label>

                        <?php
                        $sqlCategories = "SELECT * FROM categories WHERE isDeleted = 0 ORDER BY cat_id";
                        $queryCategory = mysqli_query($conn, $sqlCategories);

                        $sqlOldCate = "SELECT * FROM categories INNER JOIN prd_cat ON categories.cat_id = prd_cat.cat_id WHERE prd_id = '$id' AND categories.isDeleted = 0 ";
                        $queryOldCate = mysqli_query($conn, $sqlOldCate);

                        ?>
                        <select name="category" class="form-select" aria-label="Default select example" style="width: 300px;color:black;">
                            <?php
                            while ($row = mysqli_fetch_assoc($queryCategory)) {

                                while ($cati = mysqli_fetch_assoc($queryOldCate)) {

                                    echo '<option selected value=' . $cati['cat_id'] . '>' . $cati['cat_name'] . '</option>';
                                }

                                echo '<option value=' . $row['cat_id'] . '>' . $row['cat_name'] . '</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <label style="margin-left: 10px;">Pages:</label>

                    <div class="form-group" style="display: flex;">

                        <input value="<?php echo $prd['pages'] ?>" name="pages" type="number" style="width: 40%;" class="form-control" aria-label="Amount">
                        <div class="input-group-append" style="width: 10%;display:flex">
                            <span class="input-group-text">Pages</span>
                        </div>
                    </div>

                    <!-- Price -->

                    <label style="margin-left: 10px;">Price</label>

                    <div class="form-group" style="display: flex;">

                        <input name="prd_price" type="number" style="width: 80%;" class="form-control" aria-label="Amount (to the nearest dollar)" value="<?php echo $prd['prd_price'] ?>" step="any">
                        <div class="input-group-append" style="width: 10%;display:flex">
                            <span class="input-group-text">$</span>
                        </div>
                    </div>

                    <!-- sales -->

                    <label style="margin-left: 10px;">sale?</label>

                    <div class="form-group" style="display: flex;">

                        <input name="sales" type="number" style="width: 40%;" class="form-control" aria-label="Amount (to the nearest dollar)" value="<?php echo $prd['sales'] ?>" step="any">
                        <div class="input-group-append" style="width: 10%;display:flex">
                            <span class="input-group-text">%</span>
                        </div>
                    </div>

                    <!-- Description -->

                    <div class="form-group">
                        <label for="comment">Description:</label>
                        <textarea name="prd_description" class="form-control" rows="5" id="comment"><?php echo $prd['prd_description'] ?></textarea>
                    </div>

                    <!-- Pic -->

                    <div class="containerfff mt-5" style="margin-left: 10px;">

                        <div class="form-group">
                            <label>Language</label>
                            <select name="language" class="form-control">


                                <option selected value="<?php echo $prd['language'] ?>"><?php echo $prd['language'] ?></option>
                                <option value="English">English</option>
                                <option value="Vietnamese">Vietnamese</option>
                                <option value="Japanese">Japanese</option>
                                <option value="Chinese">Chinese</option>
                                <option value="Korean">Korean</option>

                            </select>
                        </div>

                        <div class="custom-file">
                            <label class="custom-file-label" for="chooseFile">Add images</label>
                            <input type="file" id="uploadImageFile" class="form-control form-control-lg" name="uploadImageFile[]" onchange="showImageHereFunc();" multiple />
                        </div>
                        <input type="submit" name="uploadImages" class="btn btn-primary btn-block mt-4" value="Upload" />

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

                    <!-- fix image -->
                    <div>
                        <div style="padding-left: 10px;font-size: 16px;color:black;padding-top:15px;font-weight:bold;">Fix image</div>
                        <div class="user-image mb-3 text-center">

                            <div class="card-group">
                                <div class="row">
                                    <?php
                                    $sqlFixImage = "SELECT * FROM prd_images WHERE prd_id = $id";
                                    $queryFixImages = mysqli_query($conn, $sqlFixImage);
                                    if (mysqli_num_rows($queryFixImages) > 0) {
                                        while ($img = mysqli_fetch_assoc($queryFixImages)) {
                                    ?>

                                            <!-- Image preview -->
                                            <a class='btn card col-3 modal-btn modalBtnFixImg' id="<?php echo $img['img_id'] ?>" style="margin: 20px;"><img class='card-img-top' style="width: 150px; height:300px;" src='../images/prd_img/<?php echo $img['img_name'] ?>'></a>

                                    <?php
                                        }
                                    }
                                    ?>
                                    
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Quantity -->
                    <div class="form-group">
                        <label>In stock</label>
                        <input name="prd_quantity" type="number" style="width: 100px;" class="form-control" aria-label="Amount (to the nearest dollar)" value="<?php echo $prd['prd_quantity'] ?>">
                    </div>

                    <div style="margin-left: 700px; margin-top: 30px;">
                        <button type="submit" name="sbm" class="btn btn-success" style="height: 40px; width: 80px;">Submit</button>
                        <button type="reset" class="btn btn-secondary" style="height: 40px; width: 80px;">Reload</button>
                    </div>
                </form>
            </div>

        </div>

    </div>
</div>
<!-- The Modal -->

<div id="simpleModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <span class="closeBtn">&times;</span>
            <h2>Please Read!</h2>
        </div>
        <div class="modal-body">
            <p>Deleting a product's image:</p>
            <p>
                By clicking the delete button, you're deleting an existing user availvable, before proceeding, make sure you've inform the user about the deletion.
            <p>PLEASE NOTE: This action can be reverse back by going to the trash bin and restore, but please note that after 30days the information about the user will dissapear forever!
                <br>Thank you for your business!
            </p>
            <span style="padding-left: 300px;">
                <a data-glf-cuid="06a81907-5b80-4290-9392-2c3b0b166ca8" data-glf-ruid="d4d87ac8-e97e-4fcf-a1bb-c8611f57c680" id="uoghh" style="margin-right:20px" class="buttonConfirm" type="button">
                    DELETE
                </a>
                <a href="" data-glf-cuid="06a81907-5b80-4290-9392-2c3b0b166ca8" data-glf-ruid="d4d87ac8-e97e-4fcf-a1bb-c8611f57c680"><button class="buttonConfirm" onclick="closeModal()">BACK</button></a>
            </span>
        </div>
        <div class="modal-footer">

        </div>
    </div>
</div>
<script>
    function showImageHereFunc() {
        var total_file = document.getElementById("uploadImageFile").files.length;
        for (var i = 0; i < total_file; i++) {
            $('#showImageHere').append("<div class='card col-md-4'><img class='card-img-top' src='" + URL.createObjectURL(event.target.files[i]) + "'></div>");
        }
    }
</script>