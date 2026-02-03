<?php
include "db.php";

$name = $_POST['name'];
$phone = $_POST['phone'];
$route = $_POST['route'];
$seat = $_POST['seat'];
$date = $_POST['date'];

$sql = "INSERT INTO bookings (name, phone, route, seat, date) VALUES ('$name','$phone','$route','$seat','$date')";

if(mysqli_query($conn,$sql)){
    echo "Booking Successful";
    echo "<br><a href='index.php> Back</a>";}else{
        echo "Error";
    }
    ?>
