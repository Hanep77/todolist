<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = $_POST['title'];

  $stmt = $pdo->prepare("INSERT INTO todos (title) VALUES (:title)");
  $stmt->execute(['title' => $title]);
}

header("Location: index.php");
exit;
