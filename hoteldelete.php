<?php
include "hoteldb.php";

$user_id = $_GET['user_id'];
mysqli_query($conn, "DELETE FROM hotelusers WHERE user_id='$user_id'");
header("Location: hotelusers.php");
?>