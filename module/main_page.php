<?php
$conn = initConnection();

// New books
$sqlNewBooks = "SELECT * FROM products WHERE isDeleted = 0 ORDER BY created_at DESC LIMIT 10";
$queryNewBooks = mysqli_query($conn, $sqlNewBooks);

// Sales book
$sqlSaleBook = "SELECT * FROM products WHERE sales > 0  AND isDeleted = 0 LIMIT 10";
$querySaleBook = mysqli_query($conn, $sqlSaleBook);

// High rate book
$sqlRateBook = "SELECT * FROM products WHERE isDeleted = 0 ORDER BY ((likes / (likes + dislikes)) / 100) DESC LIMIT 10";
$queryRateBook = mysqli_query($conn, $sqlRateBook);

// Categories
$sqlCate = "SELECT * FROM categories WHERE isDeleted = 0";
$queryCate = mysqli_query($conn, $sqlCate);
$totalCate = mysqli_num_rows($queryCate);

$cateLimit = (int) ($totalCate * 50) / 100;
$cateStart = (int) 0;
?>

<div class="row" id="slider">
    <div class="col-12" style="color: black;">
        <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner" style="border-radius: 5px;">
                <a class="carousel-item active" style="margin-left: -30px;" href="index.php?page=sales-book">
                    <img src="images/banner/super_sale.jpg" class="d-block w-100 h-100" alt="...">
                </a>
                <a class="carousel-item" style="margin-left: -30px;" href="#">
                    <img src="images/banner/Kaiju_8_Banner.jpg" class="d-block w-100 h-100" alt="...">
                </a>
                <a class="carousel-item" style="margin-left: -30px;" href="index.php?page=sales-book">
                    <img src="images/banner/summer_sale.jpg" class="d-block w-100 h-100" alt="...">
                </a>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                <i class="fa-solid fa-circle-chevron-left fa-2xl" style="color: #2868d7;"></i>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                <i class="fa-solid fa-circle-chevron-right fa-2xl" style="color: #2868d7;"></i>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-3">
        <img src="images/banner/free_temp.jpg" class="img-fluid banner2 w-100 h-100" style="margin-left: 10px;" alt="Responsive image">
    </div>
    <div class="col-6">
        <img src="images/slide/slide-5.jpg" class="img-fluid banner2 w-100 h-100" alt="Responsive image">
    </div>
    <div class="col-3">
        <img src="images/slide/slide-6.jpg" class="img-fluid banner2 w-100 h-100" style="margin-left: -10px;" alt="Responsive image">
    </div>
</div>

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
            <div class="overproduct">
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

    <!-- butt-->
    <hr class="smollamp">
    <div>&nbsp;</div>
    <a href="index.php?page=new-book" class="button-13" role="button">See more</a>
</div>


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
    <hr class="smollamp">
    <div>&nbsp;</div>
    <a href="index.php?page=high-rate-book" class="button-13" role="button">See more</a>
</div>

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
                <a href="index.php?page=product-detail&id=<?php echo $image ?>" class="containerproduct lev">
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

    <!-- butt-->
    <hr class="smollamp">
    <div>&nbsp;</div>
    <a href="index.php?page=sales-book" class="button-13" role="button">See more</a>
</div>

<!-- CATEGORY & AD -->

<div class="row" style="margin-left: 1px;">

    <div class="col-4 roundcover" style="text-align: center;">
        <div class="row" style="height: 100px;">
            <div class="headline">
                <h1 style="margin: 30px 0;text-align: center;">CATEGORIES</h1>
            </div>
        </div>
        <div class="row">
            <?php
            while ($cat = mysqli_fetch_assoc($queryCate)) {
            ?>

                <div class="col-6">
                    <a href="index.php?page=category&cat_name=<?php echo $cat['cat_name'] ?>&id=<?php echo $cat['cat_id'] ?>" class="catebutt"><?php echo $cat['cat_name'] ?><br></a>
                </div>

            <?php
            }
            ?>
        </div>
    </div>
    <div class="col-8">
        <div class="ad">insert ad here</div>

    </div>
</div>