<?php
$servidor = "localhost";   // ou 127.0.0.1
$usuario  = "root";        // usuário do MySQL
$senha    = "";            // senha do MySQL
$banco    = "formulario_plureduca"; // nome do banco

// Criar conexão
$conn = new mysqli($servidor, $usuario, $senha, $banco);

// Verificar
if ($conn->connect_error) {
    echo("Falha na conexão: " . $conn->connect_error);
    exit();
}
?>
