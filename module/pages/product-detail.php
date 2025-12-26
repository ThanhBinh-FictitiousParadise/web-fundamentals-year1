<?php
$conn = initConnection();
if (isset($_GET['id'])) {
    $prd_id = $_GET['id'];
    $sqlProductDetail = "SELECT * FROM products WHERE prd_id = $prd_id AND isDeleted = 0";
    $queryProductDetail = mysqli_query($conn, $sqlProductDetail);
} else {
    header("location:index.php");
}

function blah($conn, $prd_id)
{
    $sqlPrdAuthor = "SELECT * FROM author INNER JOIN prd_author ON author.author_id = prd_author.author_id WHERE prd_author.prd_id = '$prd_id'";
    $queryPrdAuthor = mysqli_query($conn, $sqlPrdAuthor);
    while ($author = mysqli_fetch_assoc($queryPrdAuthor)) {
        $ReturnThis[] = $author['author_name'];
    }

    if (isset($ReturnThis)) return $ReturnThis;
    else return false;
}

$smolauthor = blah($conn, $prd_id);

$detail = mysqli_fetch_assoc($queryProductDetail);

if(isset($_SESSION['customer_logged'])) {
    $userId = $_SESSION['customer_logged']['customer_id'];
}


if (isset($_POST['sbm'])) {

    $sqlLike = "SELECT * FROM products WHERE prd_id = $prd_id AND isDeleted = 0";
    $queryLike = mysqli_query($conn, $sqlLike);
    $room = mysqli_fetch_assoc($queryLike);

    if (isset($_POST['radio'])) {
        $rek = $_POST['radio'];
        $like = $room['likes'];
        $dislike = $room['dislikes'];
        if ($rek == 1) {
            $like = $like + 1;
            $sqlAddLike = "UPDATE products SET likes = '$like' WHERE prd_id = $prd_id";
            $queryAddLike = mysqli_query($conn, $sqlAddLike);
        } else if ($rek == 2) {
            $dislike = $dislike + 1;
            $sqlAddDislike = "UPDATE products SET dislikes = '$dislike' WHERE prd_id = $prd_id";
            $queryAddDislike = mysqli_query($conn, $sqlAddDislike);
        }
    }

    if (isset($_POST['comment'])) {
        $shrek = mysqli_real_escape_string($conn, $_POST['comment']);
        $crushId = $_SESSION['customer_logged']['customer_id'];

        $sqlAddComment = "INSERT INTO customer_comments(customer_id,customer_comment) 
        VALUES ('$crushId','$shrek')";
        $queryAddComment = mysqli_query($conn, $sqlAddComment);

        $sqlGetComment = "SELECT * FROM customer_comments WHERE customer_id = $crushId ORDER BY comment_id DESC LIMIT 1";
        $queryGetComment = mysqli_query($conn, $sqlGetComment);
        $commenti = mysqli_fetch_assoc($queryGetComment);
        $comment_id = $commenti['comment_id'];

        $sqlPrdComment = "INSERT INTO prd_com(prd_id,comment_id)
        VALUES ('$prd_id','$comment_id')";
        $queryPrdComment = mysqli_query($conn, $sqlPrdComment);
    }
    header("location:index.php?page=product-detail&id=$prd_id");
}

