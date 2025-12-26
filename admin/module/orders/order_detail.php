<?php
$conn = initConnection();

$order_id = (int) $_GET['id'];

$limit = 5; //Số bản ghi trên 1 trang
//lấy tổng số bản ghi của orders

$sqlFirstPart = "SELECT * FROM order_detail INNER JOIN orders ON order_detail.order_id = orders.order_id WHERE order_detail.order_id = $order_id ";
$queryFirstPart = mysqli_query($conn, $sqlFirstPart);
$ripntear = mysqli_fetch_assoc($queryFirstPart);
$customerId = $ripntear['customer_id'];

$sqlPayerDetail = "SELECT * FROM customers WHERE customer_id = $customerId";
$queryPayerDetail = mysqli_query($conn, $sqlPayerDetail);
$sus = mysqli_fetch_assoc($queryPayerDetail);

$totalRecord = mysqli_num_rows($queryFirstPart); //Tổng số bản ghi trong total orders   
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

$sqlALLorders = "SELECT * FROM order_detail INNER JOIN products ON order_detail.prd_id = products.prd_id WHERE order_id = $order_id LIMIT $start,$limit";
$queryALLorders = mysqli_query($conn, $sqlALLorders);


if (isset($_POST['sbm'])) {
    $lary = $_POST['status'];
    $sqlFixyPixy = "UPDATE orders SET status = '$lary' WHERE order_id = $order_id";
    $queryFixyPixy = mysqli_query($conn, $sqlFixyPixy);
    header("location:index.php?page=orders");
}

?>


<div class="col-10" id="col2" style="overflow-x: hidden;">
    <div>
        <ul class="breadcrumb">
            <li><a class="fa-solid fa-house fa-sm house" name="home" style="color: #2868d7;" href="#"></a></li>
            <li><a class="crumbs" href="index.php?page=product">Orders</a></li>
        </ul>
        <div class="container fadeload">
            <h1 style="text-align: center;">ORDERS</h1>
            <div id="adder">
                <h3 style="color: white;">Order details</h3>
            </div>
            <div id="addercontent">
                <div class="row">
                    <div class="col-6">
                        <div class="levitate">Customer name:&nbsp; <?php echo $sus['username'] ?></div>
                        <div class="levitate">Customer full name:&nbsp; <?php echo $sus['fullname'] ?></div>
                        <div class="levitate">Email:&nbsp; <?php echo $sus['email'] ?> </div>
                        <div class="levitate">Phone number:&nbsp; <?php echo $sus['phone_number'] ?> </div>
                    </div>
                    <div class="col-6">
                        <div class="levitate">Order ID:&nbsp; <?php echo $ripntear['order_id'] ?></div>
                        <div class="levitate">Receiver name:&nbsp; <?php echo $ripntear['receiver_name'] ?></div>
                        <div class="levitate">Receiver address:&nbsp; <?php echo $ripntear['receiver_address'] ?> </div>
                        <div class="levitate">Receiver phone number:&nbsp; <?php echo $ripntear['receiver_phone'] ?> </div>
                        <div class="levitate">Receiver email:&nbsp; <?php echo $ripntear['receiver_mail'] ?> </div>
                        <form role="form" method="post" style="margin-top: 10px;">
                            <div class="row">
                                <div class="col-2">
                                    <div class="levitate">Status:</div>
                                </div>
                                <div class="col-7">
                                    <div class="form-group">
                                        <select name="status" class="form-select" aria-label="Default select example" style="width: 200px;">
                                            <?php
                                            $extra = $ripntear['status'];
                                            ?>
                                            <option selected value=<?php echo $extra ?>>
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
                                            </option>
                                            <option value="1">Pending</option>
                                            <option value="2">Accepted</option>
                                            <option value="3">Delivering</option>
                                            <option value="4">Paid</option>
                                            <option value="5">Cancelled</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <button type="submit" class="btn btn-primary button-61" name="sbm">Update</button>
                                </div>
                            </div>
                        </form>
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

                                    <td><img style="height:200px;" src="../images/prd_img/<?php echo $waffle['img_name'] ?>"></td>


                                    <td style="color: rgb(26, 192, 247);"><?php echo $row['order_price'] ?>$</td>
                                    <td style="color: rgb(26, 192, 247);"><?php echo $row['quantity'] ?></td>
                                    <?php
                                    $money = $row['order_price'] * $row['quantity'];
                                    $moni += $money;
                                    ?>
                                    <td style="color: rgb(26, 192, 247);"><?php echo $money ?>$</td>

                                </tr>
                        <?php
                            }
                        }
                        ?>
                    </tbody>
                </table>
                <table class="table table-dark daTable shadow" style="color: white;">
                    <tbody>
                        <tr>
                            <td style="font-size: 20px;">Total:</td>
                            <td style="font-size: 20px;"><?php echo $moni ?>$</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="panel-footer">
                <nav aria-label="Page navigation example">
                    <ul class="pagination justify-content-center pagination-lg" style="text-align: center;">
                        <?php
                        if ($current_page > 1) {
                        ?>
                            <li class="page-item"><a class="page-link" href="index.php?page=order_detail&current_page=<?php echo $current_page - 1 ?>">&laquo;</a></li>
                        <?php
                        }
                        ?>
                        <!-- In số trang -->
                        <?php
                        for ($i = 1; $i <= $totalPage; $i++) {
                        ?>
                            <li class="page-item <?php if ($i == $current_page) {
                                                        echo 'active';
                                                    } ?>"><a class="page-link" href="index.php?page=order_detail&current_page=<?php echo $i; ?>"><?php echo $i; ?></a></li>
                        <?php
                        }
                        ?>
                        <?php
                        if ($current_page < $totalPage) {
                        ?>
                            <li class="page-item"><a class="page-link" href="index.php?page=order_detail&current_page=<?php echo $current_page + 1 ?>">&raquo;</a></li>
                        <?php
                        }
                        ?>
                    </ul>
                </nav>
            </div>


        </div>

    </div>
</div>