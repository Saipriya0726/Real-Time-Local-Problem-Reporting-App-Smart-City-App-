<?php
session_start();
include "db_connect.php";

// 🔐 protect admin page
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}

// ✅ update status
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $status = $_POST['status'];

    mysqli_query($conn, "UPDATE complaints SET status='$status' WHERE id='$id'");
}

// ✅ fetch complaints
$result = mysqli_query($conn, "SELECT * FROM complaints");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>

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
    width:950px;
    margin:40px auto;
    padding:30px;
    border-radius:10px;
    box-shadow:0px 0px 10px gray;
}
table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}
th,td{
    padding:10px;
    border:1px solid #ccc;
}
th{
    background:#3498db;
    color:white;
}
button{
    padding:6px 12px;
    background:#3498db;
    color:white;
    border:none;
    border-radius:5px;
}
button:hover{
    background:#2980b9;
}
.logout{
    float:right;
    margin-top:-35px;
    margin-right:20px;
}
img{
    border-radius:5px;
}
</style>

</head>

<body>

<div class="header">
Admin Panel
<a href="logout.php">
<button class="logout">Logout</button>
</a>
</div>

<div class="container">

<h2>All Complaints</h2>

<table>

<tr>
<th>S.No</th>
<th>Name</th>
<th>Issue</th>
<th>Description</th>
<th>Image</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php
$sn = 1;

if(mysqli_num_rows($result) > 0){

while($row = mysqli_fetch_assoc($result)){
?>

<tr>

<td><?php echo $sn++; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['issue_type']; ?></td>
<td><?php echo $row['description']; ?></td>

<td>
<?php 
if(!empty($row['image'])){
?>
<img src="uploads/<?php echo $row['image']; ?>" width="80">
<?php
}else{
echo "No Image";
}
?>
</td>

<td>
<form method="POST">
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<select name="status">
<option <?php if($row['status']=="Pending") echo "selected"; ?>>Pending</option>
<option <?php if($row['status']=="Processing") echo "selected"; ?>>Processing</option>
<option <?php if($row['status']=="Resolved") echo "selected"; ?>>Resolved</option>
</select>
</td>

<td>
<button type="submit" name="update">Update</button>
</td>

</form>

</tr>

<?php
}
}else{
echo "<tr><td colspan='7'>No Complaints Found</td></tr>";
}
?>

</table>

</div>

</body>
</html>