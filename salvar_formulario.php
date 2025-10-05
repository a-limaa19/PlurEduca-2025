<?php
include("conexao.php"); // inclui o arquivo de conexão

// Pega os dados do formulário
$email = $_POST['email'];
$mensagem = $_POST['mensagem'];

// Monta o SQL
$sql = "INSERT INTO mensagens (email, mensagem) VALUES ('$email', '$mensagem')";

// Executa
if ($conn->query($sql) === TRUE) {
    echo "Mensagem enviada com sucesso! Agradecemos por sua participação.";
} else {
    echo "Erro no envio!: " . $conn->error;
}
// Após salvar no banco com sucesso
header("Location: sucesso.html");
exit();


$conn->close();
?>
