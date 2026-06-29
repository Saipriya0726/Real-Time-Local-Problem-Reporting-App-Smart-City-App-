<?php
session_start();
include "db_connect.php";

$user_id = $_SESSION['user_id'];

$name = $_POST['name'];
$issue_type = $_POST['issue_type'];
$description = $_POST['description'];

$image = $_FILES['image']['name'];
move_uploaded_file($_FILES['image']['tmp_name'],"uploads/".$image);

$sql = "INSERT INTO complaints (user_id,name,issue_type,description,image,status)
VALUES ('$user_id','$name','$issue_type','$description','$image','Pending')";

mysqli_query($conn,$sql);

echo "Complaint Submitted Successfully";
?>