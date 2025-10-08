<?php 
include('connection.php');
?>
<?php

session_start();
?>

<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Transport Rentals in Kashmir</title>
  <style>
    * {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  
  
}
/* HEADER */
        .header {
            background-color:rgba(1, 31, 39, 0.97);
            color: white;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 12px rgba(0, 86, 210, 0.3);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        /* Logo */
        .logo {
            display: flex;
            align-items: center;
            cursor: pointer;
            
   
        }

        .logo img {
            width: 150px;
            height: 80px;
            object-fit: contain;
            margin-right: 12px;
           /* border-radius: px;*/
           /* box-shadow: 0 2px 6px #ffcc00;*/
        }

       

        /* NAVIGATION */
        .nav {
            display: flex;
            gap: 30px;
        }

        .nav a {
            position: relative;
            color: white;
            font-weight: 600;
            font-size:20px;
            text-decoration: none;
            padding-bottom: 6px;
            transition: color 0.3s ease;
        }

        .nav a::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            width: 100%;
            height: 3px;
            border-bottom: 3px double white;
            transform: scaleX(0);
            transition: transform 0.3s ease;
            transform-origin: center;
        }

        .nav a:hover,
        .nav a:focus {
            color: #ffcc00;
        }

        .nav a:hover::after,
        .nav a:focus::after {
            transform: scaleX(1);
        }

        /* USER SECTION */
        .user-section {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 600;
        }

        .user-section span {
            transition: color 0.3s ease;
            cursor: default;
        }

        .user-section span:hover {
            color: #ffcc00;
        }

        .circle-profile {
            width: 44px;
            height: 44px;
            background-color: white;
            color: #151514ff;
            font-weight: 700;
            border-radius: 50%;
            display: flex;
            align-items: center;
            border:4px solid #ffcc00;
            justify-content: center;
            text-transform: uppercase;
            font-size: 20px;
            box-shadow: 0 0 6px rgba(196, 210, 0, 0.3);
            user-select: none;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .circle-profile:hover {
            transform: scale(1.1);
            box-shadow: 0 0 12px #ffcc00;
        }

        /* FLOW BUTTON STYLE */
        .btn-login,
        .btn-logout {
            position: relative;
            padding: 10px 30px;
            background-color: transparent;
            border: 2px solid white;
            color: white;
            font-weight: 600;
            font-size: 14px;
            border-radius: 50px;
            overflow: hidden;
            cursor: pointer;
            transition: color 0.4s ease;
            z-index: 1;
        }

        .btn-login::before,
        .btn-logout::before {
            content: "";
            position: absolute;
            left: 50%;
            top: 50%;
            width: 300%;
            height: 300%;
            background-color: white;
            transition: all 0.5s ease;
            border-radius: 50%;
            z-index: 0;
            transform: translate(-50%, -50%) scale(0);
        }

        .btn-login:hover::before,
        .btn-logout:hover::before {
            transform: translate(-50%, -50%) scale(1);
        }

        .btn-login:hover,
        .btn-logout:hover {
            color: #0056d2;
        }

        .btn-login span,
        .btn-logout span {
            position: relative;
            z-index: 1;
        }

        /* CONTENT */
        .main-content {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .main-content h2 {
            font-size: 28px;
            margin-bottom: 15px;
            color: #0056d2;
        }

        .main-content p {
            font-size: 18px;
            line-height: 1.5;
        }

        /* RESPONSIVE */
        @media (max-width: 640px) {
            .header {
                flex-direction: column;
                gap: 12px;
                padding: 15px 20px;
            }

            .nav {
                gap: 20px;
                flex-wrap: wrap;
                justify-content: center;
            }
        }

.text h2{
    font-size: 55px;
    font-weight: 650;
    margin-top: 1%;
    margin-bottom: 10px;
    color:rgba(14, 79, 82, 0.553);
     -webkit-text-stroke: 1px rgb(21, 20, 20);
    line-height: 2;/*text up & down height*/
    text-align: center;
}

.text h2:hover{
     color:rgba(199, 56, 195, 0.553);
     letter-spacing: 5px;
    -webkit-text-stroke: 1px rgb(21, 20, 20);
}


.rentals-container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(270px, 1fr));
  gap: 20px; 
  max-width: 1300px;
  margin: auto;
}

.rental-card {
  background-color: rgb(238, 230, 230);
  border-radius: 10px;
  overflow: hidden;
  margin-top: 6%;
  box-shadow: 0 4px 25px rgba(0, 0, 0, 0.08);
  position: relative;
  display: flex;
  flex-direction: column;
}

.badge {
  position: absolute;
  top: 10px;
  left: 10px;
  background-color: #4caf50;
  color: rgb(251, 250, 250);
  padding: 4px 10px;
  border-radius: 5px;
  font-size: 13px;
  font-weight: bold;
  z-index: 1;
}

.rental-image {
  width: 100%;
  height: 180px;
  object-fit: cover;
}

