<?php
include "hoteldb.php";
$room_name = $_POST['room_name'];
$room_floor = $_POST['room_floor'];
$room_status = $_POST['room_status'];
$hotel_id = $_POST['hotel_id'];

$roomsql = "INSERT INTO rooms(room_name, room_floor, room_status, hotel_id)
VALUES('$room_name', '$room_floor', '$room_status', '$hotel_id');";
mysqli_query($conn, $roomsql);
header("Location: hotelrooms.php");
?>