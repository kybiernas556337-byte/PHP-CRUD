<?php
require 'db.php';
require 'functions.php';

$id = $_GET['id'] ?? null;
if (!$id) { redirectTo('read.php'); }

$stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = :id");
$stmt->execute([':id' => $id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$data) { die("Record not found."); }

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item  = trim($_POST['item']);
    $price = $_POST['price'];
    $qty   = $_POST['qty'];

    if (!validatePositiveNumber($price) || !validatePositiveNumber($qty) || $item === '') {
        $error = "Price and Quantity must not be negative, and Item cannot be empty.";
    } else {
        $total = computeTotal($price, $qty);
        $stmt  = $pdo->prepare("UPDATE transactions SET ITEM=:item, PRICE=:price, QTY=:qty, TOTAL=:total WHERE id=:id");
        $stmt->execute([':item'=>$item, ':price'=>$price, ':qty'=>$qty, ':total'=>$total, ':id'=>$id]);
        redirectTo("read.php");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Transaction — Ledger</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="topbar">
  <div class="topbar-brand">&#x2B21; <span>Ledger</span></div>
  <div class="topbar-nav">
    <a href="index.php">+ New</a>
    <a href="read.php" class="active">Records</a>
  </div>
</nav>

<div class="wrapper">

  <div class="breadcrumb">
    <a href="read.php">Records</a>
    <span class="sep">›</span>
    <span>Edit #<?php echo htmlspecialchars($id); ?></span>
  </div>

  <div class="page-header">
    <h1>Edit Transaction</h1>
    <p>// record id: <?php echo htmlspecialchars($id); ?></p>
  </div>

  <?php if ($error): ?>
    <div class="alert alert-error">
      &#9888; <?php echo $error; ?>
    </div>
  <?php endif; ?>

  <div class="card">
    <form method="post">

      <div class="form-group">
        <label for="item">Item Name</label>
        <input type="text" id="item" name="item"
               value="<?php echo htmlspecialchars($data['ITEM']); ?>"
               required autocomplete="off">
      </div>

      <div class="form-group">
        <label for="price">Unit Price (&#8369;)</label>
        <input type="number" id="price" name="price" step="0.01" min="0"
               value="<?php echo htmlspecialchars($data['PRICE']); ?>" required>
      </div>

      <div class="form-group">
        <label for="qty">Quantity</label>
        <input type="number" id="qty" name="qty" min="0"
               value="<?php echo htmlspecialchars($data['QTY']); ?>" required>
      </div>

      <div style="display:flex; gap:0.75rem; margin-top:0.5rem;">
        <button type="submit" class="btn btn-success">&#10003; Update Record</button>
        <a href="read.php" class="btn btn-secondary">Cancel</a>
      </div>

    </form>
  </div>

</div>
</body>
</html>
