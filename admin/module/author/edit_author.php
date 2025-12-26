<?php

$conn = initConnection();
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $sqlOldAuthor = "SELECT * FROM author WHERE author_id = $id";
    $queryOldAuthor = mysqli_query($conn, $sqlOldAuthor);
    if (mysqli_num_rows($queryOldAuthor) > 0) {
        $author = mysqli_fetch_assoc($queryOldAuthor);
        $sqlAuthorProduct = "SELECT * FROM products INNER JOIN prd_author ON products.prd_id = prd_author.prd_id WHERE prd_author.author_id = '$id'";
        $queryAuthorProduct = mysqli_query($conn, $sqlAuthorProduct);
    }
}

$limit = 2; //Số bản ghi trên 1 trang
//lấy tổng số bản ghi của user
$sqlTotalRecord = "SELECT * FROM products";
$queryTotalRecord = mysqli_query($conn, $sqlTotalRecord);
$totalRecord = mysqli_num_rows($queryTotalRecord); //Tổng số bản ghi trong total user   
$totalPage = ceil($totalRecord / $limit); // Tổng số trang
//Lấy trang hiện tại
if (isset($_GET['current_page'])) {
    $current_page = $_GET['current_page'];
} else {
    $current_page = 1;
}
//Đặt limit cho chuyển trang:
if ($current_page < 1) {
    $current_page = 1;
}
if ($current_page > $totalPage && $totalPage > 1) {
    $current_page = $totalPage;
}
//Tìm biến $start
$start = ($current_page - 1) * $limit;

$sqlALLproduct = "SELECT * FROM products WHERE isDeleted = 0 LIMIT $start,$limit";
$queryALLproduct = mysqli_query($conn, $sqlALLproduct);



?>


<div class="col-10" id="col2" style="overflow: hidden;">
    <div>
        <ul class="breadcrumb">
            <li><a class="fa-solid fa-house fa-sm house" name="home" style="color: #2868d7;" href="index.php?"></a></li>
            <li><a class="crumbs" href="index.php?page=product">Products</a></li>
            <li><a class="crumbs" href="index.php?page=author">Authors</a></li>
            <li><a class="crumbs" href="index.php?page=add_author">Edit author</a></li>
        </ul>
        <div class="container fadeload">
            <h1 style="text-align: center;">Authors</h1>
            <div id="adder">
                <h3 style="color: white;">Edit author</h3>
            </div>

            <div class="editProduct" id="addercontent">
                <form role="form" method="post">
                    <div class="form-group" style="padding-top: 20px;">
                        <label for="UserNameInput">Author name</label>
                        <input name="author_name" value="<?php echo $author['author_name'] ?>" type="text" class="form-control" id="AuthorNameInput" aria-describedby="emailHelp" placeholder="Enter user name">
                    </div>



                    <div style="margin-left: 500px;">
                        <button name="sbm" type="submit" class="btn btn-success" style="height: 40px; width: 80px;">Submit</button>
                        <button type="reset" class="btn btn-secondary" style="height: 40px; width: 80px;">Reload</button>
                    </div>
                </form>

                <h3 style="color: black;font-weight:bolder;">Author's products</h3>

                <table class="table table-dark daTable shadow" style="color: white;">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Book name</th>
                                <th scope="col">Language</th>
                                <th scope="col">Pages</th>
                                <th scope="col">Category</th>
                                <th scope="col">Original price</th>
                                <th scope="col">Sale</th>
                                <th scope="col">Added date</th>
                                <th scope="col">In stock</th>
                                <th scope="col">Note</th>
                                <th scope="col" class="config">Config</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($queryAuthorProduct) > 0) {
                                while ($ray = mysqli_fetch_assoc($queryAuthorProduct)) {
                                    $temp = (int) $ray['prd_id'];
                            ?>
                                    <tr>
                                        <th scope="row" style="color: rgb(26, 192, 247);"><?php echo $ray['prd_id'] ?></th>
                                        <td><?php echo $ray['prd_name'] ?></td>
                                        <td><?php echo $ray['language'] ?></td>
                                        <td><?php echo $ray['pages'] ?>&nbsp;pages</td>
                                        <td>
                                            <?php
                                            $sqlCate = "SELECT * FROM categories INNER JOIN prd_cat ON categories.cat_id = prd_cat.cat_id WHERE prd_cat.prd_id = '$temp' ";
                                            $queryCate = mysqli_query($conn, $sqlCate);
                                            while ($cate = mysqli_fetch_assoc($queryCate)) {
                                            ?>

                                                <?php echo $cate['cat_name'] ?>,

                                            <?php } ?>
                                        </td>

                                        <td style="color: rgb(26, 192, 247);"><?php echo $ray['prd_price'] ?>$</td>
                                        <td style="color: rgb(26, 192, 247);"><?php echo $ray['sales'] ?>%</td>
                                        <td style="color: rgb(26, 192, 247);"><?php echo $ray['created_at'] ?></td>
                                        <td style="color: rgb(26, 192, 247);"><?php echo $ray['prd_quantity'] ?></td>
                                        <td><?php
                                            if (strlen($ray['prd_description']) > 50) {
                                                $trimstring = substr($ray['prd_description'], 0, 50) . '&nbsp;...';
                                            } else {
                                                $trimstring = $ray['prd_description'];
                                            }
                                            echo $trimstring;
                                            ?></td>
                                        <td class="config">
                                            <a id="<?php echo $ray['prd_id'] ?>" class="btn btn-danger hovertext modal-btn modalBtnPrd" data-hover="Remove product"><i class="fa-sharp fa-solid fa-x fa-lg"></i></a>
                                        </td>
                                    </tr>
                            <?php
                                }
                            }
                            ?>
                        </tbody>
                    </table>



                <a href="index.php?page=add_author_prd&id=<?php echo $id ?>" class="button-61" role="button">Add products</a>
            </div>

            <!-- The Modal -->

            <div id="simpleModal" class="modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <span class="closeBtn">&times;</span>
                        <h2>Please Read!</h2>
                    </div>
                    <div class="modal-body">
                        <p>Deleting an user:</p>
                        <p>
                            By clicking the delete button, you're deleting an existing product availvable, before proceeding, make sure you've inform the user about the deletion.
                        <p>PLEASE NOTE: This action can be reverse back by going to the trash bin and restore, but please note that after 30days the information about the user will dissapear forever!
                            <br>Thank you for your business!
                        </p>
                        <span style="padding-left: 500px;">
                            <a data-glf-cuid="06a81907-5b80-4290-9392-2c3b0b166ca8" data-glf-ruid="d4d87ac8-e97e-4fcf-a1bb-c8611f57c680" id="cunny" style="margin-right:20px" class="buttonConfirm" type="button">
                                DELETE
                            </a>
                            <a data-glf-cuid="06a81907-5b80-4290-9392-2c3b0b166ca8" data-glf-ruid="d4d87ac8-e97e-4fcf-a1bb-c8611f57c680"><button class="buttonConfirm" onclick="closeModal()">BACK</button></a>
                        </span>
                    </div>
                    <div class="modal-footer">

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>