<?php
$con=mysqli_connect("localhost","root","","sensor");
if($con){
    //echo"<script>alert('connection done');</script>";
}else{
    echo"<script>alert('connection failed');</script>";
}

?>