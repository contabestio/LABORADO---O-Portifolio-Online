<?php
session_start();
require_once __DIR__ . '/includes/conexao.php';

$emailLogado = $_SESSION['email'] ?? null;
$id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
$mensagem = null;
$portfolio = null;
$portfolios = [];

$formacoes_permitidas = [
    'Básico incompleto',
    'Básico',
    'Graduado',
    'Pós-Graduado',
    'Mestrado',
    'Pós-Mestrado',
    'Doutorado',
    'Pós-Doutorado',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id > 0) {
    $nome = $_POST['nome'] ?? '';
    $email = $emailLogado !== null ? $emailLogado : trim(strtolower($_POST['email'] ?? ''));
    $idade = (int) ($_POST['idade'] ?? 0);
    $formacao = $_POST['formacao'] ?? '';
    $area_atuacao = $_POST['area_atuacao'] ?? '';
    $experiencia = mb_substr($_POST['experiencia'] ?? '', 0, 500);
    $atuacao_atual = $_POST['atuacao_atual'] ?? '';

    if (!in_array($formacao, $formacoes_permitidas, true)) {
        $mensagem = 'Selecione uma opção de formação válida.';
    } else {
        if ($emailLogado !== null) {
            $stmt = $conn->prepare(
                "UPDATE usuarios
                 SET nome = ?, email = ?, idade = ?, formacao = ?, area_atuacao = ?, experiencia = ?, atuacao_atual = ?
                 WHERE id = ? AND email = ?"
            );
            $stmt->bind_param("ssissssis", $nome, $email, $idade, $formacao, $area_atuacao, $experiencia, $atuacao_atual, $id, $emailLogado);
        } else {
            $stmt = $conn->prepare(
                "UPDATE usuarios
                 SET nome = ?, email = ?, idade = ?, formacao = ?, area_atuacao = ?, experiencia = ?, atuacao_atual = ?
                 WHERE id = ?"
            );
            $stmt->bind_param("ssissssi", $nome, $email, $idade, $formacao, $area_atuacao, $experiencia, $atuacao_atual, $id);
        }

        if ($stmt->execute()) {
            $mensagem = 'Portfólio atualizado com sucesso!';
        } else {
            $mensagem = 'Erro ao atualizar: ' . $stmt->error;
        }
        $stmt->close();
    }
}

if ($id > 0) {
    if ($emailLogado !== null) {
        $stmt = $conn->prepare(
            "SELECT id, nome, email, idade, formacao, area_atuacao, experiencia, atuacao_atual
             FROM usuarios
             WHERE id = ? AND email = ?"
        );
        $stmt->bind_param("is", $id, $emailLogado);
    } else {
        $stmt = $conn->prepare(
            "SELECT id, nome, email, idade, formacao, area_atuacao, experiencia, atuacao_atual
             FROM usuarios
             WHERE id = ?"
        );
        $stmt->bind_param("i", $id);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    $portfolio = $result->fetch_assoc();
    $stmt->close();
} else {
    if ($emailLogado !== null) {
        $stmt = $conn->prepare(
            "SELECT id, nome, email, area_atuacao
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
        $result = $conn->query(
            "SELECT id, nome, email, area_atuacao
             FROM usuarios
             ORDER BY criado_em DESC, id DESC"
        );
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $portfolios[] = $row;
            }
            $result->free();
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
    <title>Editar Portfólio - LABORADO</title>
</head>

<body>
    <header>
        <div class="header">
            <button class="headerDiv" onclick="modo()"><img
                    src="https://www.nicepng.com/png/full/121-1215503_sun-icon-white-sun-blue-background.png"
                    height="20vh" width="20vh"></button>
            <div class="titulo">
                <h1>LABORADO</h1>
                <p>O Portfolio Online</p>
            </div>
            <a href="index.php" class="headerDiv">VOLTAR</a>
            <a href="adicionar.php" class="headerDiv">ADICIONAR</a>
        </div>
    </header>

    <main class="pagina">
        <?php if ($mensagem !== null): ?>
            <p class="caixa"><?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <?php if ($id > 0): ?>
            <?php if (!$portfolio): ?>
                <div class="caixa">
                    <p>Portfólio não encontrado.</p>
                    <a href="editar.php" class="headerDiv">VER PORTFÓLIOS</a>
                </div>
            <?php else: ?>
                <form action="" method="POST" class="caixa">
                    <h2>Editar portfólio</h2>
                    <input type="hidden" name="id" value="<?= (int) $portfolio['id'] ?>">

                    <div>
                        <label for="nome">Nome:</label>
                        <input type="text" id="nome" name="nome" value="<?= htmlspecialchars((string) $portfolio['nome'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>

                    <div>
                        <label for="email">E-mail:</label>
                        <input type="email" id="email" name="email" value="<?= htmlspecialchars((string) $portfolio['email'], ENT_QUOTES, 'UTF-8') ?>" <?= $emailLogado !== null ? 'readonly' : '' ?> required>
                    </div>

                    <div>
                        <label for="idade">Idade:</label>
                        <input type="number" id="idade" name="idade" min="0" max="255" value="<?= (int) $portfolio['idade'] ?>" required>
                    </div>

                    <div>
                        <label for="formacao">Formação:</label>
                        <select id="formacao" name="formacao" required>
                            <?php foreach ($formacoes_permitidas as $opcao): ?>
                                <option value="<?= htmlspecialchars($opcao, ENT_QUOTES, 'UTF-8') ?>" <?= $portfolio['formacao'] === $opcao ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($opcao, ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label for="area_atuacao">Área de atuação:</label>
                        <input type="text" id="area_atuacao" name="area_atuacao" value="<?= htmlspecialchars((string) $portfolio['area_atuacao'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>

                    <div>
                        <label for="experiencia">Experiência (até 500 caracteres):</label>
                        <textarea id="experiencia" name="experiencia" maxlength="500"><?= htmlspecialchars((string) $portfolio['experiencia'], ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>

                    <div>
                        <label for="atuacao_atual">Atuação atual:</label>
                        <input type="text" id="atuacao_atual" name="atuacao_atual" value="<?= htmlspecialchars((string) $portfolio['atuacao_atual'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>

                    <button type="submit" class="headerDiv">Salvar alterações</button>
                    <a href="editar.php" class="headerDiv">Escolher outro portfólio</a>
                </form>
            <?php endif; ?>
        <?php else: ?>
            <?php if (empty($portfolios)): ?>
                <div class="caixa">
                    <p>Nenhum portfólio encontrado para editar.</p>
                    <a href="adicionar.php" class="headerDiv">ADICIONAR PORTFÓLIO</a>
                </div>
            <?php else: ?>
                <?php foreach ($portfolios as $p): ?>
                    <div class="caixa">
                        <h2><?= htmlspecialchars((string) $p['nome'], ENT_QUOTES, 'UTF-8') ?></h2>
                        <p><strong>Área de atuação:</strong> <?= htmlspecialchars((string) $p['area_atuacao'], ENT_QUOTES, 'UTF-8') ?></p>
                        <p><strong>E-mail:</strong> <?= htmlspecialchars((string) $p['email'], ENT_QUOTES, 'UTF-8') ?></p>
                        <a href="editar.php?id=<?= (int) $p['id'] ?>" class="headerDiv">EDITAR</a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        <?php endif; ?>
    </main>
</body>

</html>
