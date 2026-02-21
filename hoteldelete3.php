<?php
include "hoteldb.php";

$room_no = $_GET['room_no'];
mysqli_query($conn, "DELETE FROM rooms WHERE room_no='$room_no'");
header("Location: hotelrooms.php");
?>