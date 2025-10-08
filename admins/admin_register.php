<?php
session_start();
require 'connection.php';

// Handle actions (delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'delete' && isset($_POST['id'])) {
        $id = intval($_POST['id']);
        if ($id > 0) {
            $stmt = $conn->prepare("DELETE FROM register WHERE id = ?");
            if ($stmt) {
                $stmt->bind_param('i', $id);
                $stmt->execute();
                $stmt->close();
                $success = "Record deleted.";
            } else {
                $error = "Failed to prepare delete.";
            }
        } else {
            $error = "Invalid ID.";
        }
    }
}

// Fetch register rows
$rows = mysqli_query($conn, "SELECT id, Name, Email, Phoneno, Age, Gender, Departure, Rdate, activities, Package, transport FROM register ORDER BY Departure DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin • Register</title>
  <style>
    body{font-family:Segoe UI,Arial,sans-serif;margin:0;background:#f6f8fb}
    .container{padding:16px;max-width:1200px;margin:0 auto}
    .alert{padding:10px 12px;border-radius:8px;margin:12px 0;font-weight:600}
    .success{background:#d4edda;color:#155724;border:1px solid #c3e6cb}
    .error{background:#f8d7da;color:#721c24;border:1px solid #f5c6cb}

    .table-wrap{background:#fff;border-radius:12px;box-shadow:0 8px 20px rgba(0,0,0,0.06);overflow:auto}
    table{width:100%;border-collapse:collapse}
    th,td{padding:12px 10px;border-bottom:1px solid #e5e7eb;text-align:left;vertical-align:top}
    th{background:#f3f4f6;font-weight:700;color:#0b2530;position:sticky;top:0}

    .chip{display:inline-block;padding:4px 8px;border-radius:999px;background:#eef2ff;color:#3730a3;font-size:12px;margin:2px 4px 2px 0}
    .actions{display:flex;gap:8px;align-items:center}
    .btn{padding:6px 10px;border:none;border-radius:8px;cursor:pointer;font-weight:600;line-height:1}
    .btn-danger{background:#dc2626;color:#fff}
    .btn-danger:hover{background:#b91c1c}
  </style>
</head>
<body>
  <div class="container">
    <?php if (!empty($success)): ?>
      <div class="alert success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
      <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Age</th>
            <th>Gender</th>
            <th>Departure</th>
            <th>Return</th>
            <th>Activities</th>
            <th>Package</th>
            <th>Transport</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while($r = $rows ? mysqli_fetch_assoc($rows) : null): ?>
            <tr>
              <td><?php echo (int)$r['id']; ?></td>
              <td><?php echo htmlspecialchars($r['Name']); ?></td>
              <td><?php echo htmlspecialchars($r['Email']); ?></td>
              <td><?php echo htmlspecialchars($r['Phoneno']); ?></td>
              <td><?php echo htmlspecialchars($r['Age']); ?></td>
              <td><?php echo htmlspecialchars($r['Gender']); ?></td>
              <td><?php echo htmlspecialchars($r['Departure']); ?></td>
              <td><?php echo htmlspecialchars($r['Rdate']); ?></td>
              <td>
                <?php 
                  $acts = array_filter(array_map('trim', explode(',', (string)$r['activities'])));
                  if (empty($acts)) { echo '<span class="chip">None</span>'; }
                  foreach ($acts as $a) { echo '<span class="chip">'.htmlspecialchars($a).'</span>'; }
                ?>
              </td>
              <td><?php echo htmlspecialchars($r['Package']); ?></td>
              <td><?php echo htmlspecialchars($r['transport']); ?></td>
              <td>
                <div class="actions">
                  <form method="POST" onsubmit="return confirm('Delete this record?');">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>">
                    <button class="btn btn-danger" type="submit">Delete</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
