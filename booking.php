<?php 
include('connection.php');
?>
<?php

session_start();
?>
<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tourism";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$showModal = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['preview_submit'])) {
        // Only preview — do NOT insert
        $showModal = true;
        $Name = $_POST['Name'];
        $Email = $_POST['Email'];
        $Phoneno = $_POST['Phoneno'];
        $Gender = $_POST['Gender'];
        $Age = $_POST['Age'];
        $Departure = $_POST['Departure'];
        $Rdate = $_POST['Rdate'];
        $transport = $_POST['transport'];
        $activities = isset($_POST['activities']) ? $_POST['activities'] : [];
        $chk = implode(",", $activities);
        $Package = $_POST['Package'];
    }

    if (isset($_POST['final_submit'])) {
        // Now do the actual INSERT
        $Name = $_POST['Name'];
        $Email = $_POST['Email'];
        $Phoneno = $_POST['Phoneno'];
        $Gender = $_POST['Gender'];
        $Age = $_POST['Age'];
        $Departure = $_POST['Departure'];
        $Rdate = $_POST['Rdate'];
        $transport = $_POST['transport'];
        $chk = $_POST['activities'];
        $Package = $_POST['Package'];

        $sql = "INSERT INTO register (Name, Email, Phoneno, Gender, Age, Departure, Rdate, transport, activities, Package)
                VALUES ('$Name', '$Email', '$Phoneno', '$Gender', '$Age', '$Departure', '$Rdate', '$transport', '$chk', '$Package')";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('✅ Registration Confirmed!'); window.location.href='booking.php';</script>";
            exit;
        } else {
            echo "<script>alert('❌ Insert Failed'); window.history.back();</script>";
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Travel Registration</title>
    <style>
      * {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  
}


/* HEADER */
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

        .container {
   background-image: url(main/p2.png);
   background-repeat: no-repeat;
   display: flex;
  justify-content: center;
  align-items: flex-start;
  padding: 4px 1px;
  height: 1000%;}

.header1 {
      /*background-image: url('https://images.unsplash.com/photo-1506744038136-46273834b3fb');*/
      background-size: cover;
      background-position: center;
      height: 250px;
      position: relative;
      background-image: url(main/4.jpg);
    }

    .image-strip {
      display: flex;
      justify-content: center;
      gap: 20px;
      position: absolute;
      bottom: -40px;
      left: 50%;
      transform: translateX(-50%);
    }

    .image-strip img {
      width: 100px;
      height: 80px;
      object-fit: cover;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
      background: white;
      padding: 4px;
    }


.booking-form {
  background: #f9f7f78f;
  width: 100%;
  max-width: 800px;
  border-radius: 25px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
  overflow: hidden;
  padding: 40px;
}

h2 {
  text-align: center;
  font-size: 40px;
  margin-bottom: 30px;
  color: #032155c8;
  text-transform: uppercase;
  margin-top:60px;
  font-family:cursive;
}

form input,
form select,
form button {
  width: 100%;
  padding: 12px 18px;
  margin-bottom: 20px;
  border-radius: 10px;
  background-color:#f9f7f7f0;
  border: 1px solid #ccc;
  font-size: 18px;
  transition: 0.3s ease;
}

form input:focus,
form select:focus {
  border-color: #2193b0;
  outline: none;
  box-shadow: 0 0 0 3px rgba(33, 147, 176, 0.2);
}

.checkboxes label {
  display: inline-block;
  margin-right: 20px;
  font-size: 18px;
  color: #333;
}

.checkboxes input {
  margin-right: 6px;
  transform: scale(1.2);
}


form button[name="preview_submit"] {
  background-color: #082860ff;
  color: white;
  font-weight: bold;
  cursor: pointer;
  transition: 0.3s ease;
}

form button[name="preview_submit"]:hover {
  background-color: #426aaaf5;
}

/* Modal Styling */
#customModal {
  position: fixed;
  top: 0; left: 0; width: 100%; height: 100%;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  justify-content: center; align-items: center;
  z-index: 9999;
}

.modalContent {
  background: #fff;
  padding: 30px;
  border-radius: 15px;
  width: 500px;
  font-size:20px;
  max-width: 95%;
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
}

.modalContent h2 {
  text-align: center;
  margin-bottom: 20px;
  color: #052660;
}

.details p {
  margin-bottom: 10px;
  font-size: 16px;
  color: #444;
}

.modalButtons {
  display:auto;
  /*justify-content: space-between;*/
  margin-top: 25px;
}

