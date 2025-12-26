<?php
    session_start();
    if(isset($_SESSION['customer_logged'])) {
        session_destroy();
        header("location: login.php");
    }

?>