<?php
$conn = initConnection();
$id = $_GET['id'];
$sqlDeleteUser = "SELECT * FROM customers WHERE customer_id = $id";
$queryDeleteUser = mysqli_query($conn, $sqlDeleteUser);
$userLevel =  mysqli_fetch_assoc($queryDeleteUser);

if (mysqli_num_rows($queryDeleteUser) > 0) {
    $sqlUpdateUser = "UPDATE customers SET isDeleted = 1 WHERE customer_id = $id";
    mysqli_query($conn, $sqlUpdateUser);
    header("location:index.php?page=customer&id=$id");
}

?>
<!-- SOFT DELETE LOL -->