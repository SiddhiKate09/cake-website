<html>
    <head>
        <style>
            /* Product Card Container */
            .parent {
                background-color: black;
                color: white;
                width: 230px;
                height: 455px;
                padding: 15px;
                margin: 20px;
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
                height: 180px;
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

            /* Product Details */
            .product-details {
                font-size: 14px;
                margin-bottom: 10px;
                opacity: 0.8;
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
                font-weight: bold;
            }

            .btn-success:hover {
                background-color: #218838;
            }

            /* Cart Summary */
            .cart-summary {
                margin-top: 20px;
                background-color: black;
                color: white;
                padding: 15px;
                font-size: 22px;
                font-weight: bold;
                border-radius: 8px;
                display: inline-block;
            }

            /* Responsive Design */
            @media (max-width: 768px) {
                .parent {
                    width: 90%;
                    margin: 10px auto;
                }

                .cart-summary {
                    font-size: 18px;
                    padding: 10px;
                }
            }

        </style>
    </head>
</html>

<?php
include "authguard.php";
include "cmenu.html";

$conn=new mysqli("localhost","root","","acme24_sep",3306);
$sql_result=mysqli_query($conn,"select * from product");
while($dbrow=mysqli_fetch_assoc($sql_result)){
    //print_r($dbrow);
    //echo "<br>";
    echo"
    <div class='parent'>
        <div class='name'>$dbrow[name]</div>
        <div class='price'>$dbrow[price]</div>
        <img class='pdt-img' src='$dbrow[impath]'>
        <div>$dbrow[details]></div>
        <div>
            <a href='addcart.php?pid=$dbrow[pid]'>
                <button class='btn btn-warning'>Add To Cart</button>
            </a>
        </div>
    </div>";
}
?>