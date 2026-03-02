<?php
require 'db.php';
require 'functions.php';

$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $pdo->prepare("DELETE FROM transactions WHERE id = :id");
    $stmt->execute([':id' => $id]);
}

redirectTo("read.php");
?>
