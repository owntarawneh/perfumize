<?php


include("connection.php");
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_SESSION['currentuser'])) {
        $name = $_POST['product_name'];
        $image = $_POST['product_image'];
        $price = $_POST['product_price'];
        $quantity = $_POST['product_quantity'];
        $user = $_SESSION['currentuser'];


        $sql = "INSERT INTO cart (Product_name, Product_price, Product_quantity, User_name) 
        VALUES ('$name', $price, $quantity, '$user')";
        $result = mysqli_query($con, $sql);
    } else {
        echo '<script>alert("Please login first")</script>';
        require("login.php");
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perfumize - Proudcts Page</title>
    <meta name="description" content="Explore luxurious perfumes for men, women, and unisex at Perfume Haven. Discover scents that define your elegance.">
    <meta name="keywords" content="perfumes, luxury fragrances, men perfumes, women perfumes, unisex perfumes">
    <meta name="author" content="Perfume Haven">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
        crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="../Style/Products.css">

</head>

<body>

    <?php
        if (!array_key_exists('currentuser', $_SESSION)){
            header("location:login.php");
        }
        if (isset($_SESSION['currentuser'])) {
            $user = $_SESSION['currentuser'];
            include("navbar.php");
        } else {
            header("location:login.php");
        }
        ?>



    <div class="Title">
        <h3>Products </h3>
    </div>
    
    <div class="all">
    <?php
    $sql = "SELECT * FROM products;";
    $result = mysqli_query($con, $sql);
    while ($row = mysqli_fetch_array($result)) {
        $id = $row['Product_id'];
        $name = $row['Product_name'];
        $image = $row['Product_image'];
        $price = $row['Product_price'];

        echo '
        <div class="product-card">
            <div class="product-card-image">
                <img src="' . $image . '" alt="Product Image">
            </div>
            <div class="product-card-title">' . $name . '</div>
            <div class="product-card-price">' . $price . ' JD</div>
            <form method="post">
                <input type="hidden" name="product_name" value="' . $name . '">
                <input type="hidden" name="product_image" value="' . $image . '">
                <input type="hidden" name="product_price" value="' . $price . '">
                <input class="form-control" type="number" name="product_quantity" min="1" placeholder="Qty" required>
                <input class="product-card-options" type="submit" name="add_to_cart" value="Add to cart">
            </form>
        </div>';
    }
    ?>
    </div>


    </div>
  

       
    <?php 
        include("footer.php");
        ?>
</body>

</html>