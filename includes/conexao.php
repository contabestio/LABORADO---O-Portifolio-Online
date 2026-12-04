<?php
$servidor = "localhost";
$usuario  = "root";
$senha    = "";
$banco    = "Laborado";
$porta    = 3306;

try {
    $conn = new mysqli($servidor, $usuario, $senha, $banco, $porta);

    if ($conn->connect_error) {
        die("Erro ao conectar ao db: " . $conn->connect_error);
    }

    $conn->set_charset("utf8mb4");

    $conn->query("CREATE TABLE IF NOT EXISTS contas (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(255) NOT NULL UNIQUE,
        senha VARCHAR(255) NOT NULL,
        criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("Erro ao conectar ao db: " . $e->getMessage());
}
?>
