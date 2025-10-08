<?php
// DB connection
$conn = new mysqli("localhost", "root", "", "tourism");

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM package";
$result = $conn->query($sql);
?>
<?php

session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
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
<!-- slider-->

 <div class="container">

                <div class="inner">
                    <div class="container3">
  <div class="rotated-square" id="rotateSquare"></div>

  <div class="card">
    <!-- Replace with your SVG icon or use a PNG -->
    <a href="booking.php"><div class="text"> Book Now!</div></a>
  </div>
</div>
           <h2>Jammu & Kashmir Tourism</h2>

        <p class="description">
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
           <i> “Kashmir breathes within its locals and visitors alike with a pulse that they can sense.” <br>
            Discover the natural beauty, thrilling adventures, and peaceful retreats of Jammu & Kashmir — where every journey becomes a memory worth cherishing.</i>
        </p> 
         
             <div class="slider" id="slider">
                <span style="--i:1;"><a href="gallery.php#bungee jumping" target="_blank"><img src="main/bungee jumping.jpg" alt=""></a></span> 
                 <span style="--i:2;"><a href="file/camping.html" target="_blank"><img src="main/camping.jpg" alt="" ></a></span> 
                <span style="--i:3;"><a href="file/cycling.html" target="_blank"><img src="main/cycling.jpg" alt="" ></a></span> 
                <span style="--i:4;"><a href="file/garden.html" target="_blank"><img src="main/garden.jpg" alt="" ></a></span> 
                <span style="--i:5;"><a href="file/gondola cable.html" target="_blank"><img src="main/gondola cable.jpg" alt="" ></a></span> 
               <span style="--i:6;"><a href="file/hill station.html" target="_blank"><img src="main/hill station.jpg" alt=""  ></a></span> 
                <span style="--i:7;"><a href="file/hourse riding.html" target="_blank"><img src="main/hourse riding.jpg" alt="" ></a></span>
                <span style="--i:8;"><a href="file/paragliding.html" target="_blank"><img src="main/para.jpg" alt="" ></a></span>
                <span style="--i:9;"><a href="file/river rafting.html" target="_blank"><img src="main/river rafting.jpg" alt="" ></a></span>
                <span style="--i:10;"><a href="file/skiing.html" target="_blank"><img src="main/skiing.jpg" alt="" ></a></span>
                <span style="--i:11;"> <a href="file/temple.html" target="_blank"><img src="main/temple.jpg" alt="" ></a></span>
                <span style="--i:12;"> <a href="file/trekking.html" target="_blank"><img src="main/trekking.jpg" alt="" ></a></span>
                <span style="--i:13;"> <a href="file/valley.html" target="_blank"><img src="main/valley.jpg" alt="" ></a></span>
</div>
</div>
</div>



<!-- video ? -->
<div class="promo-section1">
  
  <div class="left-img">
    <video id="promoVideo" autoplay muted loop playsinline>
      <source src="video1.mp4" type="video/mp4">
      Your browser does not support the video tag.
    </video>
  </div>


  <div class="right-content">
    <h4>Get to know us</h4>
    <h1>Plan Your Trip with Kashmir Tours</h1>

    <div class="features">
      <div class="feature-item">
        <span>✔️ Cheapest Affordable Kashmir Tour Packages</span>
      </div>
      <div class="feature-item">
        <span>✔️ More Reliable Tour Package</span>
      </div>
      <div class="feature-item">
        <span>✔️ Family Tour Package</span>
      </div>
    </div>
  </div>
</div>


<!-- my choose us ? -->

