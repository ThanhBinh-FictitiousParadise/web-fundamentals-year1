<div class="row" id="overview">
    <div class="col-12" style="color: white;">
        <h1 style="text-align: center;">CART</h1>
        <div style="text-align: center;margin: 30px;">
            <form method="post" action="index.php?page=process-cart&a=update">
                <?php
                $conn = initConnection();
                $listId = "";
                $total = 0;
                if (isset($_SESSION['cart'])) {


                    foreach ($_SESSION['cart'] as $prdId => $value) {
                        $listId .= "'$prdId',";
                    }
                    $listId = rtrim($listId, ",");
                    $listId = "(" . $listId . ")";
                    $sqlCartPrd = "SELECT * FROM products WHERE prd_id IN $listId";
                    $queryCartPrd = mysqli_query($conn, $sqlCartPrd);
                ?>
                    <!--  -->

                    <table class="table table-borderless daTable shady" style="color: white;">
                        <thead>
                            <tr>
                                <th class="heady" scope="col">Picture</th>
                                <th class="heady" scope="col">Book names</th>
                                <th class="heady" scope="col">Prices <span>(Already added quantity)</span></th>
                                <th class="heady" scope="col">Amount</th>
                                <th class="heady" scope="col" class="config">Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php

                            if (mysqli_num_rows($queryCartPrd) > 0) {
                                while ($cart = mysqli_fetch_assoc($queryCartPrd)) {
                                    $prdId = (int) $cart['prd_id'];
                                    $price = $_SESSION['cart'][$prdId]['price'];
                                    $qty = $_SESSION['cart'][$prdId]['qty'];
                                    if ($cart['sales'] == 0) {
                                        $subtotal = $price * $qty;
                                    } else {
                                        $subtotal = ($price - ($price * ($cart['sales'] / 100))) * $qty;
                                    }
                                    $total += $subtotal;
                                    

                                    $sqlImage = "SELECT * FROM prd_images WHERE prd_id = '$prdId' ORDER BY img_id DESC LIMIT 1 ";
                                    $queryImage = mysqli_query($conn, $sqlImage);
                                    $img = mysqli_fetch_assoc($queryImage);
                            ?>

                                    <tr>
                                        <td class="boded"><img style="width: 60px;height:120px;" src="images/prd_img/<?php echo $img['img_name'] ?>" class="w-100;h-100;"></td>
                                        <td class="boded"><?php echo $cart['prd_name'] ?></td>
                                        <td class="boded" style="color:red;font-size:22px !important;"><?php echo $subtotal ?> $</td>
                                        <td><input style="height:30px;width:50%;" type="number" id="quantity" name="quantity[<?php echo $prdId; ?>]" class="boded" value="<?php echo $qty; ?>" min="1"></td>
                                        <td class="boded">
                                            <a href="index.php?page=process-cart&a=delete&prd_id=<?php echo $prdId; ?>" style="color: red;text-decoration:none;"><i class="fa fa-regular fa-trash-can fa-2xl"></i></a>
                                        </td>
                                    </tr>

                            <?php
                                }
                            }
                            $_SESSION['total_price'] = $total;
                            ?>

                        </tbody>
                    </table>
                    <!-- Order: -->


                    <div class="row">
                        <div class="cart-thumb col-lg-7 col-md-7 col-sm-12">

                            <button id="update-cart" class="button-21" type="submit" name="sbm">Update cart</button>
                        </div>
                        <div class="cart-total col-lg-2 col-md-2 col-sm-12"><b style="font-size: 30px;">Total:</b></div>
                        <div class="cart-price col-lg-3 col-md-3 col-sm-12"><b style="font-size: 30px;color:red;">
                                <?php echo $total ?>$
                            </b></div>
                    </div>

            </form>
            <!-- Buy place -->
            <div class="row">
                <div class="col-8">
                    <div class="containing">
                        <div style="margin-top: 50px;">

                            <div class="row" style="padding: 20px;">
                                <div id="customer">
                                    <form method="post" action="index.php?page=process-cart&a=checkout">
                                        <div class="row">

                                            <div id="customer-name" class="col-4">
                                                <input placeholder="Full name (required)" type="text" name="name" class="form-control formy" required>
                                            </div>
                                            <div id="customer-phone" class="col-4">
                                                <input placeholder="Phone number (required)" type="number" name="phone" class="form-control formy" required>
                                            </div>
                                            <div id="customer-mail" class="col-4">
                                                <input placeholder="Email (required)" type="email" name="mail" class="form-control formy" value="<?php echo $_SESSION['customer_logged']['email']; ?>" required>
                                            </div>
                                            <div id="customer-add" class="col-12">
                                                <input placeholder="Adress (required duh)" type="text" name="adress" class="form-control formy" required>
                                            </div>

                                        </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="buy-now col-6">
                                    <button class="btn btn-danger buybutt" type="submit">
                                        <b>Mua ngay</b>
                                        <span>Giao hàng tận nơi siêu tốc</span>
                                    </button>
                                </div>
                                <div class="buy-later col-6">
                                    <button class="btn btn-primary buybutt">
                                        <b>Trả góp Online</b>
                                        <span>Vui lòng call (+84) 03.95.95.4444</span>
                                    </button>
                                </div>
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-4" style="margin-top: 50px;">
                    pp
                </div>
            </div>
        <?php
                } else {
        ?>
            <img src="images/empty-cart.png"><br>
            <a href="index.php" class="button-29" role="button">Go shopping!</a>
        <?php
                }
        ?>

        </div>
    </div>
</div>