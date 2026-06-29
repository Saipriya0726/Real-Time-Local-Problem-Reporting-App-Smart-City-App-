<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "db_connect.php";

if(isset($_POST['login'])){

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// check if admin exists
$sql = "SELECT * FROM admins WHERE username='$username'";
$result = mysqli_query($conn,$sql);

if($result && mysqli_num_rows($result) > 0){

$row = mysqli_fetch_assoc($result);

if($row['password'] == $password){

$_SESSION['admin_id'] = $row['id'];
header("Location: admin.php");
exit();

}else{
$error = "Wrong Password";
}

}else{

// create new admin automatically
$insert = "INSERT INTO admins(username,password) VALUES('$username','$password')";

if(mysqli_query($conn,$insert)){

$_SESSION['admin_id'] = mysqli_insert_id($conn);
header("Location: admin.php");
exit();

}else{
$error = "Database Error";
}

}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>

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
    background:#3498db;
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
}
button:hover{
    background:#2980b9;
}
</style>

</head>

<body>

<div class="header">Admin Login</div>

<div class="container">

<h2>Login</h2>

<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">
<input type="text" name="username" placeholder="Username" required><br>
<input type="password" name="password" placeholder="Password" required><br>
<button type="submit" name="login">Login</button>
</form>

</div>

</body>
</html>