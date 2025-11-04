<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nome = $_POST['nome'];
  $email = $_POST['email'];

  // Verificar se já existe o nome ou email
  $check = $conn->query("SELECT * FROM usuarios WHERE nome='$nome' OR email='$email'");
  if ($check->num_rows > 0) {
    echo "<p style='color:red;'>Erro: Nome ou email já cadastrado!</p>";
  } else {
    $sql = "INSERT INTO usuarios (nome, email) VALUES ('$nome', '$email')";
    if ($conn->query($sql)) {
      header("Location: index.php");
      exit;
    } else {
      echo "Erro: " . $conn->error;
    }
  }
}
?>

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Novo Usuário</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1> Novo Usuário</h1>
    <form method="post">
      <label>Nome:</label><br>
      <input type="text" name="nome" required><br><br>
      <label>Email:</label><br>
      <input type="email" name="email" required><br><br>
      <button type="submit" class="btn">Salvar</button>
    </form>
    <br>
    <a href="index.php">⬅️ Voltar</a>
  </div>

  <footer>
    &copy; <?= date("Y") ?> - Desenvolvido por Ana Caroline e Maria Eduarda
  </footer>
</body>
</html>
