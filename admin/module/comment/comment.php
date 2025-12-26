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
        $arrayme[] = "customers.username LIKE '%$me%'";
    }
    $str = " " . implode(' or ', $arrayme) . " ";
} else {
    $str = null;
}

if ($str != null) {
    $sqlGetComment = "SELECT * FROM customer_comments INNER JOIN customers ON customer_comments.customer_id = customers.customer_id WHERE customer_comments.isDeleted = 0 AND $str";
    $queryGetComment = mysqli_query($conn, $sqlGetComment);
} else {
    $sqlGetComment = "SELECT * FROM customer_comments INNER JOIN customers ON customer_comments.customer_id = customers.customer_id WHERE customer_comments.isDeleted = 0";
    $queryGetComment = mysqli_query($conn, $sqlGetComment);
}


$totalRecord = mysqli_num_rows($queryGetComment); //Tổng số bản ghi trong total comment   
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

if ($str != null) {
    $sqlGetComment = "SELECT * FROM customer_comments INNER JOIN customers ON customer_comments.customer_id = customers.customer_id WHERE customer_comments.isDeleted = 0 AND $str ORDER BY customer_comments.created_at DESC LIMIT $start,$limit";
    $queryGetComment = mysqli_query($conn, $sqlGetComment);
} else {
    $sqlGetComment = "SELECT * FROM customer_comments INNER JOIN customers ON customer_comments.customer_id = customers.customer_id WHERE customer_comments.isDeleted = 0 ORDER BY customer_comments.created_at DESC LIMIT $start,$limit";
    $queryGetComment = mysqli_query($conn, $sqlGetComment);
}


?>
<div class="col-10" id="col2" style="overflow-x:hidden">
    <div class="container fadeload">
        <div>
            <ul class="breadcrumb">
                <li><a class="fa-solid fa-house fa-sm house" name="home" style="color: #2868d7;" href="index.html"></a></li>
                <li><a class="crumbs" href="#">Comments</a></li>

            </ul>
            <div class="container">
                <h1 style="text-align: center;">Comments</h1>
                <div id="adder">
                    <h3 style="color: white;">Comments list</h3>
                </div>
                <div id="addercontent">
                    <div class="row">
                        <div class="col-6">

                        </div>
                        <div class="col-6">
                            <form method="POST" class="d-flex align-items-center flex-nowrap" style="width: 200px; margin-left: 255px;">
                                <input class="form-control mt-3" type="search" name="q" placeholder="search on username" aria-label="Search">
                                <button class="btn mt-3" type="submit"> <i class="fa fa-search mag-glass" style="color:black;"></i></button>
                            </form>
                        </div>
                    </div>

                    <table class="table table-dark daTable shadow" style="color: white;">
                        <thead>
                            <tr>
                                <th scope="col">Comment no.</th>
                                <th scope="col">Comment on book</th>
                                <th scope="col">Customer ID</th>
                                <th scope="col">Customer name</th>
                                <th scope="col">Customer email</th>
                                <th scope="col">Commment</th>
                                <th scope="col" class="config">Config</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php
                            if (mysqli_num_rows($queryGetComment) > 0) {
                                while ($com = mysqli_fetch_assoc($queryGetComment)) {
                                    $idd = $com['comment_id'];
                            ?>
                                    <tr>
                                        <td scope="row"><?php echo $idd ?></td>
                                        <?php
                                        $sqlGetProduct = "SELECT * FROM prd_com INNER JOIN products ON prd_com.prd_id = products.prd_id WHERE prd_com.comment_id = $idd";
                                        $queryGetProduct = mysqli_query($conn, $sqlGetProduct);
                                        $prd = mysqli_fetch_assoc($queryGetProduct);
                                        ?>
                                        <td scope="row"><?php echo $prd['prd_name'] ?></td>
                                        <td scope="row"><?php echo $com['customer_id'] ?></td>
                                        <td><?php echo $com['username'] ?></td>
                                        <td><?php echo $com['email'] ?></td>
                                        <td><?php echo $com['customer_comment'] ?></td>
                                        <td class="config">
                                            <a class="btn btn-success hovertext" href="index.php?page=edit_comment&id=<?php echo $com['comment_id'] ?>" style="margin-right: 20px;" data-hover="Edit customer comment"><i class="fa-solid fa-pen fa-lg"></i></a>

                                            <a id="<?php echo $com['comment_id'] ?>" class="btn btn-danger hovertext modal-btn modalBtnCommunist" data-hover="Delete comment"><i class="fa-sharp fa-solid fa-x fa-lg"></i></a>
                                        </td>
                                    </tr>
                            <?php
                                }
                            }
                            ?>

                        </tbody>
                    </table>

                </div>
            </div>

        </div>

        <div class="panel-footer">
            <nav aria-label="Page navigation example">
                <ul class="pagination justify-content-center pagination-lg" style="text-align: center;">
                    <?php
                    if ($current_page > 1) {
                    ?>
                        <li class="page-item"><a class="page-link" href="index.php?page=comment&current_page=<?php echo $current_page - 1 ?><?php if (isset($query)) { ?>&q=<?php echo $query ?><?php } ?>">&laquo;</a></li>
                    <?php
                    }
                    ?>
                    <!-- In số trang -->
                    <?php
                    for ($i = 1; $i <= $totalPage; $i++) {
                    ?>
                        <li class="page-item <?php if ($i == $current_page) {
                                                    echo 'active';
                                                } ?>"><a class="page-link" href="index.php?page=comment&current_page=<?php echo $i; ?><?php if (isset($query)) { ?>&q=<?php echo $query ?><?php } ?>"><?php echo $i; ?></a></li>
                    <?php
                    }
                    ?>
                    <?php
                    if ($current_page < $totalPage) {
                    ?>
                        <li class="page-item"><a class="page-link" href="index.php?page=comment&current_page=<?php echo $current_page + 1 ?><?php if (isset($query)) { ?>&q=<?php echo $query ?><?php } ?>">&raquo;</a></li>
                    <?php
                    }
                    ?>
                </ul>
            </nav>
        </div>
        <!-- The Modal -->

        <div id="simpleModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <span class="closeBtn">&times;</span>
                    <h2>Please Read!</h2>
                </div>
                <div class="modal-body">
                    <p>Deleting an user:</p>
                    <p>
                        By clicking the delete button, you're deleting an existing user availvable, before proceeding, make sure you've inform the user about the deletion.
                    <p>PLEASE NOTE: This action can be reverse back by going to the trash bin and restore, but please note that after 30days the information about the user will dissapear forever!
                        <br>Thank you for your business!
                    </p>
                    <span style="padding-left: 500px;">
                        <a data-glf-cuid="06a81907-5b80-4290-9392-2c3b0b166ca8" data-glf-ruid="d4d87ac8-e97e-4fcf-a1bb-c8611f57c680" id="communist" style="margin-right:20px" class="buttonConfirm" type="button">
                            DELETE
                        </a>
                        <a data-glf-cuid="06a81907-5b80-4290-9392-2c3b0b166ca8" data-glf-ruid="d4d87ac8-e97e-4fcf-a1bb-c8611f57c680"><button class="buttonConfirm" onclick="closeModal()">BACK</button></a>
                    </span>
                </div>
                <div class="modal-footer">

                </div>
            </div>
        </div>
    </div>
</div>