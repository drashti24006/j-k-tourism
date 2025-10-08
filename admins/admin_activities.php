<?php
session_start();
require 'connection.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'add') {
            $name = trim($_POST['name']);
            $price = trim($_POST['price']);
            $strike = trim($_POST['strike']);
            $image = trim($_POST['image']);
            
            // Basic validation
            if (empty($name) || empty($price) || empty($strike) || empty($image)) {
                $error = "All fields are required!";
            } else {
            
                $sql = "INSERT INTO activities (name, price, strike, image) VALUES (?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                if ($stmt) {
                    $stmt->bind_param("ssss", $name, $price, $strike, $image);
                    
                    if ($stmt->execute()) {
                        $success = "Activity added successfully!";
                    } else {
                        $error = "Error adding activity: " . $stmt->error;
                    }
                    $stmt->close();
  } else {
                    $error = "Error preparing statement: " . $conn->error;
                }
            }
        }
        
        if ($_POST['action'] == 'edit') {
            $id = intval($_POST['id']);
            $name = trim($_POST['name']);
            $price = trim($_POST['price']);
            $strike = trim($_POST['strike']);
            $image = trim($_POST['image']);
            
            // Basic validation
            if (empty($name) || empty($price) || empty($strike) || empty($image) || $id <= 0) {
                $error = "All fields are required and ID must be valid!";
            } else {
            
                $sql = "UPDATE activities SET name=?, price=?, strike=?, image=? WHERE id=?";
                $stmt = $conn->prepare($sql);
                if ($stmt) {
                    $stmt->bind_param("ssssi", $name, $price, $strike, $image, $id);
                    
                    if ($stmt->execute()) {
                        $success = "Activity updated successfully!";
                    } else {
                        $error = "Error updating activity: " . $stmt->error;
                    }
                    $stmt->close();
                } else {
                    $error = "Error preparing statement: " . $conn->error;
                }
            }
        }
        
        if ($_POST['action'] == 'delete') {
            $id = intval($_POST['id']);
            
            if ($id <= 0) {
                $error = "Invalid activity ID!";
            } else {
                $sql = "DELETE FROM activities WHERE id=?";
                $stmt = $conn->prepare($sql);
                if ($stmt) {
                    $stmt->bind_param("i", $id);
                    
                    if ($stmt->execute()) {
                        $success = "Activity deleted successfully!";
                    } else {
                        $error = "Error deleting activity: " . $stmt->error;
                    }
                    $stmt->close();
                } else {
                    $error = "Error preparing statement: " . $conn->error;
                }
            }
        }
    }
}

// Fetch activities
$activities = mysqli_query($conn, "SELECT * FROM activities ORDER BY id DESC");
if (!$activities) {
    $error = "Error fetching activities: " . mysqli_error($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin • Activities</title>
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

        .header p {
            color: #666;
            font-size: 16px;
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

        .form-group input {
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

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-right: 10px;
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

        .activity-image {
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

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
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
            max-width: 600px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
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
        }

        .close:hover {
            opacity: 0.7;
        }

        .modal-body {
            padding: 30px;
        }

        .modal-footer {
            padding: 20px 30px;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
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
            <h1>🎯 Activities Management</h1>
            <p>Manage your tourism activities, pricing, and details</p>
  </div>

        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

    <div class="form-card">
            <h3>Add New Activity</h3>
            <form method="POST" action="">
                <input type="hidden" name="action" value="add">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="name">Activity Name</label>
                        <input type="text" id="name" name="name" required placeholder="e.g., Bungee Jumping">
                    </div>
                    <div class="form-group">
                        <label for="price">Price (₹)</label>
                        <input type="text" id="price" name="price" required placeholder="e.g., 2500">
                    </div>
                    <div class="form-group">
                        <label for="strike">Strike Price (₹)</label>
                        <input type="text" id="strike" name="strike" required placeholder="e.g., 3000">
                    </div>
                    <div class="form-group">
                        <label for="image">Image Path</label>
                        <input type="text" id="image" name="image" required placeholder="e.g., bungee.jpg">
                    </div>
        </div>
                <button type="submit" class="btn btn-primary">Add Activity</button>
      </form>
    </div>

        <div class="table-card">
            <h3>All Activities</h3>
            <div class="table-container">
    <table>
      <thead>
        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Activity Name</th>
                            <th>Price</th>
                            <th>Strike Price</th>
                            <th>Actions</th>
        </tr>
      </thead>
      <tbody>
                        <?php while($activity = mysqli_fetch_assoc($activities)): ?>
                        <tr>
                            <td><?php echo $activity['id']; ?></td>
                            <td>
                                <img src="<?php echo htmlspecialchars($activity['image']); ?>" 
                                     alt="Activity Image" class="activity-image">
                            </td>
                            <td><?php echo htmlspecialchars($activity['name']); ?></td>
                            <td>₹<?php echo number_format($activity['price']); ?></td>
                            <td>₹<?php echo number_format($activity['strike']); ?></td>
                            <td>
                                <button class="btn btn-warning" onclick="editActivity(<?php echo $activity['id']; ?>)">Edit</button>
                                <button class="btn btn-danger" onclick="deleteActivity(<?php echo $activity['id']; ?>)">Delete</button>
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
                <h3>Edit Activity</h3>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
            <div class="modal-body">
                <form id="editForm" method="POST" action="">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="id" id="editId">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="editName">Activity Name</label>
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
                            <label for="editImage">Image Path</label>
                            <input type="text" id="editImage" name="image" required>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="submitEdit()">Update Activity</button>
            </div>
        </div>
    </div>

    <script>
        let currentActivityId = null;
        let activitiesData = {};

        // Store activity data when page loads
        <?php
        $activities_for_js = mysqli_query($conn, "SELECT * FROM activities ORDER BY id DESC");
        $activities_array = array();
        if ($activities_for_js) {
            while($act = mysqli_fetch_assoc($activities_for_js)) {
                $activities_array[$act['id']] = $act;
            }
        }
        echo "activitiesData = " . json_encode($activities_array, JSON_HEX_APOS | JSON_HEX_QUOT) . ";";
        ?>

        function editActivity(id) {
            const activity = activitiesData[id];
            if (activity) {
                // Populate form with existing data
                document.getElementById('editId').value = activity.id || '';
                document.getElementById('editName').value = activity.name || '';
                document.getElementById('editPrice').value = activity.price || '';
                document.getElementById('editStrike').value = activity.strike || '';
                document.getElementById('editImage').value = activity.image || '';
                
                currentActivityId = id;
                document.getElementById('editModal').style.display = 'block';
            } else {
                alert('Activity not found!');
            }
        }

        function deleteActivity(id) {
            if (confirm('Are you sure you want to delete this activity? This action cannot be undone.')) {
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

        function closeModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        function submitEdit() {
            document.getElementById('editForm').submit();
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('editModal');
            if (event.target == modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>
