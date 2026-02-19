<?php
require 'config.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("UPDATE todos SET is_done = 1 WHERE id = :id");
$stmt->execute(['id' => $id]);

header("Location: index.php");
exit;
