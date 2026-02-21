<!DOCTYPE html>
<style>
    body{
        background-image: url("building2.avif");
        background-repeat: no-repeat;
        background-size: cover;
    }
.formcontainer{
padding-left: 20px;
padding-right: 20px;
padding-bottom: 50px;
padding-top: 20px;
border: 4px solid white;
margin-top: 20px;
background-color: black;
opacity: 80%;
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
    margin-left: 80px;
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
.newaccount{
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
    <li class="hotelhighlights"><a href="hotelusers.php" class="a7">Users</a></li>
    <li><a href="hotels.php">Hotels</a></li>
    <li><a href="hotelrooms.php">Rooms</a></li>
    <li><a href="hotelbooking.php">Booking</a></li>
    <li><a href="reservations.php">Reservations</a></li>
    <li><a href="hotelabout.php">About Us</a></li>
    <li><a href="hotelcontact.php">Contact Us</a></li>
</ul>
</nav>
<div class="formcontainer">
    <h2 class="h2">User List</h2>
<?php
    include "hoteldb.php";
    ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Age</th>
            <th>Sex</th>
            <th>Address</th>
            <th>Contact No.</th>
            <th>User Type</th>
            <th>Date of Birth</th>
            <th>Status</th>
            <th>Actions</th>
            <th><a href="hotelregister.php" class="newaccount">New</a></th>
        </tr>
    <?php
    $hotelusers = mysqli_query($conn, "SELECT * FROM hotelusers");
    while($row = mysqli_fetch_assoc($hotelusers)){
        ?>
        <tr class="tr">
        <td class="td"><?= $row['user_id'] ?></td>
        <td class="td"><?= $row['name'] ?></td>
        <td class="td"><?= $row['email'] ?></td>
        <td class="td"><?= $row['age'] ?></td>
        <td class="td"><?= $row['sex'] ?></td>
        <td class="td"><?= $row['address'] ?></td>
        <td class="td"><?= $row['contactno'] ?></td>
        <td class="td"><?= $row['user_type'] ?></td>
        <td class="td"><?= $row['date_of_birth'] ?></td>
        <td class="td"><?= $row['status'] ?></td>
        <td class="edit"><a name = "edit" href="hotelupdate.php?user_id=<?=$row['user_id']?>">🖋</a></td>
        <td class="del"><a href="hoteldelete.php?user_id=<?=$row['user_id']?>" onclick
        ="return confirm('Delete this user?')">🗑</a></td>
        <?php } ?>
    </tr>
    </table>
    </div>
</body>
</html>