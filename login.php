<?php
session_start();

$error = "";

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username == "admin" && $password == "1234"){

        $_SESSION['admin'] = true;

        header("Location: admin.php");
        exit();

    }else{

        $error = "اسم المستخدم أو كلمة المرور غير صحيحة";

    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
<meta charset="UTF-8">
<title>تسجيل دخول الإدارة</title>

<style>

body{
    font-family:Tahoma;
    background:#fff8f4;
}

.box{
    width:350px;
    margin:80px auto;
    background:white;
    padding:25px;
    border-radius:20px;
    box-shadow:0 0 10px #ccc;
}

input{
    width:100%;
    padding:10px;
    margin:10px 0;
}

button{
    width:100%;
    padding:12px;
    background:#ff6fa5;
    color:white;
    border:none;
    cursor:pointer;
    border-radius:10px;
}

.error{
    color:red;
    text-align:center;
}

</style>

</head>

<body>

<div class="box">

<h2 align="center">تسجيل دخول الإدارة</h2>

<?php
if($error!=""){
echo "<div class='error'>$error</div>";
}
?>

<form method="POST">

<input
type="text"
name="username"
placeholder="اسم المستخدم"
required>

<input
type="password"
name="password"
placeholder="كلمة المرور"
required>

<button
type="submit"
name="login">
دخول
</button>

</form>

</div>

</body>
<button
type="submit"
name="login">

دخول

</button>

</form>

</div>


</html>