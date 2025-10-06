<?php
session_start();
if (!isset($_SESSION['matricula'])) {
    die("Nao autorizado");
}

if (!isset($_POST['id'])) {
    die("ID nao fornecido");
}

$id = $_POST['id'];
$matricula = $_SESSION['matricula'];

$conn = new mysqli("localhost", "root", "", "books");
if ($conn->connect_error) {
    die("Erro na conexao");
}

$sql = "DELETE FROM livros WHERE id=? AND matricula=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $id, $matricula);
$stmt->execute();

header("Location: gerenciar.php");
exit;
