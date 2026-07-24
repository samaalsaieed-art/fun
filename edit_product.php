<?php
include("config.php");

$id = (int)$_GET['id'];

$result = $conn->query("SELECT * FROM products WHERE id=$id");

$product = $result->fetch_assoc();

if(isset($_POST['update'])){

    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];

    $sql = "UPDATE products SET
            name='$name',
            description='$description',
            price='$price',
            category='$category',
            quantity='$quantity'
            WHERE id=$id";

    if($conn->query($sql)){
        header("Location: admin_products.php");
        exit;
    }else{
        echo "حدث خطأ";
    }
}
?>

<!DOCTYPE html>

<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">

<title>تعديل المنتج</title>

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
    box-shadow:0 0 10px rgba(0,0,0,.2);
}

h2{
    text-align:center;
    color:#ff4f91;
}

input,textarea{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:10px;
    box-sizing:border-box;
}

button{
    width:100%;
    padding:14px;
    background:#2196F3;
    color:white;
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-size:18px;
}

button:hover{
    background:#0b7dda;
}

</style>

</head>

<body>

<div class="box">

<h2>✏ تعديل المنتج</h2>

<form method="POST">

<input
type="text"
name="name"
value="<?php echo $product['name']; ?>"
required>

<textarea
name="description"
required><?php echo $product['description']; ?></textarea>

<input
type="number"
step="0.01"
name="price"
value="<?php echo $product['price']; ?>"
required>
<input
type="text"
name="category"
value="<?php echo $product['category']; ?>"
required>

<input
type="number"
name="quantity"
value="<?php echo $product['quantity']; ?>"
required>

<button
type="submit"
name="update">

💾 حفظ التعديلات

</button>

</form>

<br>

<div style="text-align:center;">

<a href="admin_products.php">

⬅ الرجوع لإدارة المنتجات

</a>

</div>

</div>

</body>

</html>