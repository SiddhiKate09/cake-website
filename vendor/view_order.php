<html>
    <head>
        <style>
            .parent{
                background-color:black;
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
            .name {
                font-size: 24px;
                font-weight: bold;
            }
            .price {
                color: goldenrod;
                font-size: 22px;
            }
            .price::after {
                content: " Rs ";
                font-size: 12px;
            }
            button {
                background-color: #f44336; 
                color: white;              
                border: none;              
                padding: 10px 20px;       
                font-size: 16px;           
                cursor: pointer;          
                border-radius: 5px;
                display: flex;
                align-items: center;        
                transition: background-color 0.3s ease; 
            }
        </style>
    </head>
</html>

<?php
include "authguard.php";  
$conn = new mysqli("localhost", "root", "", "acme24_sep", 3306);  
include "menu.html";  


//$sql_result = mysqli_query($conn, "SELECT * FROM product WHERE owner = $_SESSION[userid]");
//$sql_result=mysqli_query($conn,"select * from cart join user on cart.pid=product.pid where userid=$_SESSION[userid]");
$sql_result=mysqli_query($conn,"select * from product join cart on product.pid=cart.pid where owner=$_SESSION[userid]");
while ($dbrow = mysqli_fetch_assoc($sql_result)) {
    
    echo "
    <div class='parent'>
        <div class='name'>$dbrow[name]</div>
        <div class='price'>$dbrow[price]</div>
        <img class='pdt-img' src='$dbrow[impath]' alt='$dbrow[name]'>  <!-- Display product image -->
        <div>$dbrow[details]</div> <!-- Product details -->
       
    </div>";
}
?>
