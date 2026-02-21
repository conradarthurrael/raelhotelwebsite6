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
background-color: black;
opacity: 80%;
justify-self: center;
width: 600px;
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
.edit a{
    text-align: center;
    border: 2px solid white;
    color: white;
    font-size: 24px;
    background-color: yellowgreen;
    padding-right: 35px;
    padding-left: 35px;
}
.del a{
    text-align: center;
    border: 2px solid white;
    color: white;
    font-size: 24px;
    background-color: red;
    padding-right: 25px;
    padding-left: 25px;
}
.edit{
    background-color: white;
}
.del{
    background-color: white;
}
.newhotelbutton {
    background-color: yellowgreen;
    color: white;
    padding-left: 10px;
    padding-right: 10px;
}
.ph{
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
    <li class="hotelhighlights"><a href="userbooking.php" class="a7">Booking</a></li>
    <li><a href="userhotels.php">Hotels</a></li>
    <li><a href="userhotelrooms.php">Rooms</a></li>
    <li><a href="userhoteltickets.php">Tickets</a></li>
    <li><a href="hotelabout.php">About Us</a></li>
    <li><a href="hotelcontact.php">Contact Us</a></li>
</ul>
</nav>
<?php
    session_start();
    $user_id = $_SESSION['user_id'];
    ?>
<div class="formcontainer">
    <h2 class="ph">Purchase History</h2>
<?php
    include "hoteldb.php";
    ?>
    <table>
        <tr>
            <th>Ticket ID</th>
            <th>Hotel Name</th>
            <th>Room Name</th>
            <th>Room Floor</th>
        </tr>
    <?php
    $transactions = mysqli_query($conn, "SELECT * FROM transactions 
    INNER JOIN booking ON booking.booking_id = transactions.booking_id 
    INNER JOIN rooms ON booking.room_no = rooms.room_no INNER JOIN 
    hotels ON rooms.hotel_id = hotels.hotel_id WHERE user_id = $user_id");
    while($row = mysqli_fetch_assoc($transactions)){
        ?>
        <tr class="tr">
        <td class="td"><?= $row['booking_id'] ?>1001</td>
        <td class="td"><?= $row['hotel_name'] ?></td>
        <td class="td"><?= $row['room_name'] ?></td>
        <td class="td"><?= $row['room_floor'] ?></td>
        <?php } ?>
    </tr>
    </table>
    </div>
</body>
</html>