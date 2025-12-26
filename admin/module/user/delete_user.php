<?php
$conn = initConnection();
if ($_SESSION['user_logged']['level'] == 2) {
    $id = $_GET['id'];
        $sqlDeleteUser = "SELECT * FROM users WHERE user_id = $id";
        $queryDeleteUser = mysqli_query($conn, $sqlDeleteUser);   
        $userLevel =  mysqli_fetch_assoc($queryDeleteUser);
    if ($userLevel['level'] < 2) {
        if (mysqli_num_rows($queryDeleteUser) > 0) {
            $sqlUpdateUser = "UPDATE users SET isDeleted = 1 WHERE user_id = $id";
            mysqli_query($conn, $sqlUpdateUser);
            header("location:index.php?page=user&id=$id");
        }
    } else {
        header("location:index.php?page=product");
    }
} else {
    header("location:index.php?page=product");
}
?>
<!-- SOFT DELETE LOL -->