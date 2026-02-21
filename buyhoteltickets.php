<!DOCTYPE html>
<style>
    body{
        background-image: url("building2.avif");
        background-repeat: no-repeat;
        background-size: cover;
    }
.formcontainer{
justify-self: center;
padding-left: 50px;
padding-right: 50px;
padding-bottom: 50px;
padding-top: 20px;
border: 4px solid white;
margin-top: 20px;
background-color: black;
margin-left: 90px;
}
h2 {
    color: white;
}
label{
    color: white;
}
.navbar{
justify-content: space-between;
display: flex;
background-color: black;
opacity: 80%;
}
li{
    list-style: none;
    display: inline-block;
    margin: 2px;
    padding: 8px;
    background-color: white;
    color: black;
    border-radius: 10px;
}
li:hover{
    background-color: transparent;
    color: white;
    cursor: pointer;
}
.loginbutton{
    background-color: transparent;
    box-shadow: 1px 1px 1px 2px white;
    font-size: 20px;
    align-text: center;
    justify-self: center;
    padding-left: 100px;
    padding-right: 105px;
    padding-bottom: 10px;
    padding-top: 10px;
    border: 2px solid white;
    color: white;
    cursor: pointer;
    margin-top: 10px;
}
.loginbutton:hover{
    background-color: white;
    color: black;
}
label{
    font-size: 20px;
}
input{
    font-size: 20px;
}
h2{
    font-size: 30px;
}
.h1title{
    justify-self: center;
    align-text: center;
    background-color: white;
    color: black;
    padding: 8px;
    border-radius: 10px;
    margin-left: 600px;
}
.signupnote{
    color: white;
}
.signup{
    background-color: white;
    color: black;
    border-radius: 4px;
    box-shadow: 2px 2px 3px 4px white;
    font-size: 20px;
    width: 62px;
    cursor: pointer;
    padding: 5px;
}
a{
    text-decoration: none;
    color: black;
}
.transbutton{
    background-color: transparent;
    box-shadow: 1px 1px 1px 2px gold;
    font-size: 20px;
    align-text: center;
    justify-self: center;
    padding-left: 96px;
    padding-right: 96px;
    padding-bottom: 10px;
    padding-top: 10px;
    border: 2px solid gold;
    color: white;
    cursor: pointer;
    margin-top: 10px;
}
.transbutton:hover{
    background-color: white;
    color: black;
}
.a3{
    background-color: white;
    color: black;
}
h3{
    background-color: white;
    color: black;
    padding: 4px;
    width: 176px;
    border-radius: 4px;
}
.hideinput{
    display: none;
}
</style>
<html>
<head>
    <title>Login</title>
</head>
<body>
<?php
    session_start();
    $user_id = $_SESSION['user_id'];
    ?>
    <nav class="navbar">
    <ul>
    <h1 class="h1title">Hotel Management System</h1>
    <li><a href="hoteluserhomepage.php">Home</a></li>
    <li><a href="userbooking.php">Booking</a></li>
    <li><a href="userhotels.php">Hotels</a></li>
    <li><a href="userhotelrooms.php">Rooms</a></li>
    <li><a href="userhoteltickets.php">Tickets</a></li>
    <li><a href="hotelabout.php">About Us</a></li>
    <li><a href="hotelcontact.php">Contact Us</a></li>
</ul>
</nav>
<div class="formcontainer">
    <form method="POST" action="#">
<h2>Book a Room</h2>
<h3>Confirmation details</h3>
<input type="text" name="user_id6" class="hideinput" value=<?=$user_id?>><br>
<label>Enter Debit/Credit Card number</label><br>
<input type="text" name="card_number" required><br><br>
<label>Enter Pin</label><br>
<input type="text" name="card_pin" required><br><br>
<input type="submit" name="submit9" class="transbutton">
</form>
</div>
<?php
include "hoteldb.php";
$user_id6 = $_POST['user_id6'];
$booking_id = $_GET['booking_id'];
$card_number = $_POST['card_number'];
$card_pin = $_POST['card_pin'];
$status = "SOLD";

$sql9 = "INSERT INTO transactions(user_id, booking_id, card_number, card_pin, status)
VALUES('$user_id6','$booking_id','$card_number','$card_pin','$status');";
mysqli_query($conn, $sql9);
$sql10 = "UPDATE booking SET booking_status = 'Unavailable' WHERE booking_id=$booking_id";
mysqli_query($conn, $sql10);
header("Location: bookingmessage.php");
?>
</body>
</html>