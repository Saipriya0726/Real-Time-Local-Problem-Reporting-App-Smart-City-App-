<?php
session_start();
include "db_connect.php";

if(!isset($_SESSION['user_id'])){
    header("Location: track_login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$result = mysqli_query($conn, "SELECT * FROM complaints WHERE user_id='$user_id'");
?>
<!DOCTYPE html>
<html>
<head>
<title>Track Complaints</title>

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
    width:600px;
    margin:60px auto;
    padding:30px;
    border-radius:10px;
    box-shadow:0px 0px 10px gray;
}

table{
    width:100%;
    margin-top:20px;
    border-collapse:collapse;
}

th,td{
    padding:10px;
    border:1px solid #ccc;
}

th{
    background:#3498db;
    color:white;
}
</style>

</head>

<body>

<div class="header">
My Complaints
</div>

<div class="container">

<table>

<tr>
<th>S.No</th>
<th>Issue</th>
<th>Description</th>
<th>Status</th>
</tr>

<?php
$sn = 1;

while($row = mysqli_fetch_assoc($result)){
?>

<tr>
<td><?php echo $sn++; ?></td>
<td><?php echo $row['issue_type']; ?></td>
<td><?php echo $row['description']; ?></td>
<td><?php echo $row['status']; ?></td>
</tr>

<?php
}
?>

</table>

</div>

</body>
</html>