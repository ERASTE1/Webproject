<?php
include 'connection.php';
if(isset($_POST['submit'])){
    $name=$_POST['name'];
    $address=$_POST['address'];
    $age=$_POST['age'];

    $select="SELECT * FROM student WHERE name='$name'";
    $resu7lt=mysqli_query($conn,$select);
    if(mysqli_fetch_assoc($resu7lt)){
        echo "student already exist";
    }
    else{
        $insert="INSERT INTO student VALUES('','$name','$address','$age')";
        $res=mysqli_query($conn,$insert);

        if($res){
            echo "<script>alert('New student inserted successfully'); </script>";
            
        }
        else{
            echo "<script>alert('Sorry!! student not registered'); </script>";
        }
    }
}


?>
<?php
session_start();
//include "conn.php";

if(!empty($_SESSION['user_id'])){
    $id=$_SESSION['user_id'];
    $sel="SELECT * FROM user WHERE user_id=$id";
    $res=mysqli_query($conn,$sel);
    if($row=mysqli_fetch_assoc($res)){
        $name=$row['username'];
    }
}
else{
    header("Location:login.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
    <div class="nav">
    <ul>
        <li><a href="logout.php">Logout</a></li>
    </ul>
    </div>
    <div class="cont1">
        <div class="insert1">
        <center>
        <form action="" method="post">
            <br>
            <h2>Register Student</h2>
            <label for="">Names</label>
            <input type="text" name="name"><br><br>
            <label for="">Address</label>
            <input type="text" name="address"><br><br>
            <label for="">Age</label>
            <input type="number" name="age"><br><br>
            <button name="submit">Register</button>
            
        </form>
    </center>
        </div>
    </div>

    <table>
        <tr>
        <th>Student Id</th>
        <th>Names</th>
        <th>Address</th>
        <th>Age</th>
        <th colspan="2">Action</th>
        </tr>
        <?php
        $sql=mysqli_query($conn,"SELECT * FROM student");
        while($row=mysqli_fetch_assoc($sql)){

        ?>
        <tr>
            <td><?php echo $row['student_id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['address']; ?></td>
            <td><?php echo $row['age']; ?></td>
            <td><button style="color:white;background-color:cyan;">Edit</button></td>
            <td><button style="color:white;background-color:red;">Delete</button></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>