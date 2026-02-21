<?php
include "hoteldb.php";
$room_no = $_POST['room_no'];
$price = $_POST['price'];
$booking_status = $_POST['booking_status'];

$bookingsql = "INSERT INTO booking(room_no, price, booking_status)
VALUES('$room_no', '$price', '$booking_status');";
mysqli_query($conn, $bookingsql);
header("Location: hotelbooking.php");
?>