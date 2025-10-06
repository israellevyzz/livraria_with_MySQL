<?php
session_start();
if (!isset($_SESSION['matricula'])) {
    header("Location: logando.html");
    exit;
}

if (!isset($_POST['titulo'], $_POST['autor'], $_POST['descricao'], $_POST['contato'])) {
    die("Dados incompletos");
}

$matricula = $_SESSION['matricula'];
$titulo = $_POST['titulo'];
$autor = $_POST['autor'];
$descricao = $_POST['descricao'];
$contato = $_POST['contato'];

if (!isset($_FILES['imagem']) || $_FILES['imagem']['error'] !== UPLOAD_ERR_OK) {
    die("Erro no upload da imagem");
}

$nomeTmp = $_FILES['imagem']['tmp_name'];
$nomeArquivo = basename($_FILES['imagem']['name']);
$pastaDestino = "uploads/";
$destinoCompleto = $pastaDestino . uniqid() . "_" . $nomeArquivo;

if (!move_uploaded_file($nomeTmp, $destinoCompleto)) {
    die("Falha ao salvar a imagem");
}

$conn = new mysqli("localhost", "root", "", "books");
if ($conn->connect_error) {
    die("Erro na conexao: " . $conn->connect_error);
}

$sql = "INSERT INTO livros (titulo, autor, descricao, imagem, matricula, contato) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Erro na preparação: " . $conn->error);
}
$stmt->bind_param("ssssss", $titulo, $autor, $descricao, $destinoCompleto, $matricula, $contato);
if (!$stmt->execute()) {
    die("Erro ao cadastrar livro: " . $stmt->error);
}

header("Location: catalogar.php");
exit;
?>
