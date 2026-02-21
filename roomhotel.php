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
justify-items: center
width: 1150px;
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
        .hotelrooms{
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
    <h2 class="h2">Hotel Rooms</h2>
<?php
    include "hoteldb.php";
    ?>
    <table>
        <tr>
            <th>Room No.</th>
            <th>Room Name</th>
            <th>Room Floor</th>
            <th>Room Status</th>
            <th>Hotel Name</th>
            <th>Date Added</th>
            <th>Actions</th>
            <th><a href="newroom.php" class="newhotelbutton">New</a></th>
        </tr>
    <?php
    $hotel_id = $_GET['hotel_id'];
    $rooms = mysqli_query($conn, "SELECT * FROM rooms INNER JOIN hotels ON 
    rooms.hotel_id = hotels.hotel_id WHERE rooms.hotel_id = $hotel_id");
    while($row = mysqli_fetch_assoc($rooms)){
        ?>
        <tr class="tr">
        <td class="td"><?= $row['room_no'] ?></td>
        <td class="td"><?= $row['room_name'] ?></td>
        <td class="td"><?= $row['room_floor'] ?></td>
        <td class="td"><?= $row['room_status'] ?></td>
        <td class="td"><?= $row['hotel_name'] ?></td>
        <td class="td"><?= $row['datehotel_created'] ?></td>
        <td class="edit"><a name = "edit" href="hotelupdate3.php?room_no=<?=$row['room_no']?>">🖋</a></td>
        <td class="del"><a href="hoteldelete3.php?room_no=<?=$row['room_no']?>" onclick
        ="return confirm('Delete this Room?')">🗑</a></td>
        <?php } ?>
    </tr>
    </table>
    </div>
</body>
</html>