<?php
include "hoteldb.php";

$hotel_id = $_GET['hotel_id'];
mysqli_query($conn, "DELETE FROM hotels WHERE hotel_id='$hotel_id'");
header("Location: hotels.php");
?>