<?php
include 'db.php';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>CRUD PHP - Usuários</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f5f6fa;
      margin: 0;
      padding: 0;
    }
    header {
      background-color: #273c75;
      color: white;
      padding: 20px;
      text-align: center;
    }
    h1 {
      margin: 0;
    }
    .container {
      width: 80%;
      margin: 30px auto;
      background: white;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      padding: 20px;
    }
    a.btn {
      display: inline-block;
      padding: 10px 15px;
      background-color: #44bd32;
      color: white;
      border-radius: 5px;
      text-decoration: none;
      font-weight: bold;
    }
    a.btn:hover {
      background-color: #4cd137;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }
    th, td {
      border: 1px solid #dcdde1;
      padding: 10px;
      text-align: center;
    }
    th {
      background-color: #40739e;
      color: white;
    }
    tr:nth-child(even) {
      background-color: #f1f2f6;
    }
    .actions a {
      text-decoration: none;
      margin: 0 5px;
      color: #273c75;
      font-weight: bold;
    }
    .actions a:hover {
      color: #e84118;
    }
    footer {
      text-align: center;
      padding: 15px;
      background-color: #273c75;
      color: white;
      position: fixed;
      bottom: 0;
      width: 100%;
    }
  </style>
</head>
<body>
  <header>
    <h1>Gerenciamento de Usuários</h1>
  </header>

  <div class="container">
    <a href="create.php" class="btn">➕ Novo Usuário</a>
    <table>
      <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Email</th>
        <th>Ações</th>
      </tr>
      <?php
      $result = $conn->query("SELECT * FROM usuarios");
      while ($row = $result->fetch_assoc()):
      ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['nome']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td class="actions">
          <a href="edit.php?id=<?= $row['id'] ?>">✏️ Editar</a>
          |
          <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Tem certeza que deseja excluir este usuário?')">🗑️ Excluir</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>

  <footer>
    &copy; <?= date("Y") ?> Desenvolvido por Maria Eduarda/ Ana Caroline
  </footer>
</body>
</html>
