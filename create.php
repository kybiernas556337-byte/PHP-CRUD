<?php
require 'db.php';
require 'functions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item  = trim($_POST['item']);
    $price = $_POST['price'];
    $qty   = $_POST['qty'];

    if (!validatePositiveNumber($price) || !validatePositiveNumber($qty) || $item === '') {
        redirectTo("index.php?error=invalid");
    }

    $total = computeTotal($price, $qty);

    $stmt = $pdo->prepare("INSERT INTO transactions (ITEM, PRICE, QTY, TOTAL) VALUES (:item, :price, :qty, :total)");
    $stmt->execute([':item'=>$item, ':price'=>$price, ':qty'=>$qty, ':total'=>$total]);

    redirectTo("read.php");
} else {
    redirectTo("index.php");
}
?>
