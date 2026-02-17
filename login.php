<?php
session_start();
include"connect.php";

if(isset($_POST['login'])){
   $email = $_POST['email'];
   $password = $_POST['password'];
   $sql ="SELECT* FROM users WHERE email='$email'";
    $ency_pass= md5($password);
    $sql ="SELECT * FROM users WHERE email='$email' AND password='$ency_pass'";
   $result = mysqli_query($con,$sql);
   if(mysqli_num_rows($result) == 1){
    
        $_SESSION['email'] = $email;
        echo "<script>alert('Done');
        window.location='index.php'</script>";
    }else{
           echo "<script>alert('Invalid Email or Password.');</script>";
    }


   }

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <link rel="stylesheet" href="style.css">  
    <title>smart door app</title>
</head>
<body>
    <div class="container">
        <div class="form-ui">
            <h1>Log IN Form</h1>
            <p class="subtitle">Welcome to Smart Door</p>
            <Form method="POST" action="#">
             <label>Email Address</label>   
                <input type="email" id="email" name="email">
                <label>Password</label>
                <input type="password" id="password" name="password">
                <button tyoe="submit" name="login">Log In</button>
</form>
<div class="link"><a href="register.php">Register Here</div>
</div>
</div>
    
</body>
</html>