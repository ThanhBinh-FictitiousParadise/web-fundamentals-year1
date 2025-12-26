<?php
    if(isset($_GET['id'])) {
        $conn = initConnection();
        $prdId = $_GET['id'];
        $userId = $_SESSION['customer_logged']['customer_id'];
        
        $sqlRemoveWish = "DELETE FROM wish_list WHERE prd_id = '$prdId' AND customer_id = '$userId' ";
        mysqli_query($conn,$sqlRemoveWish);

        header("location:index.php?page=product-detail&id=$prdId");
    }else {
        header("location:index.php");
    }
?>
<div></div>