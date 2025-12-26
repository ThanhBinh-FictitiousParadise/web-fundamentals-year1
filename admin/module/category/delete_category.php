<?php
$conn = initConnection();
if ($_SESSION['user_logged']['level'] == 2) {
    $id = $_GET['id'];
        $sqlDeleteCate = "SELECT * FROM categories WHERE cat_id = $id";
        $queryDeleteCate = mysqli_query($conn, $sqlDeleteCate);   
        // $userLevel =  mysqli_fetch_assoc($queryDeleteCate);

        if (mysqli_num_rows($queryDeleteCate) > 0) {
            $sqlUpdateProducts = "UPDATE categories SET isDeleted = 1 WHERE cat_id = $id";
            mysqli_query($conn, $sqlUpdateProducts);
            header("location:index.php?page=category");
        }
    } else {
        header("location:index.php?page=category");
    }

?>
<!-- SOFT DELETE LOL -->