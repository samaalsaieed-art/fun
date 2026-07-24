<?php
include("config.php");

// حذف منتج
if(isset($_GET['delete'])){

    $id = (int)$_GET['delete'];

    $conn->query("DELETE FROM products WHERE id=$id");

    header("Location: admin_products.php");
    exit;
}

$result = $conn->query("SELECT * FROM products ORDER BY id DESC");

?>

<!DOCTYPE html>

<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">

<title>إدارة المنتجات</title>

<style>

body{
    font-family:Tahoma;
    background:#fff8f4;
    margin:20px;
}

h1{
    text-align:center;
    color:#ff4f91;
}

.top{
    text-align:center;
    margin-bottom:20px;
}

.addBtn{
    background:#28a745;
    color:white;
    padding:12px 20px;
    text-decoration:none;
    border-radius:10px;
}

table{

width:100%;

border-collapse:collapse;

background:white;

}

th,td{

padding:12px;

border:1px solid #ddd;

text-align:center;

}

th{

background:#ff6fa5;

color:white;

}

img{

width:70px;

height:70px;

object-fit:cover;

border-radius:10px;

}

button{

padding:8px 15px;

border:none;

border-radius:8px;

cursor:pointer;

color:white;

}

.edit{

background:#2196F3;

}

.delete{

background:red;

}

</style>

</head>

<body>

<h1>🛍 إدارة المنتجات</h1>
<div style="text-align:center;margin-bottom:20px;">

<a href="admin_orders.php">
📦 الطلبات
</a>

|

<a href="logout.php" style="color:red;">
🚪 تسجيل خروج
</a>

</div>
<div class="top">

<a class="addBtn" href="add_product.php">

➕ إضافة منتج جديد

</a>

</div>

<table>

<tr>

<th>الصورة</th>

<th>الاسم</th>

<th>السعر</th>

<th>القسم</th>

<th>الكمية</th>

<th>التحكم</th>

</tr>

<?php

while($row=$result->fetch_assoc()){

?>

<tr>

<td>

<img src="uploads/<?php echo $row['image']; ?>">

</td>

<td>

<?php echo $row['name']; ?>

</td>

<td>

<?php echo $row['price']; ?> جنيه

</td>

<td>

<?php echo $row['category']; ?>

</td>

<td>

<?php echo $row['quantity']; ?>

</td>

<td>

<a href="edit_product.php?id=<?php echo $row['id']; ?>">

<button class="edit">

✏ تعديل

</button>

</a>

<a href="?delete=<?php echo $row['id']; ?>"

onclick="return confirm('هل تريد حذف المنتج؟')">

<button class="delete">

🗑 حذف

</button>

</a>

</td>

</tr>

<?php
}
?>

</table>
</body>

</html>