
<?php
include "authguard.php";
include "menu.html";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

</head>
<body>
    <div class="d-flex justify-content-center align-items-center vh-100">
    <form action="upload.php" method="post" class="w-95 bg-info p-3" enctype="multipart/form-data">
        <h3 class="text-center">Upload Products</h3>
        <input class="form-control mt-3" type="text" placeholder="Product Name" name="name">
        
        <input class="form-control mt-2" type="number" placeholder="Product Price" name="price">
        <textarea class="form-control mt-2" name="details" cols="30" rows="5"
        placeholder="Product Description"></textarea>
        <input class="form-control mt-2" type="file" name="pdtimg" accept=".jpg,.png">
        <div class="text-center">
            <button class="mt-3 btn btn-danger">Upload </button>
        </div>
    </form>
</body>
</html>