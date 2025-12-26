<?php
$conn = initConnection();
if (isset($_GET['id'])) {
    $cat_id = $_GET['id'];
    $cat_name = $_GET['cat_name'];
    $sqlProductDetail = "SELECT * FROM products INNER JOIN prd_cat ON products.prd_id = prd_cat.prd_id WHERE cat_id = $cat_id AND isDeleted = 0 ORDER BY products.created_at DESC";
    $queryProductDetail = mysqli_query($conn, $sqlProductDetail);
} else {
    header("location:index.php");
}


?>
<div class="roundcover">
    <div class="headline">
        <h1 style="margin: 30px 0;text-align: center;padding-top: 20px;">Category:&nbsp;<?php echo $cat_name ?></h1>
    </div>

    <div class="row" style="margin-left: 10px;">

        <?php
        while ($detail = mysqli_fetch_assoc($queryProductDetail)) {
            $image = $detail['prd_id'];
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
                    if ($detail['sales'] != 0) {
                    ?>
                        <div class="ribbon ribbon-top-right"><span>sale <?php echo $detail['sales'] * 1 ?>%</span></div>
                    <?php
                    }
                    ?>

                    <img src="images/prd_img/<?php echo $img['img_name'] ?>" alt="Avatar" class="image">

                    <div class="overlay">
                        <div class="items head">
                            <p class="selfglow" style="font-size: 16px;"><?php echo $detail['prd_name'] ?></p>
                            <hr>
                        </div>
                        <div>
                            <p>put star rate here</p>
                        </div>
                        <div class="items price">

                            <?php if ($detail['sales'] == 0) { ?>
                                <p class="new" style="font-size: 30px;"><?php echo $detail['prd_price'] ?>$</p>
                            <?php } else ?>

                            <?php if ($detail['sales'] != 0) {
                                $tmp = $detail['prd_price'];
                                $new_price = $tmp - ($tmp * $detail['sales'] / 100);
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