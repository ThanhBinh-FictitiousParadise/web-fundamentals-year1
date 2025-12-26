<?php
    define('DB_HOST', 'localhost');
    define('DB_USERNAME','root');
    define('DB_PASSWORD','');
    define('DB_NAME','projectbabel');

    $conn = null;
    /**
     * function: initConnection()
     * desc: khoi tao ket noi den CSDL
     * @param
     * result: conn
     */
    function initConnection() {
        global $conn;
        $conn = mysqli_connect(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
        if(!$conn) {
            die("Connection failed" + mysqli_connect_error());
        }else{
            mysqli_set_charset($conn, 'UTF8'); //hien thi tieng viet
        }
        return $conn;
    }


    function closeConnection() {
        global $conn;
        if($conn) {
        mysqli_close($conn);
        }
    }

?>