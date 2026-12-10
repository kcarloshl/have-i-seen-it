<?php

require_once __DIR__ . '/../config/database.php';

$sql = "SELECT * FROM producoes";

$stmt = $pdo->prepare($sql);

$stmt->execute();

$producoes = $stmt->fetchAll();

echo "<pre>";
print_r($producoes);
echo "</pre>";
