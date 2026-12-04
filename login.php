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
    $stmt = $conn->prepare("SELECT email, senha FROM contas WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $conta = $result->fetch_assoc();
    $stmt->close();

    if ($conta && password_verify($senha, $conta['senha'])) {
      $_SESSION['email'] = $conta['email'];
      $conn->close();
      header('Location: index.php');
      exit;
    } else {
      $mensagem = 'E-mail ou senha inválidos.';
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
  <title>Login - LABORADO</title>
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
      <a href="cadastro.php" class="headerDiv">SIGN UP</a>
    </div>
  </header>

  <main class="pagina">
    <?php if ($mensagem !== null): ?>
      <p class="caixa"><?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form action="" method="POST" class="caixa">
      <h2>Entrar</h2>

      <div>
        <label for="email">E-mail:</label>
        <input type="email" id="email" name="email" required>
      </div>

      <div>
        <label for="senha">Senha:</label>
        <input type="password" id="senha" name="senha" required>
      </div>

      <button type="submit" class="headerDiv">LOG IN</button>
    </form>
  </main>
</body>

</html>
