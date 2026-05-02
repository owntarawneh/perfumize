<?php
//Connection
//Read _Post 
//Save the data to DB
require("connection.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $sql = "INSERT INTO users (user_name,user_password) values ('$username','$password')";

    $result = mysqli_query($con, $sql);
    if ($result) {
        header("Location:Login.php");
    } else {
        $msg = "Data inserted failure 🙁";
        echo "<script>alert('$msg');</script>";
        die(mysqli_error($con));
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="UTF-8">
    <title>Perfumize</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC"
        crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../Style/Login.css">
</head>
<?php
session_start();
if (array_key_exists('currentuser', $_SESSION))
    if (isset($_SESSION['currentuser'])) {
        header("location:Home.php");
    }
?>
<body>
        
    
    <div class="login-form">
        <form method="post">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" placeholder="Enter Username..." required>
      
          <label for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="Enter Password..." required>
      
          <input class="submit" type="submit" value="Signup">

          <p class="Login-link">Already have account? <a href="./Login.php">Login here</a></p>

        </form>
      </div>
       

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
</body>

</html>