?>
<div class="row" id="overview" style="padding-top: 20px;">
    <div class="row">
        <div class="col-5">
            <!-- Container for our gallery -->
            <div class="containergal">

                <!-- Main view of our gallery -->
                <div class="main_view">

                    <?php
                    $sqlTakeBigImg = "SELECT * FROM prd_images WHERE prd_id = '$prd_id' ORDER BY img_id DESC LIMIT 1";
                    $querytakeBigImg = mysqli_query($conn, $sqlTakeBigImg);
                    $image = mysqli_fetch_assoc($querytakeBigImg);
                    ?>
                    <img src="images/prd_img/<?php echo $image['img_name'] ?>" id="main" alt="IMAGE">
                </div>



            </div>

        </div>

        <div class="col-7">
            <h1 style="margin-bottom: 10px;"><?php echo $detail['prd_name'] ?></h1>
            <hr>
            <h5>Author:&nbsp;
                <?php
                if ($smolauthor != null) {
                    foreach ($smolauthor as $key => $item) {
                        echo $item;
                    }
                } else {
                    echo "Author haven't updated yet";
                }
                ?>
            </h5>
            <h5>Publisher: again again</h5>
            <div style="margin-bottom: 10px;">
                <span class="fa fa-star checked"></span>
                <span class="fa fa-star checked"></span>
                <span class="fa fa-star checked"></span>
                <span class="fa fa-star"></span>
                <span class="fa fa-star"></span>
                <span style="color: orange;">&#160;(5) people rated</span>
            </div>
            <div style="margin: 10px 0;">
                <?php if ($detail['sales'] != 0) {
                    $new_price = $detail['prd_price'] - (($detail['prd_price'] * $detail['sales'] / 100)) ?>
                    <span style="color: red; margin-top: 10px;font-size: 35px;"><?php echo $new_price ?> $&#160;</span>
                    <span style="text-decoration: line-through;"> <?php echo $detail['prd_price'] ?> $</span>
                    <span class="saleTag"><?php echo $detail['sales'] * 1 ?>%</span>
                <?php } else {
                ?>
                    <span style="color: red; margin-top: 10px;font-size: 35px;"> <?php echo $detail['prd_price'] ?> $</span>
                <?php
                }
                ?>
            </div>
            <div>
                <span style="font-weight: bold;font-size: 20px;">Amount: </span>
                <span>
                    <input type="number" id="quantity" value="1" name="quantity" min="1" max="<?php echo $detail['prd_quantity'] ?>">
                </span>
                <span>in stock:&nbsp;<?php echo $detail['prd_quantity'] ?></span>
            </div>
            <div class="row" style="margin-top: 20px;">

                <?php if ($login == 1) { ?>
                    <div class="col-6">
                        <a href="index.php?page=process-cart&a=add&prd_id=<?php echo $detail['prd_id'] ?>" class="cart-btn">Add to cart</a>

                    </div>

                    <!-- wish list -->

                    <?php
                    $sqlWishList = "SELECT * FROM wish_list WHERE prd_id = $prd_id AND customer_id = $userId";
                    $queryWishList = mysqli_query($conn, $sqlWishList);
                    if (mysqli_num_rows($queryWishList) > 0) {
                    ?>
                        <div class="col-6">
                            <a href="index.php?page=remove_from_wish_list&id=<?php echo $prd_id ?>" class="fire-btn">Remove from wishlist</a>
                        </div>
                    <?php
                    } else {
                    ?>
                        <div class="col-6">
                            <a href="index.php?page=add_to_wish_list&id=<?php echo $prd_id?>" class="buy-btn">Put on wish list</a>
                        </div>
                    <?php
                    }
                    ?>



                <?php } else if ($login == 0) { ?>
                    <div class="col-6">
                        <a href="login.php" class="fire-btn">Please login to buy</a>
                    </div>
                <?php } ?>

            </div>
        </div>
    </div class="row">
    <div class="row" style="margin-top: 40px;">
        <!-- All images with side view -->
        <!-- 8 is the limit -->


        <div class="side_view">
            <div id="gallery-lightbox" class="row" data-bs-toggle="modal" data-bs-target="#exampleModal">
                <?php
                $sqlTakeSmallImg = "SELECT * FROM prd_images WHERE prd_id = '$prd_id' ORDER BY img_id DESC";
                $querytakeSmallImg = mysqli_query($conn, $sqlTakeSmallImg);
                $i = 0;
                while ($img = mysqli_fetch_assoc($querytakeSmallImg)) {

                ?>
                    <img class="hover-shadow" src="images/prd_img/<?php echo $img['img_name'] ?>" data-bs-target="#carouselExample" data-bs-slide-to="<?php echo $i ?>">
                <?php $i++;
                } ?>
            </div>
        </div>


    </div class="row">
