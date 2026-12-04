<?php
session_start();
$emailLogado = $_SESSION['email'] ?? null;
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/estilo.css">
    <script src="js/script.js" defer></script>
    <title>Adicionar Portfólio - LABORADO</title>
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
            <a href="editar.php" class="headerDiv">EDITAR</a>
        </div>
    </header>
    <main class="pagina">
        <?php
        require_once __DIR__ . '/includes/conexao.php';

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $nome = $_POST['nome'] ?? '';
            $email = $emailLogado !== null ? $emailLogado : trim(strtolower($_POST['email'] ?? ''));
            $idade = (int) ($_POST['idade'] ?? 0);
            $area_atuacao = $_POST['area_atuacao'] ?? '';
            $experiencia = mb_substr($_POST['experiencia'] ?? '', 0, 500);
            $atuacao_atual = $_POST['atuacao_atual'] ?? '';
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

            $formacao = $_POST['formacao'] ?? '';

            if (!in_array($formacao, $formacoes_permitidas, true)) {
                echo "<p class=\"caixa\">Selecione uma opção de formação válida.</p>";
            } else {
                $sql = "INSERT INTO usuarios (nome, email, idade, formacao, area_atuacao, experiencia, atuacao_atual)
                        VALUES (?, ?, ?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssissss", $nome, $email, $idade, $formacao, $area_atuacao, $experiencia, $atuacao_atual);

                if ($stmt->execute()) {
                    echo "<p class=\"caixa\">Cadastro profissional salvo com sucesso!</p>";
                } else {
                    echo "<p class=\"caixa\">Erro ao salvar: " . htmlspecialchars($stmt->error, ENT_QUOTES, 'UTF-8') . "</p>";
                }

                $stmt->close();
            }
        }

        $conn->close();
        ?>
        <form action="" method="POST" class="caixa">
            <div>
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" required>
            </div>

            <div>
                <label for="email">E-mail:</label>
                <input type="email" id="email" name="email" value="<?= $emailLogado !== null ? htmlspecialchars($emailLogado, ENT_QUOTES, 'UTF-8') : '' ?>" <?= $emailLogado !== null ? 'readonly' : '' ?> required>
            </div>

            <div>
                <label for="idade">Idade:</label>
                <input type="number" id="idade" name="idade" min="0" max="255" required>
            </div>

            <div>
                <label for="formacao">Formação:</label>
                <select id="formacao" name="formacao" required>
                    <option value="" disabled selected>Selecione uma opção</option>
                    <option value="Básico incompleto">Básico incompleto</option>
                    <option value="Básico">Básico</option>
                    <option value="Graduado">Graduado</option>
                    <option value="Pós-Graduado">Pós-Graduado</option>
                    <option value="Mestrado">Mestrado</option>
                    <option value="Pós-Mestrado">Pós-Mestrado</option>
                    <option value="Doutorado">Doutorado</option>
                    <option value="Pós-Doutorado">Pós-Doutorado</option>
                </select>
            </div>

            <div>
                <label for="area_atuacao">Área de atuação:</label>
                <input type="text" id="area_atuacao" name="area_atuacao" required>
            </div>

            <div>
                <label for="experiencia">Experiência (até 500 caracteres):</label>
                <textarea id="experiencia" name="experiencia" maxlength="500"></textarea>
            </div>

            <div>
                <label for="atuacao_atual">Atuação atual:</label>
                <input type="text" id="atuacao_atual" name="atuacao_atual" required>
            </div>

            <button type="submit" class="headerDiv">Salvar cadastro</button>
        </form>
    </main>
</body>

</html>
