<?php

require("connection.php");

session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $check_sql = "SELECT * FROM users WHERE user_name='$username' AND user_password='$password'";
    $check_result = mysqli_query($con, $check_sql);

    if ($check_result && mysqli_num_rows($check_result) > 0) {
        $_SESSION['currentuser'] = $username;
        header("Location: index.php");
        exit();
    } else {
        $msg = "Invalid username or password";
        echo "<script>alert('$msg');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perfume Haven - Home Page</title>
    <meta name="description" content="Explore luxurious perfumes for men, women, and unisex at Perfume Haven. Discover scents that define your elegance.">
    <meta name="keywords" content="perfumes, luxury fragrances, men perfumes, women perfumes, unisex perfumes">
    <meta name="author" content="Perfume Haven">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
        crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="../Style/Login.css">
</head>

<body>
    

    
  
    <div class="login-form">
        <form method="post">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" placeholder="Enter Username...">
      
          <label for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="Enter Password...">
      
          <input class="submit" type="submit" value="Login">
            
          <p class="signup-link">Don't have an account? <a href="./Signup.php">Sign up here</a></p>
        </form>
      </div>
        
  

  



</body>

</html>