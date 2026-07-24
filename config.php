<?php

$conn = new mysqli("localhost","root","","kids_store");

if($conn->connect_error){
    die("Connection Failed");
}

?>