<?php
session_start();
require 'connection.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'add') {
            $name = $_POST['name'];
            $price = $_POST['price'];
            $strike = $_POST['strike'];
            $discount = $_POST['discount'];
            $nights_days = $_POST['nights_days'];
            $location = $_POST['location'];
            $facility = $_POST['facility'];
            $plan = $_POST['plan'];
            $rating = $_POST['rating'];
            
            $image = $_POST['image'];
            $sql = "INSERT INTO package (name, price, strike, discount, nights_days, location, facility, plan, rating, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssssssss", $name, $price, $strike, $discount, $nights_days, $location, $facility, $plan, $rating, $image);
            
            if ($stmt->execute()) {
                $success = "Package added successfully!";
  } else {
                $error = "Error adding package!";
            }
        }
        
        if ($_POST['action'] == 'edit') {
            $id = $_POST['id'];
            $name = $_POST['name'];
            $price = $_POST['price'];
            $strike = $_POST['strike'];
            $discount = $_POST['discount'];
            $nights_days = $_POST['nights_days'];
            $location = $_POST['location'];
            $facility = $_POST['facility'];
            $plan = $_POST['plan'];
            $rating = $_POST['rating'];
            
            $image = $_POST['image'];
            $sql = "UPDATE package SET name=?, price=?, strike=?, discount=?, nights_days=?, location=?, facility=?, plan=?, rating=?, image=? WHERE id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssssssssi", $name, $price, $strike, $discount, $nights_days, $location, $facility, $plan, $rating, $image, $id);
            
            if ($stmt->execute()) {
                $success = "Package updated successfully!";
            } else {
                $error = "Error updating package!";
            }
        }
        
        if ($_POST['action'] == 'delete') {
            $id = $_POST['id'];
            $sql = "DELETE FROM package WHERE id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                $success = "Package deleted successfully!";
            } else {
                $error = "Error deleting package!";
            }
        }
    }
}

