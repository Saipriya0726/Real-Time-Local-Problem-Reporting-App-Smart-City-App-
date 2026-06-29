<?php
include "db_connect.php";

$id = $_POST['id'];
$status = $_POST['status'];

$sql = "UPDATE complaints SET status='$status' WHERE id=$id";

if(mysqli_query($conn,$sql)){
header("Location: admin.php");
}
else{
echo "Error updating status";
}

?>