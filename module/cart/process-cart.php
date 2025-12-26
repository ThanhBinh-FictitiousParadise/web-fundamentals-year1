<?php
if (isset($_GET['a'])) {
    $action = $_GET['a'];
    switch ($action) {
        case 'add';
            addToCart();
            break;
            case 'update';
            updateCart();
            break;
            case 'delete';
            deleteCart();
            break;
            case 'checkout';
            checkout();
            break;
    }
} else {
    header("location:index.php?page=cart");
}

//Thêm giỏ hàng
function addToCart()
{
    // echo " Thêm vào giỏ hàng ";
    if (isset($_GET['prd_id'])) {
        $prd_id = $_GET['prd_id'];
        if (isset($_SESSION['cart'][$prd_id])) {
            //Sản phẩm có id là prd_id đã tồn tại trong giỏ
            //tăng số lg sp ấy trong giỏ hàng lên 1
            $_SESSION['cart'][$prd_id]['qty']++;
        } else {
            //Sản phẩm chưa tồn tại
            //Thực hiện thêm sản phẩm
            $conn = initConnection();
            $sqlPrd = "SELECT * FROM products WHERE prd_id = $prd_id";
            $queryPrd = mysqli_query($conn, $sqlPrd);
            $product = mysqli_fetch_assoc($queryPrd);

            $_SESSION['cart'][$prd_id] = [
                'price' => $product['prd_price'],
                'qty' => 1,
                'sale' => $product['sales']
            ];
        }
    }
    header("location:index.php?page=cart");
}

//Cập nhập giỏ hàng
function updateCart(){
    foreach ($_POST['quantity'] as $prdId => $qty) {
        $_SESSION['cart'][$prdId]['qty'] = $qty;
    }
    header("location:index.php?page=cart");
}

//Xóa sản phẩm trong giỏ hàng
function deleteCart(){
    if(isset($_GET['prd_id'])){
        $prdId = $_GET['prd_id'];
        unset($_SESSION['cart'][$prdId]);

        if(empty($_SESSION['cart'])){
            unset($_SESSION['cart']);
        }            
        header("location:index.php?page=cart");            

    }else{
        header("location:index.php?page=cart");
    }
}

function checkout(){
    $total = $_SESSION['total_price'];
    //Them vao order
    $receiverName = $_POST['name'];
    $receiverPhone = $_POST['phone'];
    $receiverMail = $_POST['mail'];
    $receiverAdress = $_POST['adress'];
    $customerId = $_SESSION['customer_logged']['customer_id'];
    $status = 1;
    $sqlOrder = "INSERT INTO orders(receiver_name,receiver_phone,receiver_mail,receiver_address,customer_id,status,total)
    VALUES ('$receiverName','$receiverPhone','$receiverMail','$receiverAdress','$customerId','$status','$total')";
    $conn = initconnection();
    mysqli_query($conn,$sqlOrder);
    $lastInsertedId = mysqli_insert_id($conn);
    foreach($_SESSION['cart'] as $prdId => $value) {
        $landy = $_SESSION['cart'][$prdId]['sale'];
        if($landy == 0) {
            $price = $_SESSION['cart'][$prdId]['price'];
        }else {
            $price = ($_SESSION['cart'][$prdId]['price'] - ($_SESSION['cart'][$prdId]['price'] * ($landy / 100)));
        }
        $qty = $_SESSION['cart'][$prdId]['qty'];
        $sqlDetailOrder = "INSERT INTO order_detail(order_id,prd_id,quantity,order_price) VALUES ('$lastInsertedId','$prdId','$qty','$price')";
        mysqli_query($conn,$sqlDetailOrder);
    }
    unset($_SESSION['cart']);
    unset($_SESSION['total_price']);
    header("location:index.php?page=success");
}

?>