.modalButtons button {
  flex: 1;
  /*margin: 50 50px;
  padding: 50 10px;*/
  background-color: #052660;
  margin-left:10px;
  height:50px;
  width: 130px;
  color: white;
  border: none;
  font-size:18px;
  border-radius: 8px;
  font-weight: 700%;
  transition: 0.3s ease;
  cursor: pointer;
}


.modalButtons button:hover {
  background-color: #074ab3;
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
<body><div class="header">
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
<div class="container">
  <div class="booking-form">
 <div class="header1">
    <div class="image-strip">
      <img src="main/contact 1.jpg" alt="Room 1">
      <img src="main/contact 2.jpg" alt="Room 2">
      <img src="main/contact 3.jpg" alt="Room 3">
    </div>
  </div>
        
<form method="POST">
    <h2>Travel Booking Form</h2>
    <input type="text" name="Name" placeholder="Name" value="<?= $_POST['Name'] ?? '' ?>" required><br>
    <input type="email" name="Email" placeholder="Email" value="<?= $_POST['Email'] ?? '' ?>" required><br>
    <input type="text" name="Phoneno" placeholder="Phone No" value="<?= $_POST['Phoneno'] ?? '' ?>" required>
    <select name="Gender" required>
        <option value="">Select Gender</option>
        <option <?= (($_POST['Gender'] ?? '') == 'Male') ? 'selected' : '' ?>>Male</option>
        <option <?= (($_POST['Gender'] ?? '') == 'Female') ? 'selected' : '' ?>>Female</option>
        <option <?= (($_POST['Gender'] ?? '') == 'other') ? 'selected' : '' ?>>other</option>
    </select>
    <input type="number" name="Age" placeholder="Age" value="<?= $_POST['Age'] ?? '' ?>" required>
    <h3>Departure :-</h3><br>
    <input type="date" name="Departure"value="<?= $_POST['departure'] ?? '' ?>" required>
    <h3>Return :-</h3><br>
    <input type="date" name="Rdate" value="<?= $_POST['Rdate'] ?? '' ?>" required>
    <select name="transport" required>
        <option value="">Select Transport</option>
        <option <?= (($_POST['transport'] ?? '') == 'Sedans For Rent In Kashmir') ? 'selected' : '' ?>>Sedans For Rent In Kashmir</option>
        <option <?= (($_POST['transport'] ?? '') == 'Motorbikes For Rent In Kashmir') ? 'selected' : '' ?>>Motorbikes For Rent In Kashmir</option>
        <option <?= (($_POST['transport'] ?? '') == 'Minibuses For Rent In Kashmir') ? 'selected' : '' ?>>Minibuses For Rent In Kashmir</option>
        <option <?= (($_POST['transport'] ?? '') == 'SUVs For Rent In Kashmir') ? 'selected' : '' ?>>SUVs For Rent In Kashmir</option>
    </select>
    <h3>Activities :-</h3><br>
    <div class="checkboxes">
       <label><input type="checkbox" name="activities[]" value="bungee jumping" <?= (in_array("bungee jumping", $_POST['activities'] ?? [])) ? "checked" : "" ?>> bungee jumping</label>&nbsp;&nbsp;
        <label><input type="checkbox" name="activities[]" value="river rafting" <?= (in_array("river rafting", $_POST['activities'] ?? [])) ? "checked" : "" ?>> river rafting</label>&nbsp;&nbsp;
        <label><input type="checkbox" name="activities[]" value="cycling" <?= (in_array("cycling", $_POST['activities'] ?? [])) ? "checked" : "" ?>> cycling</label>&nbsp;
    <label><input type="checkbox" name="activities[]" value="gondola cable" <?= (in_array("gondola cable", $_POST['activities'] ?? [])) ? "checked" : "" ?>> gondola cable</label> 
        <label><input type="checkbox" name="activities[]" value="hourse riding" <?= (in_array("hourse riding", $_POST['activities'] ?? [])) ? "checked" : "" ?>> hourse riding</label><br><br>&nbsp;&nbsp;&nbsp;
        <label><input type="checkbox" name="activities[]" value="paragliding" <?= (in_array("paragliding", $_POST['activities'] ?? [])) ? "checked" : "" ?>> paragliding</label>&nbsp;&nbsp;
    <label><input type="checkbox" name="activities[]" value="banana boat ride" <?= (in_array("paraglibanana boat rideding", $_POST['activities'] ?? [])) ? "checked" : "" ?>> banana boat ride</label>
        <label><input type="checkbox" name="activities[]" value="skiing" <?= (in_array("skiing", $_POST['activities'] ?? [])) ? "checked" : "" ?>> skiing</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      <label><input type="checkbox" name="activities[]" value="snow bike" <?= (in_array("snow bike", $_POST['activities'] ?? [])) ? "checked" : "" ?>> snow bike</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <label><input type="checkbox" name="activities[]" value="trekking" <?= (in_array("trekking", $_POST['activities'] ?? [])) ? "checked" : "" ?>> trekking</label>
      <br><br>
    </div>
     <select name="Package" required>
        <option value="">Select Package</option>
         <option <?= (($_POST['Package'] ?? '') == 'kashmir tour') ? 'selected' : '' ?>>kashmir tour</option>
        <option <?= (($_POST['Package'] ?? '') == 'srinagar tour') ? 'selected' : '' ?>>srinagar tour</option>
        <option <?= (($_POST['Package'] ?? '') == 'gulmarg & pahalgam') ? 'selected' : '' ?>>gulmarg & pahalgam</option>
        <option <?= (($_POST['Package'] ?? '') == 'honey moon tour') ? 'selected' : '' ?>>honey moon tour</option>
        <option <?= (($_POST['Package'] ?? '') == 'winter tour') ? 'selected' : '' ?>>winter tour</option>
        <option <?= (($_POST['Package'] ?? '') == 'family tour') ? 'selected' : '' ?>>family tour</option>
        <option <?= (($_POST['Package'] ?? '') == 'leh ladakh tour') ? 'selected' : '' ?>>leh ladakh tour</option>
        <option <?= (($_POST['Package'] ?? '') == 'Srinagar Ladies Tour') ? 'selected' : '' ?>>Srinagar Ladies Tour</option>
         <option <?= (($_POST['Package'] ?? '') == 'luxury tour') ? 'selected' : '' ?>>luxury tour</option>
    </select>
   
        
    <button type="submit" name="preview_submit" >Submit</button>
        </div>    
        </div>
</form>
            
<?php if ($showModal): ?>
<!-- Modal shown only after preview_submit -->
<div id="customModal">
  <div class="modalContent">
    <h2>Confirm Your Details</h2>
    <div class="details">
      <p><strong>Name:</strong> <?= htmlspecialchars($Name) ?></p>
      <p><strong>Email:</strong> <?= htmlspecialchars($Email) ?></p>
      <p><strong>Phone Number:</strong> <?= htmlspecialchars($Phoneno) ?></p>
      <p><strong>Gender:</strong> <?= htmlspecialchars($Gender) ?></p>
      <p><strong>Age:</strong> <?= htmlspecialchars($Age) ?></p>
      <p><strong>Departure:</strong> <?= htmlspecialchars($Departure) ?></p>
      <p><strong>Return Date:</strong> <?= htmlspecialchars($Rdate) ?></p>
      <p><strong>Transport:</strong> <?= htmlspecialchars($transport) ?></p>
      <p><strong>Activities:</strong> <?= htmlspecialchars($chk) ?></p>
      <p><strong>Package:</strong> <?= htmlspecialchars($Package) ?></p>
    </div>
    <div class="modalButtons">
      <form method="POST" style="display:inline;">
          <!-- Hidden fields for final submit -->
          <input type="hidden" name="Name" value="<?= htmlspecialchars($Name) ?>">
          <input type="hidden" name="Email" value="<?= htmlspecialchars($Email) ?>">
          <input type="hidden" name="Phoneno" value="<?= htmlspecialchars($Phoneno) ?>">
          <input type="hidden" name="Gender" value="<?= htmlspecialchars($Gender) ?>">
          <input type="hidden" name="Age" value="<?= htmlspecialchars($Age) ?>">
          <input type="hidden" name="Departure" value="<?= htmlspecialchars($Departure) ?>">
          <input type="hidden" name="Rdate" value="<?= htmlspecialchars($Rdate) ?>">
          <input type="hidden" name="transport" value="<?= htmlspecialchars($transport) ?>">
          <input type="hidden" name="activities" value="<?= htmlspecialchars($chk) ?>">
          <input type="hidden" name="Package" value="<?= htmlspecialchars($Package) ?>">
          <input type="hidden" name="final_submit" value="1">
          <button type="submit" >✅ Confirm</button>
</form>
      <button onclick="window.history.back()">✏️ Edit</button>
      <button onclick="window.location.href='booking.php'">❌ Cancel</button>
       
    </div>
  </div>
</div>
<style>
#customModal {
  position: fixed;
  top: 0; left: 0; width: 100%; height: 100%;
  background: rgba(0,0,0,0.5); display: flex;
  justify-content: center; align-items: center;
}
.modalContent {
  background: white; padding: 30px; border-radius: 15px;
  width: 500px; max-width: 95%; font-family: sans-serif;
}

</style>
<?php endif; ?>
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
