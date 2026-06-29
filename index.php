<?php
session_start();
include "db_connect.php";

// 🔐 check user login
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['submit'])){

$user_id = $_SESSION['user_id'];
$name = $_POST['name'];
$issue_type = $_POST['issue_type'];
$description = $_POST['description'];

// image upload
$image = $_FILES['image']['name'];
$tmp = $_FILES['image']['tmp_name'];

if(!empty($image)){
    move_uploaded_file($tmp, "uploads/".$image);
}

// insert into database
$sql = "INSERT INTO complaints (name, issue_type, description, image, status, user_id) 
VALUES ('$name','$issue_type','$description','$image','Pending','$user_id')";

if(mysqli_query($conn,$sql)){
    header("Location: success.php");
    exit();
}else{
    $error = "Error submitting complaint";
}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Submit Complaint</title>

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
    width:450px;
    margin:50px auto;
    padding:30px;
    border-radius:10px;
    box-shadow:0px 0px 10px gray;
}
input, textarea, select{
    width:90%;
    padding:10px;
    margin:10px;
    border-radius:5px;
    border:1px solid #ccc;
}
button{
    width:200px;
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

<div class="header">
Submit Complaint
</div>

<div class="container">

<h2>Raise a Complaint</h2>

<?php
if(isset($error)){
echo "<p style='color:red;'>$error</p>";
}
?>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="name" placeholder="Your Name" required>

<select name="issue_type" required>
<option value="">Select Issue</option>
<option>Road Damage</option>
<option>Street Light</option>
<option>Garbage</option>
<option>Water Problem</option>
<option>Other</option>
</select>

<textarea name="description" placeholder="Describe your problem" required></textarea>

<input type="file" name="image">

<br>
<button type="submit" name="submit">Submit Complaint</button>

</form>

</div>

</body>
</html>