<?php
include("config.php");

if(isset($_POST['add'])){

    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp, "uploads/".$image);

    $sql = "INSERT INTO products
    (name, description, price, image, category, quantity)
    VALUES
    ('$name','$description','$price','$image','$category','$quantity')";

    if($conn->query($sql)){
        header("Location: admin_products.php");
        exit;
    }else{
        echo "حدث خطأ: ".$conn->error;
    }
}

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
<meta charset="UTF-8">
<title>إضافة منتج</title>

<style>
body{
    font-family:Tahoma;
    background:#fff8f4;
}

.box{
    width:500px;
    margin:30px auto;
    background:white;
    padding:20px;
    border-radius:20px;
}

h2{
    text-align:center;
    color:#ff4f91;
}

input,textarea{
    width:100%;
    padding:12px;
    margin:10px 0;
    border-radius:10px;
    border:1px solid #ccc;
    box-sizing:border-box;
}

button{
    width:100%;
    padding:14px;
    background:#28a745;
    color:white;
    border:0;
    border-radius:10px;
    font-size:18px;
}

</style>

</head>

<body>

<div class="box">

<h2>➕ إضافة منتج جديد</h2>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="name" placeholder="اسم المنتج" required>

<textarea name="description" placeholder="وصف المنتج" required></textarea>

<input type="number" step="0.01" name="price" placeholder="السعر" required>

<input type="file" name="image" required>

<input type="text" name="category" placeholder="القسم" required>

<input type="number" name="quantity" placeholder="الكمية" required>

<button type="submit" name="add">
إضافة المنتج
</button>

</form>

</div>

</body>
</html>