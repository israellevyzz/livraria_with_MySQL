<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['matricula'])) {
    http_response_code(401);
    exit;
}

$m = $_SESSION['matricula'];

$sql = "
    SELECT 
        l.id, l.imagem, l.titulo, l.autor, l.descricao,
        IF(f.id_livro IS NULL, 0, 1) AS fav
    FROM livros l
    LEFT JOIN favoritos f ON l.id = f.id_livro AND f.matricula = ?
    ORDER BY l.id DESC
";

$s = $conn->prepare($sql);
$s->bind_param("s", $m);
$s->execute();
$r = $s->get_result();

$x = [];
while ($l = $r->fetch_assoc()) {
    $l['fav'] = (bool)$l['fav'];
    $x[] = $l;
}

echo json_encode($x);
?>
