<?php
print_r($_POST); //it will validate whether data is passed or not and you can see result
//in the server side
//steps to add data in the db
if($_POST['password']!=$_POST['password1']){
    echo "Mismatched crediantials";
    exit();
}
//create the connection
$conn=new mysqli("localhost","root","","acme24_sep",3306);
$status=mysqli_query($conn,"insert into user(username,password,usertype) values('$_POST[username]','$_POST[password]','$_POST[usertype]')");

if($status){
    echo "Signup Successfully";
}
else{
    echo "Exception";
    echo mysqli_error($conn);
}
/*session_start();
$userid = $_SESSION['userid'];  // Retrieve the user ID from session (after login)

// Step 3: Query the database to get the user type
$sql = "SELECT usertype FROM user WHERE userid = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userid);
$stmt->execute();
$stmt->bind_result($usertype);
$stmt->fetch();
$stmt->close();

// Step 4: Redirect based on user type
if ($usertype == 'Vendor') {
    // Redirect to admin page
    header("Location: admin/vhomepage.html");
    //echo "Signup successfully";
    exit();
} elseif ($usertype == 'Customer'){
    // Redirect to regular user page
    header("Location: customer/chomepage.html");
    //echo "Signup successfully";
    exit();
} else{
    echo "Unknown user type";
    exit();
}*/
$conn->close();
?>
