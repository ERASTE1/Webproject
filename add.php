<?php
include "connect.php";
if(isset($_POST['submit'])){
    $fname = $_POST['fname'];
     $lname = $_POST['lname'];
      $email = $_POST['email'];
       $password = $_POST['password'];
       $encry_pass=md5($password);


       $sql = "INSERT INTO users(fname,lname,email,password) 
       VALUES ('$fname','$lname','$email','$encry_pass')";
       if(mysqli_query($con,$sql)){
        echo "<script>alert('Registration Done');window.location='index.php';</script>";
       
       }else{
        echo "<script>alert('Registration Failed');</script>";
       }
}
mysqli_close($con);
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
            <h1>adding new user</h1><br>

           
           <p class="subtitle">Welcome to Smart Door</p>
            <Form method="POST" action="#">
                <label>First Name</label>
                <input type="text" id="fname" name="fname">
                <label>Last Name</label>
                <input type="text" id="lname" name="lname">
                 <label>Email Address</label>   
                <input type="email" id="email" name="email">
                
                <label>Password</label>
                <input type="password" id="password" name="password">

                <button type="submit" name="submit">register</button>
                <a href="register.php">add new uder</a>
</form>

</div>
</div>
    
</body>
</html>