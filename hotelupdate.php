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
width: 600px;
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
a:hover{
    color: white;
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
<h2>Edit User</h2>
<?php
include "hoteldb.php";
$user_id2 = $_GET['user_id'];

if(isset($_POST['submit8'])) {
$hotelfullname = $_POST['hotelfullname'];
$hotelemail = $_POST['hotelemail'];
$hotelpassword = $_POST['hotelpassword'];
$hotelage = $_POST['hotelage'];
$hotelgender = $_POST['hotelgender'];
$hoteladdress = $_POST['hoteladdress'];
$hotelcontactno = $_POST['hotelcontactno'];
$hotelusertype = $_POST['hotelusertype'];
$hoteldob = $_POST['hoteldob'];

mysqli_query($conn, "UPDATE hotelusers SET name='$hotelfullname', email='$hotelemail', 
password='$hotelpassword', age='$hotelage', sex='$hotelgender', address='$hoteladdress', 
contactno='$hotelcontactno', user_type='$hotelusertype', date_of_birth='$hoteldob' WHERE
user_id='$user_id2'");
header("Location: hotelusers.php");
}
$result5 = mysqli_query($conn, "SELECT * FROM hotelusers WHERE user_id='$user_id2'");
$hoteluser = mysqli_fetch_assoc($result5);
?>

<form method="POST" class="forms">
    <div class="divform">
    <label>Fullname</label><br>
    <input type="text" name="hotelfullname" placeholder="Full name" required><br><br>

    <label>Email</label><br>
    <input type="text" name="hotelemail" placeholder="Email" required><br><br>

    <label>Password</label><br>
    <input type="password" name="hotelpassword" placeholder="password" required><br><br>

    <label>Age</label><br>
    <input type="text" name="hotelage" placeholder="Age" required><br><br>

    <label>Sex</label><br>
    <input type="text" name="hotelgender" placeholder="Sex" required><br><br>
</div>
<div class="divform">
    <label>Address</label><br>
    <input type="text" name="hoteladdress" placeholder="Address" required><br><br>
    
    <label>Contact No.</label><br>
    <input type="text" name="hotelcontactno" placeholder="Contact No." required><br><br>

    <label>User Type</label><br>
    <input type="text" name="hotelusertype" placeholder="User Type" required><br><br>

    <label>Date of Birth(yyyy/mm/dd)</label><br>
    <input type="text" name="hoteldob" placeholder="Date of Birth" required><br><br>

    <button type="submit" name="submit8" class="submitbutton">Update</button>
    <p class="loginnote">Already have an account?</p><p class="login">
        <a href="hoteldashboard.php" class="a3">Login</a></p>
        </div>
</form>
</div>
</body>
</html>