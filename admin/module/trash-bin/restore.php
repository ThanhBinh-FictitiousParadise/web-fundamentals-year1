<?php
if (isset($_GET['a'])) {
    $action = $_GET['a'];
    switch ($action) {
        case 'products';
            products();
            break;
        case 'author';
            author();
            break;
        case 'user';
            user();
            break;
        case 'customer';
            customer();
            break;
        case 'category';
            category();
            break;
    }
} else {
    header("location:index.php?page=trash-bin-products");
}

function products()
{
    $conn = initConnection();
    $id = $_GET['id'];
    $sqlDeleteProducts = "SELECT * FROM products WHERE prd_id = $id";
    $queryDeleteProducts = mysqli_query($conn, $sqlDeleteProducts);

    if (mysqli_num_rows($queryDeleteProducts) > 0) {
        $sqlUpdateProducts = "UPDATE products SET isDeleted = 0 WHERE prd_id = $id";
        mysqli_query($conn, $sqlUpdateProducts);
        header("location:index.php?page=product&id=$id");
    }
}

function author()
{

    $conn = initConnection();
    $id = $_GET['id'];
    $sqlDeleteAuthor = "SELECT * FROM author WHERE author_id = $id";
    $queryDeleteAuthor = mysqli_query($conn, $sqlDeleteAuthor);

    if (mysqli_num_rows($queryDeleteAuthor) > 0) {
        $sqlUpdateAuthor = "UPDATE author SET isDeleted = 0 WHERE author_id = $id";
        mysqli_query($conn, $sqlUpdateAuthor);
        header("location:index.php?page=author");
    }
}

function user()
{
}

function category()
{

    $conn = initConnection();
    $id = $_GET['id'];
    $sqlDeleteCate = "SELECT * FROM categories WHERE cat_id = $id";
    $queryDeleteCate = mysqli_query($conn, $sqlDeleteCate);
    // $userLevel =  mysqli_fetch_assoc($queryDeleteCate);

    if (mysqli_num_rows($queryDeleteCate) > 0) {
        $sqlUpdateProducts = "UPDATE categories SET isDeleted = 0 WHERE cat_id = $id";
        mysqli_query($conn, $sqlUpdateProducts);
        header("location:index.php?page=category");
    }
}

function customer()
{

    $conn = initConnection();
    $id = $_GET['id'];
    $sqlDeleteUser = "SELECT * FROM customers WHERE customer_id = $id";
    $queryDeleteUser = mysqli_query($conn, $sqlDeleteUser);
    $userLevel =  mysqli_fetch_assoc($queryDeleteUser);

    if (mysqli_num_rows($queryDeleteUser) > 0) {
        $sqlUpdateUser = "UPDATE customers SET isDeleted = 0 WHERE customer_id = $id";
        mysqli_query($conn, $sqlUpdateUser);
        header("location:index.php?page=customer");
    }
}
