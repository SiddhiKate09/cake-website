<html>
    <head>
        <style>
            /* Product Card */
            .parent {
                background-color: #222;
                color: white;
                width: 200px;
                height: 400px;
                padding: 15px;
                margin: 15px;
                border-radius: 8px;
                display: inline-block;
                vertical-align: top;
                text-align: center;
                box-shadow: 0 4px 10px rgba(255, 255, 255, 0.2);
                transition: transform 0.3s ease, box-shadow 0.3s ease;
            }

            /* Hover Effect - Makes the Card Pop */
            .parent:hover {
                transform: scale(1.05);
                box-shadow: 0 6px 15px rgba(255, 255, 255, 0.3);
            }

            /* Product Image */
            .pdt-img {
                width: 100%;
                height: 110px;
                object-fit: cover;
                border-radius: 8px;
                margin-bottom: 10px;
            }

            /* Product Name */
            .name {
                font-size: 20px;
                font-weight: bold;
                margin-bottom: 5px;
            }

            /* Product Price */
            .price {
                color: goldenrod;
                font-size: 20px;
                font-weight: bold;
            }

            /* Adding Rs. after Price */
            .price::after {
                content: " Rs";
                font-size: 12px;
            }

            /* Buttons - Base Styling */
            button {
                background-color: #f44336;
                color: white;
                border: none;
                padding: 10px 15px;
                font-size: 14px;
                cursor: pointer;
                border-radius: 5px;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: background-color 0.3s ease, transform 0.2s ease;
                width: 100%;
                margin-top: 10px;
            }

            /* Hover Effect for Button */
            button:hover {
                background-color: #1e90ff;
                transform: scale(1.05);
            }

            /* Green Button for Success (Place Order) */
            .btn-success {
                background-color: #28a745;
                font-size: 16px;
                padding: 12px 20px;
                width: 150px;
                height:40px;
                font-weight: bold;
            }

            .btn-success:hover {
                background-color: #218838;
            }

            /* Cart Summary */
            .display-2 {
                color: white;
                padding: 15px;
                font-size: 22px;
                font-weight: bold;
                border-radius: 8px;
                display: inline-block;
                background-color: black;
                text-align: center;
            }

            /* Responsive Design */
            @media (max-width: 768px) {
                .parent {
                    width: 90%;
                    margin: 10px auto;
                }

                .display-2 {
                    font-size: 18px;
                    padding: 10px;
                }
            }

        </style>
    </head>
    <script>
        function order(){
            alert("Order Placed Successfully");
        }
    </script>
</html>


<?php
include "authguard.php";
$conn=new mysqli("localhost","root","","acme24_sep",3306);
include "cmenu.html";
$sql_result=mysqli_query($conn,"select * from cart join product on cart.pid=product.pid where userid=$_SESSION[userid]");
$total=0;
while($dbrow=mysqli_fetch_assoc($sql_result)){
    $total+=$dbrow["price"];
    echo "
    <div class='parent'>
        <div class='name'>$dbrow[name]</div>
        <div class='price'>$dbrow[price]</div>
        <img class='pdt-img' src='$dbrow[impath]'>
        <div>$dbrow[details]></div>
        <div class='text-center'>
            <a href='deletecart.php?cartid=$dbrow[cartid]'>
                <button class='btn btn-warning'>Remove from Cart</button>
            </a>
        </div>
    </div>";
}
echo "<div>

    <div style='display: flex; justify-content: center; align-items: center; text-align: center; margin-top: 20px; '>
        <div style='background-color: black; color: white; padding: 20px 40px; font-size: 28px; font-weight: bold; border-radius: 10px; box-shadow: 0 4px 10px rgba(255, 255, 255, 0.2); text-transform: uppercase;'>
            Total: $total Rs
        </div>
    </div>

    <div class='text-center'>
        <button class='btn btn-success' onclick='order()'>Place Order </button>
    </div>
</div>";
?>  