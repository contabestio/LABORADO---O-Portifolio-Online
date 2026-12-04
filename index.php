<?php
session_start();
$emailLogado = $_SESSION['email'] ?? null;
$mostrar = ($emailLogado !== null) || isset($_GET['mostrar']);
$portfolios = [];
$erroDb = null;

if ($mostrar) {
  require_once __DIR__ . '/includes/conexao.php';

  try {
    if ($emailLogado !== null) {
      $stmt = $conn->prepare(
        "SELECT id, nome, email, idade, formacao, area_atuacao, experiencia, atuacao_atual, criado_em
         FROM usuarios
         WHERE email = ?
         ORDER BY criado_em DESC, id DESC"
      );
      $stmt->bind_param("s", $emailLogado);
      $stmt->execute();
      $result = $stmt->get_result();
      while ($row = $result->fetch_assoc()) {
        $portfolios[] = $row;
      }
      $stmt->close();
    } else {
      $sql = "SELECT id, nome, email, idade, formacao, area_atuacao, experiencia, atuacao_atual, criado_em
              FROM usuarios
              ORDER BY criado_em DESC, id DESC";
      $result = $conn->query($sql);
      if ($result) {
        while ($row = $result->fetch_assoc()) {
          $portfolios[] = $row;
        }
        $result->free();
      }
    }
  } catch (mysqli_sql_exception $e) {
    $erroDb = "Erro ao carregar portfólios: " . $e->getMessage();
  }

  $conn->close();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="css/estilo.css">
  <script src="js/script.js" defer></script>
  <title>LABORADO - O Portfolio Online</title>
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
      <?php if ($emailLogado !== null): ?>
        <a href="adicionar.php" class="headerDiv">ADICIONAR</a>
        <a href="editar.php" class="headerDiv">EDITAR</a>
        <a href="logout.php" class="headerDiv">SAIR</a>
      <?php else: ?>
        <a href="cadastro.php" class="headerDiv">SIGN UP</a>
        <a href="login.php" class="headerDiv">LOG IN</a>
        <a href="adicionar.php" class="headerDiv">ADICIONAR</a>
        <a href="editar.php" class="headerDiv">EDITAR</a>
      <?php endif; ?>
    </div>
  </header>
  <main class="pagina">
    <?php if ($emailLogado !== null): ?>
      <div class="caixa">
        <p>Logado como: <strong><?= htmlspecialchars($emailLogado, ENT_QUOTES, 'UTF-8') ?></strong></p>
      </div>
    <?php endif; ?>

    <?php if (!$mostrar): ?>
      <form method="GET" action="index.php">
        <button type="submit" name="mostrar" value="1" class="headerDiv mostrar">MOSTRAR</button>
      </form>
    <?php else: ?>
      <?php if ($emailLogado === null): ?>
        <div class="linha">
          <a href="index.php" class="headerDiv">OCULTAR</a>
          <a href="index.php?mostrar=1" class="headerDiv">ATUALIZAR</a>
        </div>
      <?php endif; ?>

      <?php if ($erroDb !== null): ?>
        <div class="caixa">
          <p><?= htmlspecialchars($erroDb, ENT_QUOTES, 'UTF-8') ?></p>
        </div>
      <?php elseif (empty($portfolios)): ?>
        <div class="caixa">
          <p><?= $emailLogado !== null ? 'Nenhum portfólio vinculado ao seu e-mail ainda.' : 'Nenhum portfólio cadastrado no banco de dados ainda.' ?></p>
          <a href="adicionar.php" class="headerDiv">ADICIONAR PORTFÓLIO</a>
        </div>
      <?php else: ?>
        <?php foreach ($portfolios as $p): ?>
          <div class="caixa">
            <h2><?= htmlspecialchars((string) $p['nome'], ENT_QUOTES, 'UTF-8') ?></h2>
            <p><strong>Área de atuação:</strong> <?= htmlspecialchars((string) $p['area_atuacao'], ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Atuação atual:</strong> <?= htmlspecialchars((string) $p['atuacao_atual'], ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Formação:</strong> <?= htmlspecialchars((string) $p['formacao'], ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Idade:</strong> <?= (int) $p['idade'] ?> anos</p>
            <p><strong>E-mail:</strong> <?= htmlspecialchars((string) $p['email'], ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Experiência:</strong>
              <?php if (trim((string) $p['experiencia']) !== ''): ?>
                <?= nl2br(htmlspecialchars((string) $p['experiencia'], ENT_QUOTES, 'UTF-8')) ?>
              <?php else: ?>
                Não informada.
              <?php endif; ?>
            </p>
            <a href="editar.php?id=<?= (int) $p['id'] ?>" class="headerDiv">EDITAR</a>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    <?php endif; ?>
  </main>

</body>

</html>