.rental-info {
  padding: 16px;
}

.rental-info h3 {
  margin: 10px 0 8px;
  font-size: 18px;
  color: #333;
}

.rental-info p {
  margin: 6px 0;
  font-size: 14px;
  color: #666;
}

.transport-icons {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  margin: 10px 0;
}

.transport-icons div {
  background-color: #fcfafa;
  padding: 6px 10px;
  border-radius: 6px;
  font-size: 14px;
  width:110px;
  color: #000;
  display: flex;
  align-items: center;
  margin-left: 1%;
  gap: 5px;
}

.transport-icons img {
  width: 50px;
  height: 40px;
 /* object-fit: contain;*/
}


.btn {
  background-color: #4caf50;
  color: white;
  padding: 10px 14px;
  border: none;
  border-radius: 6px;
  font-weight: bold;
  cursor: pointer;
  margin-top: 10px;
  margin-left: 180px;
}

.btn:hover {
  background-color: #547a50;
}

/*footer*/


.footer {
 background-color:rgba(1, 31, 39, 0.97);
  padding: 50px 30px 20px;
  position: relative;
  margin-top:50px;
}

.footer-container {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  gap: 10px;
}

.footer-box {
  flex: 1 1 220px;
}

.footer-logo {
  width: 140px;
  height: 100px;
  margin-bottom: 10px;
  margin-left: 70px;
}

.book-btn1 {
  margin-top: 15px;
  background-color: #4CAF50;
  border: none;
  padding: 5px 5px;
  color: rgb(24, 23, 23);
  font-weight: bold;
  cursor: pointer;
  border-radius: 5px;
}

.book-btn1:hover{
  background-color: #6c9971;
}
.footer-box h2 {
  margin-top: 20px;
  font-size: 30px;
  color: #fff;
  margin-left: 20px;
}

.footer-box h3 {
  margin-top: 20px;
  font-size: 22px;
  color: #fcfbfb;
  margin-right: 50%;
}

.footer-box h4 {
  margin-top: 20px;
  font-size: 22px;
  color: #fff;
  margin-right: 50%;
}
.footer-box p {
  margin-top: 20px;
  font-size: 18px;
  color: #fff;
  margin-right: 5%;
}


.footer-box ul {
  list-style: none;
  padding: 0;
}

.footer-box ul li a {
  color: #f9f8f8;
  text-decoration: none;
  display: block;
  margin: 10px;
  margin-left: 65px;
  font-size: 16px;
}

.footer-box ul li a:hover {
  color: #dea2a2;
  letter-spacing: 2px;
}


.footer-bottom p{
  border-top: 1px solid #9a9898;
  margin-top: 40px;
  padding-top: 20px;
  display: flex;
  padding-left: 40%;
  flex-wrap: wrap;
  justify-content: space-between;
  align-items: center;
  font-size: 18px;
  color: white;
}



.social ul li {
  display: inline-block;
  padding-right: 5px !important;
}
.footer .col ul li img:hover {
  background-color: #bed0f3;
   border-radius: 10px;
 /* transition: .1s;
  -webkit-transition: .1s;
  -moz-transition: .1s;
   letter-spacing: 1px;*/
}


    </style>
</head>
<body>
   <div class="header">
    <div class="logo" tabindex="0">
        <img src="main/logo/1.png" alt="Logo" />

    </div>

    <nav class="nav" role="navigation" aria-label="Main menu">
        <a href="dashboard.php" tabindex="0">Home</a>
        <a href="package.php" tabindex="0">Packages</a>
        <a href="activities.php" tabindex="0">Activities</a>
        <a href="transport.php" tabindex="0">Transport</a>
        <a href="contact us.php" tabindex="0">Contact Us</a>
         <a href="gallery.php" tabindex="0">Gallery </a>
         <a href="booking.php" tabindex="0">booking </a>
    </nav>

    <div class="user-section">
        <?php if (isset($_SESSION['username'])): ?>
            <span><?= htmlspecialchars($_SESSION['username']) ?></span>
            <div class="circle-profile" aria-label="User initial">
                <?= strtoupper(substr($_SESSION['username'], 0, 1)) ?>
            </div>
            <form method="POST" action="logout.php" style="margin: 0;">
                <button type="submit" class="btn-logout"><span>Logout</span></button>
            </form>
        <?php else: ?>
            <a href="login.php" class="btn-login"><span>Login</span></a>
        <?php endif; ?>
    </div>
</div>

