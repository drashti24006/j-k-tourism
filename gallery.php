<?php 
include('connection.php');
?>
<?php

session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Image Gallery</title>
  <style>
    * {
     
      margin: 0;
      padding: 0;
    }

    body {
      font-family: Arial, sans-serif;
      background-color: #da7d7d6a;
     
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


    h1 {
      text-align: center;
      margin-top: 40px;
       margin-bottom: 40px;
      color: #333;
      font-family: cursive;
    }

    .gallery {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
       padding: 40px;
    }

    .gallery-item {
      overflow: hidden;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      background-color: #fff;
      transition: transform 0.3s ease;
      text-align: center;
    }

    .gallery-item:hover {
      transform: scale(1.05);
    }

    .gallery-item img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      display: block;
      transition: 0.3s ease;
    }

    .gallery-item:hover img {
      filter: brightness(0.85);
    }

    .caption {
      padding: 10px;
      font-size: 16px;
      color: #555;
      background-color: #fff;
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
<!-------------------------------- photos ? ------------------------------>
  <h1>--- bungee jumping ---</h1>

  <div class="gallery">
    <div class="gallery-item">
      <img src="file/bungee jumping/batamloo (2).jpg" alt="Image 1">
      <div class="caption">batamloo</div>
    </div>
    <div class="gallery-item">
      <img src="file/bungee jumping/bemina.jpg" alt="Image 2">
      <div class="caption">beminal</div>
    </div>
    <div class="gallery-item">
      <img src="file/bungee jumping/dalgate.jpg" alt="Image 3">
      <div class="caption">dalgate</div>
    </div>
    <div class="gallery-item">
      <img src="file/bungee jumping/jawahar nagar.jpg" alt="Image 4">
      <div class="caption">jawahar nagar</div>
    </div>
    <div class="gallery-item">
      <img src="file/bungee jumping/karan nagar.jpg" alt="Image 5">
      <div class="caption">karan nagar</div>
    </div>
    <div class="gallery-item">
      <img src="file/bungee jumping/khanyar.jpg" alt="Image 6">
      <div class="caption">khanyar</div>
    </div>
    <div class="gallery-item">
      <img src="file/bungee jumping/lal chowk.jpg" alt="Image 7">
      <div class="caption">lal chowk</div>
    </div>
    <div class="gallery-item">
      <img src="file/bungee jumping/nowgam.jpg" alt="Image 8">
      <div class="caption">nowgam</div>
    </div>
    <div class="gallery-item">
      <img src="file/bungee jumping/raj bagh.jpg" alt="Image 9">
      <div class="caption">raj bagh</div>
    </div>
    <div class="gallery-item">
      <img src="file/bungee jumping/sanat nagar.jpg" alt="Image 10">
      <div class="caption">sanat nagar</div>
    </div>
  </div>

  <!-------------------------------- photos ? ------------------------------>
  <h1>--- camping ---</h1>

  <div class="gallery">
    <div class="gallery-item">
      <img src="file/camping/Baltal.png" alt="Image 1">
      <div class="caption">Baltal</div>
    </div>
    <div class="gallery-item">
      <img src="file/camping/Gulmarg.jpg" alt="Image 2">
      <div class="caption">Gulmarg</div>
    </div>
    <div class="gallery-item">
      <img src="file/camping/Kashmir Great Lakes Trek.png" alt="Image 3">
      <div class="caption">Kashmir Great Lakes Trek</div>
    </div>
    <div class="gallery-item">
      <img src="file/camping/Lidderwat.png" alt="Image 4">
      <div class="caption">Lidderwat</div>
    </div>
    <div class="gallery-item">
      <img src="file/camping/pahalgam.jpg" alt="Image 5">
      <div class="caption">pahalgam</div>
    </div>
    <div class="gallery-item">
      <img src="file/camping/Panchtarni.png" alt="Image 6">
      <div class="caption">Panchtarni</div>
    </div>
    <div class="gallery-item">
      <img src="file/camping/Sanasar.jpg" alt="Image 7">
      <div class="caption">Sanasar</div>
    </div>
    <div class="gallery-item">
      <img src="file/camping/Sheshnag.png" alt="Image 8">
      <div class="caption">Sheshnag</div>
    </div>
    <div class="gallery-item">
      <img src="file/camping/Sonmarg.jpg" alt="Image 9">
      <div class="caption">Sonmarg</div>
    </div>
    <div class="gallery-item">
      <img src="file/camping/tarsar.png" alt="Image 10">
      <div class="caption">tarsar</div>
    </div>
  </div>

  <!-------------------------------- photos ? ------------------------------>
  <h1>--- cycling ---</h1>

  <div class="gallery">
    <div class="gallery-item">
      <img src="file/cycling/Leh To Alchi Route.png" alt="Image 1">
      <div class="caption">Leh To Alchi Route</div>
    </div>
    <div class="gallery-item">
      <img src="file/cycling/Leh To Khardung La Pass Route.png" alt="Image 2">
      <div class="caption">Leh To Khardung La Pass Route</div>
    </div>
    <div class="gallery-item">
      <img src="file/cycling/Leh To Pangong Lake Route.png" alt="Image 3">
      <div class="caption">Leh To Pangong Lake Route</div>
    </div>
    <div class="gallery-item">
      <img src="file/cycling/Manali To Leh Route.png" alt="Image 4">
      <div class="caption">Manali To Leh Route</div>
    </div>
    <div class="gallery-item">
      <img src="file/cycling/Sonamarg To Pashkum Cycling Route.png" alt="Image 5">
      <div class="caption">Sonamarg To Pashkum Cycling Route</div>
    </div>
    <div class="gallery-item">
      <img src="file/cycling/Srinagar To Gulmarg Route.png" alt="Image 6">
      <div class="caption">Srinagar To Gulmarg Route</div>
    </div>
    <div class="gallery-item">
      <img src="file/cycling/Srinagar To Leh Cycling Route.png" alt="Image 7">
      <div class="caption">Srinagar To Leh Cycling Route</div>
    </div>
    <div class="gallery-item">
      <img src="file/cycling/Srinagar To Mamer.png" alt="Image 8">
      <div class="caption">Srinagar To Mamer</div>
    </div>
    <div class="gallery-item">
      <img src="file/cycling/Srinagar To Sonamarg Route.png" alt="Image 9">
      <div class="caption">Srinagar To Sonamarg Route</div>
    </div>
  </div>

  <!-------------------------------- photos ? ------------------------------>
  <h1>--- garden ---</h1>

  <div class="gallery">
    <div class="gallery-item">
      <img src="file/garden/achabal.jpg" alt="Image 1">
      <div class="caption">achabal</div>
    </div>
    <div class="gallery-item">
      <img src="file/garden/badamwari.jpg" alt="Image 2">
      <div class="caption">badamwari</div>
    </div>
    <div class="gallery-item">
      <img src="file/garden/charchinar.jpg" alt="Image 3">
      <div class="caption">charchinar</div>
    </div>
    <div class="gallery-item">
      <img src="file/garden/chashme sahi.jpg" alt="Image 4">
      <div class="caption">chashme sahi</div>
    </div>
    <div class="gallery-item">
      <img src="file/garden/gulmarg apple.jpg" alt="Image 5">
      <div class="caption">gulmarg apple</div>
    </div>
    <div class="gallery-item">
      <img src="file/garden/harwan.jpg" alt="Image 6">
      <div class="caption">harwan</div>
    </div>
    <div class="gallery-item">
      <img src="file/garden/indira gandhi tulip.jpg" alt="Image 7">
      <div class="caption">indira gandhi tulip</div>
    </div>
    <div class="gallery-item">
      <img src="file/garden/mughal.jpg" alt="Image 8">
      <div class="caption">mughal</div>
    </div>
    <div class="gallery-item">
      <img src="file/garden/nishant.jpg" alt="Image 9">
      <div class="caption">nishant</div>
    </div>
    <div class="gallery-item">
      <img src="file/garden/shalimar.jpg" alt="Image 10">
      <div class="caption">shalimar</div>
    </div>
  </div>

  <!-------------------------------- photos ? ------------------------------>
  <h1>--- gondola cable ---</h1>

  <div class="gallery">
    <div class="gallery-item">
      <img src="file/gondola cable/Gulmarg.png" alt="Image 1">
      <div class="caption">Gulmarg</div>
    </div>
    <div class="gallery-item">
      <img src="file/gondola cable/Pahalgam.png" alt="Image 2">
      <div class="caption">Pahalgam</div>
    </div>
    <div class="gallery-item">
      <img src="file/gondola cable/Patnitop.png" alt="Image 3">
      <div class="caption">Patnitop</div>
    </div>
    <div class="gallery-item">
      <img src="file/gondola cable/Shikara Rides.png" alt="Image 4">
      <div class="caption">Shikara Rides</div>
    </div>
    <div class="gallery-item">
      <img src="file/gondola cable/Sonamarg.png" alt="Image 5">
      <div class="caption">Sonamarg</div>
    </div>
  </div>

  <!-------------------------------- photos ? ------------------------------>
  <h1>--- hill station ---</h1>

  <div class="gallery">
    <div class="gallery-item">
      <img src="file/hill station/Amarnath.png" alt="Image 1">
      <div class="caption">Amarnath</div>
    </div>
    <div class="gallery-item">
      <img src="file/hill station/Baltal.png" alt="Image 2">
      <div class="caption">Baltal</div>
    </div>
    <div class="gallery-item">
      <img src="file/hill station/Dah and Hanu.png" alt="Image 3">
      <div class="caption">Dah and Hanu</div>
    </div>
    <div class="gallery-item">
      <img src="file/hill station/Khilanmarg.png" alt="Image 4">
      <div class="caption">Khilanmarg</div>
    </div>
    <div class="gallery-item">
      <img src="file/hill station/Pahalgam.png" alt="Image 5">
      <div class="caption">Pahalgam</div>
    </div>
    <div class="gallery-item">
      <img src="file/hill station/Patnitop.png" alt="Image 6">
      <div class="caption">Patnitop</div>
    </div>
    <div class="gallery-item">
      <img src="file/hill station/Sansar.png" alt="Image 7">
      <div class="caption">Sansar</div>
    </div>
    <div class="gallery-item">
      <img src="file/hill station/Sonmarg.png" alt="Image 8">
      <div class="caption">Sonmarg</div>
    </div>
    <div class="gallery-item">
      <img src="file/hill station/Srinagar.png" alt="Image 9">
      <div class="caption">Srinagar</div>
    </div>
    <div class="gallery-item">
      <img src="file/hill station/Yusmarg.png" alt="Image 10">
      <div class="caption">Yusmarg</div>
    </div>
  </div>

  <!-------------------------------- photos ? ------------------------------>
  <h1>--- temple ---</h1>

  <div class="gallery">
    <div class="gallery-item">
      <img src="file/temple/Avantiswami.png" alt="Image 1">
      <div class="caption">Avantiswami</div>
    </div>
    <div class="gallery-item">
      <img src="file/temple/Gurudwara Chhevin.png" alt="Image 2">
      <div class="caption">Gurudwara Chhevin</div>
    </div>
    <div class="gallery-item">
      <img src="file/temple/Kheer Bhawani.png" alt="Image 3">
      <div class="caption">Kheer Bhawani</div>
    </div>
    <div class="gallery-item">
      <img src="file/temple/Maharani.png" alt="Image 4">
      <div class="caption">Maharani</div>
    </div>
    <div class="gallery-item">
      <img src="file/temple/Mamaleshwar.png" alt="Image 5">
      <div class="caption">Mamaleshwar</div>
    </div>
    <div class="gallery-item">
      <img src="file/temple/Martand Sun.png" alt="Image 6">
      <div class="caption">Martand Sun</div>
    </div>
    <div class="gallery-item">
      <img src="file/temple/Mata Vaishno Devi.png" alt="Image 7">
      <div class="caption">Mata Vaishno Devi</div>
    </div>
    <div class="gallery-item">
      <img src="file/temple/Shankaracharya.png" alt="Image 8">
      <div class="caption">Shankaracharya</div>
    </div>
    <div class="gallery-item">
      <img src="file/temple/Wangath.png" alt="Image 9">
      <div class="caption">Wangath</div>
    </div>
    <div class="gallery-item">
      <img src="file/temple/Zeashta Devi.png" alt="Image 10">
      <div class="caption">Zeashta Devi</div>
    </div>
  </div>

  <!-------------------------------- photos ? ------------------------------>
  <h1>--- hourse riding ---</h1>

  <div class="gallery">
    <div class="gallery-item">
      <img src="file/hourse riding/Betaab.png" alt="Image 1">
      <div class="caption">Betaab</div>
    </div>
    <div class="gallery-item">
      <img src="file/hourse riding/Doodhpathri.png" alt="Image 2">
      <div class="caption">Doodhpathri</div>
    </div>
    <div class="gallery-item">
      <img src="file/hourse riding/gulmarg.png" alt="Image 3">
      <div class="caption">gulmarg</div>
    </div>
    <div class="gallery-item">
      <img src="file/hourse riding/Pahalgam.png" alt="Image 4">
      <div class="caption">Pahalgam</div>
    </div>
    <div class="gallery-item">
      <img src="file/hourse riding/Sanasar.png" alt="Image 5">
      <div class="caption">Sanasar</div>
    </div>
  </div>

  <!-------------------------------- photos ? ------------------------------>
  <h1>--- paragliding ---</h1>

  <div class="gallery">
    <div class="gallery-item">
      <img src="file/paragliding/Astanmarg.png" alt="Image 1">
      <div class="caption">Astanmarg</div>
    </div>
    <div class="gallery-item">
      <img src="file/paragliding/Doodhpathri.png" alt="Image 2">
      <div class="caption">Doodhpathri</div>
    </div>
    <div class="gallery-item">
      <img src="file/paragliding/gulmarg.png" alt="Image 3">
      <div class="caption">gulmarg</div>
    </div>
    <div class="gallery-item">
      <img src="file/paragliding/Gurez.png" alt="Image 4">
      <div class="caption">Gurez</div>
    </div>
    <div class="gallery-item">
      <img src="file/paragliding/Kishtwar.png" alt="Image 5">
      <div class="caption">Kishtwar</div>
    </div>
    <div class="gallery-item">
      <img src="file/paragliding/Pahalgam.png" alt="Image 6">
      <div class="caption">Pahalgam</div>
    </div>
    <div class="gallery-item">
      <img src="file/paragliding/Sanasar.png" alt="Image 7">
      <div class="caption">Sanasar</div>
    </div>
    <div class="gallery-item">
      <img src="file/paragliding/Sonamarg.png" alt="Image 8">
      <div class="caption">Sonamarg</div>
    </div>
    <div class="gallery-item">
      <img src="file/paragliding/Srinagar (Pari Mahal).png" alt="Image 9">
      <div class="caption">Srinagar (Pari Mahal)</div>
    </div>
  </div>

  
  <!-------------------------------- photos ? ------------------------------>
  <h1>--- skiing ---</h1>

  <div class="gallery">
    <div class="gallery-item">
      <img src="file/skiing/gulmarg.png" alt="Image 1">
      <div class="caption">gulmarg</div>
    </div>
    <div class="gallery-item">
      <img src="file/skiing/Pahalgam.png" alt="Image 2">
      <div class="caption">Pahalgam</div>
    </div>
    <div class="gallery-item">
      <img src="file/skiing/Patnitop.png" alt="Image 3">
      <div class="caption">Patnitop</div>
    </div>
    <div class="gallery-item">
      <img src="file/skiing/Yusmarg.png" alt="Image 4">
      <div class="caption">Yusmarg</div>
    </div>
  </div>

  

  <!-------------------------------- photos ? ------------------------------>
  <h1>--- trekking ---</h1>

  <div class="gallery">
    <div class="gallery-item">
      <img src="file/trekking/Kashmir Great Lakes Trek.png" alt="Image 1">
      <div class="caption">Kashmir Great Lakes Trek</div>
    </div>
    <div class="gallery-item">
      <img src="file/trekking/khilanmarg.png" alt="Image 2">
      <div class="caption">khilanmarg</div>
    </div>
    <div class="gallery-item">
      <img src="file/trekking/Kolahoi Glacier Trek.png" alt="Image 3">
      <div class="caption">Kolahoi Glacier Trek</div>
    </div>
    <div class="gallery-item">
      <img src="file/trekking/Narang Mahlish Trek.png" alt="Image 4">
      <div class="caption">Narang Mahlish Trek</div>
    </div>
    <div class="gallery-item">
      <img src="file/trekking/Patnitop.png" alt="Image 5">
      <div class="caption">Patnitop</div>
    </div>
    <div class="gallery-item">
      <img src="file/trekking/Sanasar.png" alt="Image 6">
      <div class="caption">Sanasar</div>
    </div>
    <div class="gallery-item">
      <img src="file/trekking/Sonmarg Vishansar Trek.png" alt="Image 7">
      <div class="caption">Sonmarg Vishansar Trek</div>
    </div>
    <div class="gallery-item">
      <img src="file/trekking/Tarsar Marsar Trek.png" alt="Image 8">
      <div class="caption">Tarsar Marsar Trek</div>
    </div>
  </div>

  <!-------------------------------- photos ? ------------------------------>
  <h1>--- river rafting ---</h1>

  <div class="gallery">
    <div class="gallery-item">
      <img src="file/river rafting/kargil.png" alt="Image 1">
      <div class="caption">kargil</div>
    </div>
    <div class="gallery-item">
      <img src="file/river rafting/pahelgam.png" alt="Image 2">
      <div class="caption">pahelgam</div>
    </div>
    <div class="gallery-item">
      <img src="file/river rafting/sonamarg.png" alt="Image 3">
      <div class="caption">sonamarg</div>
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
