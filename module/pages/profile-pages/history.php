<?php
$conn = initConnection();
$limit = 5; //Số bản ghi trên 1 trang
$idd = $_SESSION['customer_logged']['customer_id'];

//lấy tổng số bản ghi của orders
$sqlTotalRecord = "SELECT * FROM orders WHERE customer_id = $idd";
$queryTotalRecord = mysqli_query($conn, $sqlTotalRecord);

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

$sqlALLorders = "SELECT * FROM orders WHERE customer_id = $idd ORDER BY status ASC, created_at DESC LIMIT $start,$limit";
$queryALLorders = mysqli_query($conn, $sqlALLorders);

?>
<div class="over-user" style="text-align: center;padding:40px 0;">
    <h1>Order history</h1>
</div>
<table class="table tablet" style="color: white;">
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

                    <?php
                        if($row['status'] != 5) {
                    ?>
                    <td class="config">
                        <a class="btn btn-primary hovertext" style="margin-right: 20px;text-decoration:none;" href="index.php?page=customer-profile&mini_page=order-detail&id=<?php echo $row['order_id'] ?>" data-hover="Order detail">Details</a>
                    </td>
                    <?php } ?>
                </tr>
        <?php
            }
        }
        ?>
    </tbody>
</table>
<div class="panel-footer">
    <nav aria-label="Page navigation example">
        <ul class="pagination justify-content-center pagination-lg" style="text-align: center;">
            <?php
            if ($current_page > 1) {
            ?>
                <li class="page-item"><a class="page-link" href="index.php?page=customer-profile&mini_page=history&current_page=<?php echo $current_page - 1 ?><?php if (isset($query)) { ?>&q=<?php echo $query ?><?php } ?>">&laquo;</a></li>
            <?php
            }
            ?>
            <!-- In số trang -->
            <?php
            for ($i = 1; $i <= $totalPage; $i++) {
            ?>
                <li class="page-item <?php if ($i == $current_page) {
                                            echo 'active';
                                        } ?>"><a class="page-link" href="index.php?page=customer-profile&mini_page=history&current_page=<?php echo $i; ?><?php if (isset($query)) { ?>&q=<?php echo $query ?><?php } ?>"><?php echo $i; ?></a></li>
            <?php
            }
            ?>
            <?php
            if ($current_page < $totalPage) {
            ?>
                <li class="page-item"><a class="page-link" href="index.php?page=customer-profile&mini_page=history&current_page=<?php echo $current_page + 1 ?><?php if (isset($query)) { ?>&q=<?php echo $query ?><?php } ?>">&raquo;</a></li>
            <?php
            }
            ?>
        </ul>
    </nav>
</div>