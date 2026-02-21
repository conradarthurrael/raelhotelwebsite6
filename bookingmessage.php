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
border: 4px solid green;
margin-top: 100px;
margin-left: 80px;
background-color: yellowgreen;
opacity: 80%;
font-size: 26px;
text-align: center;
color: green;
justify-self: center;
width: 300px;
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
.viewtickets{
    background-color: green;
    color: white;
    padding: 8px;
    justify-self: center;
    border-radius: 8px;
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
You've successfully purchased your booking tickets. <br><br>
<a href="userbooking.php" class="viewtickets">View Tickets</a>
    </div>
</body>
</html>