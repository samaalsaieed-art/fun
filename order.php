<?php
include("config.php");

$id = (int)$_GET['id'];

$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();


if(isset($_POST['order'])){

    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $quantity = $_POST['quantity'];

    $total = $product['price'] * $quantity;

    $sql = "INSERT INTO orders
    (product_id, customer_name, phone, address, quantity, total)
    VALUES
    ('$id','$name','$phone','$address','$quantity','$total')";

    if($conn->query($sql)){
        echo "تم إرسال الطلب بنجاح ❤️";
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
<title>طلب المنتج</title>

<style>
body{
font-family:Tahoma;
background:#fff8f4;
}

.box{
width:400px;
margin:40px auto;
background:white;
padding:20px;
border-radius:20px;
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
padding:12px;
background:#ff4f91;
color:white;
border:0;
border-radius:10px;
font-size:18px;
}
</style>

</head>

<body>

<div class="box">

<h2>
طلب: <?php echo $product['name']; ?>
</h2>

<p>
السعر: <?php echo $product['price']; ?> جنيه
</p>

<form method="POST">

<input type="text" name="name" placeholder="الاسم" required>

<input type="text" name="phone" placeholder="رقم الهاتف" required>

<textarea name="address" placeholder="العنوان" required></textarea>

<input type="number" name="quantity" value="1" min="1" required>

<button name="order">
تأكيد الطلب
</button>

</form>

</div>

</body>
</html>