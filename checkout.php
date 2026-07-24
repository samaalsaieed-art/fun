<?php
include("config.php");

$message="";

if(isset($_POST['order'])){

    $customer_name=$_POST['customer_name'];
    $phone=$_POST['phone'];
    $address=$_POST['address'];
    $governorate=$_POST['governorate'];
    $notes=$_POST['notes'];
    $total=$_POST['total'];

    $sql="INSERT INTO orders
    (customer_name,phone,address,governorate,notes,total)
    VALUES
    ('$customer_name','$phone','$address','$governorate','$notes','$total')";

    if($conn->query($sql)){
        $message="✅ تم إرسال الطلب بنجاح";
    }else{
        $message="❌ حدث خطأ: ".$conn->error;
    }

}
?>

<!DOCTYPE html>

<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">

<title>إتمام الطلب</title>

<style>

body{

background:#fff8f4;

font-family:Tahoma;

}

.box{

width:500px;

margin:40px auto;

background:white;

padding:20px;

border-radius:20px;

box-shadow:0 0 15px rgba(0,0,0,.2);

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

font-size:16px;

box-sizing:border-box;

}

button{

width:100%;

padding:14px;

background:#ff6fa5;

color:white;

border:none;

border-radius:10px;

font-size:18px;

cursor:pointer;

}

button:hover{

background:#ff4f91;

}

.success{

color:green;

font-weight:bold;

text-align:center;

margin-bottom:15px;

}

</style>

</head>

<body>

<div class="box">

<h2>📦 إتمام الطلب</h2>

<?php
if($message!=""){
echo "<div class='success'>$message</div>";
}
?>

<form method="POST">

<input
type="text"
name="customer_name"
placeholder="الاسم بالكامل"
required>

<input
type="text"
name="phone"
placeholder="رقم الهاتف"
required>

<input
type="text"
name="address"
placeholder="العنوان"
required>

<input
type="text"
name="governorate"
placeholder="المحافظة"
required>
<textarea
name="notes"
placeholder="ملاحظات (اختياري)"></textarea>

<input
type="hidden"
name="total"
id="totalInput"
value="0">

<h3 id="totalText">
الإجمالي: 0 جنيه
</h3>

<button
type="submit"
name="order">

تأكيد الطلب

</button>

</form>

<br>

<div style="text-align:center;">

<a href="index.php">

⬅ العودة للمتجر

</a>

</div>

</div>

<script>

let cart = JSON.parse(localStorage.getItem("cart")) || [];

let total = 0;

cart.forEach(function(item){

    total += item.price * item.quantity;

});

let totalQty = 0;

cart.forEach(function(item){

    totalQty += parseInt(item.quantity);

});

if(totalQty >= 12){

    total = total - (total * 0.10);

}

document.getElementById("totalText").innerHTML =
"الإجمالي: " + total.toFixed(2) + " جنيه";

document.getElementById("totalInput").value =
total.toFixed(2);

</script>

</body>

</html>