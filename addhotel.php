<?php
include "hoteldb.php";
$hotel_name = $_POST['hotel_name'];
$hotel_location = $_POST['hotel_location'];
$hotel_class = $_POST['hotel_class'];

$hotelsql = "INSERT INTO hotels(hotel_name, hotel_location, hotel_class)
VALUES('$hotel_name', '$hotel_location', '$hotel_class');";
mysqli_query($conn, $hotelsql);
header("Location: hotels.php");
?>