<?php
$conn = initConnection();
$sqlRateBook = "SELECT * FROM products WHERE isDeleted = 0 ORDER BY likes DESC LIMIT 100";
$queryRateBook = mysqli_query($conn, $sqlRateBook);
?>

<!-- HIGHEST RATE -->

<div class="roundcover">

    <!-- products -->
    <div class="headline">
        <h1 style="margin: 30px 0;text-align: center;padding-top: 20px;">HIGHEST RATING</h1>
    </div>

    <div class="row" style="margin-left: 10px;">

        <?php
        while ($rate = mysqli_fetch_assoc($queryRateBook)) {
            $image = $rate['prd_id'];
        ?>
            <div class="overproduct">
                <a href="index.php?page=product-detail&id=<?php echo $image ?>" class="containerproduct lev">
                    <?php
                    $sqlImg = "SELECT * FROM prd_images WHERE prd_id = '$image' ORDER BY img_id DESC LIMIT 1";
                    $queryImg = mysqli_query($conn, $sqlImg);
                    $img = mysqli_fetch_assoc($queryImg);
                    ?>

                    <!-- Sale ribbon -->
                    <?php
                    if ($rate['sales'] != 0) {
                    ?>
                        <div class="ribbon ribbon-top-right"><span>sale <?php echo $rate['sales'] * 1 ?>%</span></div>
                    <?php
                    }
                    ?>

                    <img src="images/prd_img/<?php echo $img['img_name'] ?>" alt="Avatar" class="image">

                    <div class="overlay">
                        <div class="items head">
                            <p class="selfglow" style="font-size: 16px;"><?php echo $rate['prd_name'] ?></p>
                            <hr>
                        </div>

                        <?php
                        if ($rate['likes'] != 0 || $rate['dislikes'] != 0) {
                            $star_rate_percent = ($rate['likes'] / ($rate['likes'] + $rate['dislikes'])) * 100;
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

                            <?php if ($rate['sales'] == 0) { ?>
                                <p class="new" style="font-size: 30px;"><?php echo $rate['prd_price'] ?>$</p>
                            <?php } else ?>

                            <?php if ($rate['sales'] != 0) {
                                $tmp = $rate['prd_price'];
                                $new_price = $tmp - ($tmp * $rate['sales'] / 100);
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