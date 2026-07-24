<?php
include("config.php");
// تغيير حالة الطلب
if(isset($_GET['done'])){

    $id = (int)$_GET['done'];

    $conn->query("UPDATE orders SET status='تم الشحن' WHERE id=$id");

    header("Location: admin_orders.php");
    exit;
}

// حذف الطلب
if(isset($_GET['delete'])){

    $id = (int)$_GET['delete'];

    $conn->query("DELETE FROM orders WHERE id=$id");

    header("Location: admin_orders.php");
    exit;
}

$result = $conn->query("SELECT * FROM orders ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">

<title>لوحة الطلبات</title>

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

table{
    width:100%;
    border-collapse:collapse;
    background:white;
}

th,td{
    border:1px solid #ddd;
    padding:12px;
    text-align:center;
}

th{
    background:#ff6fa5;
    color:white;
}

tr:nth-child(even){
    background:#fafafa;
}

.status{
    font-weight:bold;
}

</style>

</head>

<body>

<h1>
📦 الطلبات
</h1>

<table>

<tr>

<th>#</th>

<th>الاسم</th>

<th>الهاتف</th>

<th>العنوان</th>

<th>المحافظة</th>

<th>الإجمالي</th>

<th>الحالة</th>

<th>التاريخ</th>

<th>التحكم</th>

</tr>

<?php

while($row=$result->fetch_assoc()){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['customer_name']; ?></td>

<td><?php echo $row['phone']; ?></td>

<td><?php echo $row['address']; ?></td>

<td><?php echo $row['governorate']; ?></td>

<td><?php echo $row['total']; ?> جنيه</td>

<td class="status">
<?php echo $row['status']; ?>
</td>

<td><?php echo $row['created_at']; ?></td>

<td>

<?php
if($row['status']!="تم الشحن"){
?>

<a href="?done=<?php echo $row['id']; ?>">
<button>✔ تم الشحن</button>
</a>

<?php
}
?>

<a href="?delete=<?php echo $row['id']; ?>"
onclick="return confirm('هل تريد حذف الطلب؟')">

<button style="background:red;color:white;">
🗑 حذف
</button>

</a>

</td>

<td><?php echo $row['created_at']; ?></td>

</tr>

<?php
}
?>

</table>
</body>

</html>