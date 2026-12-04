<?php
session_start();
require_once __DIR__ . '/includes/conexao.php';

$mensagem = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim(strtolower($_POST['email'] ?? ''));
  $senha = $_POST['senha'] ?? '';

  if ($email === '' || $senha === '') {
    $mensagem = 'Preencha e-mail e senha.';
  } else {
    $hash = password_hash($senha, PASSWORD_DEFAULT);

    try {
      $stmt = $conn->prepare("INSERT INTO contas (email, senha) VALUES (?, ?)");
      $stmt->bind_param("ss", $email, $hash);
      $stmt->execute();
      $stmt->close();

      $_SESSION['email'] = $email;
      $conn->close();
      header('Location: index.php');
      exit;
    } catch (mysqli_sql_exception $e) {
      if ((int) $e->getCode() === 1062) {
        $mensagem = 'Este e-mail já está cadastrado. Faça login.';
      } else {
        $mensagem = 'Erro ao cadastrar: ' . $e->getMessage();
      }
    }
  }
}


$conn->close();
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="css/estilo.css">
  <script src="js/script.js" defer></script>
  <title>Cadastro - LABORADO</title>
</head>

<body>
  <header>
    <div class="header">
      <button class="headerDiv" onclick="modo()"><img
          src="https://www.nicepng.com/png/full/121-1215503_sun-icon-white-sun-blue-background.png" height="20vh"
          width="20vh"></button>
      <div class="titulo">
        <h1>LABORADO</h1>
        <p>O Portfolio Online</p>
      </div>
      <a href="index.php" class="headerDiv">VOLTAR</a>
      <a href="login.php" class="headerDiv">LOG IN</a>
    </div>
  </header>

  <main class="pagina">
    <?php if ($mensagem !== null): ?>
      <p class="caixa"><?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form action="" method="POST" class="caixa">
      <h2>Criar conta</h2>
      <p>Os portfólios com este e-mail serão vinculados à sua conta.</p>

      <div>
        <label for="email">E-mail:</label>
        <input type="email" id="email" name="email" required>
      </div>

      <div>
        <label for="senha">Senha:</label>
        <input type="password" id="senha" name="senha" required>
      </div>

      <button type="submit" class="headerDiv">SIGN UP</button>
    </form>
  </main>
</body>

</html>
