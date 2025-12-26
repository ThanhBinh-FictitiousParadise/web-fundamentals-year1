<?php
$conn = initConnection();
$limit = 5; //Số bản ghi trên 1 trang

// Searching engine
if (isset($_POST['q'])) {
    $query = $_POST['q'];
} else if (isset($_GET['q'])) {
    $query = $_GET['q'];
}

if (isset($_POST['q']) || isset($_GET['q'])) {
    $delimeters = [',', '.', '!', '?'];
    $newQuery = str_replace($delimeters, " ", $query);
    $newNewQuery = str_replace("  ", " ", $newQuery);
    $testing = explode(" ", $newNewQuery);

    $arrayme = array();
    for ($i = 0; $i < count($testing); $i++) {
        $me = str_replace('%', '\%', $testing[$i]);
        $arrayme[] = "receiver_name LIKE '%$me%'";
    }
    $str = " " . implode(' or ', $arrayme) . " ";
} else {
    $str = null;
}

if ($str != null) {
    //lấy tổng số bản ghi của orders
    $sqlTotalRecord = "SELECT * FROM orders WHERE $str";
    $queryTotalRecord = mysqli_query($conn, $sqlTotalRecord);
} else {
    //lấy tổng số bản ghi của orders
    $sqlTotalRecord = "SELECT * FROM orders";
    $queryTotalRecord = mysqli_query($conn, $sqlTotalRecord);
}



$totalRecord = mysqli_num_rows($queryTotalRecord); //Tổng số bản ghi trong total orders   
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

if ($str != 0) {
    $sqlALLorders = "SELECT * FROM orders ORDER BY status ASC AND ORDER BY created_at DESC WHERE $str LIMIT $start,$limit";
    $queryALLorders = mysqli_query($conn, $sqlALLorders);
} else {
    $sqlALLorders = "SELECT * FROM orders ORDER BY status ASC, created_at DESC LIMIT $start,$limit";
    $queryALLorders = mysqli_query($conn, $sqlALLorders);
}


?>


<div class="col-10" id="col2" style="overflow: hidden;">
    <div>
        <ul class="breadcrumb">
            <li><a class="fa-solid fa-house fa-sm house" name="home" style="color: #2868d7;" href="#"></a></li>
            <li><a class="crumbs" href="index.php?page=product">Orders</a></li>
        </ul>
        <div class="container fadeload">
            <h1 style="text-align: center;">ORDERS</h1>
            <div id="adder">
                <h3 style="color: white;">Order list</h3>
            </div>
            <div id="addercontent">
                <div class="row">
                    <div class="col-6">
                        <form method="POST" class="d-flex align-items-center flex-nowrap" style="width: 200px; margin-left: 10px;">
                            <input class="form-control mt-3" type="search" name="q" placeholder="search" aria-label="Search">
                            <button class="btn mt-3" type="submit"> <i class="fa fa-search mag-glass" style="color:black;"></i></button>
                        </form>
                    </div>

                </div>

                <table class="table table-dark daTable shadow" style="color: white;">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Receiver name</th>
                            <th scope="col">Receiver address</th>
                            <th scope="col">Receiver mail</th>
                            <th scope="col">Receiver phone</th>
                            <th scope="col">Total</th>
                            <th scope="col">Status</th>
                            <th scope="col">Order date</th>
                            <th scope="col" class="config">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (mysqli_num_rows($queryALLorders) > 0) {
                            while ($row = mysqli_fetch_assoc($queryALLorders)) {
                                $temp = (int) $row['order_id'];
                        ?>
                                <tr <?php
                                    if ($row['status'] == 1) {
                                    ?> class="table-danger" <?php
                                                        }
                                                            ?>>
                                    <th <?php if ($row['status'] == 1) { ?>class="betch" <?php } ?> scope="row" style="color: rgb(26, 192, 247);"><?php echo $row['order_id'] ?></th>
                                    <td><?php echo $row['receiver_name'] ?></td>
                                    <td><?php echo $row['receiver_address'] ?></td>
                                    <td><?php echo $row['receiver_mail'] ?></td>
                                    <td style="color: rgb(26, 192, 247);"><?php echo $row['receiver_phone'] ?></td>
                                    <td style="color: rgb(26, 192, 247);"><?php echo $row['total'] ?>$</td>

                                    <?php
                                    if ($row['status'] == 1) {
                                    ?>
                                        <td>Pending</td>
                                    <?php
                                    } else if ($row['status'] == 2) {
                                    ?>
                                        <td>Accepted</td>
                                    <?php
                                    } else if ($row['status'] == 3) {
                                    ?>
                                        <td>Delivering</td>
                                    <?php
                                    } else if ($row['status'] == 4) {
                                    ?>
                                        <td>Paid</td>
                                    <?php
                                    } else if ($row['status'] == 5) {
                                    ?>
                                        <td>Cancelled</td>
                                    <?php
                                    }
                                    ?>

                                    <td style="color: rgb(26, 192, 247);"><?php echo $row['created_at'] ?></td>

                                    <td class="config">
                                        <a class="btn btn-primary hovertext" style="margin-right: 20px;text-decoration:none;" href="index.php?page=order_detail&id=<?php echo $row['order_id'] ?>" data-hover="Order detail">Details</a>
                                        <?php
                                        if ($row['status'] == 1) {
                                        ?>
                                            <i class="fa fa-solid fa-exclamation fa-2xl"></i>
                                        <?php
                                        }
                                        ?>
                                    </td>
                                </tr>
                        <?php
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <div class="panel-footer">
                <nav aria-label="Page navigation example">
                    <ul class="pagination justify-content-center pagination-lg" style="text-align: center;">
                        <?php
                        if ($current_page > 1) {
                        ?>
                            <li class="page-item"><a class="page-link" href="index.php?page=orders&current_page=<?php echo $current_page - 1 ?><?php if(isset($query)){?>&q=<?php echo $query ?><?php } ?>">&laquo;</a></li>
                        <?php
                        }
                        ?>
                        <!-- In số trang -->
                        <?php
                        for ($i = 1; $i <= $totalPage; $i++) {
                        ?>
                            <li class="page-item <?php if ($i == $current_page) {
                                                        echo 'active';
                                                    } ?>"><a class="page-link" href="index.php?page=orders&current_page=<?php echo $i; ?><?php if(isset($query)){?>&q=<?php echo $query ?><?php } ?>"><?php echo $i; ?></a></li>
                        <?php
                        }
                        ?>
                        <?php
                        if ($current_page < $totalPage) {
                        ?>
                            <li class="page-item"><a class="page-link" href="index.php?page=orders&current_page=<?php echo $current_page + 1 ?><?php if(isset($query)){?>&q=<?php echo $query ?><?php } ?>">&raquo;</a></li>
                        <?php
                        }
                        ?>
                    </ul>
                </nav>
            </div>


        </div>

    </div>
</div>