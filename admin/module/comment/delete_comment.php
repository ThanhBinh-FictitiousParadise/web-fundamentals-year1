<?php
$conn = initConnection();
$id = $_GET['id'];
$sqlDeleteUser = "SELECT * FROM customer_comments WHERE comment_id = $id";
$queryDeleteUser = mysqli_query($conn, $sqlDeleteUser);
$userLevel =  mysqli_fetch_assoc($queryDeleteUser);

if (mysqli_num_rows($queryDeleteUser) > 0) {
    $sqlUpdateUser = "UPDATE customer_comments SET isDeleted = 1 WHERE comment_id = $id";
    mysqli_query($conn, $sqlUpdateUser);
    header("location:index.php?page=comment");
}

?>
<!-- SOFT DELETE LOL -->