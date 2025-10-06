<?php
session_start();

$host = 'localhost';
$usuario = 'root';
$senha = '';
$banco = 'cadastro';

$conexao = new mysqli($host, $usuario, $senha, $banco);

if ($conexao->connect_error) {
    header("Location: login.html?erro=1");
    exit();
}

$matricula = $_POST['matricula'];
$senha_digitada = $_POST['senha'];

$sql = "SELECT * FROM usuarios WHERE matricula = ? AND senha = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("ss", $matricula, $senha_digitada);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    $_SESSION['matricula'] = $matricula;
    header("Location: home.php?sucesso=login");
    exit();
} else {
    header("Location: login.html?erro=login");
    exit();
}

$stmt->close();
$conexao->close();
?>
