<?php
include("config.php");

$products = $conn->query("SELECT COUNT(*) AS total FROM products")->fetch_assoc()['total'];

$orders = $conn->query("SELECT COUNT(*) AS total FROM orders")->fetch_assoc()['total'];

$sales = $conn->query("SELECT SUM(total) AS total FROM orders")->fetch_assoc()['total'];

if($sales==""){
    $sales=0;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">

<title>لوحة الإدارة</title>

<style>

body{
    margin:0;
    background:#f7f7f7;
    font-family:Tahoma;
}

header{
    background:#ff6fa5;
    color:white;
    padding:20px;
    text-align:center;
    font-size:30px;
}

.container{
    width:90%;
    margin:auto;
}

.cards{
    display:flex;
    justify-content:space-between;
    flex-wrap:wrap;
    margin-top:30px;
    gap:20px;
}

.card{
    flex:1;
    min-width:250px;
    background:white;
    border-radius:15px;
    padding:25px;
    text-align:center;
    box-shadow:0 4px 10px rgba(0,0,0,.1);
}

.card h2{
    color:#ff6fa5;
    margin:0;
    font-size:40px;
}

.card p{
    font-size:20px;
}

.menu{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    margin-top:40px;
}

.menu a{
    text-decoration:none;
    background:white;
    color:#333;
    padding:25px;
    text-align:center;
    border-radius:15px;
    font-size:22px;
    box-shadow:0 4px 10px rgba(0,0,0,.1);
    transition:.3s;
}

.menu a:hover{
    background:#ff6fa5;
    color:white;
    transform:translateY(-5px);
}

footer{
    text-align:center;
    margin:40px;
    color:#777;
}

</style>

</head>

<body>

<header>

🎨 لوحة إدارة متجر فن ولعب

</header>

<div class="container">

<div class="cards">

<div class="card">

<h2><?php echo $products; ?></h2>

<p>🛍 المنتجات</p>

</div>

<div class="card">

<h2><?php echo $orders; ?></h2>

<p>📦 الطلبات</p>

</div>

<div class="card">

<h2><?php echo $sales; ?></h2>

<p>💰 إجمالي المبيعات</p>

</div>

</div>

<div class="menu">

<a href="admin_products.php">
🛍 إدارة المنتجات
</a>

<a href="admin_orders.php">
📦 إدارة الطلبات
</a>

<a href="add_product.php">
➕ إضافة منتج
</a>

<a href="index.php">
🏠 عرض المتجر
</a>

</div>

</div>

<footer>

جميع الحقوق محفوظة © فن ولعب

</footer>

</body>

</html>