<?php
$conn = initConnection();
$limit = 10; //Số bản ghi trên 1 trang
$idd = $_SESSION['customer_logged']['customer_id'];

//lấy tổng số bản ghi của product
$sqlTotalRecord = "SELECT * FROM wish_list INNER JOIN products ON wish_list.prd_id = products.prd_id WHERE wish_list.customer_id = $idd";
$queryTotalRecord = mysqli_query($conn, $sqlTotalRecord);

$totalRecord = mysqli_num_rows($queryTotalRecord); //Tổng số bản ghi trong total    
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

$sqlALLwish = "SELECT * FROM products INNER JOIN wish_list ON products.prd_id = wish_list.prd_id WHERE wish_list.customer_id = $idd ORDER BY products.created_at DESC LIMIT $start,$limit";
$queryALLwish = mysqli_query($conn, $sqlALLwish);

?>
<div class="over-user" style="text-align: center;padding:40px 0;">
    <h1>Wish list</h1>
</div>

<div class="row" style="margin-left: 10px;">

    <?php
    while ($new = mysqli_fetch_assoc($queryALLwish)) {
        $image = $new['prd_id'];
    ?>
        <div class="col-2 overproduct">
            <a href="index.php?page=product-detail&id=<?php echo $image ?>" class="containerproduct lev">
                <?php
                $sqlImg = "SELECT * FROM prd_images WHERE prd_id = '$image' ORDER BY img_id DESC LIMIT 1";
                $queryImg = mysqli_query($conn, $sqlImg);
                $img = mysqli_fetch_assoc($queryImg);
                ?>

                <!-- Sale ribbon -->
                <?php
                if ($new['sales'] != 0) {
                ?>
                    <div class="ribbon ribbon-top-right"><span>sale <?php echo $new['sales'] * 1 ?>%</span></div>
                <?php
                }
                ?>

                <img src="images/prd_img/<?php echo $img['img_name'] ?>" alt="Avatar" class="image">

                <div class="overlay">
                    <div class="items head">
                        <p class="selfglow" style="font-size: 16px;"><?php echo $new['prd_name'] ?></p>
                        <hr>
                    </div>

                    <?php
                    if ($new['likes'] != 0 || $new['dislikes'] != 0) {
                        $star_rate_percent = ($new['likes'] / ($new['likes'] + $new['dislikes'])) * 100;
                        $star_rate_no = round(5 * ($star_rate_percent / 100), 1);
                    } else {
                        $star_rate_percent = 0;
                        $star_rate_no = 0;
                    }
                    ?>

                    <div class="over-user head">
                        <div style="font-size: 20px;">
                            <?php echo $star_rate_no; ?>/5&nbsp;
                        </div>
                        <div class="star-ratings">
                            <div class="fill-ratings" style="width: <?php echo $star_rate_percent ?>%;">
                                <span style="font-size: 20px !important;">★★★★★</span>
                            </div>
                            <div class="empty-ratings">
                                <span style="font-size: 20px !important;">★★★★★</span>
                            </div>
                        </div>

                    </div>

                    <div class="items price">

                        <?php if ($new['sales'] == 0) { ?>
                            <p class="new" style="font-size: 30px;"><?php echo $new['prd_price'] ?>$</p>
                        <?php } else ?>

                        <?php if ($new['sales'] != 0) {
                            $tmp = $new['prd_price'];
                            $new_price = $tmp - ($tmp * $new['sales'] / 100);
                        ?>
                            <p class="old"><?php echo $tmp ?>$</p>
                            <p class="new"><?php echo $new_price ?>$</p>
                        <?php } ?>
                    </div>
                    <div class="items cart">
                        <span class="glowy">
                            <i class="fa fa-shopping-cart"></i>
                            <span>ADD TO CART</span>
                        </span>
                    </div>
                </div>
            </a>
        </div>
    <?php
    }
    ?>

</div>

<div class="panel-footer">
    <nav aria-label="Page navigation example">
        <ul class="pagination justify-content-center pagination-lg" style="text-align: center;">
            <?php
            if ($current_page > 1) {
            ?>
                <li class="page-item"><a class="page-link" href="index.php?page=customer-profile&mini_page=wish-list&current_page=<?php echo $current_page - 1 ?><?php if (isset($query)) { ?>&q=<?php echo $query ?><?php } ?>">&laquo;</a></li>
            <?php
            }
            ?>
            <!-- In số trang -->
            <?php
            for ($i = 1; $i <= $totalPage; $i++) {
            ?>
                <li class="page-item <?php if ($i == $current_page) {
                                            echo 'active';
                                        } ?>"><a class="page-link" href="index.php?page=customer-profile&mini_page=wish-list&current_page=<?php echo $i; ?><?php if (isset($query)) { ?>&q=<?php echo $query ?><?php } ?>"><?php echo $i; ?></a></li>
            <?php
            }
            ?>
            <?php
            if ($current_page < $totalPage) {
            ?>
                <li class="page-item"><a class="page-link" href="index.php?page=customer-profile&mini_page=wish-list&current_page=<?php echo $current_page + 1 ?><?php if (isset($query)) { ?>&q=<?php echo $query ?><?php } ?>">&raquo;</a></li>
            <?php
            }
            ?>
        </ul>
    </nav>
</div>