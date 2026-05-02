<?php

$con = new mysqli("localhost","root","","perfumize");

if(!$con) {
    die(mysqli_error($con));
}

?>