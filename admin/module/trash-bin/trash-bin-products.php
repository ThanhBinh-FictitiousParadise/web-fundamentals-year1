<?php
$conn = initConnection();
$limit = 5; //Số bản ghi trên 1 trang
//lấy tổng số bản ghi của user
$sqlTotalRecord = "SELECT prd_id FROM products WHERE isDeleted = 1";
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

$sqlALLproduct = "SELECT * FROM products WHERE isDeleted = 1 LIMIT $start,$limit";
$queryALLproduct = mysqli_query($conn, $sqlALLproduct);



?>


<div class="col-10" id="col2" style="overflow: hidden;">
    <div>
        <ul class="breadcrumb">
            <li><a class="fa-solid fa-house fa-sm house" name="home" style="color: #2868d7;" href="#"></a></li>
            <li><a class="crumbs" href="index.php?page=product">Product</a></li>
        </ul>
        <div class="container fadeload">
            <h1 style="text-align: center;">DELETED PRODUCTS</h1>
            <div id="adder">
                <h3 style="color: white;">Deleted Product list</h3>
            </div>
            <div id="addercontent">
                <div class="row">
                    <div class="col-8">
                        <a href="index.php?page=trash-bin-products" style="margin-left: 5px;" class="button-20" role="button">Products</a>
                        <a href="index.php?page=trash-bin-author" style="margin-left: 5px;" class="button-20" role="button">Authors</a>
                        <a href="index.php?page=trash-bin-cate" style="margin-left: 5px;" class="button-20" role="button">Categories</a>
                        <a href="index.php?page=trash-bin-user" style="margin-left: 5px;" class="button-20" role="button">Users</a>
                        <a href="index.php?page=trash-bin-customer" style="margin-left: 5px;" class="button-20" role="button">Customers</a>

                    </div>
                    <div class="col-4">
                        <form role="search" style="width: 200px; margin-left: 100px;">
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="Search">
                            </div>
                        </form>
                    </div>

                </div>

                <table class="table table-dark daTable shadow" style="color: white;">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Book name</th>
                            <th scope="col">Language</th>
                            <th scope="col">Pages</th>
                            <th scope="col">Category</th>
                            <th scope="col">Original price</th>
                            <th scope="col">Added date</th>
                            <th scope="col">In stock</th>
                            <th scope="col">Note</th>
                            <th scope="col" class="config">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (mysqli_num_rows($queryALLproduct) > 0) {
                            while ($row = mysqli_fetch_assoc($queryALLproduct)) {
                                $temp = (int) $row['prd_id'];
                        ?>
                                <tr>
                                    <th scope="row" style="color: rgb(26, 192, 247);"><?php echo $row['prd_id'] ?></th>
                                    <td><?php echo $row['prd_name'] ?></td>
                                    <td><?php echo $row['language'] ?></td>
                                    <td><?php echo $row['pages'] ?>&nbsp;pages</td>
                                    <td>
                                        <?php
                                        $sqlCate = "SELECT * FROM categories INNER JOIN prd_cat ON categories.cat_id = prd_cat.cat_id WHERE prd_cat.prd_id = '$temp' AND categories.isDeleted = 0 ";
                                        $queryCate = mysqli_query($conn, $sqlCate);
                                        while ($cate = mysqli_fetch_assoc($queryCate)) {
                                        ?>

                                            <?php echo $cate['cat_name'] ?>,

                                        <?php } ?>
                                    </td>
                                    
                                    <td style="color: rgb(26, 192, 247);"><?php echo $row['prd_price'] ?>$</td>
                                    <td style="color: rgb(26, 192, 247);"><?php echo $row['created_at'] ?></td>
                                    <td style="color: rgb(26, 192, 247);"><?php echo $row['prd_quantity'] ?></td>
                                    <td><?php
                                        if (strlen($row['prd_description']) > 50) {
                                            $trimstring = substr($row['prd_description'], 0, 50) . '&nbsp;...';
                                        } else {
                                            $trimstring = $row['prd_description'];
                                        }
                                        echo $trimstring;
                                        ?></td>
                                    <td class="config">
                                        <a id="<?php echo $row['prd_id'] ?>" class="btn btn-danger hovertext modal-btn modalBtnRestoreProduct" data-hover="Restore"><i class="fa fa-solid fa-rotate-left fa-lg"></i></a>
                                    </td>
                                </tr>
                        <?php
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <div class="panel-footer">
                <nav aria-label="Page navigation example">
                    <ul class="pagination justify-content-center pagination-lg" style="text-align: center;">
                        <?php
                        if ($current_page > 1) {
                        ?>
                            <li class="page-item"><a class="page-link" href="index.php?page=product&current_page=<?php echo $current_page - 1 ?>">&laquo;</a></li>
                        <?php
                        }
                        ?>
                        <!-- In số trang -->
                        <?php
                        for ($i = 1; $i <= $totalPage; $i++) {
                        ?>
                            <li class="page-item <?php if ($i == $current_page) {
                                                        echo 'active';
                                                    } ?>"><a class="page-link" href="index.php?page=product&current_page=<?php echo $i; ?>"><?php echo $i; ?></a></li>
                        <?php
                        }
                        ?>
                        <?php
                        if ($current_page < $totalPage) {
                        ?>
                            <li class="page-item"><a class="page-link" href="index.php?page=product&current_page=<?php echo $current_page + 1 ?>">&raquo;</a></li>
                        <?php
                        }
                        ?>
                    </ul>
                </nav>
            </div>
            <!-- The Modal -->

            <div id="simpleModal" class="modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <span class="closeBtn">&times;</span>
                        <h2>Please Read!</h2>
                    </div>
                    <div class="modal-body">
                        <p>Restoring a product:</p>
                        <p>
                            By clicking the delete button, you're deleting an existing product availvable, before proceeding, make sure you've inform the user about the deletion.
                        <p>PLEASE NOTE: This action can be reverse back by going to the trash bin and restore, but please note that after 30days the information about the user will dissapear forever!
                            <br>Thank you for your business!
                        </p>
                        <span style="padding-left: 500px;">
                            <a data-glf-cuid="06a81907-5b80-4290-9392-2c3b0b166ca8" data-glf-ruid="d4d87ac8-e97e-4fcf-a1bb-c8611f57c680" id="cunningham" style="margin-right:20px;text-decoration: none;" class="buttonConfirm" type="button">
                                RESTORE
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