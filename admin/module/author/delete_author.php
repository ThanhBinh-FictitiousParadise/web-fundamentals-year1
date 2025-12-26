<?php
$conn = initConnection();
    $id = $_GET['id'];
        $sqlDeleteAuthor = "SELECT * FROM author WHERE author_id = $id";
        $queryDeleteAuthor = mysqli_query($conn, $sqlDeleteAuthor);   

        if (mysqli_num_rows($queryDeleteAuthor) > 0) {
            $sqlUpdateAuthor = "UPDATE author SET isDeleted = 1 WHERE author_id = $id";
            mysqli_query($conn, $sqlUpdateAuthor);
            header("location:index.php?page=author");        
        }
?>
<!-- SOFT DELETE LOL -->