<div class="text">
        <h2>Transport</h2>
    </div>


  <div class="rentals-container">
    
    <!-- Card 1 - Sedans -->
    <div class="rental-card">
      <div class="badge">30km</div>
      <img src="main/transport/1.png" alt="Sedans" class="rental-image">
      <div class="rental-info">
        <h3>Sedans For Rent In Kashmir</h3>
        <p>Available Transport :</p>
        <div class="transport-icons">
          <div><img src="main/logo/18.png" alt="car"> Amaze</div>
          <div><img src="main/logo/18.png" alt="car"> Aura</div>
          <div><img src="main/logo/18.png" alt="car"> Dzire</div>
          <div><img src="main/logo/18.png" alt="car"> Swift</div>
        </div>
        <a href="booking.php"><button class="btn">book now!</button></a>
      </div>
    </div>

    <!-- Card 2 - Motorbikes -->
    <div class="rental-card">
      <div class="badge green">45km</div>
      <img src="main/transport/2.png" alt="Motorbikes" class="rental-image">
      <div class="rental-info">
        <h3>Motorbikes For Rent In Kashmir</h3>
        <p>Available Transport :</p>
        <div class="transport-icons">
          <div><img src="main/logo/19.png" alt="Motorbikes"> Enfield</div>
          <div><img src="main/logo/19.png" alt="Motorbikes"> KTM</div>
          <div><img src="main/logo/19.png" alt="Motorbikes"> V-Strom</div>
          <div><img src="main/logo/19.png" alt="Motorbikes"> Xpulse</div>
        </div>
         <a href="booking.php"><button class="btn">book now!</button></a>
      </div>
    </div>

    <!-- Card 3 - Minibuses -->
    <div class="rental-card">
      <div class="badge">30km</div>
      <img src="main/transport/3.png" alt="Minibuses" class="rental-image">
      <div class="rental-info">
        <h3>Minibuses For Rent In Kashmir</h3>
        <p>Available Transport :</p>
        <div class="transport-icons">
          <div><img src="main/logo/20.png" alt="Minibuses"> Eicher</div>
          <div><img src="main/logo/20.png" alt="Minibuses"> Force</div>
          <div><img src="main/logo/20.png" alt="Minibuses"> Tata</div>
          <div><img src="main/logo/20.png" alt="Minibuses"> Volvo</div>
        </div>
         <a href="booking.php"><button class="btn">book now!</button></a>
      </div>
    </div>

    <!-- Card 4 - SUVs -->
    <div class="rental-card">
      <div class="badge">30km</div>
      <img src="main/transport/4.png" alt="SUVs" class="rental-image">
      <div class="rental-info">
        <h3>SUVs For Rent In Kashmir</h3>
        <p>Available Transport :</p>
        <div class="transport-icons">
          <div><img src="main/logo/21.png" alt="SUVs"> Creta</div>
          <div><img src="main/logo/21.png" alt="SUVs"> Fortuner</div>
          <div><img src="main/logo/21.png" alt="SUVs"> Hector</div>
          <div><img src="main/logo/21.png" alt="SUVs"> XUV</div>
        </div>
         <a href="booking.php"><button class="btn">book now!</button></a>
      </div>
    </div>
</div>
<!-- ----------------------Footer ------------------------------------>

<footer class="footer">
    <div class="footer-container">
      <div class="footer-box">
        <img src="main/logo/1.png" alt="Logo" class="footer-logo">
        <h2>Affordable Kashmir<br>Tour Packages!</h2>
        <button class="book-btn1"><a href="booking.php">Book now!</a></button>
      </div>

      <div class="footer-box">
        <h3>Quick Link</h3>
        <ul>
          <li><a href="package.php">Packages</a></li>
          <li><a href="transport.php">Transport</a></li>
          <li><a href="activities.php">Activities</a></li>
          <li><a href="contact us.php">Contact Us</a></li>
        </ul>
      </div>

      <div class="footer-box">
        <h4>📞 More Inquiry</h4>
        <p>+91 9596000323</p>
        <h4>📩 Send Mail</h4>
        <p>jktourism1919@gmail.com</p>
        <h4>📍 Office Address</h4>
        <p>Gulmarg, jammu and kashmir</p>
      </div>

      <div class="footer-box">
        <h3>We Are Here</h3>
        <p>Join us Today and enjoy your holidays hassles</p>
      </div>
    </div>

    <div class="footer-bottom">
      <div class="col social">
    <ul>
      <li><a href="dashboard.php"> <img src="main/logo/12.png" width="32" style="width: 32px;"></a></li>
      <li><a href="dashboard.php"><img src="main/logo/13.png" width="32" style="width: 32px;"></a></li>
      <li><a href="dashboard.php"><img src="main/logo/14.png" width="32" style="width: 32px;"></a></li>
      <li><a href="dashboard.php"><img src="main/logo/15.png" width="32" style="width: 32px;"></a></li>
      <li><a href="dashboard.php"><img src="main/logo/16.png" width="32" style="width: 32px;"></a></li>
      <li><a href="dashboard.php"><img src="main/logo/17.png" width="32" style="width: 32px;"></a></li>
    </ul>
  </div>
  
      <p>&copy;Copyright 2025 . All Rights Reserved.</p>
      
    </div>
  </footer>

</div>
</div>


</body>
</html>