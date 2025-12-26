<?php
$conn = initConnection();
$limit = 5; //Số bản ghi trên 1 trang



//lấy tổng số bản ghi của user
$sqlTotalRecord = "SELECT * FROM notice WHERE isDeleted = 0";
$queryTotalRecord = mysqli_query($conn, $sqlTotalRecord);



$totalRecord = mysqli_num_rows($queryTotalRecord); //Tổng số bản ghi trong total user   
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


$sqlALLproduct = "SELECT * FROM notice WHERE isDeleted = 0 ORDER BY notice_status ASC, created_at DESC LIMIT $start,$limit";
$queryALLproduct = mysqli_query($conn, $sqlALLproduct);

if (isset($_POST['sbm'])) {
    $status = $_POST['status'];
    $no = $_POST['notice_no'];
    $sqlChangeState = "UPDATE notice SET
        notice_status = '$status' WHERE notice_no = $no";
    mysqli_query($conn,$sqlChangeState);
    header("location:index.php?page=notice");
}

?>


<div class="col-10" id="col2" style="overflow: hidden;">
    <div>
        <ul class="breadcrumb">
            <li><a class="fa-solid fa-house fa-sm house" name="home" style="color: #2868d7;" href="#"></a></li>
            <li><a class="crumbs" href="index.php?page=product">Product</a></li>
        </ul>
        <div class="container fadeload">
            <h1 style="text-align: center;">NOTICES</h1>

            <?php
            while ($noti = mysqli_fetch_assoc($queryALLproduct)) {
            ?>

                <div class="<?php if($noti['notice_status'] == 1) { echo "noticecard"; }else if($noti['notice_status'] == 2) { echo "noticecard2";} ?>">
                    <div>

                        <div>
                            <div class="fonty">Notice type: <?php if ($noti['notice_type'] == 1) echo "Forgot password" ?></div>
                            <div class="fonty notitext">Notice info: <?php echo $noti['notice_detail'] ?></div>
                            <div class="fonty notitext">Notice status:
                                <?php
                                if ($noti['notice_status'] == 1) {
                                    echo "Pending";
                                } else if ($noti['notice_status'] == 2) {
                                    echo "Task taken";
                                } else if ($noti['notice_status'] == 3) {
                                    echo "Closed";
                                }
                                ?>
                            </div>
                        </div>

                        <form role="form" method="post">
                            <div class="form-group">
                                <label>Status change:</label>
                                <select name="status" class="form-select" aria-label="Default select example" style="width: 200px;">
                                    <option selected value="<?php echo $noti['notice_status'] ?>">
                                        <?php
                                        if ($noti['notice_status'] == 1) {
                                            echo "Pending";
                                        } else if ($noti['notice_status'] == 2) {
                                            echo "Task taken";
                                        } else if ($noti['notice_status'] == 3) {
                                            echo "Closed";
                                        }
                                        ?>
                                    </option>
                                    <option value="1">Pending</option>
                                    <option value="2">Task taken</option>
                                    <option value="3">Closed</option>
                                </select>
                            </div>
                            <input type="hidden" name="notice_no" value="<?php echo $noti['notice_no'] ?>">
                            <div style="margin: 20px; margin-left:800px">
                                <button name="sbm" type="submit" class="btn btn-success" style="height: 40px; width: 80px;">Submit</button>
                            </div>
                        </form>

                    </div>

                </div>

            <?php
            }
            ?>

            <div class="panel-footer">
                <nav aria-label="Page navigation example">
                    <ul class="pagination justify-content-center pagination-lg" style="text-align: center;">
                        <?php
                        if ($current_page > 1) {
                        ?>
                            <li class="page-item"><a class="page-link" href="index.php?page=notice&current_page=<?php echo $current_page - 1 ?><?php if (isset($query)) { ?>&q=<?php echo $query ?><?php } ?>">&laquo;</a></li>
                        <?php
                        }
                        ?>
                        <!-- In số trang -->
                        <?php
                        for ($i = 1; $i <= $totalPage; $i++) {
                        ?>
                            <li class="page-item <?php if ($i == $current_page) {
                                                        echo 'active';
                                                    } ?>"><a class="page-link" href="index.php?page=notice&current_page=<?php echo $i; ?><?php if (isset($query)) { ?>&q=<?php echo $query ?><?php } ?>"><?php echo $i; ?></a></li>
                        <?php
                        }
                        ?>
                        <?php
                        if ($current_page < $totalPage) {
                        ?>
                            <li class="page-item"><a class="page-link" href="index.php?page=notice&current_page=<?php echo $current_page + 1 ?><?php if (isset($query)) { ?>&q=<?php echo $query ?><?php } ?>">&raquo;</a></li>
                        <?php
                        }
                        ?>
                    </ul>
                </nav>
            </div>

        </div>

    </div>
</div>