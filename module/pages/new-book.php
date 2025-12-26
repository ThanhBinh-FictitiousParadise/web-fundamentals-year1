<?php
$conn = initConnection();
$sqlNewBooks = "SELECT * FROM products ORDER BY created_at DESC LIMIT 100";
$queryNewBooks = mysqli_query($conn, $sqlNewBooks);
?>
<!-- NEW BOOK -->

<div class="roundcover">
    <!-- products -->
    <div class="headline">
        <h1 style="margin: 30px 0;text-align: center;padding-top: 20px;">NEW BOOK!</h1>
    </div>
    <div class="row" style="margin-left: 10px;">

        <?php
        while ($new = mysqli_fetch_assoc($queryNewBooks)) {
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
</div>