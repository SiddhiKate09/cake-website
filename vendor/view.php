<html>
    <head>
        <style>
            .parent{
                background-color:maroon;
                color:white;
                width:200px;
                margin:10px;
                height:410px;
                display:inline-block;
                vertical-align:top;
                text-align: center;
                padding: 10px;
                border-radius: 8px;
            }
            .pdt-img{
                width:100%;
                height:150px;
                object-fit: cover; /* Ensures the image is properly cropped and fills the area */
                border-radius: 5px;
            }
            .name{
                font-size:24px;
                font-weight:bold;
            }
            .price{
                color:goldenrod;
                font-size:22px;
            }
            .price::after{
                content:" Rs ";
                font-size:12px;
            }
            .button-remove {
                background-color: red;
                color: white;
                border: none;
                padding: 8px 12px;
                font-size: 16px;
                font-weight: bold;
                cursor: pointer;
                border-radius: 5px;
                transition: background-color 0.3s ease-in-out;
                margin-bottom: 5px;
    }
        </style>
    </head>
</html>

<?php
include "authguard.php";
include "menu.html";

$conn=new mysqli("localhost","root","","acme24_sep",3306);
$sql_result=mysqli_query($conn,"select * from product where owner=$_SESSION[userid]");
while($dbrow=mysqli_fetch_assoc($sql_result)){
   
    echo"
    <div class='parent'>
        <div class='name'>$dbrow[name]</div>
        <div class='price'>$dbrow[price]</div>
        <img class='pdt-img' src='$dbrow[impath]'>
        <div>$dbrow[details]></div>
        <div>
            <button class='button-remove'>Remove</button>
        </div>
    </div>";
}
?>