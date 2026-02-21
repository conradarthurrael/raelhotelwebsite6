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
margin-top: 100px;
margin-left: 80px;
margin-right: 80px;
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
    color: black;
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

.img2 {
            scroll-snap-align: start;
            width: 100%;
            height: auto;
            object-fit: cover;
            margin: 0 auto;
            animation-name: animate;
            animation-duration: 15s;
            animation-iteration-count: infinite;
}
@keyframes animate{
            0%{
                transform: translateX(0);
            }
            25%{
                transform: translateX(-100%);
            }
            50%{
                transform: translateX(-200%);
            }
            75%{
                transform: translateX(-300%);
            }
            100%{
                transform: translateX(-400%);
            }
        }
        .buttons {
            margin-left: 280px;
        }
        .buttons a {
            border-radius: 0.5rem;
            border: 5px solid white;
            background-color: transparent;
            display: inline-block;
            position: relative;
            opacity: 1;
        }

        .buttons a:hover {
            border: 8px solid gold;
        }
        .slides {
            position: relative;
            display: flex;
            overflow: hidden;
            scroll-snap-type: mandatory;
            scroll-behavior: smooth;
            max-width: 600px;
            max-height: 400px;
            margin-left: 10px;
            margin-top: 20px;
            border-radius: 10px;
            object-fit: cover;
            box-shadow: 3px 4px 4px 4px black;
        }
        .hms{
            position: absolute;
            top: 35%;
            right: 9%;
        }

        .p1{
            color: white;
            text-align: center;
            font-size: 20px;
        }
        .divp{
            width: 550px;
            border-bottom: 2px solid white;
            border-right: 2px solid white;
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
        .logout{
            background-color: white;
            font-size: 26px;
            color: black;
            margin-left: 230px;
            padding: 2px;
            border-radius: 4px;
        }
        .logout:hover{
            background-color: black;
            color: white;
        }
        .h1welcome{
            color: white;
            font-size: 20px;
            text-align: center;
            width: 400px;
            justify-self: center;
        }
</style>
<html>
<head>
    <title>Login</title>
</head>
<body>
<?php
    session_start();

    if(!isset($_SESSION['user_id']) && $_SESSION['user_type'] !== 'manager'){
        header("Location: hoteldashboard.php");
        exit();
    }
    ?>
    <nav class="navbar">
    <ul>
    <h1 class="h1title">Hotel Management System</h1>
    <li><a href="hotelhomepage.php">Home</a></li>
    <li><a href="hotelusers.php">Users</a></li>
    <li><a href="hotels.php">Hotels</a></li>
    <li><a href="hotelrooms.php">Rooms</a></li>
    <li><a href="hotelbooking.php">Booking</a></li>
    <li><a href="reservations.php">Reservations</a></li>
    <li><a href="hotelabout.php">About Us</a></li>
    <li><a href="hotelcontact.php">Contact Us</a></li>
</ul>
</nav>
<div class="formcontainer">
<div class="slides">
            <img src="bedroom1.avif" class="img2" id="slide1">
            <img src="bedroom2.avif" class="img2" id="slide2">
            <img src="pool1.avif" class="img2" id="slide3">
            <img src="building2.avif" class="img2" id="slide4">
            <img src="building2.avif" class="img2" id="slide5">
    </div>
            <div class="buttons">
                <a href="#slide1"></a>
                <a href="#slide2"></a>
                <a href="#slide3"></a>
                <a href="#slide4"></a>
                <a href="#slide5"></a>
    </div>
            
<div class="hms">
<h1 class="h1welcome">Welcome <b class="h12"><?= $_SESSION['name'] ?></b></h1>
<br>
<br>

                <h1 class="h1">Welcome to <b class="h12">HotelMS</b></h1>
                <div class="divp">
                <p class="p1">Welcome to the hotel management system where you
                    are taken to the fastest booking available around the
                    world. You can book quickly to a desired hotel room anytime
                    you want. It is quick and easy fast for guests
                    who wants to use our system, We'd like to thank the users for using
                    this website, thank you.
                </p>
    </div>
    <br>
                <a href="hotellogout.php" class="logout">Log Out</a>
    </div>
</body>
</html>