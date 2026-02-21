<?php include "hoteldb.php"; ?>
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
margin-top: 100px;
background-color: black;
margin-left: 80px;
width: 300px;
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
    cursor: pointer;
    color: white;
}
.submitbutton{
    background-color: transparent;
    box-shadow: 1px 1px 1px 2px gold;
    font-size: 20px;
    align-text: center;
    justify-self: center;
    padding-left: 100px;
    padding-right: 82px;
    padding-bottom: 10px;
    padding-top: 10px;
    border: 2px solid gold;
    color: white;
    cursor: pointer;
    margin-top: 10px;
}
.submitbutton:hover{
    background-color: gold;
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
    color: yellow;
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
.loginnote{
    color: white;
}
.login{
    background-color: white;
    color: black;
    border-radius: 4px;
    box-shadow: 2px 2px 3px 4px white;
    font-size: 20px;
    width: 46px;
    cursor: pointer;
    padding: 5px;
}
a{
    text-decoration: none;
    color: black;
}
.forms{
display: flex;
}
.divform{
padding: 14px;
}
.a3{
    color: black;
}
</style>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <nav class="navbar">
    <ul>
    <h1 class="h1title">Hotel Management System</h1>
    <li><a href="hotelhomepage.php">Home</a></li>
    <li><a href="hotelusers.php">Users</a></li>
    <li><a href="hotels.php">Hotels</a></li>
    <li class="hotelrooms"><a href="hotelrooms.php" class="a7">Rooms</a></li>
    <li><a href="hotelbooking.php">Booking</a></li>
    <li><a href="reservations.php">Reservations</a></li>
    <li><a href="hotelabout.php">About Us</a></li>
    <li><a href="hotelcontact.php">Contact Us</a></li>
</ul>
</nav>
<div class="formcontainer">
<h2>Edit Hotel</h2>
<?php
include "hoteldb.php";
$hotel_id = $_GET['hotel_id'];

if(isset($_POST['submit10'])) {
$hotel_name = $_POST['hotel_name'];
$hotel_location = $_POST['hotel_location'];
$hotel_class = $_POST['hotel_class'];

mysqli_query($conn, "UPDATE hotels SET hotel_name='$hotel_name', hotel_location='$hotel_location', 
hotel_class='$hotel_class' WHERE
hotel_id='$hotel_id'");
header("Location: hotels.php");
}
$result6 = mysqli_query($conn, "SELECT * FROM hotels WHERE hotel_id='$hotel_id'");
$hotels2 = mysqli_fetch_assoc($result6);
?>

<form method="POST" class="forms">
    <div class="divform">
    <label>Hotel Name</label><br>
    <input type="text" name="hotel_name" placeholder="Hotel Name" required><br><br>

    <label>Hotel Location</label><br>
    <input type="text" name="hotel_location" placeholder="Hotel Location" required><br><br>

    <label>Hotel Class</label><br>
    <input type="text" name="hotel_class" placeholder="Hotel Class" required><br><br>


    <button type="submit" name="submit10" class="submitbutton">Update</button>
        </div>
</form>
</div>
</body>
</html>