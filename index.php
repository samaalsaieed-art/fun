<?php
include("config.php");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>فن ولعب</title>

<style>

body{
    margin:0;
    font-family:Tahoma,Arial,sans-serif;
    background:#fff8f4;
}

#splash{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:linear-gradient(#ffd8ec,#e5f8ff);
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    z-index:9999;
}

#splash img{
    width:220px;
    height:220px;
    border-radius:50%;
}

#startBtn{
    margin-top:30px;
    padding:15px 60px;
    border:none;
    border-radius:40px;
    background:#ff6fa5;
    color:white;
    font-size:24px;
    cursor:pointer;
}

#store{
    display:none;
}

header{
    margin:15px;
    padding:10px;
    background:white;
    border:2px solid #ff9ecb;
    border-radius:20px;
    text-align:center;
}

header img{
    width:100%;
    border-radius:15px;
}

h1{
    color:#ff4d94;
}

.search-box{
    margin:20px 0;
}

.search-box input{
    width:70%;
    padding:12px;
    border:2px solid #ff9ecb;
    border-radius:25px;
    font-size:18px;
}

.categories{
    margin-top:15px;
}

.categories button{
    margin:5px;
    padding:10px 20px;
    border:none;
    border-radius:20px;
    background:#ffb6d9;
    cursor:pointer;
}

.cart-bar{
    text-align:center;
    margin:20px;
}

.cart-bar button{
    background:#ff6fa5;
    color:white;
    border:none;
    padding:12px 25px;
    border-radius:30px;
    font-size:20px;
    cursor:pointer;
}

.products{
    display:flex;
    flex-wrap:wrap;
    justify-content:center;
    gap:20px;
    padding:20px;
}

.card{
    width:260px;
    background:white;
    border:2px solid #ffd1e6;
    border-radius:20px;
    padding:15px;
    text-align:center;
    box-shadow:0 4px 10px rgba(0,0,0,.1);
}

.card img{
    width:100%;
    height:220px;
    object-fit:cover;
    border-radius:15px;
}

.quantity{
    width:70px;
    padding:8px;
    margin:10px 0;
}

.card button{
    background:#ff6fa5;
    color:white;
    border:none;
    padding:12px 25px;
    border-radius:30px;
    font-size:18px;
    cursor:pointer;
}

#cartBox{
    display:none;
    position:fixed;
    top:70px;
    left:50%;
    transform:translateX(-50%);
    width:420px;
    background:white;
    padding:20px;
    border-radius:20px;
    box-shadow:0 0 20px rgba(0,0,0,.3);
    z-index:99999;
    max-height:500px;
    overflow:auto;
}

</style>

</head>

<body>

<div id="splash">

<img src="images/logo.jpeg">

<button id="startBtn" onclick="openStore()">
START
</button>

</div>

<div id="store">

<header>

<img src="images/banner.jpeg">

<h1>🎨 فن ولعب</h1>

<div class="search-box">

<input
type="text"
id="search"
placeholder="🔍 ابحث عن منتج..."
onkeyup="searchProduct()">

<div class="categories">

<button onclick="filterCategory('all')">الكل</button>

<button onclick="filterCategory('ألعاب')">🧸 ألعاب</button>

<button onclick="filterCategory('ألوان')">🎨 ألوان</button>

<button onclick="filterCategory('جبس')">🖌 أشكال جبس</button>

<button onclick="filterCategory('عروض')">🎁 عروض</button>

</div>

</div>

<p>لوّن • العب • اصنع بنفسك</p>

</header>

<div class="cart-bar">

<button onclick="openCart()">
🛒 السلة (<span id="cartCount">0</span>)
</button>

</div>

<div class="products">

<?php

$result = $conn->query("SELECT * FROM products");

while($row = $result->fetch_assoc()){

?>

<div class="card product-card" data-category="<?php echo $row['category']; ?>">

<img src="uploads/<?php echo $row['image']; ?>">

<h2><?php echo $row['name']; ?></h2>

<p><?php echo $row['description']; ?></p>

<h3><?php echo $row['price']; ?> جنيه</h3>

<input
type="number"
class="quantity"
value="1"
min="1">

<p><?php echo $row['category']; ?></p>

<button onclick="addToCart(
'<?php echo $row['name']; ?>',
<?php echo $row['price']; ?>,
this.parentElement.querySelector('.quantity').value
)">
اطلب الآن
</button>

</div>

<?php
}
?>

</div>

<div id="cartBox">

<h2 align="center">🛒 سلة المشتريات</h2>

<div id="cartItems"></div>

<h3 id="totalPrice">
الإجمالي: 0 جنيه
</h3>

<br>

<div style="text-align:center;">

<button onclick="window.location='checkout.php'">

✅ إتمام الطلب

</button>

</div>

<div style="text-align:center;margin-top:15px;">

<button onclick="closeCart()">
إغلاق
</button>

</div>

</div>
<script>

let cart = JSON.parse(localStorage.getItem("cart")) || [];

updateCart();

function openStore(){

    document.getElementById("splash").style.display="none";
    document.getElementById("store").style.display="block";

}

function addToCart(name,price,quantity){

    quantity=parseInt(quantity);

    cart.push({
        name:name,
        price:price,
        quantity:quantity
    });

    saveCart();

    alert("تم إضافة المنتج إلى السلة 🛒");

}

function saveCart(){

    localStorage.setItem("cart",JSON.stringify(cart));

    updateCart();

}

function updateCart(){

    document.getElementById("cartCount").innerHTML=cart.length;

    let html="";

    let total=0;

    let totalQty=0;

    cart.forEach(function(item,index){

        let sub=item.price*item.quantity;

        total+=sub;

        totalQty+=item.quantity;

        html+=`
        <div style="border-bottom:1px solid #ddd;padding:15px;">

            <h3>${item.name}</h3>

            <p>

                <button onclick="decrease(${index})">➖</button>

                <b style="margin:0 15px;">${item.quantity}</b>

                <button onclick="increase(${index})">➕</button>

            </p>

            <p>السعر: ${sub} جنيه</p>

            <button
            onclick="removeItem(${index})"
            style="background:red;color:white;border:none;padding:8px 15px;border-radius:8px;cursor:pointer;">
            🗑 حذف
            </button>

        </div>
        `;

    });

    if(totalQty>=12){

        let discount=total*0.10;

        total-=discount;

        html+="<h3 style='color:green;'>🎁 تم تطبيق خصم 10%</h3>";

    }

    document.getElementById("cartItems").innerHTML=html;

    document.getElementById("totalPrice").innerHTML="الإجمالي: "+total.toFixed(2)+" جنيه";

}

function increase(index){

    cart[index].quantity++;

    saveCart();

}

function decrease(index){

    if(cart[index].quantity>1){

        cart[index].quantity--;

    }else{

        cart.splice(index,1);

    }

    saveCart();

}

function removeItem(index){

    cart.splice(index,1);

    saveCart();

}

function openCart(){

    document.getElementById("cartBox").style.display="block";

}

function closeCart(){

    document.getElementById("cartBox").style.display="none";

}

function searchProduct(){

    let input=document.getElementById("search").value.toLowerCase();

    let products=document.querySelectorAll(".product-card");

    products.forEach(function(card){

        let name=card.querySelector("h2").innerText.toLowerCase();

        if(name.includes(input)){

            card.style.display="block";

        }else{

            card.style.display="none";

        }

    });

}

function filterCategory(category){

    let cards=document.querySelectorAll(".product-card");

    cards.forEach(function(card){

        if(category=="all" || card.dataset.category==category){

            card.style.display="block";

        }else{

            card.style.display="none";

        }

    });

}

</script>