</div>
<div class="row g-0" id="overview">
    <div class="col-6">
        <h2 style="padding-left: 20px;">&#160;PRODUCT DETAIL:</h2>
        <div class="row">
            <div class="col-5">
                <div style="margin-top: 5px; padding: 20px;" class="details">
                    <div class="detali">Author:</div>
                    <div class="detali">Publisher:</div>
                    <div class="detali">Cover size:</div>
                    <div class="detali">Publish year:</div>
                    <div class="detali">Language:</div>
                    <div class="detali">Page numbers:</div>
                </div>
            </div>
            <div class="col-5">
                <div style="margin-top: 5px; padding: 20px 20px 20px 0;" class="details">
                    <div class="detali">
                        <?php
                        if ($smolauthor != null) {
                            foreach ($smolauthor as $key => $item) {
                                echo $item;
                            }
                        } else {
                            echo "Author haven't updated yet";
                        }
                        ?>&nbsp;

                    </div>
                    <div class="detali">Work In Progress</div>
                    <div class="detali"><?php if ($detail['cover_size'] == NULL) {
                                            echo "Bruh author caught lacking";
                                        } else {
                                            echo $detail['cover_size'];
                                        } ?></div>
                    <div class="detali">I don't know</div>
                    <div class="detali"><?php if ($detail['language'] == NULL) {
                                            echo "Bruh author caught lacking";
                                        } else {
                                            echo $detail['language'];
                                        } ?></div>
                    <div class="detali"><?php if ($detail['pages'] == NULL) {
                                            echo "Bruh author caught lacking";
                                        } else {
                                            echo $detail['pages'];
                                        } ?>&nbsp;pages</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6">
        <h2 style="text-align: center;">&#160;DESCRIPTION:</h2>
        <div class="detali"><?php echo $detail['prd_description'] ?></div>
    </div>

</div>


<?php
if ($detail['likes'] != 0 || $detail['dislikes'] != 0) {
    $star_rate_percent = ($detail['likes'] / ($detail['likes'] + $detail['dislikes'])) * 100;
    $star_rate_no = round(5 * ($star_rate_percent / 100), 1);
} else {
    $star_rate_percent = 0;
    $star_rate_no = 0;
}
?>


<div class="row" id="overview">
    <h2>&#160;RATING</h2>
    <div class="col-6">
        <div style="display: flex;margin-left: 50px; line-height:100px">
            <span style="font-size: 100px;vertical-align: middle;"><?php echo $star_rate_no ?></span>
            <span style="font-size: 80px;vertical-align: middle;">/5</span>

            <div class="star-ratings">
                <div class="fill-ratings" style="width: <?php echo $star_rate_percent ?>%;">
                    <span style="font-size: 64px !important;">★★★★★</span>
                </div>
                <div class="empty-ratings">
                    <span style="font-size: 64px !important;">★★★★★</span>
                </div>
            </div>

        </div>
        <hr style="border:3px solid #f1f1f1">

        <div class="row">
            <div class="side">
                <div>Like</div>
            </div>
            <div class="middle">
                <div class="bar-container">
                    <div class="bar-5" style="width: <?php echo $star_rate_percent ?>%;"></div>
                </div>
            </div>
            <div class="side right">
                <div><?php echo round($star_rate_percent, 1) ?>%</div>
            </div>
            <div class="side">
                <div>Dislike</div>
            </div>
            <div class="middle">
                <div class="bar-container">
                    <div class="bar-4" style="width: <?php if ($star_rate_percent != 0) {
                                                            echo 100 - $star_rate_percent;
                                                        } else {
                                                            echo "0";
                                                        } ?>%;"></div>
                </div>
            </div>
            <div class="side right">
                <div><?php if ($star_rate_no != 0) {
                            echo round(100 - $star_rate_percent, 1);
                        } else {
                            echo "0";
                        }  ?>%</div>
            </div>

        </div>
    </div>
    <div class="col-6">
        <?php
        if ($login == 0) {
        ?>
            <div style="text-align: center;">Login to rate</div>
        <?php
        } else if ($login == 1) {
        ?>
            <div style="margin: 0 0 0 120px;">
                <form role="form" method="post">

                    <div>
                        <h1>Post your thoughts!</h1>
                    </div>

                    <div class="containery">
                        <span>
                            <input value="1" id="cblike" type="radio" name="radio">
                            <label for="cblike" id="btnn1" class="btn btnn btn-lg" style="margin-right: 20px;"><i class="fa fa-solid fa-thumbs-up fa-xl"></i>&nbsp;like</label>
                        </span>
                        <span>
                            <input value="2" id="cbdis" type="radio" name="radio">
                            <label for="cbdis" id="btnn1" class="btn btnn btn-lg"><i class="fa fa-solid fa-thumbs-down fa-xl"></i>&nbsp;dislike</label>
                        </span>

                    </div>

                    <div style="margin: 20px 0 20px 0;">
                        <textarea class="form-control" style="border-radius: 1% !important;" name="comment" id="exampleFormControlTextarea1" rows="3"></textarea>
                    </div>

                    <div style="margin-top: 10px;">
                        <button class="btn btn-primary" type="submit" name="sbm">SUBMIT</button>
                    </div>
                </form>
            </div>
        <?php
        }
        ?>

    </div>
