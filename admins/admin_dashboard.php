<?php
session_start();
require 'connection.php';
// Protect admin route
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit;
}

$admin_username = $_SESSION['admin_username'] ?? 'Admin';

// KPIs
$totalUsers = 0; $totalBookings = 0; $totalPackages = 0; $totalAmount = 0;
$res = mysqli_query($conn, "SELECT COUNT(*) AS c FROM users");
if ($res && $row = mysqli_fetch_assoc($res)) { $totalUsers = (int)$row['c']; }
$res = mysqli_query($conn, "SELECT COUNT(*) AS c FROM register");
if ($res && $row = mysqli_fetch_assoc($res)) { $totalBookings = (int)$row['c']; }
$res = mysqli_query($conn, "SELECT COUNT(*) AS c FROM package");
if ($res && $row = mysqli_fetch_assoc($res)) { $totalPackages = (int)$row['c']; }
$res = mysqli_query($conn, "SELECT SUM(CAST(amount AS DECIMAL(10,2))) AS total FROM payments WHERE status = 'Completed'");
if ($res && $row = mysqli_fetch_assoc($res)) { $totalAmount = (float)$row['total']; }

// Monthly revenue (by payment date)
$monthlyRevenue = [];
$res = mysqli_query($conn, "SELECT DATE_FORMAT(payment_date,'%Y-%m') AS ym, SUM(CAST(amount AS DECIMAL(10,2))) AS total FROM payments WHERE status = 'Completed' GROUP BY ym ORDER BY ym ASC");
if ($res) {
  while ($row = mysqli_fetch_assoc($res)) {
    $monthlyRevenue[$row['ym']] = (float)$row['total'];
  }
}


// Bookings by package
$bookingsByPackage = [];
$res = mysqli_query($conn, "SELECT Package, COUNT(*) AS c FROM register GROUP BY Package ORDER BY c DESC");
if ($res) {
  while ($row = mysqli_fetch_assoc($res)) {
    $label = $row['Package'] !== '' ? $row['Package'] : 'Unknown';
    $bookingsByPackage[$label] = (int)$row['c'];
  }
}

// Activities popularity (register.activities is comma-separated)
$activityCounts = [];
$res = mysqli_query($conn, "SELECT activities FROM register WHERE activities IS NOT NULL AND activities <> ''");
if ($res) {
  while ($row = mysqli_fetch_assoc($res)) {
    $list = explode(',', $row['activities']);
    foreach ($list as $act) {
      $clean = trim($act);
      if ($clean === '') continue;
      $activityCounts[$clean] = ($activityCounts[$clean] ?? 0) + 1;
    }
  }
}

// Transport popularity
$transportCounts = [];
$res = mysqli_query($conn, "SELECT transport FROM register WHERE transport IS NOT NULL AND transport <> ''");
if ($res) {
  while ($row = mysqli_fetch_assoc($res)) {
    $transport = trim($row['transport']);
    if ($transport === '') continue;
    $transportCounts[$transport] = ($transportCounts[$transport] ?? 0) + 1;
  }
}

