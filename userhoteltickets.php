<!DOCTYPE html>
<style>
    body{
        background-image: url("building2.avif");
        background-repeat: no-repeat;
        background-size: cover;
    }
.formcontainer{
padding-left: 50px;
padding-right: 50px;
padding-bottom: 50px;
padding-top: 20px;
border: 4px solid white;
margin-top: 20px;
margin-left: 80px;
background-color: black;
opacity: 80%;
justify-self: center;
width: 950px;
justify-items: center;
}
h2 {
    color: gold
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
    border-radius: 10px;
}
li:hover{
    background-color: transparent;
    color: white;
    cursor: pointer;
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
a{
    text-decoration: none;
    color: black;
}
a:hover{
    color: white;
}
        .buttons {
            margin-left: 280px;
        }
        .h12{
            background-color: white;
            color: black;
            padding: 2px;
            border-radius: 10px;
            text-align: center;
        }
        .h1{
            color: white;
            text-align: center;
        }
        .hotelhighlights{
            background-color: transparent;
            color: white;
            border: 2px solid white;
        }
        .a7{
            color: white;
        }
    }
table{
    justify-self: center;
    border: 2px solid black;
    background-color: white;
    width: 1600px;
}
.td{
    color: black;
    font-size: 24px;
    justify-self: center;
    background-color: white;
    text-align: center;
}
th{
    color: black;
    font-size: 24px;
    justify-self: center;
    background-color: gold;
    text-align: center;
}
.buy a{
    text-align: center;
    border: 2px solid white;
    color: white;
    font-size: 24px;
    background-color: yellowgreen;
    padding-right: 35px;
    padding-left: 35px;
}
.reserve a{
    text-align: center;
    border: 2px solid white;
    color: white;
    font-size: 24px;
    background-color: darkgray;
    padding-right: 25px;
    padding-left: 25px;
}
.buy{
    background-color: white;
}
.reserve{
    background-color: white;
}
.h2{
    color: gold;
    justify-self: center;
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
    <li><a href="hoteluserhomepage.php">Home</a></li>
    <li><a href="userbooking.php">Booking</a></li>
    <li><a href="userhotels.php">Hotels</a></li>
    <li><a href="userhotelrooms.php">Rooms</a></li>
    <li class="hotelhighlights"><a href="userhoteltickets.php" class="a7">Tickets</a></li>
    <li><a href="hotelabout.php">About Us</a></li>
    <li><a href="hotelcontact.php">Contact Us</a></li>
</ul>
</nav>
<div class="formcontainer">
    <h2 class="h2">Booking Tickets List</h2>
<?php
    include "hoteldb.php";
    ?>
    <table>
        <tr>
            <th>Booking ID</th>
            <th>Room Name</th>
            <th>Hotel Name</th>
            <th>Price</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    <?php
    $booking = mysqli_query($conn, "SELECT * FROM booking INNER JOIN rooms ON 
    rooms.room_no = booking.room_no INNER JOIN hotels ON rooms.hotel_id = 
    hotels.hotel_id WHERE booking_status = 'Available'");
    while($row = mysqli_fetch_assoc($booking)){
        ?>
        <tr class="tr">
        <td class="td"><?= $row['booking_id'] ?></td>
        <td class="td"><?= $row['room_name'] ?></td>
        <td class="td"><?= $row['hotel_name'] ?></td>
        <td class="td"><?= $row['price'] ?></td>
        <td class="td"><?= $row['booking_status'] ?></td>
        <td class="buy"><a href="buyhoteltickets.php?booking_id=<?=$row['booking_id']?>">Book</a></td>
        <?php } ?>
    </tr>
    </table>
    </div>
</body>
</html>