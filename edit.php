<?php
include 'db.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM usuarios WHERE id=$id");
$row = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nome = $_POST['nome'];
  $email = $_POST['email'];

  $sql = "UPDATE usuarios SET nome='$nome', email='$email' WHERE id=$id";
  if ($conn->query($sql)) {
    header("Location: index.php");
  } else {
    echo "Erro: " . $conn->error;
  }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Editar Usuário</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>✏️ Editar Usuário</h1>
    <form method="post">
      <label>Nome:</label><br>
      <input type="text" name="nome" value="<?= htmlspecialchars($row['nome']) ?>" required><br><br>
      <label>Email:</label><br>
      <input type="email" name="email" value="<?= htmlspecialchars($row['email']) ?>" required><br><br>
      <button type="submit" class="btn">Atualizar</button>
    </form>
    <br>
    <a href="index.php">⬅️ Voltar</a>
  </div>

  <footer>
    &copy; <?= date("Y") ?> - Sistema CRUD PHP
  </footer>
</body>
</html>
