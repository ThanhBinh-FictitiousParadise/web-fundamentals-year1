<?php
$conn = initConnection();
// Sales book
$sqlSaleBook = "SELECT * FROM products WHERE sales > 0 LIMIT 100";
$querySaleBook = mysqli_query($conn, $sqlSaleBook);

?>

<!-- SALES! -->

<div class="roundcover">
    <!-- products -->
    <div class="headline">
        <h1 style="margin: 30px 0;text-align: center;padding-top: 20px;">BOOKS ON SALES!</h1>
    </div>
    <div class="row" style="margin-left: 10px;">

        <?php
        while ($sale = mysqli_fetch_assoc($querySaleBook)) {
            $image = $sale['prd_id'];
        ?>
            <div class="col-2 overproduct">
                <a href="#" class="containerproduct lev">
                    <?php
                    $sqlImg = "SELECT * FROM prd_images WHERE prd_id = '$image' ORDER BY img_id DESC LIMIT 1";
                    $queryImg = mysqli_query($conn, $sqlImg);
                    $img = mysqli_fetch_assoc($queryImg);
                    ?>

                    <!-- Sale ribbon -->
                    <?php
                    if ($sale['sales'] != 0) {
                    ?>
                        <div class="ribbon ribbon-top-right"><span>sale <?php echo $sale['sales'] * 1 ?>%</span></div>
                    <?php
                    }
                    ?>

                    <img src="images/prd_img/<?php echo $img['img_name'] ?>" alt="Avatar" class="image">

                    <div class="overlay">
                        <div class="items head">
                            <p class="selfglow" style="font-size: 16px;"><?php echo $sale['prd_name'] ?></p>
                            <hr>
                        </div>

                        <?php
                        if ($sale['likes'] != 0 || $sale['dislikes'] != 0) {
                            $star_rate_percent = ($sale['likes'] / ($sale['likes'] + $sale['dislikes'])) * 100;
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

                            <?php if ($sale['sales'] == 0) { ?>
                                <p class="new" style="font-size: 25px;"><?php echo $sale['prd_price'] ?>$</p>
                            <?php } ?>

                            <?php if ($sale['sales'] != 0) {
                                $tmp = $sale['prd_price'];
                                $new_price = $tmp - ($tmp * $sale['sales'] / 100);
                            ?>

                                <p class="old" style="font-size: 25px;"><?php echo $tmp ?>$</p>
                                <p class="new" style="font-size: 25px;"><?php echo $new_price ?>$</p>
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