<div class="text">
        <h1>Why choose us?</h1 >
    </div>
  <div class="features-container">
    <!-- Safety First -->
    <div class="feature-box">
      <div class="feature-icon rotate-on-hover">
         <img src="main/logo/3.png" alt="">
      </div>
      <div class="feature-title">Safety first always</div>
      <div class="feature-text">
        Your safety, our priority.<br>
        Experience Kashmir confidently.
      </div>
    </div>

    <!-- Trusted Guide -->
    <div class="feature-box">
      <div class="feature-icon rotate-on-hover">
        <img src="main/logo/2.png" alt="">
      </div>
      <div class="feature-title">Trusted tour guide</div>
      <div class="feature-text">
        Trusted tour guides,<br>
        Authentic Kashmir experiences.
      </div>
    </div>

    <!-- Time Saving -->
    <div class="feature-box">
      <div class="feature-icon rotate-on-hover">
       <img src="main/logo/4.png" alt="">
      </div>
      <div class="feature-title">Time & stress saving</div>
      <div class="feature-text">
        Simplify your travel.<br>
        Let us take care of everything.
      </div>
    </div>
  </div>



  <!-- clothes for all seasons -->


    <div class="text">
        <h3>Clothes for all season</h3>
         <p class="description1">
         &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
           <i> In Jammu and Kashmir, clothing is largely defined by the changing seasons, <br>with thick woolens for cold winters and lighter fabrics for pleasant summers. Many outfits feature the versatile and loose-fitting pheran. </i>
        </p>  
    </div>

    <div class="season-container">
  <div class="season-card summer">
    <h1>☀️ During Summers:</h1>
    <ul>
      <li>Light woollen garments for the night</li>
      <li>Half sleeves cotton t-shirts/tops</li>
      <li>t-shirts/tops for the evening</li>
      <li>Cotton trousers/jeggings</li>
      <li>Cotton track pants</li>
    </ul>
  </div>

  <div class="season-card monsoon">
    <h1>🌧️ During Monsoons:</h1>
    <ul>
      <li>A light jacket/hoodie/pullover</li>
      <li>A raincoat / waterproof jacket</li>
      <li>Cotton trousers/jeggings</li>
      <li>Cotton t-shirts/tops</li>
      <li>Cotton track pants</li>
    </ul>
  </div>

  <div class="season-card winter">
    <h1>❄️ During Winters:</h1>
    <ul>
      <li>Sweaters/overcoats/pullovers</li>
      <li>Gloves, Snow boots, Thermals</li>
      <li>Full sleeves t-shirts/tops</li>
      <li>Woollen caps/mufflers</li>
      <li>Warm woollen socks</li>
    </ul>
  </div>
</div>


 <!------------------------ package------------------------------>



  <!-- Background Video -->
  <video autoplay muted loop class="video-bg">
    <source src="main/video5.mp4" type="video/mp4">
  </video>
 <div class="package-container">
  <!-- Page Content -->
<div class="content">
  <h1>
    Explore Our Packages
  </h1>
  <div class="promo-section">
    <div class="gallery">
      <?php while ($row = $result->fetch_assoc()): ?>
        <div class="image-container">
          <img src="main/package/<?php echo $row['image']; ?>" alt="Package Image" />
          <div class="overlay">
            <h3><?php echo $row['name']; ?></h3>
            <a href="package.php" class="btn">Details</a>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  </div>
</div>
      </div>

 <!------------------------ activities------------------------------>
  
<div class="text">
        <h6>Activities</h6>
    </div>

   <div class="activity-container">
   
    <!-- Bungee Jumping Card -->
    <div class="activity-card">
      <div class="image-container">
        <img src="file/bungee jumping/bemina.jpg" alt="Bungee Jumping">
      </div>
      <div class="activity-details">
        <div class="activity-title"> bungee jumping  </div>
       <a href="activities.php"><button class="btn-details">details</button></a>
      </div>
    </div>

     <div class="activity-card">
      <div class="image-container">
        <img src="file/cycling/Srinagar To Leh Cycling Route.png" alt="Cycling">
      </div>
      <div class="activity-details">
        <div class="activity-title">Cycling</div>
       <a href="activities.php"><button class="btn-details">details</button></a>
      </div>
    </div>

     <div class="activity-card">
      <div class="image-container">
        <img src="file/gondola cable/Pahalgam.png" alt="gondola cable">
      </div>
      <div class="activity-details">
        <div class="activity-title"> gondola cable</div>
       <a href="activities.php"><button class="btn-details">details</button></a>
      </div>
    </div>

     <div class="activity-card">
      <div class="image-container">
        <img src="file/hourse riding/Pahalgam.png" alt="hourse riding">
      </div>
      <div class="activity-details">
        <div class="activity-title">hourse riding</div>
        <a href="activities.php"><button class="btn-details">details</button></a>
      </div>
    </div>
