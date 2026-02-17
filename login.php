<?php
session_start();
include 'connection.php';
if(isset($_POST['submit'])){
    $username=$_POST['username'];
    $pass=$_POST['password'];

    $select="SELECT * FROM user WHERE username='$username' and password='$pass'";
    $res=mysqli_query($conn,$select);
    if($row=mysqli_fetch_assoc($res)){
        if($row['password']==$pass){
            $_SESSION['submit']=TRUE;
            $_SESSION['user_id']=$row['user_id'];
            echo "<script>alert('You are allowed to Continue'); self.location='index.php'; </script>";
            //header("Location:index.php");
        }
        else{
            echo "incorrect password";
        }
    }
    else{
        echo "<script>alert('Sorry!! user not registered'); </script>";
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
        <form action="login.php" method="post">
            <br>
            <h2>User  Login</h2>
            <label for="">Username</label>
            <input type="text" name="username"><br><br>
            <label for="">Password</label>
            <input type="password" name="password"><br><br>
            <button name="submit">Login</button>
            <a href="signup.php"><p><font color="pink">Register
            </font></p></a>
        </form>
    </center>
</body>
</html>