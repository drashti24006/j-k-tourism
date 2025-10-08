<?php 
include('connection.php');
?>
<?php

session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script type="text/javascript"
        src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js">
</script>
<script type="text/javascript">
   (function(){
      emailjs.init({
        publicKey: "jNq_VRzUtmWhKGt_7",
      });
   })();

    function sendEmail(e) {
      e.preventDefault();

      emailjs.send("service_lgomq7o", "template_4vyh6la", {
        name: document.getElementById("name").value,
        email: document.getElementById("email").value,
        message: document.getElementById("message").value,
      })
      .then(function(response) {
         alert(" ✅ Message sent successfully!");
         document.getElementById("contactForm").reset();
      }, function(error) {
         alert(" ❌ Failed to send message. Please try again later.");
         console.log(error);
      });
    }
  </script>
    <style>
        .contactbody{
    background-color: #c16363;
    background-repeat: no-repeat;
    background-size: cover; 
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


    body {
      margin: 0;
      padding: 0;
    
    }

.contact{
    padding: 110px 30%;
    height: 100%;
    min-height: 100%;
    background-color: #ffffff;
}

.contact-form p{
    color:#232222;
    line-height: 30px;
    letter-spacing: 1px;
    font-size: 23px;
    margin-bottom: 20px;
    margin-top: 5%;
}
.contact-form h1{
    font-size: 80px;
    color: black;
    margin-bottom: 25px;
}


.contact-form form input,form textarea{
    width: 90%;
    padding: 17px;
    border: none;
    outline: none;
    background-color:#545050;
    font-size: 20px;
    color:rgb(247, 245, 245);
    margin-bottom: 10px;
    border-radius: 30px;
}

.contact-form form input{
    color:rgb(246, 244, 244);
}

.contact-form form .submit-btn{
    display: inline-block;
    background-color:#423f3f;
    font-size: 27px;
    color:pink;
    font-weight: 600px;
    border: 2px solid transparent;
    border-radius: 40px;
    width: 200px;
    cursor: pointer;
   /* transition: ease 0.30s;*/

}

.contact-form form .submit-btn:hover{
    border: 2px solid black;
    background-color: transparent;
   /* transform: scale(1.1);*/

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

    <section class="contact">
            <div class="contact-form">
                 <h1>Contact Us</h1>
                <p>We are always out there to help you! Fill out the form given below and get a reply from us within 2 business days.</p>
            <form id="contact-Form" onsubmit="sendEmail(event)">
    
    <input type="text" name="name" id="name" placeholder="Your Firstname" required><br><br>

    
    <input type="email" name="email" id="email" placeholder="Your e-mail" required><br><br>

    
    <textarea id="message" name="message"  cols="10" rows="5" placeholder="Your message" required></textarea><br><br>

   <input type="submit" value="Submit" class="submit-btn">
            </form>
            </div>
            
        </section>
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
  
      <p>&copy;Copyright 2024 . All Rights Reserved.</p>
      
    </div>
  </footer>

</div>
</div>

</body>
</html>