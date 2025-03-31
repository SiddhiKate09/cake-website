<?php
/*No need to session start here because the authguard is already starting the session*/
include "authguard.php";  //Ensures only logged-in vendors can access this page.
print_r($_POST);   //Shows submitted form data.
echo "<br>";
print_r($_FILES);   //Shows uploaded file details.
echo "<br>";
echo $_FILES['pdtimg']['tmp_name'];  //Displays the temporary file path.
$filename=$_FILES['pdtimg']['name']; //Gets the uploaded file’s name and temporary location.
$source_path=$_FILES['pdtimg']['tmp_name']; //This described the path of image in xampp fold
$target_path='../shared/images/'.$filename;//This described where we have to store the image

move_uploaded_file($source_path,$target_path);//The img we have to move from source to dest
$conn=new mysqli("localhost","root","","acme24_sep",3306);
mysqli_query($conn,"insert into product(name,price,details,impath,owner) values('$_POST[name]','$_POST[price]','$_POST[details]','$target_path',$_SESSION[userid])");
//we will get the user id from the login page so we declared session in the login.php
//on the line 50 and took the variable from there.

?>