// Prepare data for JS
$monthLabels = array_keys($monthlyRevenue);
$revenueValues = array_values($monthlyRevenue);
$packageLabels = array_keys($bookingsByPackage);
$packageValues = array_values($bookingsByPackage);
$activityLabels = array_keys($activityCounts);
$activityValues = array_values($activityCounts);
$transportLabels = array_keys($transportCounts);
$transportValues = array_values($transportCounts);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body { 
      margin: 0; 
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      padding-top: 80px;
    }

    .header { 
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      background-color: rgba(1,31,39,0.97); 
      color:#fff; 
      padding:14px 24px; 
      display:flex; 
      align-items:center; 
      justify-content:space-between; 
      z-index:1000;
      height: 80px;
      box-shadow: 0 4px 12px rgba(0, 86, 210, 0.3);
    }

    .header .nav {
      display: flex;
      align-items: center;
      gap: 20px;
    }

    .header .nav a { 
      color:#fff; 
      text-decoration:none; 
      margin:0; 
      font-weight:600;
      padding: 8px 16px;
      border: 2px solid rgba(255, 255, 255, 0.3);
      border-radius: 20px;
      transition: all 0.3s ease;
      white-space: nowrap;
    }

    .header .nav a:hover {
      background: rgba(255, 255, 255, 0.2);
      border-color: rgba(255, 255, 255, 0.5);
    }

    /* Profile Styles */
    .profile-section {
      display: flex;
      align-items: center;
      gap: 15px;
      margin-right: 10px;
    }

    .profile-avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: bold;
      font-size: 16px;
      cursor: pointer;
      transition: all 0.3s ease;
      border: 2px solid rgba(255, 255, 255, 0.3);
    }

    .profile-avatar:hover {
      transform: scale(1.1);
      border-color: rgba(255, 255, 255, 0.6);
    }

    .profile-info {
      display: flex;
      flex-direction: column;
      color: white;
      text-align: right;
    }

    .profile-username {
      font-weight: 600;
      font-size: 14px;
      margin: 0;
    }

    .profile-role {
      font-size: 12px;
      opacity: 0.8;
      margin: 0;
    }

    /* Profile Modal Styles */
    .modal {
      display: none;
      position: fixed;
      z-index: 2000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.5);
      backdrop-filter: blur(5px);
    }

    .modal-content {
      background-color: white;
      margin: 5% auto;
      padding: 0;
      border-radius: 15px;
      width: 90%;
      max-width: 500px;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
      animation: modalSlideIn 0.3s ease;
    }

    @keyframes modalSlideIn {
      from {
        opacity: 0;
        transform: translateY(-50px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .modal-header {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 20px;
      border-radius: 15px 15px 0 0;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .modal-header h3 {
      margin: 0;
      font-size: 20px;
    }

    .close {
      color: white;
      font-size: 28px;
      font-weight: bold;
      cursor: pointer;
      transition: opacity 0.3s ease;
    }

    .close:hover {
      opacity: 0.7;
    }

    .modal-body {
      padding: 30px;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
      color: #333;
    }

    .form-group input {
      width: 100%;
      padding: 12px 15px;
      border: 2px solid #ddd;
      border-radius: 8px;
      font-size: 14px;
      transition: border-color 0.3s ease;
    }

    .form-group input:focus {
      outline: none;
      border-color: #667eea;
    }

    .modal-footer {
      padding: 20px 30px;
      border-top: 1px solid #eee;
      display: flex;
      justify-content: flex-end;
      gap: 10px;
    }

    .btn {
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 600;
      transition: all 0.3s ease;
    }

    .btn-primary {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
    }

    .btn-primary:hover {
      transform: translateY(-2px);
    }

    .btn-secondary {
      background: #6c757d;
      color: white;
    }

    .btn-secondary:hover {
      background: #5a6268;
    }

    /* Sidebar Styles */
    .sidebar {
      position: fixed;
      left: 0;
      top: 80px;
      width: 250px;
      height: calc(100vh - 80px);
      background: linear-gradient(180deg, #2c3e50 0%, #34495e 100%);
      color: white;
      z-index: 100;
      overflow-y: auto;
      box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
    }

    .sidebar-header {
      padding: 20px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .sidebar-header h3 {
      margin: 0;
      font-size: 18px;
      font-weight: 600;
      color: #ecf0f1;
    }

    .sidebar-nav ul {
      list-style: none;
      margin: 0;
      padding: 0;
    }

    .nav-item {
      margin: 0;
    }

    .nav-link {
      display: flex;
      align-items: center;
      padding: 15px 20px;
      color: #bdc3c7;
      text-decoration: none;
      transition: all 0.3s ease;
      border-left: 3px solid transparent;
    }

    .nav-link:hover {
      background: rgba(255, 255, 255, 0.1);
      color: white;
      border-left-color: #3498db;
    }

    .nav-item.active .nav-link {
      background: rgba(52, 152, 219, 0.2);
      color: #3498db;
      border-left-color: #3498db;
    }

    .nav-icon {
      font-size: 18px;
      margin-right: 12px;
      width: 20px;
      text-align: center;
    }

    .container { 
      margin-left: 250px;
      padding: 30px; 
      min-height: calc(100vh - 80px);
    }

    .kpi-grid { 
      display:grid; 
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); 
      gap:20px; 
      margin-bottom:30px; 
    }

    .kpi { 
      background:#fff; 
      border-radius:15px; 
      padding:25px; 
      box-shadow: 0 8px 25px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .kpi:hover {
      transform: translateY(-5px);
    }

    .kpi-header {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 15px;
    }

    .kpi-icon {
      font-size: 24px;
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border-radius: 10px;
      color: white;
    }

    .kpi h3 { 
      margin:0; 
      font-size:14px; 
      color:#6b7280; 
      text-transform: uppercase;
      letter-spacing: 0.5px;
      font-weight: 600;
    }

    .kpi .value { 
      font-size:32px; 
      font-weight:800; 
      color:#111827; 
      margin-bottom: 5px;
    }

    .kpi-subtitle {
      font-size: 12px;
      color: #9ca3af;
      font-weight: 500;
    }

    .kpi-revenue {
      background: linear-gradient(135deg, #10b981 0%, #059669 100%);
      color: white;
    }

    .kpi-revenue .kpi-icon {
      background: rgba(255, 255, 255, 0.2);
    }

    .kpi-revenue h3 {
      color: rgba(255, 255, 255, 0.9);
    }

    .kpi-revenue .value {
      color: white;
    }

    .kpi-revenue .kpi-subtitle {
      color: rgba(255, 255, 255, 0.7);
    }

    .charts { 
      display:grid; 
      grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); 
      gap:30px; 
    }

    .card { 
      background:#fff; 
      border-radius:15px; 
      padding:25px; 
      box-shadow: 0 8px 25px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
    }

    .card:hover {
      transform: translateY(-2px);
    }

    .card h4 { 
      margin:0 0 20px; 
      font-size:20px; 
      color:#111827; 
      font-weight: 600;
    }

    canvas { 
      width:100%; 
      height:320px; 
    }

    @media (max-width: 768px) {
      .sidebar {
        transform: translateX(-100%);
        transition: transform 0.3s ease;
      }

      .sidebar.open {
        transform: translateX(0);
      }

      .container {
        margin-left: 0;
        padding: 20px;
      }

      .charts {
        grid-template-columns: 1fr;
      }
    }
    
  </style>
</head>
<body>

  <div class="header">
    <div style="display:flex;align-items:center;gap:12px;">
      <img src="1.png" alt="Logo" style="height:48px;">
      <strong>Admin Dashboard</strong>
    </div>
    <div class="nav">
      <div class="profile-section">
        <div class="profile-info">
          <p class="profile-username"><?php echo htmlspecialchars($admin_username); ?></p>
          <p class="profile-role">Administrator</p>
        </div>
        <div class="profile-avatar" onclick="openProfileModal()">
          <?php echo strtoupper(substr($admin_username, 0, 1)); ?>
        </div>
      </div>
      <a href="admin_logout.php">Logout</a>
    </div>
  </div>

  <!-- Sidebar -->
  <div class="sidebar">
    <div class="sidebar-header">
      <h3>Admin Panel</h3>
    </div>
    <nav class="sidebar-nav">
      <ul>
        <li class="nav-item active">
          <a href="admin_dashboard.php" class="nav-link">
            <span class="nav-icon">📊</span>
            Dashboard
          </a>
        </li>
        <li class="nav-item">
          <a href="admin_packages.php" class="nav-link">
            <span class="nav-icon">📦</span>
            Packages
          </a>
        </li>
        <li class="nav-item">
          <a href="admin_activities.php" class="nav-link">
            <span class="nav-icon">🎯</span>
            Activities
          </a>
        </li>
        <li class="nav-item">
          <a href="admin_payments.php" class="nav-link">
            <span class="nav-icon">💳</span>
            Payments
          </a>
        </li>
        <li class="nav-item">
          <a href="admin_register.php" class="nav-link">
            <span class="nav-icon">📝</span>
            Register
          </a>
        </li>
        <li class="nav-item">
          <a href="admin_users.php" class="nav-link">
            <span class="nav-icon">👥</span>
            Users
          </a>
        </li>
       
      </ul>
    </nav>
  </div>

  <div class="container">
    <div class="kpi-grid">
      <div class="kpi">
        <div class="kpi-header">
          <div class="kpi-icon">👥</div>
          <h3>Total Users</h3>
        </div>
        <div class="value"><?php echo $totalUsers; ?></div>
      </div>
      <div class="kpi">
        <div class="kpi-header">
          <div class="kpi-icon">📋</div>
          <h3>Total Bookings</h3>
        </div>
        <div class="value"><?php echo $totalBookings; ?></div>
      </div>
      <div class="kpi">
        <div class="kpi-header">
          <div class="kpi-icon">📦</div>
          <h3>Total Packages</h3>
        </div>
        <div class="value"><?php echo $totalPackages; ?></div>
      </div>
      <div class="kpi kpi-revenue">
        <div class="kpi-header">
          <div class="kpi-icon">💰</div>
          <h3>Total Revenue</h3>
        </div>
        <div class="value">₹<?php echo number_format($totalAmount, 2); ?></div>
        <div class="kpi-subtitle">Completed Payments</div>
      </div>
    </div>

    <div class="charts">
      <div class="card" style="min-height:480px;">
        <h4>Bookings by Package</h4>
        <canvas id="chartPackages" style="height:440px; width:100%;"></canvas>
      </div>
      <div class="card" style="min-height:420px;">
        <h4>Transport Popularity</h4>
        <canvas id="chartTransport" style="height:380px; width:100%;"></canvas>
      </div>
      <div class="card">
        <h4>Activities Popularity</h4>
        <canvas id="chartActivities"></canvas>
      </div>
      
    </div>
  </div>

  <script>
    const packageLabels = <?php echo json_encode($packageLabels); ?>;
    const packageValues = <?php echo json_encode($packageValues); ?>;
    const activityLabels = <?php echo json_encode($activityLabels); ?>;
    const activityValues = <?php echo json_encode($activityValues); ?>;
    const transportLabels = <?php echo json_encode($transportLabels); ?>;
    const transportValues = <?php echo json_encode($transportValues); ?>;

    const primary = '#0ea5e9', accent = '#22c55e', warn = '#ef4444', slate = '#64748b';

    new Chart(document.getElementById('chartPackages'), {
      type: 'line',
      data: {
        labels: packageLabels,
        datasets: [{
          label: 'Bookings',
          data: packageValues,
          borderColor: primary,
          backgroundColor: 'rgba(14,165,233,0.15)',
          borderWidth: 3,
          fill: true,
          tension: 0.3,
          pointBackgroundColor: primary,
          pointBorderColor: primary,
          pointRadius: 5,
          pointHoverRadius: 7
        }]
      },
      options: { 
        plugins:{legend:{display:false}}, 
        scales:{ 
          y:{ 
            beginAtZero:true, 
            ticks:{ precision:0 } 
          },
          x: {
            ticks: {
              maxRotation: 45,
              minRotation: 0
            }
          }
        } 
      }
    });

    new Chart(document.getElementById('chartTransport'), {
      type: 'bar',
      data: {
        labels: transportLabels,
        datasets: [{
          label: 'Bookings',
          data: transportValues,
          backgroundColor: transportLabels.map((_,i)=> `hsl(${(i*60)%360} 70% 50% / 0.8)`),
          borderColor: transportLabels.map((_,i)=> `hsl(${(i*60)%360} 70% 30%)`),
          borderWidth: 1
        }]
      },
      options: { 
        plugins:{legend:{display:false}}, 
        indexAxis: 'y',
        scales:{ 
          x:{ 
            beginAtZero:true, 
            ticks:{ precision:0 } 
          },
          y: {
            ticks: {
              maxRotation: 0,
              minRotation: 0
            }
          }
        } 
      }
    });

    new Chart(document.getElementById('chartActivities'), {
      type: 'doughnut',
      data: {
        labels: activityLabels,
        datasets: [{
          data: activityValues,
          backgroundColor: activityLabels.map((_,i)=> `hsl(${(i*33)%360} 80% 60% / 0.85)`),
          borderWidth: 0
        }]
      },
      options: { plugins:{legend:{position:'bottom'}} }
    });
  </script>

  <!-- Profile Modal -->
  <div id="profileModal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Admin Profile</h3>
        <span class="close" onclick="closeProfileModal()">&times;</span>
      </div>
      <div class="modal-body">
        <form id="profileForm">
          <div class="form-group">
            <label for="profileUsername">Username:</label>
            <input type="text" id="profileUsername" name="username" value="<?php echo htmlspecialchars($admin_username); ?>" readonly>
          </div>
          <div class="form-group">
            <label for="profileEmail">Email:</label>
            <input type="email" id="profileEmail" name="email" placeholder="admin@example.com">
          </div>
          <div class="form-group">
            <label for="profileFullName">Full Name:</label>
            <input type="text" id="profileFullName" name="fullname" placeholder="Administrator">
          </div>
          <div class="form-group">
            <label for="profilePhone">Phone:</label>
            <input type="tel" id="profilePhone" name="phone" placeholder="+91 9876543210">
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" onclick="closeProfileModal()">Cancel</button>
        <button type="button" class="btn btn-primary" onclick="saveProfile()">Save Changes</button>
      </div>
    </div>
  </div>

  <script>
    // Profile Modal Functions
    function openProfileModal() {
      document.getElementById('profileModal').style.display = 'block';
    }

    function closeProfileModal() {
      document.getElementById('profileModal').style.display = 'none';
    }

    function saveProfile() {
      const form = document.getElementById('profileForm');
      const formData = new FormData(form);
      
      // Here you would typically send the data to a PHP script
      // For now, we'll just show a success message
      alert('Profile updated successfully!');
      closeProfileModal();
    }

    // Close modal when clicking outside of it
    window.onclick = function(event) {
      const modal = document.getElementById('profileModal');
      if (event.target == modal) {
        closeProfileModal();
      }
    }

    // Close modal with Escape key
    document.addEventListener('keydown', function(event) {
      if (event.key === 'Escape') {
        closeProfileModal();
      }
    });
  </script>

</body>
</html>