<br>
     <div class="activity-card">
      <div class="image-container">
        <img src="file/paragliding/Sonamarg.png" alt="paragliding">
      </div>
      <div class="activity-details">
        <div class="activity-title">paragliding</div>
        <a href="activities.php"><button class="btn-details">details</button></a>
      </div>
    </div>

     <div class="activity-card">
      <div class="image-container">
        <img src="file/river rafting/pahelgam.png" alt="river rafting">
      </div>
      <div class="activity-details">
        <div class="activity-title">river rafting</div>
       <a href="activities.php"><button class="btn-details">details</button></a>
      </div>
    </div>

     <div class="activity-card">
      <div class="image-container">
        <img src="file/skiing/Pahalgam.png" alt="skiing">
      </div>
      <div class="activity-details">
        <div class="activity-title">skiing</div>
        <a href="activities.php"><button class="btn-details">details</button></a>
      </div>
    </div>

    <div class="activity-card">
      <div class="image-container">
        <img src="file/trekking/khilanmarg.png" alt="trekking">
      </div>
      <div class="activity-details">
        <div class="activity-title">trekking</div>
        <a href="activities.php"><button class="btn-details">details</button></a>
      </div>
    </div>

  </div>


<!-- ----------------------types of tour ------------------------------------>


  <div class="tour-container">
      <div style="width: 100%; text-align: center; margin-top: 20px;">
    <h2 style=
   " font-size: 40px;
    font-weight: 650;
    margin-top: 1%;
    margin-left:50px;
     font-family:cursive;
    /*background-image: url(main/bg1);*/
   /* background-color: #5153550d;*/
    margin-bottom: 1px;
    color:rgba(225, 234, 234, 0.93);
    line-height: 2;/*text up & down height*/
    text-align: center;
    -webkit-text-stroke: 1px rgb(59, 55, 58);">Types of Tours</h2>
  </div>

    <div class="tour-card">
      <div class="logo-flip">
        <img src="main/logo/5.png" alt="Cultural Tour">
      </div>
      <p>cultural <br> tour</p>
    </div>
    <div class="tour-card">
      <div class="logo-flip">
        <img src="main/logo/6.png" alt="Group Tour">
      </div>
      <p>Group <br> tour</p>
    </div>
    <div class="tour-card">
      <div class="logo-flip">
        <img src="main/logo/7.png" alt="Honeymoon Tour">
      </div>
      <p>Honey moon <br> tour</p>
    </div>
    <div class="tour-card">
      <div class="logo-flip">
        <img src="main/logo/8.png" alt="Historical Tour">
      </div>
      <p>Historical <br> tour</p>
    </div>
    <div class="tour-card">
      <div class="logo-flip">
        <img src="main/logo/9.png" alt="Wildlife Safari Tour">
      </div>
      <p>Wildlife & safari <br> tour</p>
    </div>
    <div class="tour-card">
      <div class="logo-flip">
        <img src="main/logo/10.png" alt="Business Tour">
      </div>
      <p>Business <br> tour</p>
    </div>
    <div class="tour-card">
      <div class="logo-flip">
        <img src="main/logo/11.png" alt="Luxury Tour">
      </div>
      <p>Luxury <br> tour</p>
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



<script>
  // JavaScript for continuous rotation
  const square = document.getElementById('rotateSquare');
  let angle = 0;

  function rotate() {
    angle += 0.5; // Speed of rotation
    square.style.transform = `rotate(${angle}deg)`;
    requestAnimationFrame(rotate);
  }

  rotate(); // Start rotation
</script>

</body>
</html>
                                    