<?php
session_start();
if (!isset($_SESSION['matricula'])) {
  echo json_encode([]);
  exit;
}

$matricula = $_SESSION['matricula'];
$con = new mysqli('localhost', 'root', '', 'books');

$sql = "SELECT * FROM livros WHERE matricula = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("s", $matricula);
$stmt->execute();
$res = $stmt->get_result();

$livros = [];
while ($l = $res->fetch_assoc()) {
  $livros[] = $l;
}
echo json_encode($livros);

$stmt->close();
$con->close();
?>
