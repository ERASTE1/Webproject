<?php
include "connect.php";

session_start();
if(!isset($_SESSION['email'])){
    header("Location:login.php");
    exit();
}
$sql="SELECT * FROM users";
$result = mysqli_query($con,$sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <link rel="stylesheet" href="style.css">
    <title>Smart Door App</title>
</head>
<body><center>
    <p>Welcome to our Smart Door App portal</p>
    <h2> Registered users list</h2>
    <table border="1"><tr>
    <th>First name </th>
    <th>Last name </th>
    <th> Email </th>
    <th>Time Created</th>
    <th>ACTION </th>
</tr>
<?php
if(mysqli_num_rows($result) > 0){
    $count = 1;
     while($row = mysqli_fetch_assoc($result)){
        echo "<tr>";
        echo "<td>".$count++."</td>";
        echo"<td>".$row ['fname']."</td>";
        echo"<td>".$row ['lname']."</td>";
        echo"<td>".$row ['email']."</td>";
        echo"<td>".$row ['time_created']."</td>";
        echo"<td>Delete</td>";
        }


}
?>
</center>
<button><a href="logout.php">Log Out Here</button>
<button><a href="add.php">add new user</button>
    
</body>
</html>
