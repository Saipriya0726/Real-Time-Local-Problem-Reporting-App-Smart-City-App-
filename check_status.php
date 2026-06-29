<?php
include "db_connect.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Track Complaints</title>

<style>

body{
font-family: Arial;
background:#f4f4f4;
margin:0;
}

.header{
background:linear-gradient(to right,#0f2027,#203a43,#2c5364);
color:white;
text-align:center;
padding:20px;
font-size:28px;
}

.container{
width:80%;
margin:40px auto;
background:white;
padding:20px;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,0.1);
}

table{
width:100%;
border-collapse:collapse;
}

th{
background:#203a43;
color:white;
padding:12px;
}

td{
padding:10px;
border-bottom:1px solid #ddd;
text-align:center;
}

tr:hover{
background:#f1f1f1;
}

</style>

</head>

<body>

<div class="header">
Track Your Complaints
</div>

<div class="container">

<table>

<tr>
<th>Name</th>
<th>Problem</th>
<th>Description</th>
<th>Status</th>
</tr>

<?php

$sql="SELECT name,issue_type,description,status FROM complaints";
$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

echo "<tr>";
echo "<td>".$row['name']."</td>";
echo "<td>".$row['issue_type']."</td>";
echo "<td>".$row['description']."</td>";
echo "<td>".$row['status']."</td>";
echo "</tr>";

}

}

else{

echo "<tr><td colspan='4'>No complaints found</td></tr>";

}

?>

</table>

</div>

</body>
</html>