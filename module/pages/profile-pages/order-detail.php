<?php
$conn = initConnection();

$order_id = (int) $_GET['id'];

//lấy tổng số bản ghi của orders

$sqlFirstPart = "SELECT * FROM order_detail INNER JOIN orders ON order_detail.order_id = orders.order_id WHERE order_detail.order_id = $order_id ";
$queryFirstPart = mysqli_query($conn, $sqlFirstPart);
$ripntear = mysqli_fetch_assoc($queryFirstPart);
$customerId = $ripntear['customer_id'];

$sqlPayerDetail = "SELECT * FROM customers WHERE customer_id = $customerId";
$queryPayerDetail = mysqli_query($conn, $sqlPayerDetail);
$sus = mysqli_fetch_assoc($queryPayerDetail);



$sqlALLorders = "SELECT * FROM order_detail INNER JOIN products ON order_detail.prd_id = products.prd_id WHERE order_id = $order_id";
$queryALLorders = mysqli_query($conn, $sqlALLorders);


if (isset($_POST['sbm'])) {
    $sqlFixyPixy = "UPDATE orders SET status = '5' WHERE order_id = $order_id";
    $queryFixyPixy = mysqli_query($conn, $sqlFixyPixy);
    header("location:index.php?page=customer-profile&mini_page=history");
}

?>
<div class="over-user" style="text-align: center;padding:40px 0;">
    <h1>Order detail</h1>
</div>
<div id="addercontent">
    <div class="row">
        <div class="col-6">
            <div class="levitate">Customer name:&nbsp; <?php echo $sus['username'] ?></div>
            <div class="levitate">Customer full name:&nbsp; <?php echo $sus['fullname'] ?></div>
            <div class="levitate">Email:&nbsp; <?php echo $sus['email'] ?> </div>
        </div>
        <div class="col-6">
            <div class="levitate">Order ID:&nbsp; <?php echo $ripntear['order_id'] ?></div>
            <div class="levitate">Receiver name:&nbsp; <?php echo $ripntear['receiver_name'] ?></div>
            <div class="levitate">Receiver address:&nbsp; <?php echo $ripntear['receiver_address'] ?> </div>
            <div class="levitate">Phone number:&nbsp; <?php echo $ripntear['receiver_phone'] ?> </div>
            <div class="levitate">Email:&nbsp; <?php echo $ripntear['receiver_mail'] ?> </div>

            <form role="form" method="post" style="margin-top: 10px;display:flex;">

                <div class="levitate">Email:&nbsp;
                    <?php
                    $extra = $ripntear['status'];
                    ?>
                    <?php
                    if ($extra == 1) {
                        echo "Pending";
                    }
                    if ($extra == 2) {
                        echo "Accepted";
                    }
                    if ($extra == 3) {
                        echo "Delivering";
                    }
                    if ($extra == 4) {
                        echo "Paid";
                    }
                    if ($extra == 5) {
                        echo "Cancelled";
                    }
                    ?>
                </div>

                <?php if ($extra == 1) { ?>
                    <div>
                        <button style="margin-left: 300px;" type="submit" class="btn btn-primary button-61" name="sbm">Cancel</button>
                    </div>
                <?php } ?>
            </form>
        </div>
    </div>
</div>


</div>

<table class="table table-dark daTable shadow" style="color: white;">
    <thead>
        <tr>
            <th scope="col">Order ID</th>
            <th scope="col">Product name</th>
            <th scope="col">Picture</th>
            <th scope="col">Price</th>
            <th scope="col">Quantity</th>
            <th scope="col">Amount</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $moni = 0;
        if (mysqli_num_rows($queryALLorders) > 0) {
            while ($row = mysqli_fetch_assoc($queryALLorders)) {
                $temp = (int) $row['order_id'];
                $ting = (int) $row['prd_id'];
        ?>
                <tr>
                    <th scope="row" style="color: rgb(26, 192, 247);"><?php echo $row['order_id'] ?></th>
                    <td><?php echo $row['prd_name'] ?></td>
                    <?php
                    $sqlTakeProduct = "SELECT * FROM prd_images WHERE prd_id  = $ting ORDER BY img_id DESC LIMIT 1 ";
                    $queryTakeProduct = mysqli_query($conn, $sqlTakeProduct);
                    $waffle = mysqli_fetch_assoc($queryTakeProduct);
                    ?>

                    <td><img style="height:200px;" src="images/prd_img/<?php echo $waffle['img_name'] ?>"></td>


                    <td style="color: rgb(26, 192, 247);"><?php echo $row['order_price'] ?>$</td>
                    <td style="color: rgb(26, 192, 247);"><?php echo $row['quantity'] ?></td>
                    <?php
                    $money = $row['order_price'] * $row['quantity'];
                    $moni += $money;
                    ?>
                    <td style="color: rgb(26, 192, 247) !important;"><?php echo $money ?>$</td>

                </tr>
        <?php
            }
        }
        ?>
    </tbody>
</table>
<table class="table table-dark daTable shadow" style="color: red;">
    <tbody>
        <tr>
            <td style="font-size: 30px !important;">Total:</td>
            <td style="font-size: 30px !important;"><?php echo $moni ?>$</td>
        </tr>
    </tbody>
</table>
</div>