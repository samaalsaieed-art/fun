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

localStorage.setItem("cart",JSON.stringify(cart));

updateCart();

alert("تم إضافة المنتج للسلة 🛒");

}

function updateCart(){

document.getElementById("cartCount").innerHTML=cart.length;

let html="";

let total=0;

cart.forEach(function(item){

let sub=item.price*item.quantity;

total+=sub;

html+="<p>"+item.name+"<br>"+item.quantity+" × "+item.price+" = "+sub+" جنيه</p>";

});

let totalAfter=total;

let totalQty=0;

cart.forEach(function(item){

totalQty+=item.quantity;

});

if(totalQty>=12){

let discount=total*0.10;

totalAfter=total-discount;

html+="<hr>";

html+="<b>🎁 خصم 10% = "+discount.toFixed(2)+" جنيه</b><br>";

}

document.getElementById("cartItems").innerHTML=html;

document.getElementById("totalPrice").innerHTML="الإجمالي: "+totalAfter.toFixed(2)+" جنيه";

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
function filterCategory(category){

let cards=document.querySelectorAll(".product-card");

cards.forEach(function(card){

if(category=="all"){

card.style.display="block";

}else{

if(card.dataset.category==category){

card.style.display="block";

}else{

card.style.display="none";

}

}

});

}
products.forEach(function(card){

let name=card.querySelector("h2").innerText.toLowerCase();

if(name.includes(input)){

card.style.display="block";

}else{

card.style.display="none";

}

});

}
function saveCart(){

    localStorage.setItem("cart", JSON.stringify(cart));

    location.reload();

}

function removeItem(index){

    cart.splice(index,1);

    saveCart();

}

function increase(index){

    cart[index].quantity++;

    saveCart();

}

function decrease(index){

    if(cart[index].quantity > 1){

        cart[index].quantity--;

    }else{

        cart.splice(index,1);

    }

    saveCart();


}cart.forEach((product,index)=>{

let price = product.price * product.quantity;

total += price;

box.innerHTML += `

<div class="item">

<h3>${product.name}</h3>

<p>

<button onclick="decrease(${index})">➖</button>

<b style="margin:0 15px;">${product.quantity}</b>

<button onclick="increase(${index})">➕</button>

</p>

<p>السعر: ${price} جنيه</p>

<button onclick="removeItem(${index})">

🗑 حذف المنتج

</button>

</div>

`;

});