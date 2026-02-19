<?php
require 'config.php';

$stmt = $pdo->query("SELECT * FROM todos ORDER BY created_at DESC");
$todos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>

<head>
  <title>Todo List</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>

  <div class="container">
    <h1>Todo List</h1>

    <form action="add.php" method="POST">
      <input type="text" name="title" placeholder="Tambah todo..." required>
      <button type="submit">Tambah</button>
    </form>

    <ul>
      <?php foreach ($todos as $todo): ?>
        <li class="<?= $todo['is_done'] ? 'done' : '' ?>">
          <span><?= htmlspecialchars($todo['title']) ?></span>

          <div class="actions">
            <?php if (!$todo['is_done']): ?>
              <a class="complete" href="update.php?id=<?= $todo['id'] ?>">Selesai</a>
            <?php endif; ?>

            <a class="delete" href="delete.php?id=<?= $todo['id'] ?>">Hapus</a>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>

</body>

</html>