// Fetch packages
$packages = mysqli_query($conn, "SELECT * FROM package ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin • Packages</title>
  <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            background: rgba(255, 255, 255, 0.95);
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .header h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 28px;
        }

        .form-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .form-card h3 {
            color: #333;
            margin-bottom: 20px;
            font-size: 22px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }

        .form-group input,
        .form-group textarea {
            padding: 12px 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }

        .btn {
            padding: 12px 25px;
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

        .btn-warning {
            background: #ffc107;
            color: #333;
            margin-right: 5px;
        }

        .btn-danger {
            background: #dc3545;
            color: white;
        }

        .btn-warning:hover,
        .btn-danger:hover {
            transform: translateY(-2px);
        }

        .table-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .table-card h3 {
            color: #333;
            margin-bottom: 20px;
            font-size: 22px;
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 600;
        }

        tr:hover {
            background: #f8f9fa;
        }

        .package-image {
            width: 60px;
            height: 40px;
            object-fit: cover;
            border-radius: 5px;
        }

        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-active {
            background: #d4edda;
            color: #155724;
        }

        /* Edit Modal */
        .modal { display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:1000; }
        .modal-content { background:#fff; width:95%; max-width:1300px; margin:40px auto; border-radius:12px; overflow:hidden; box-shadow:0 20px 40px rgba(0,0,0,0.2); }
        .modal-header { display:flex; justify-content:space-between; align-items:center; padding:16px 20px; background:linear-gradient(135deg, #667eea 0%, #764ba2 100%); color:#fff; }
        .modal-body { padding:20px; background:#fff; }
        .modal-footer { padding:16px 20px; display:flex; justify-content:flex-end; gap:10px; background:#f7f7fb; }
        .close { cursor:pointer; font-size:22px; line-height:1; }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-weight: 600;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .table-container {
                font-size: 14px;
            }
            
            th, td {
                padding: 10px 8px;
            }
        }
  </style>
</head>
<body>
    <div class="container">
  <div class="header">
            <h1>📦 Package Management</h1>
            <p>Add and manage your tourism packages</p>
  </div>

        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

    <div class="form-card">
            <h3>Add New Package</h3>
            <form method="POST" action="">
                <input type="hidden" name="action" value="add">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="name">Package Name</label>
                        <input type="text" id="name" name="name" required placeholder="e.g., Kashmir Tour Package">
                    </div>
                    <div class="form-group">
                        <label for="price">Price (₹)</label>
                        <input type="text" id="price" name="price" required placeholder="e.g., 12900">
                    </div>
                    <div class="form-group">
                        <label for="strike">Strike Price (₹)</label>
                        <input type="text" id="strike" name="strike" required placeholder="e.g., 16000">
                    </div>
                    <div class="form-group">
                        <label for="discount">Discount (%)</label>
                        <input type="text" id="discount" name="discount" required placeholder="e.g., 18">
                    </div>
                    <div class="form-group">
                        <label for="nights_days">Nights/Days</label>
                        <input type="text" id="nights_days" name="nights_days" required placeholder="e.g., 3N/4D">
                    </div>
                    <div class="form-group">
                        <label for="location">Location</label>
                        <input type="text" id="location" name="location" required placeholder="e.g., Kashmir">
                    </div>
                    <div class="form-group">
                        <label for="facility">Facilities</label>
                        <textarea id="facility" name="facility" required placeholder="e.g., 🚗 Transport, 🍽 Meals, 👁 Sightseeing, 🏨 Accommodation"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="plan">Plan Details</label>
                        <textarea id="plan" name="plan" required placeholder="e.g., 2D-Srinagar > 1D-Gulmarg > 1D-Pahalgam"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="rating">Rating</label>
                        <input type="text" id="rating" name="rating" required placeholder="e.g., Superb 4.6 To 4.9">
                    </div>
                    <div class="form-group">
                        <label for="image">Image Path</label>
                        <input type="text" id="image" name="image" required placeholder="e.g., kashmir.png">
                    </div>
        </div>
                <button type="submit" class="btn btn-primary">Add Package</button>
      </form>
    </div>

        <div class="table-card">
            <h3>All Packages</h3>
            <div class="table-container">
    <table>
      <thead>
        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Strike</th>
                            <th>Discount</th>
                            <th>Duration</th>
                            <th>Location</th>
                            <th>Rating</th>
                            <th>Actions</th>
        </tr>
      </thead>
      <tbody>
                        <?php while($package = mysqli_fetch_assoc($packages)): ?>
                        <tr>
                            <td><?php echo $package['id']; ?></td>
                            <td>
                                <img src="<?php echo htmlspecialchars($package['image']); ?>" 
                                     alt="Package Image" class="package-image">
                            </td>
                            <td><?php echo htmlspecialchars($package['name']); ?></td>
                            <td>₹<?php echo number_format($package['price']); ?></td>
                            <td>₹<?php echo number_format($package['strike']); ?></td>
                            <td><span class="status-badge status-active"><?php echo $package['discount']; ?>%</span></td>
                            <td><?php echo htmlspecialchars($package['nights_days']); ?></td>
                            <td><?php echo htmlspecialchars($package['location']); ?></td>
                            <td><?php echo htmlspecialchars($package['rating']); ?></td>
                            <td>
                                <button class="btn btn-warning" onclick="editPackage(<?php echo $package['id']; ?>)">Edit</button>
                                <button class="btn btn-danger" onclick="deletePackage(<?php echo $package['id']; ?>)">Delete</button>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="modal">
      <div class="modal-content">
        <div class="modal-header">
          <h3>Edit Package</h3>
          <span class="close" onclick="closeEditModal()">&times;</span>
        </div>
        <div class="modal-body">
          <form id="editForm" method="POST" action="">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="editId">
            <div class="form-grid">
              <div class="form-group">
                <label for="editName">Package Name</label>
                <input type="text" id="editName" name="name" required>
              </div>
              <div class="form-group">
                <label for="editPrice">Price (₹)</label>
                <input type="text" id="editPrice" name="price" required>
              </div>
              <div class="form-group">
                <label for="editStrike">Strike Price (₹)</label>
                <input type="text" id="editStrike" name="strike" required>
              </div>
              <div class="form-group">
                <label for="editDiscount">Discount (%)</label>
                <input type="text" id="editDiscount" name="discount" required>
              </div>
              <div class="form-group">
                <label for="editNightsDays">Nights/Days</label>
                <input type="text" id="editNightsDays" name="nights_days" required>
              </div>
              <div class="form-group">
                <label for="editLocation">Location</label>
                <input type="text" id="editLocation" name="location" required>
              </div>
              <div class="form-group">
                <label for="editRating">Rating</label>
                <input type="text" id="editRating" name="rating" required>
              </div>
              <div class="form-group">
                <label for="editImage">Image Path</label>
                <input type="text" id="editImage" name="image" required>
              </div>
              <div class="form-group" style="grid-column:1/-1;">
                <label for="editFacility">Facilities</label>
                <textarea id="editFacility" name="facility" required></textarea>
              </div>
              <div class="form-group" style="grid-column:1/-1;">
                <label for="editPlan">Plan Details</label>
                <textarea id="editPlan" name="plan" required></textarea>
              </div>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn" onclick="closeEditModal()">Cancel</button>
          <button type="button" class="btn btn-primary" onclick="submitEditForm()">Update Package</button>
        </div>
      </div>
    </div>

    <script>
        // preload package data into JS map for instant fill
        let packagesData = {};
        <?php
          $pkgs_for_js = mysqli_query($conn, "SELECT * FROM package ORDER BY id DESC");
          $pkg_map = [];
          if ($pkgs_for_js) {
            while ($p = mysqli_fetch_assoc($pkgs_for_js)) {
              $pkg_map[$p['id']] = $p;
            }
          }
          echo "packagesData = " . json_encode($pkg_map, JSON_HEX_APOS|JSON_HEX_QUOT) . ";";
        ?>

        function editPackage(id) {
          const p = packagesData[id];
          if (!p) { alert('Package not found'); return; }
          document.getElementById('editId').value = p.id || '';
          document.getElementById('editName').value = p.name || '';
          document.getElementById('editPrice').value = p.price || '';
          document.getElementById('editStrike').value = p.strike || '';
          document.getElementById('editDiscount').value = p.discount || '';
          document.getElementById('editNightsDays').value = p.nights_days || '';
          document.getElementById('editLocation').value = p.location || '';
          document.getElementById('editRating').value = p.rating || '';
          document.getElementById('editImage').value = p.image || '';
          document.getElementById('editFacility').value = p.facility || '';
          document.getElementById('editPlan').value = p.plan || '';
          document.getElementById('editModal').style.display = 'block';
        }

        function closeEditModal() {
          document.getElementById('editModal').style.display = 'none';
        }

        function submitEditForm() {
          document.getElementById('editForm').submit();
        }

        // close on backdrop click
        window.addEventListener('click', function(e){
          const m = document.getElementById('editModal');
          if (e.target === m) closeEditModal();
        });

        function deletePackage(id) {
            if (confirm('Are you sure you want to delete this package? This action cannot be undone.')) {
                // Create a form to submit delete action
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="${id}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>
