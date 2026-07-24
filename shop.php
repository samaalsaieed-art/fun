<?php
include("config.php");

$result = $conn->query("SELECT * FROM products ORDER BY id DESC");

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
<meta charset="UTF-8">
<title>متجر فن ولعب</title>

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

.products{
    display:flex;
    flex-wrap:wrap;
    gap:20px;
    justify-content:center;
}

.card{
    width:250px;
    background:white;
    padding:15px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 0 10px #ddd;
}

.card img{
    width:200px;
    height:200px;
    object-fit:cover;
    border-radius:10px;
}

.price{
    color:#e91e63;
    font-size:20px;
    font-weight:bold;
}

button{
    background:#ff4f91;
    color:white;
    border:none;
    padding:10px 20px;
    border-radius:10px;
    cursor:pointer;
}
</style>

</head>

<body>

<h1>🛍 متجر فن ولعب</h1>

<div class="products">

<?php
while($row = $result->fetch_assoc()){
?>

<div class="card">

<img src="uploads/<?php echo $row['image']; ?>">

<h3>
<?php echo $row['name']; ?>
</h3>

<p>
<?php echo $row['description']; ?>
</p>

<div class="price">
<?php echo $row['price']; ?> جنيه
</div>

<br>

<a href="order.php?id=<?php echo $row['id']; ?>">
<button>
اطلب الآن
</button>
</a>

</div>

<?php
}
?>

</div>

</body>
</html>