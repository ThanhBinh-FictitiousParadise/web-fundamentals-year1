<?php
    $conn = initConnection();
    $id = $_GET['id'];
    // $sqlDeleteImage = "SELECT * FROM prd_images WHERE img_id = '$id'";
    // $queryDeleteImage = mysqli_query($conn, $sqlDeleteImage);  
    $sqlUpdateImage = "DELETE FROM prd_images WHERE  img_id = '$id'";
    mysqli_query($conn, $sqlUpdateImage);
    header("location:index.php?page=product");
?>