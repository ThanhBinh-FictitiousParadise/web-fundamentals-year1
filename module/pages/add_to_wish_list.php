<?php
    if(isset($_GET['id'])) {
        $conn = initConnection();
        $prdId = $_GET['id'];
        $userId = $_SESSION['customer_logged']['customer_id'];
        
        $sqlAddWish = "INSERT INTO wish_list(prd_id,customer_id) VALUES ('$prdId','$userId')";
        mysqli_query($conn,$sqlAddWish);

        header("location:index.php?page=product-detail&id=$prdId");
    }else {
        header("location:index.php");
    }
?>
<div></div>