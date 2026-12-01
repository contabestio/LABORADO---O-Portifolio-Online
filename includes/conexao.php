<?php
// Linha 3: Conectando na porta 3307
$conn = new mysqli("localhost", "root", "", "Laborado", 3307);

if ($conn->connect_error) {
    die("Erro ao conectar ao db: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $idade = (int) $_POST['idade'];
    $formacao = $_POST['formacao'];
    $area_atuacao = $_POST['area_atuacao'];
    $experiencia = mb_substr($_POST['experiencia'], 0, 500);
    $atuacao_atual = $_POST['atuacao_atual'];

    $sql = "INSERT INTO usuarios (nome, email, idade, formacao, area_atuacao, experiencia, atuacao_atual) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
            
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssissss", $nome, $email, $idade, $formacao, $area_atuacao, $experiencia, $atuacao_atual);

    if ($stmt->execute()) {
        echo "Cadastro profissional salvo com sucesso!";
    } else {
        echo "Erro ao salvar: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
