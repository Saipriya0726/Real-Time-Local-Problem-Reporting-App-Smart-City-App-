<?php
include "db_connect.php";

if($_SERVER["REQUEST_METHOD"]=="POST"){

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

// check if user already exists
$check = "SELECT * FROM users WHERE email='$email'";
$result = mysqli_query($conn,$check);

if(mysqli_num_rows($result) > 0){

// user already exists → go to login
header("Location: login.php");
exit();

}else{

// insert new user
$sql = "INSERT INTO users(name,email,password)
VALUES('$name','$email','$password')";

if(mysqli_query($conn,$sql)){
header("Location: login.php");
exit();
}

}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>User Registration</title>

<style>
body{
    font-family: Arial;
    background:#eef2f7;
    margin:0;
    text-align:center;
}

.header{
    background:#2c3e50;
    color:white;
    padding:15px;
    font-size:22px;
}

.container{
    background:white;
    width:400px;
    margin:80px auto;
    padding:30px;
    border-radius:10px;
    box-shadow:0px 0px 10px gray;
}

input{
    width:90%;
    padding:10px;
    margin:10px;
    border-radius:5px;
    border:1px solid #ccc;
}

button{
    width:220px;
    padding:12px;
    margin:10px;
    background:#3498db;
    color:white;
    border:none;
    border-radius:6px;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#2980b9;
}

a{
    text-decoration:none;
    color:#3498db;
}
</style>

</head>

<body>

<div class="header">
User Registration
</div>

<div class="container">

<h2>Register</h2>

<form method="POST">

<input type="text" name="name" placeholder="Full Name" required><br>

<input type="email" name="email" placeholder="Email" required><br>

<input type="password" name="password" placeholder="Password" required><br>

<button type="submit">Register</button>

</form>

<p>Already have account? <a href="login.php">Login Here</a></p>

</div>

</body>
</html>