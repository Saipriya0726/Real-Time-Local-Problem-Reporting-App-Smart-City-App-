<?php
session_start();
include "db_connect.php";

if($_SERVER["REQUEST_METHOD"]=="POST"){

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result)==1){

$row = mysqli_fetch_assoc($result);
$_SESSION['user_id'] = $row['id'];

header("Location: index.php");
exit();

}else{
$error = "Invalid Login";
}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>User Login</title>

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
User Login
</div>

<div class="container">

<h2>Login</h2>

<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">

<input type="email" name="email" placeholder="Email" required><br>

<input type="password" name="password" placeholder="Password" required><br>

<button type="submit">Login</button>

</form>

<p>New user? <a href="register.php">Register Here</a></p>

</div>

</body>
</html>