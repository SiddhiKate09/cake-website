<?php
session_start();
$_SESSION['login_status']=false;
$conn=new mysqli("localhost","root","","acme24_sep",3306);
$sql_result=mysqli_query($conn,"select * from user where username='$_POST[username]'and password='$_POST[password]'");
//print_r($sql_result);
if($sql_result->num_rows==0){
    echo "<h1>Invalid Crediantials</h1>";
    exit();
}
echo "<h1>Login Success</h1>";
$_SESSION['login_status']=true;
/*$user=mysqli_fetch_assoc($sql_result);
$_SESSION['userid'] = $user['userid'];  

if (!isset($_SESSION['userid'])) {
    echo "User is not logged in.";
    exit();
}
$userid = $_SESSION['userid'];  // Retrieve the user ID from session (after login)

// Step 3: Query the database to get the user type
$sql = "SELECT usertype FROM acme24_sep.user WHERE userid = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userid);
$stmt->execute();
$stmt->bind_result($usertype);
$stmt->fetch();
$stmt->close();

// Step 4: Redirect based on user type
if ($usertype == 'Vendor') {
    // Redirect to admin page
    header("Location: /sep_project/admin/vhomepage.html");
    //echo "Signup successfully";
    exit();
} elseif ($usertype == 'Customer'){
    // Redirect to regular user page
    header("Location: /sep_project/customer/chomepage.html");
    //echo "Signup successfully";
    exit();
} else{
    echo "Unknown user type";
    exit();
}
$conn->close();*/
$dbrow=mysqli_fetch_assoc($sql_result);
$_SESSION['usertype']=$dbrow['usertype'];
$_SESSION['userid']=$dbrow['userid'];
if($dbrow['usertype']=='Vendor'){
    //header("location:/sep_project/vendor/vhomepage.php");
    header("location:/sep_project/vendor/vhomepage.php");
}else if($dbrow['usertype']=='Customer'){
    header("location:/sep_project/customer/chomepage.php");
}
?>

