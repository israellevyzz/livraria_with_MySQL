<?php
include 'conexao.php';
$resultado = $conn->query("SELECT * FROM livros ORDER BY id DESC");

$livros = [];
while ($l = $resultado->fetch_assoc()) {
    $livros[] = $l;
}
echo json_encode($livros);
?>

