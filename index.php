<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Transaction — Ledger</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="topbar">
  <div class="topbar-brand">⬡ <span>Ledger</span></div>
  <div class="topbar-nav">
    <a href="index.php" class="active">+ New</a>
    <a href="read.php">Records</a>
  </div>
</nav>

<div class="wrapper">

  <div class="breadcrumb">
    <a href="read.php">Records</a>
    <span class="sep">›</span>
    <span>New Transaction</span>
  </div>

  <div class="page-header">
    <h1>New Transaction</h1>
  </div>

  <?php if (isset($_GET['error'])): ?>
    <div class="alert alert-error">
      ⚠ Invalid input — price and quantity must be positive numbers.
    </div>
  <?php endif; ?>

  <div class="card">
    <form method="POST" action="create.php">

      <div class="form-group">
        <label for="item">Item Name</label>
        <input type="text" id="item" name="item" placeholder="e.g. USB Cable" required autocomplete="off">
      </div>

      <div class="form-group">
        <label for="price">Unit Price (₱)</label>
        <input type="number" id="price" name="price" step="0.01" min="0" placeholder="0.00" required>
      </div>

      <div class="form-group">
        <label for="qty">Quantity</label>
        <input type="number" id="qty" name="qty" min="0" placeholder="0" required>
      </div>

      <div style="display:flex; gap:0.75rem; margin-top:0.5rem;">
        <button type="submit" class="btn btn-primary">＋ Save Transaction</button>
        <a href="read.php" class="btn btn-secondary">Cancel</a>
      </div>

    </form>
  </div>

</div>
</body>
</html>
