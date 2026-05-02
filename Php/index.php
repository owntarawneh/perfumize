<?php

include("connection.php");
session_start();

?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perfumize - Home Page</title>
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
    <link rel="stylesheet" href="../Style/index.css">

</head>

<body>
<?php 
        include("navbar.php");
        ?>

    
    <div id="carouselExampleControlsNoTouching" class="carousel slide" data-bs-touch="false">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="../Photos/Slider.png" class="d-block w-100" alt="A sleek luxury perfume bottle with a gold cap sitting on an elegant marble table, symbolizing sophistication and premium fragrance.">
          </div>
          <div class="carousel-item">
            <img src="../Photos/Slider2.png" class="d-block w-100" alt="A collection of unisex perfumes with modern, minimalist bottle designs, perfect for a unique and versatile fragrance experience.">
          </div>
          <div class="carousel-item">
            <img src="../Photos/Slider3.png"class="d-block w-100" alt="A floral fragrance perfume bottle surrounded by fresh blooming roses, showcasing its vibrant and romantic scent profile.">
          </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControlsNoTouching" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControlsNoTouching" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>

       
      <div class="grid-container">
        <div class="grid-item">
            <img src="../Photos/Home1.png" alt="Perfume">
            <div class="buttons">
                <a href="../Products.php" class="p1">Product Page</a>
            </div>
        </div>
        <div class="grid-item">
          <img src="../Photos/Home2.png"alt="Perfume">
          <div class="buttons">
              <a href="../Products.php" class="p2">Product Page</a>
          </div>
      </div>
    </div>
    
    <button id="scrollToTopBtn" style="display: none;">⬆</button>

   <?php 
        include("footer.php");
        ?>
<script src="../JS/Script.js"></script>
</body>

</html>