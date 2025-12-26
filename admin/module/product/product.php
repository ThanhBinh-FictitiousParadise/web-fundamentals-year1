<?php
$conn = initConnection();
$limit = 5; //Số bản ghi trên 1 trang

// search engine
if (isset($_POST['q'])) {
    $query = $_POST['q'];
} else if (isset($_GET['q'])) {
    $query = $_GET['q'];
}

if (isset($_POST['q']) || isset($_GET['q'])) {
    $delimeters = [',', '.', '!', '?'];
    $newQuery = str_replace($delimeters, " ", $query);
    $newNewQuery = str_replace("  ", " ", $newQuery);
    $newNewNewQuery = str_replace("  ", " ", $newQuery);
    $testing = explode(" ", $newNewNewQuery);

    $arrayme = array();
    for ($i = 0; $i < count($testing); $i++) {
        $me = str_replace('%', '\%', $testing[$i]);
        $arrayme[] = "prd_name LIKE '%$me%'";
    }
    $str = " " . implode(' or ', $arrayme) . " ";
} else {
    $str = null;
}


if ($str != null) {
    //lấy tổng số bản ghi của user
    $sqlTotalRecord = "SELECT prd_id FROM products WHERE $str AND isDeleted = 0";
    $queryTotalRecord = mysqli_query($conn, $sqlTotalRecord);
} else {
    //lấy tổng số bản ghi của user
    $sqlTotalRecord = "SELECT prd_id FROM products WHERE isDeleted = 0";
    $queryTotalRecord = mysqli_query($conn, $sqlTotalRecord);
}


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

if ($str != null) {
    $sqlALLproduct = "SELECT * FROM products WHERE $str AND isDeleted = 0 LIMIT $start,$limit";
    $queryALLproduct = mysqli_query($conn, $sqlALLproduct);
} else {
    $sqlALLproduct = "SELECT * FROM products WHERE isDeleted = 0 LIMIT $start,$limit";
    $queryALLproduct = mysqli_query($conn, $sqlALLproduct);
}


?>


<div class="col-10" id="col2" style="overflow: hidden;">
    <div>
        <ul class="breadcrumb">
            <li><a class="fa-solid fa-house fa-sm house" name="home" style="color: #2868d7;" href="#"></a></li>
            <li><a class="crumbs" href="index.php?page=product">Product</a></li>
        </ul>
        <div class="container fadeload">
            <h1 style="text-align: center;">PRODUCTS</h1>
            <div id="adder">
                <h3 style="color: white;">Product list</h3>
            </div>
            <div id="addercontent">
                <div class="row">
                    <div class="col-6">
                        <button class="btn shadow dabtn"><a href="index.php?page=add_product" style="color: white; text-decoration: none;"><i class="fa fa-duotone fa-plus fa-sm" style="color: white;"></i>&nbsp;add product</a></button>
                        <button class="btn shadow dabtnsale"><a href="index.php?page=sales&minipage=onsale" style="color: white; text-decoration: none;"><i class="fa fa-solid fa-tags fa-sm" style="color: white;"></i>&nbsp;manage sales</a></button>
                        <button class="btn shadow dabtn" style="background-color: darkgreen;margin-left:20px;"><a href="index.php?page=author" style="color: white; text-decoration: none;">Manage authors&nbsp;<i class="fa fa-solid fa-pen fa-sm"></i></a></button>
                    </div>
                    <div class="col-6">
                        <form method="POST" class="d-flex align-items-center flex-nowrap" style="width: 200px; margin-left: 255px;">
                            <input class="form-control mt-3" type="search" name="q" placeholder="search" aria-label="Search">
                            <button class="btn mt-3" type="submit"> <i class="fa fa-search mag-glass" style="color:black;"></i></button>
                        </form>

                    </div>

                </div>

                <table class="table table-dark daTable shadow" style="color: white;">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Book name</th>
                            <th scope="col">Cover</th>
                            <th scope="col">Language</th>
                            <th scope="col">Pages</th>
                            <th scope="col">Category</th>
                            <th scope="col">Original price</th>
                            <th scope="col">Added date</th>
                            <th scope="col">In stock</th>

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
                                    <?php
                                    $sqlimg = "SELECT * FROM prd_images WHERE prd_id = $temp ORDER BY img_id DESC LIMIT 1";
                                    $queryimg = mysqli_query($conn, $sqlimg);
                                    $waffle = mysqli_fetch_assoc($queryimg);
                                    ?>
                                    <td><img style="height:200px;" src="../images/prd_img/<?php echo $waffle['img_name'] ?>"></td>
                                    <td><?php echo $row['language'] ?></td>
                                    <td><?php echo $row['pages'] ?>&nbsp;pages</td>
                                    <td>
                                        <?php
                                        $sqlCate = "SELECT * FROM categories INNER JOIN prd_cat ON categories.cat_id = prd_cat.cat_id WHERE prd_cat.prd_id = '$temp' ";
                                        $queryCate = mysqli_query($conn, $sqlCate);
                                        while ($cate = mysqli_fetch_assoc($queryCate)) {
                                        ?>

                                            <?php echo $cate['cat_name'] ?>,

                                        <?php } ?>
                                    </td>

                                    <td style="color:red;"><?php echo $row['prd_price'] ?>$</td>
                                    <td style="color: rgb(26, 192, 247);"><?php echo $row['created_at'] ?></td>
                                    <td style="color:red;"><?php echo $row['prd_quantity'] ?></td>

                                    <td class="config">
                                        <a class="btn btn-success hovertext" style="margin-right: 20px;" href="index.php?page=edit_product&id=<?php echo $row['prd_id'] ?>" data-hover="Fix product"><i class="fa-solid fa-pen fa-lg"></i></a>
                                        <a id="<?php echo $row['prd_id'] ?>" class="btn btn-danger hovertext modal-btn modalBtnPrd" data-hover="Delete product"><i class="fa-sharp fa-solid fa-x fa-lg"></i></a>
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
                            <li class="page-item"><a class="page-link" href="index.php?page=product&current_page=<?php echo $current_page - 1 ?><?php if(isset($query)){?>&q=<?php echo $query ?><?php } ?>">&laquo;</a></li>
                        <?php
                        }
                        ?>
                        <!-- In số trang -->
                        <?php
                        for ($i = 1; $i <= $totalPage; $i++) {
                        ?>
                            <li class="page-item <?php if ($i == $current_page) {
                                                        echo 'active';
                                                    } ?>"><a class="page-link" href="index.php?page=product&current_page=<?php echo $i; ?><?php if(isset($query)){?>&q=<?php echo $query ?><?php } ?>"><?php echo $i; ?></a></li>
                        <?php
                        }
                        ?>
                        <?php
                        if ($current_page < $totalPage) {
                        ?>
                            <li class="page-item"><a class="page-link" href="index.php?page=product&current_page=<?php echo $current_page + 1 ?><?php if(isset($query)){?>&q=<?php echo $query ?><?php } ?>">&raquo;</a></li>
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