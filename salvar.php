<?php
$host = 'localhost';
$usuario = 'root';
$senha = '';
$banco = 'cadastro';

$conexao = new mysqli($host, $usuario, $senha, $banco);

if ($conexao->connect_error) {
    die('Erro na conexao: ' . $conexao->connect_error);
}

$nome = $_POST['nome'];
$matricula = $_POST['matricula'];
$senha_usuario = $_POST['senha'];
$sql = "SELECT * FROM usuarios WHERE matricula = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("s", $matricula);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    header("Location: cadastrar.html?erro=matricula");
    exit();
} else {
    $sql = "INSERT INTO usuarios (nome, matricula, senha) VALUES (?, ?, ?)";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("sss", $nome, $matricula, $senha_usuario);
    if ($stmt->execute()) {
        header("Location: cadastrar.html?sucesso=1");
    } else {
        header("Location: cadastrar.html?erro=1");
    }
}

$stmt->close();
$conexao->close();
?>
