<?php
include "authguard.php";
$conn=new mysqli("localhost","root","","acme24_sep",3306);
mysqli_query($conn,"insert into cart(userid,pid) values($_SESSION[userid],'$_GET[pid]')");
//header("location:viewcart.php");
?>
<!--mysqli_query($conn,"insert into product(name,price,details,impath,owner) values('$_POST[name]','$_POST[price]','$_POST[details]','$target_path',$_SESSION[userid])");
//we will get the user id from the login page so we declared session in the login.php