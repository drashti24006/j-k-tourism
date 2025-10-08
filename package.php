<?php 
include('connection.php');
?>
<?php

session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Courses</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    body {
      background: #c9cece98;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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

    .package-card {
      display: flex;
      background: #d6edfc;
      border-radius: 15px;
      overflow: hidden;
      width:1000px;
      margin-left:130px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      margin-bottom: 25px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .package-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

    .package-img {
      width: 300px;
      height: 200px;
      object-fit: cover;
      position: relative;
    }

    .discount-badge {
      position: absolute;
      top: 10px;
      left: 10px;
      background: #ff5722;
      color: #fff;
      font-size: 0.85rem;
      font-weight: bold;
      padding: 5px 10px;
      border-radius: 20px;
    }

    .package-content {
      flex: 1;
      padding: 15px 20px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .package-title {
      font-size: 1.4rem;
      font-weight: 700;
      color: #2c3e50;
    }

    .package-details {
      font-size: 0.95rem;
      color: #444;
    }

    .package-price-box {
      background: #f8f9fa;
      text-align: center;
      padding: 10px;
      min-width: 140px;
    }

    .rating-badge {
      background: #4caf50;
      color: white;
      padding: 4px 10px;
      font-size: 0.8rem;
      border-radius: 5px;
      margin-bottom: 5px;
      display: inline-block;
    }

    .old-price {
      text-decoration: line-through;
      color: gray;
      font-size: 0.9rem;
    }

    .new-price {
      color: #e53935;
      font-size: 1.2rem;
      font-weight: bold;
    }

    .book-btn {
      background: #ff5722;
      color: white;
      border: none;
      padding: 6px 15px;
      font-size: 0.9rem;
      border-radius: 5px;
      transition: background 0.3s ease;
    }

    .book-btn:hover {
      background: #e64a19;
    }

    @media (max-width: 768px) {
      .package-card {
        flex-direction: column;
      }
      .package-img {
        width: 100%;
        height: 220px;
      }
    }
    /*footer*/
.footer {
 background-color:rgba(1, 31, 39, 0.97);
  padding: 50px 30px 20px;
  position: relative;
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
        <h2>Explore our packages</h2>
    </div>
<div class="container mt-3">

<?php 
$sql="SELECT * FROM package";
$result=mysqli_query($conn,$sql);

while($data=mysqli_fetch_array($result))
{
?>
<form method="post" action="https://www.sandbox.paypal.com/cgi-bin/webscr">

<input type="hidden" name="business" value="sb-jply244635966@business.example.com">
<input type="hidden" name="item_name" value="<?php echo $data['name'];?>">
<input type="hidden" name="item_number" value="<?php echo $data['id'];?>">
<input type="hidden" name="amount" value="<?php echo $data['price'];?>">
<input type="hidden" name="currency_code" value="USD">
<input type="hidden" name="no_shipping" value="1">
<input type="hidden" name="cmd" value="_xclick">
<input type="hidden" name="return" value="http://localhost:8080/j&k%20tourism/success.php">
<input type="hidden" name="cancel_return" value="http://localhost:8080/j&k%20tourism/cancel.php">


<div class="package-card">
    <div style="position:relative;">
      <span class="discount-badge"><?php echo $data['discount'];?> OFF</span>
      <img src="main/package/<?php echo $data['image'];?>" class="package-img" alt="<?php echo $data['name'];?>">
    </div>
    <div class="package-content">
      <div>
        <h4 class="package-title"><?php echo $data['name'];?></h4><br>
        <p class="package-details">
          <b><?php echo $data['nights_days'];?></b>• <?php echo $data['location'];?> <br>
         <?php echo $data['plan'];?><br>
 <?php echo $data['facility'];?>
        </p>
      </div>
      <div>
        <span></span>
      </div>
    </div>
    <div class="package-price-box">
      <span class="rating-badge"><?php echo $data['rating'];?></span><br><br>
      <span class="old-price">INR.<?php echo $data['strike'];?></span><br>
      <span class="new-price">INR.<?php echo $data['price'];?><h6>(per person)</h6></span>
      <button type="submit" class="book-btn mt-2">book now!</button>
    </div>
</div>

</form>
<?php } ?>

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
