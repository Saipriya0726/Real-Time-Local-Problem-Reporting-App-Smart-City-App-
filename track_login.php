<?php
session_start();
include "db_connect.php";

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);

        $_SESSION['user_id'] = $row['id'];
        $_SESSION['user_name'] = $row['name'];

        header("Location: track.php");
        exit();
    }else{
        $error = "Invalid Login";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Track Login</title>

<style>
body{
    font-family: Arial;
    background:#eef2f7;
    text-align:center;
    margin:0;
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
}
button{
    padding:10px 20px;
    background:#3498db;
    color:white;
    border:none;
    border-radius:5px;
}
</style>

</head>

<body>

<div class="header">Track Complaints Login</div>

<div class="container">

<h2>User Login</h2>

<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<br>
<button type="submit" name="login">Login</button>
</form>

</div>

</body>
</html>