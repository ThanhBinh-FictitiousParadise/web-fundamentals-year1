<?php
$conn = initConnection();
$limit = 3; //Số bản ghi trên 1 trang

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
        $arrayme[] = "username LIKE '%$me%'";
    }
    $str = " " . implode(' or ', $arrayme) . " ";
} else {
    $str = null;
}

if ($str != null) {
    //lấy tổng số bản ghi của user
    $sqlTotalRecord = "SELECT user_id FROM users WHERE $str";
    $queryTotalRecord = mysqli_query($conn, $sqlTotalRecord);
} else {
    //lấy tổng số bản ghi của user
    $sqlTotalRecord = "SELECT user_id FROM users";
    $queryTotalRecord = mysqli_query($conn, $sqlTotalRecord);
}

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

if ($str != 0) {
    $sqlALLuser = "SELECT * FROM users WHERE isDeleted = 0 AND $str LIMIT $start,$limit";
    $queryALLuser = mysqli_query($conn, $sqlALLuser);
} else {
    $sqlALLuser = "SELECT * FROM users WHERE isDeleted = 0 LIMIT $start,$limit";
    $queryALLuser = mysqli_query($conn, $sqlALLuser);
}

?>

<div class="col-10" id="col2" style="overflow: hidden;">
    <div>
        <ul class="breadcrumb">
            <li><a class="fa-solid fa-house fa-sm house" name="home" style="color: #2868d7;" href="index.html"></a></li>
            <li><a class="crumbs" href="#">Users</a></li>

        </ul>

        <div class="container fadeload">
            <h1 style="text-align: center;">USERS</h1>
            <div id="adder">
                <h3 style="color: white;">Users list</h3>
            </div>

            <div id="addercontent">

                <div class="row">
                    <div class="col-6">
                        <a class="btn shadow dabtn" href="index.php?page=add_user"><i class="fa fa-duotone fa-plus fa-sm" style="color: white;"></i>&nbsp;add user</a>
                    </div>
                    <div class="col-6">
                        <form method="POST" class="d-flex align-items-center flex-nowrap" style="width: 200px; margin-left: 255px;">
                            <input class="form-control mt-3" type="search" name="q" placeholder="search username" aria-label="Search">
                            <button class="btn mt-3" type="submit"> <i class="fa fa-search mag-glass" style="color:black;"></i></button>
                        </form>
                    </div>

                </div>

                <table class="table table-dark daTable shadow" style="color: white;">

                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">User name</th>
                            <th scope="col">User email</th>
                            <th scope="col">Joined date</th>
                            <th scope="col">Authority</th>
                            <th scope="col" class="config">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (mysqli_num_rows($queryALLuser) > 0) {
                            while ($row = mysqli_fetch_assoc($queryALLuser)) {
                        ?>
                                <tr>
                                    <th scope="row"><?php echo $row['user_id']; ?></th>
                                    <td><?php echo $row['username']; ?></td>
                                    <td><?php echo $row['email']; ?></td>
                                    <td><?php echo $row['created_at']; ?></td>

                                    <td>
                                        <?php if ($row['level'] == 2) {
                                            echo '<span class = "label label-danger" style="color:red;"> Admin </span> ';
                                        } else if ($row['level'] == 1) {
                                            echo '<span class = "label label-primary"> Member </span> ';
                                        }
                                        ?>
                                    </td>

                                    <?php
                                    $id = $_SESSION['user_logged']['user_id'];
                                    if ($id == 1) {
                                    ?>

                                        <td scope="row" class="config">
                                            <a class="btn btn-success hovertext" href="index.php?page=edit_user&id=<?php echo $row['user_id'] ?>" style="margin-right: 20px;" data-hover="Edit user"><i class="fa-solid fa-pen fa-lg"></i></a>

                                            <a id="<?php echo $row['user_id'] ?>" class="btn btn-danger hovertext modal-btn modalBtn" data-hover="Delete user"><i class="fa-sharp fa-solid fa-x fa-lg"></i></a>

                                        </td>
                                    <?php } else { ?>
                                        <td scope="row">You dont have Authority</td>
                                    <?php
                                    }
                                    ?>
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
                            <li class="page-item"><a class="page-link" href="index.php?page=user&current_page=<?php echo $current_page - 1 ?><?php if (isset($query)) { ?>&q=<?php echo $query ?><?php } ?>">&laquo;</a></li>
                        <?php
                        }
                        ?>
                        <!-- In số trang -->
                        <?php
                        for ($i = 1; $i <= $totalPage; $i++) {
                        ?>
                            <li class="page-item <?php if ($i == $current_page) {
                                                        echo 'active';
                                                    } ?>"><a class="page-link" href="index.php?page=user&current_page=<?php echo $i; ?><?php if (isset($query)) { ?>&q=<?php echo $query ?><?php } ?>"><?php echo $i; ?></a></li>
                        <?php
                        }
                        ?>
                        <?php
                        if ($current_page < $totalPage) {
                        ?>
                            <li class="page-item"><a class="page-link" href="index.php?page=user&current_page=<?php echo $current_page + 1 ?><?php if (isset($query)) { ?>&q=<?php echo $query ?><?php } ?>">&raquo;</a></li>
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
                        <span style="padding-left: 550px;">
                            <a data-glf-cuid="06a81907-5b80-4290-9392-2c3b0b166ca8" data-glf-ruid="d4d87ac8-e97e-4fcf-a1bb-c8611f57c680" id="cunny" style="margin-right:20px" class="buttonConfirm" type="button">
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
</div>