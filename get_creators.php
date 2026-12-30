<?php

require_once __DIR__ . "/db.php";

$sql = "SELECT * FROM creators";

$stmt = $pdo->prepare($sql);

$stmt->execute();

$creators = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>