<?php
include 'connection.php';
if(isset($_POST['SUBMIT'])){
    $username=$_POST['username'];
    $pass=$_POST['password'];

    $select="SELECT * FROM user WHERE username='$username'";
    $resu7lt=mysqli_query($conn,$select);
    if(mysqli_fetch_assoc($resu7lt)){
        echo "User already exist";
    }
    else{
        $insert="INSERT INTO user VALUES('','$username','$pass')";
        $res=mysqli_query($conn,$insert);

        if($res){
            echo "<script>alert('Your registration successfully'); self.location='login.php'; </script>";
            //header("Location:login.php");
        }
        else{
            echo "<script>alert('Sorry!! Registration failed'); </script>";
        }
    }
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
    <center>
        <form action="" method="post">
            <br>
            <h2>User Registration</h2>
            <label for="">Username</label>
            <input type="text" name="username"><br><br>
            <label for="">Password</label>
            <input type="password" name="password"><br><br>
            <button name="submit">SUBMIT</button>
            <a href="login.php">Login</a>
        </form>
    </center>
</body>
</html>