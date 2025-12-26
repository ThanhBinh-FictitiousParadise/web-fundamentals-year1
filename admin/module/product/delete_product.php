<?php
$conn = initConnection();
    $id = $_GET['id'];
        $sqlDeleteProducts = "SELECT * FROM products WHERE prd_id = $id";
        $queryDeleteProducts = mysqli_query($conn, $sqlDeleteProducts);   

        if (mysqli_num_rows($queryDeleteProducts) > 0) {
            $sqlUpdateProducts = "UPDATE products SET isDeleted = 1 WHERE prd_id = $id";
            mysqli_query($conn, $sqlUpdateProducts);
            header("location:index.php?page=product&id=$id");
            
        }

?>
<!-- SOFT DELETE LOL -->