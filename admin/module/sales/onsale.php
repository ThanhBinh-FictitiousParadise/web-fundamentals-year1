<?php
$conn = initConnection();
$limit = 5; //Số bản ghi trên 1 trang

if ($str != null) {
    //lấy tổng số bản ghi của user
    $sqlTotalRecord = "SELECT prd_id FROM products WHERE $str";
    $queryTotalRecord = mysqli_query($conn, $sqlTotalRecord);
} else {
    //lấy tổng số bản ghi của user
    $sqlTotalRecord = "SELECT prd_id FROM products";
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


?>

<table id="on-sale" class="table table-dark daTable shadow" style="color: white;">
    <thead>
        <tr>
            <th scope="col">ID</th>
            <th scope="col">Book name</th>
            <th scope="col">Cover</th>
            <th scope="col">Language</th>
            <th scope="col">Pages</th>
            <th scope="col">Category</th>
            <th scope="col">Original price</th>
            <th scope="col">Sale</th>
            <th scope="col">Added date</th>
            <th scope="col">In stock</th>

            <th scope="col" class="config">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if ($str != null) {
            $sqlALLonsaleproduct = "SELECT * FROM products WHERE isDeleted = 0 AND sales > 0 AND $str LIMIT $start,$limit";
            $queryALLonsaleproduct = mysqli_query($conn, $sqlALLonsaleproduct);
        } else {
            $sqlALLonsaleproduct = "SELECT * FROM products WHERE isDeleted = 0 AND sales > 0 LIMIT $start,$limit";
            $queryALLonsaleproduct = mysqli_query($conn, $sqlALLonsaleproduct);
        }

        if (mysqli_num_rows($queryALLonsaleproduct) > 0) {
            while ($row = mysqli_fetch_assoc($queryALLonsaleproduct)) {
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

                    <td style="color: rgb(26, 192, 247);"><?php echo $row['prd_price'] ?>$</td>
                    <td style="color: rgb(26, 192, 247);"><?php echo $row['sales'] ?>%</td>
                    <td style="color: rgb(26, 192, 247);"><?php echo $row['created_at'] ?></td>
                    <td style="color: rgb(26, 192, 247);"><?php echo $row['prd_quantity'] ?></td>
                    <td class="config">
                        <a class="btn btn-success" style="margin-right: 20px;" href="index.php?page=edit_product&id=<?php echo $row['prd_id'] ?>"><i class="fa-solid fa-pen fa-lg"></i></a>
                        <a id="<?php echo $row['prd_id'] ?>" class="btn btn-danger hovertext modal-btn modalBtnPrd" data-hover="Delete product"><i class="fa-sharp fa-solid fa-x fa-lg"></i></a>
                    </td>
                </tr>
        <?php
            }
        }
        ?>
    </tbody>
</table>
<div class="panel-footer">
    <nav aria-label="Page navigation example">
        <ul class="pagination justify-content-center pagination-lg" style="text-align: center;">
            <?php
            if ($current_page > 1) {
            ?>
                <li class="page-item"><a class="page-link" href="index.php?page=sales&minipage=onsale&current_page=<?php echo $current_page - 1 ?><?php if(isset($query)){?>&q=<?php echo $query ?><?php } ?>">&laquo;</a></li>
            <?php
            }
            ?>
            <!-- In số trang -->
            <?php
            for ($i = 1; $i <= $totalPage; $i++) {
            ?>
                <li class="page-item <?php if ($i == $current_page) {
                                            echo 'active';
                                        } ?>"><a class="page-link" href="index.php?page=sales&minipage=onsale&current_page=<?php echo $i; ?><?php if(isset($query)){?>&q=<?php echo $query ?><?php } ?>"><?php echo $i; ?></a></li>
            <?php
            }
            ?>
            <?php
            if ($current_page < $totalPage) {
            ?>
                <li class="page-item"><a class="page-link" href="index.php?page=sales&minipage=onsale&current_page=<?php echo $current_page + 1 ?><?php if(isset($query)){?>&q=<?php echo $query ?><?php } ?>">&raquo;</a></li>
            <?php
            }
            ?>
        </ul>
    </nav>
</div>