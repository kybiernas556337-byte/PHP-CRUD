<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Transactions — Ledger</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
require 'db.php';
$stmt = $pdo->query("SELECT * FROM transactions ORDER BY id DESC");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalRecords = count($rows);
$totalItems   = array_sum(array_column($rows, 'QTY'));
$totalValue   = array_sum(array_column($rows, 'TOTAL'));
?>

<nav class="topbar">
  <div class="topbar-brand">&#x2B21; <span>Ledger</span></div>
  <div class="topbar-nav">
    <a href="index.php">+ New</a>
    <a href="read.php" class="active">Records</a>
  </div>
</nav>

<div class="wrapper">

  <div class="page-header">
    <h1>Transaction Records</h1>
  </div>

  <div class="stats-row">
    <div class="stat-card">
      <div class="stat-label">Total Records</div>
      <div class="stat-value"><?php echo $totalRecords; ?></div>
    </div>
    <div class="stat-card" style="border-left-color:#2d6a4f;">
      <div class="stat-label">Items Sold</div>
      <div class="stat-value"><?php echo $totalItems; ?></div>
    </div>
    <div class="stat-card" style="border-left-color:#1a1a2e;">
      <div class="stat-label">Total Value</div>
      <div class="stat-value">&#8369;<?php echo number_format($totalValue, 2); ?></div>
    </div>
  </div>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Item</th>
          <th>Price</th>
          <th>Qty</th>
          <th>Total</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($totalRecords === 0): ?>
          <tr>
            <td colspan="6" style="padding:0;">
              <div class="empty-state">
                <div class="empty-icon">&#128203;</div>
                <p>No transactions yet &mdash; <a href="index.php" style="color:var(--navy)">add one</a></p>
              </div>
            </td>
          </tr>
        <?php endif; ?>

        <?php foreach ($rows as $row): ?>
        <tr>
          <td><?php echo htmlspecialchars($row['id']); ?></td>
          <td class="td-item"><?php echo htmlspecialchars($row['ITEM']); ?></td>
          <td>&#8369;<?php echo number_format($row['PRICE'], 2); ?></td>
          <td><?php echo htmlspecialchars($row['QTY']); ?></td>
          <td class="td-total">&#8369;<?php echo number_format($row['TOTAL'], 2); ?></td>
          <td>
            <div class="action-cell">
              <a href="update.php?id=<?php echo $row['id']; ?>" class="btn btn-secondary" style="padding:0.4rem 0.85rem;font-size:0.78rem;">Edit</a>
              <a href="delete.php?id=<?php echo $row['id']; ?>"
                 class="btn btn-danger" style="padding:0.4rem 0.85rem;font-size:0.78rem;"
                 onclick="return confirm('Delete this record?')">Delete</a>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div style="margin-top:1.2rem;">
    <a href="index.php" class="btn btn-primary">+ Add New Transaction</a>
  </div>

</div>
</body>
</html>
