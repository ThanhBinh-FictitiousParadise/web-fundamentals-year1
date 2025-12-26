<?php
$conn = initConnection();
if (isset($_POST['q'])) {
    $query = $_POST['q'];
}
if (isset($_GET['q'])) {
    $query = $_GET['q'];
}

$limit = 6;

$delimeters = [',', '.', '!', '?'];
$newQuery = str_replace($delimeters, " ", $query);
$newNewQuery = str_replace("  ", " ", $newQuery);
$testing = explode(" ", $newNewQuery);

$arrayme = array();
for ($i = 0; $i < count($testing); $i++) {
    $me = str_replace('%', '\%', $testing[$i]);
    $arrayme[] = "prd_name LIKE '%$me%'";
}
$str = " " . implode(' or ', $arrayme) . " ";

$sqlTotal = "SELECT * FROM products WHERE $str ";
$queryTotal = mysqli_query($conn, $sqlTotal);
$totalPrd = mysqli_num_rows($queryTotal);

$totalPage = ceil($totalPrd / $limit); // Tổng số trang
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

$sqlSearchResult = "SELECT * FROM products WHERE $str ORDER BY prd_id ASC LIMIT $start,$limit ";
$querySearchResult = mysqli_query($conn, $sqlSearchResult);


?>
<!-- NEW BOOK -->

<div class="roundcover">
    <!-- products -->
    <div class="headline">
        <h1 style="margin: 30px 0;text-align: center;padding-top: 20px;">Result for: <?php echo $query ?></h1>
    </div>
    <div class="row" style="margin-left: 10px;">


    <?php
        while ($new = mysqli_fetch_assoc($querySearchResult)) {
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
                        <div>
                            <p>put star rate here</p>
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
</div>