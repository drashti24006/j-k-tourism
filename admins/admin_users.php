<?php
session_start();
require 'connection.php';

// Handle delete action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    if ($id > 0) {
        if ($stmt = $conn->prepare("DELETE FROM users WHERE id = ?")) {
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $stmt->close();
            $success = 'User deleted.';
        } else {
            $error = 'Failed to prepare delete statement.';
        }
    } else {
        $error = 'Invalid user id.';
    }
}

// Fetch users
$users = mysqli_query($conn, "SELECT id, username FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin • Users</title>
  <style>
    body{font-family:Segoe UI,Arial,sans-serif;margin:0;background:linear-gradient(180deg,#f7f9fc,#eef2f7)}
    .container{padding:24px;max-width:1200px;margin:0 auto}

    .card{background:#ffffff;border-radius:14px;box-shadow:0 12px 30px rgba(16,24,40,0.08);overflow:hidden}
    .card-header{display:flex;justify-content:space-between;align-items:center;padding:18px 20px;background:#0b2530;color:#fff}
    .card-title{margin:0;font-size:18px;font-weight:700}

    .alert{padding:10px 12px;border-radius:8px;margin:12px 0;font-weight:600}
    .success{background:#d4edda;color:#155724;border:1px solid #c3e6cb}
    .error{background:#f8d7da;color:#721c24;border:1px solid #f5c6cb}

    .table-wrap{overflow:auto}
    table{width:100%;border-collapse:collapse;background:#fff}
    th,td{padding:12px 14px;border-bottom:1px solid #e5e7eb;text-align:left}
    th{background:#f8fafc;color:#0b2530;font-weight:700;position:sticky;top:0;z-index:1}
    tr:hover td{background:#f9fbff}

    .actions{white-space:nowrap}
    .btn{padding:6px 10px;border:none;border-radius:8px;cursor:pointer;font-weight:600;line-height:1}
    .btn-danger{background:#dc2626;color:#fff;border:1px solid #fecaca}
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

    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Users</h3>
      </div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Username</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php while($u = $users ? mysqli_fetch_assoc($users) : null): ?>
              <tr>
                <td><?php echo (int)$u['id']; ?></td>
                <td><?php echo htmlspecialchars($u['username']); ?></td>
                <td class="actions">
                  <form method="POST" style="display:inline" onsubmit="return confirm('Delete this user?');">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?php echo (int)$u['id']; ?>">
                    <button type="submit" class="btn btn-danger">Delete</button>
                  </form>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</body>
</html>