</div>

<!-- Extra -->

<div class="row">
    <div class="container col-10" style="margin: 30px 10px 10px 10px;">

        <div class="row height d-flex justify-content-center align-items-center">

            <div class="col-md-7" style="width: 100%;height: auto;">

                <div class="card">

                    <div class="mt-3 d-flex flex-row align-items-center p-3 form-color">
                        <!-- <img src="https://i.imgur.com/zQZSWrt.jpg" width="50"
                                                class="rounded-circle mr-2" style="margin: 10px;">
                                            <input type="text" class="form-control" placeholder="Enter your comment..."> -->
                        <div style="text-align: center;">LOGIN TO COMMENT</div>
                    </div>


                    <div class="mt-2">

                        <?php
                        $commentCount = 0;
                        $sqlShowComment = "SELECT * FROM customer_comments INNER JOIN customers ON customer_comments.customer_id = customers.customer_id INNER JOIN prd_com ON customer_comments.comment_id = prd_com.comment_id WHERE customer_comments.isDeleted = 0 AND prd_com.prd_id = $prd_id ORDER BY customer_comments.created_at DESC LIMIT 10";
                        $queryShowComment = mysqli_query($conn, $sqlShowComment);
                        while ($com = mysqli_fetch_assoc($queryShowComment)) {
                            $commentCount += 1;

                        ?>

                            <div class="d-flex flex-row p-3">

                                <img style="margin: 10px;" src="images/upload/<?php echo $com['user_img'] ?>" width="40" height="40" class="rounded-circle mr-3">

                                <div class="w-100">

                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex flex-row align-items-center">
                                            <span class="mr-2" style="margin: 20px 0;"><?php echo $com['username'] ?></span>

                                            <!-- <small class="d-dawg"><i class="fa fa-solid fa-thumbs-up fa-xl"></i>product liked</small> -->
                                        </div>
                                        <!-- <small>?h ago</small> -->
                                    </div>

                                    <p class="text-justify comment-text mb-0"><?php echo $com['customer_comment'] ?></p>

                                    <!-- <div class="d-flex flex-row user-feed">

                                        <span class="wish"><i class="fa fa-heartbeat mr-2"></i>24</span>
                                        <span class="ml-3"><i class="fa fa-comments mr-2"></i>Reply</span>
                                    </div> -->
                                </div>
                            </div>

                            <?php
                            if ($commentCount == 10) {
                            ?>
                                <a href="#" class="button-29 toxic_entrance">read more</a>
                        <?php
                            }
                        }
                        ?>


                    </div>

                </div>

            </div>
        </div>

    </div>
</div>
</div>


<div class="modal" id="exampleModal" tabindex="-1" role="dialog" aria-hidden="true">
    <button type="button" class="close m-0 p-3 text-white position-absolute right-0" data-bs-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content bg-transparent">
            <div class="modal-body p-0">
                <div id="carouselExample" class="carousel slide carousel-fade" data-ride="false">

                    <?php
                    $sqlTakeSmallImg2 = "SELECT * FROM prd_images WHERE prd_id = '$prd_id' ORDER BY img_id DESC";
                    $querytakeSmallImg2 = mysqli_query($conn, $sqlTakeSmallImg2);
                    $i = 0;
                    while ($gitgud = mysqli_fetch_assoc($querytakeSmallImg2)) {
                    ?>
                        <?php if ($i == 0) { ?>
                            <div class="carousel-item active">
                                <img class="d-block w-100 " src="images/prd_img/<?php echo $gitgud['img_name'] ?>" alt="First slide">
                            </div>
                        <?php
                        } else {
                        ?>
                            <div class="carousel-item">
                                <img class="d-block w-100 " src="images/prd_img/<?php echo $gitgud['img_name'] ?>" alt="First slide">
                            </div>
                        <?php
                        }
                        ?>

                    <?php $i++;
                    } ?>
                </div>
                <a class="carousel-control-prev" style="padding-top: 50%;" href="#carouselExample" role="button" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="sr-only">Previous</span>
                </a>
                <a class="carousel-control-next" style="padding-top: 50%;" href="#carouselExample" role="button" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="sr-only">Next</span>
                </a>
            </div>
        </div>
    </div>
</div>
</div>
<script src="js/prd-detail.js"></script>