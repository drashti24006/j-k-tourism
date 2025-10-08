<?php
session_start();
require 'connection.php';

// Handle delete action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
  $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
  if ($id > 0) {
    if ($stmt = $conn->prepare("DELETE FROM payments WHERE id = ?")) {
      $stmt->bind_param('i', $id);
      $stmt->execute();
      $stmt->close();
    }
  }
}

$rows = mysqli_query($conn, "SELECT * FROM payments ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin • Payments</title>
  <style>
    body{font-family:Segoe UI,Arial,sans-serif;margin:0;background:linear-gradient(180deg,#f7f9fc,#eef2f7)}
    .container{padding:24px;max-width:1200px;margin:0 auto}

    .card{background:#ffffff;border-radius:14px;box-shadow:0 12px 30px rgba(16,24,40,0.08);overflow:hidden}
    .card-header{display:flex;justify-content:space-between;align-items:center;padding:18px 20px;background:#0b2530;color:#fff}
    .card-title{margin:0;font-size:18px;font-weight:700}

    .table-wrap{overflow:auto}
    table{width:100%;border-collapse:collapse;background:#fff}
    th,td{padding:12px 14px;border-bottom:1px solid #e5e7eb;text-align:left}
    th{background:#f8fafc;color:#0b2530;font-weight:700;position:sticky;top:0;z-index:1}
    tr:hover td{background:#f9fbff}

    .badge{display:inline-block;padding:6px 10px;border-radius:999px;font-size:12px;font-weight:700;letter-spacing:.2px}
    .badge-success{background:#dcfce7;color:#166534;border:1px solid #bbf7d0}
    .badge-warn{background:#fef3c7;color:#92400e;border:1px solid #fde68a}
    .badge-muted{background:#e5e7eb;color:#374151;border:1px solid #d1d5db}

    .amount{font-variant-numeric:tabular-nums;font-weight:600;color:#0b2530}
    .mono{font-family:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,"Liberation Mono","Courier New",monospace}
  </style>
</head>
<body>


  <div class="container">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Payments</h3>
      </div>
      <div class="table-wrap">
        <table>
      <thead>
        <tr>
          <th>Payment ID</th>
          <th>Payer</th>
          <th>Email</th>
          <th>Item</th>
          <th>Amount</th>
          <th>Currency</th>
          <th>Status</th>
          <th>Date</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while($r = mysqli_fetch_assoc($rows)): ?>
          <tr>
            <td class="mono"><?php echo htmlspecialchars($r['payment_id']); ?></td>
            <td><?php echo htmlspecialchars($r['payer_name']); ?></td>
            <td><?php echo htmlspecialchars($r['payer_email']); ?></td>
            <td><?php echo htmlspecialchars($r['item_name']); ?></td>
            <td class="amount"><?php echo htmlspecialchars($r['amount']); ?></td>
            <td><?php echo htmlspecialchars($r['currency']); ?></td>
            <td>
              <?php 
                $status = trim((string)$r['status']);
                $cls = 'badge-muted';
                if (strcasecmp($status,'Completed') === 0) { $cls = 'badge-success'; }
                elseif (strcasecmp($status,'Pending') === 0) { $cls = 'badge-warn'; }
              ?>
              <span class="badge <?php echo $cls; ?>"><?php echo htmlspecialchars($status); ?></span>
            </td>
            <td><?php echo htmlspecialchars($r['created_at']); ?></td>
            <td>
              <form method="POST" onsubmit="return confirm('Delete this payment?');" style="display:inline;">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>">
                <button class="badge badge-warn" style="cursor:pointer;border:none;background:#fee2e2;color:#991b1b;border:1px solid #fecaca;">Delete</button>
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



