<?php
include "hoteldb.php";
$user_id6 = $_POST['user_id6'];
$booking_id = $_POST['booking_id'];
$card_number = $_POST['card_number'];
$card_pin = $_POST['card_pin'];
$status = "SOLD";

$sql9 = "INSERT INTO transactions(user_id, booking_id, card_number, card_pin, status)
VALUES('$user_id6','$booking_id','$card_number','$card_pin','$status');";
mysqli_query($conn, $sql9);
header("Location: bookingmessage.php");
?>