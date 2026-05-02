<?php
include 'connection.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perfumize - Cart Page</title>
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
    <link rel="stylesheet" href="../Style/cart.css">

</head>

<body>
<nav>
        <?php
        include("connection.php");
        session_start();
        if (!array_key_exists('currentuser', $_SESSION)) {
            header("location:login.php");
        }
        
        if (isset($_SESSION['currentuser'])) {
            $user = $_SESSION['currentuser'];
            include("navbar.php");
        } else {
            header("location:login.php");
        }
        ?>
    </nav>

    <div class="Title">
        <h3>My Cart</h3>
    </div>

    <div class="container">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Name</th>
                    <th scope="col">Price</th>
                    <th scope="col">Quantity</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $user = $_SESSION['currentuser'];
                $sql = "select * from cart where User_name='$user';";
                $result = mysqli_query($con, $sql);
                if ($result) {
                    $total = 0;
                    while ($row = mysqli_fetch_array($result)) {
                        $id = $row['Id'];
                        $product_name = $row['Product_name'];
                        $product_quantity = $row['Product_quantity'];
                        $product_price = $row['Product_price'] * $product_quantity;
                        $total += $product_price;

                        echo '
         
                        <tr>
                            <td>' . $product_name . '</td>
                            <td>' . $product_price . ' JD</td>
                            
                            <td>
                                <form action="update.php">
                                <input type="number"  name="product_quantity" min="1" value= ' . $product_quantity . '>
                                <input type="hidden" name="product_id" value= ' . $id . '>
                                <button type="submit" class="btn btn-primary"> Update</button>
                                </form>
                            </td>
                           
                            <td>
                            <button class="btn btn-danger"><a class="text-light" href="delete.php?id=' . $id . '">Delete</a></button>
                            </td>
                            </tr>';
                    }
                }
                ?>

            </tbody>
        </table>
        <?php
        echo "<p>Total: $total JD<p/>";
        ?>    </div>

    <?php 
        include("footer.php");
        ?>
  
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
</body>

</html>