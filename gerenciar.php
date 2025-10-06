<?php
session_start();
if (!isset($_SESSION['matricula'])) {
    header("Location: login.html");
    exit;
}
$matricula = $_SESSION['matricula'];

$conn = new mysqli("localhost", "root", "", "books");
if ($conn->connect_error) {
    die("Erro na conexao: " . $conn->connect_error);
}

$sql = "SELECT * FROM livros WHERE matricula = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $matricula);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8" />
  <title>Gerenciar Meus Livros</title>
  <style>
    @font-face {
      font-family: 'Catchy Mager';
      src: url('CatchyMager-Regular.ttf') format('truetype');
    }
    body {
      background-color: #c2b19d;
      font-family: 'Catchy Mager', Arial, sans-serif;
      margin: 0;
      padding: 20px;
      text-align: center;
      font-weight: normal;
    }
    h1 {
      margin-bottom: 20px;
      font-weight: normal;
    }
    .livro {
      background-color: #c2b19d;
      border: 2px solid #444;
      border-radius: 10px;
      display: inline-block;
      width: 250px;
      min-height: 480px;
      margin: 15px;
      padding: 15px;
      box-sizing: border-box;
      vertical-align: top;
      text-align: left;
      overflow: visible;
    }
    .livro img {
      width: 100%;
      height: 300px;
      object-fit: cover;
      border-radius: 8px;
      margin-bottom: 10px;
      display: block;
    }
    .livro h3 {
      font-size: 1.1em;
      font-weight: bold;
      display: -webkit-box;
      -webkit-line-clamp: 3;
      -webkit-box-orient: vertical;
      overflow: hidden;
      text-overflow: ellipsis;
      min-height: calc(1.2em * 3);
      margin: 5px 0;
      word-wrap: break-word;
    }
    .livro h4 {
      font-size: 1em;
      font-weight: normal;
      color: #555;
      margin: 5px 0;
      word-wrap: break-word;
    }
    .livro p {
      font-size: 0.9em;
      height: 60px;
      overflow: hidden;
      text-overflow: ellipsis;
      margin: 5px 0;
    }
    .botoes {
      margin-top: 5px;
      text-align: center;
    }
    .botoes form {
      display: inline;
    }
    .excluir {
      padding: 6px 12px;
      font-size: 14px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      background-color: #f44336;
      color: white;
      font-family: 'Catchy Mager', Arial, sans-serif;
    }
    .menu-btn {
      position: fixed;
      top: 20px;
      left: 20px;
      font-size: 28px;
      cursor: pointer;
      z-index: 999999;
      background: none;
      border: none;
      font-family: 'Catchy Mager';
    }
    .side-menu {
      position: fixed;
      left: -250px;
      top: 0;
      width: 250px;
      height: 100%;
      background-color: #a98d73;
      padding-top: 60px;
      box-shadow: 2px 0 10px rgba(0,0,0,0.2);
      transition: left 0.3s ease;
      z-index: 99999;
    }
    .side-menu a {
      text-align: left;
      display: block;
      padding: 15px 20px;
      color: white;
      text-decoration: none;
      font-size: 18px;
      font-family: 'Catchy Mager';
    }
    .side-menu a:hover {
      background-color: #8c7259;
    }
    .side-menu.open {
      left: 0;
    }
    header {
      padding: 30px 0 10px;
    }
    header img {
      width: 150px;
      margin-bottom: 10px;
    }
    .linha-decorativa {
      margin: 10px auto 30px;
      width: 50%;
      height: 2px;
      background-color: black;
      position: relative;
    }
    .linha-decorativa::after {
      content: "❈";
      position: absolute;
      top: -14px;
      left: 50%;
      transform: translateX(-50%);
      font-size: 20px;
      background: #c2b19d;
      padding: 0 10px;
    }
  </style>
</head>
<body>

  <button class="menu-btn" onclick="toggleMenu()">☰</button>

  <div class="side-menu" id="sideMenu">
    <a href="home.php">Inicio</a>
    <a href="logout.php">Deslogar</a>
  </div>

  <script>
    function toggleMenu() {
      document.getElementById('sideMenu').classList.toggle('open');
    }
  </script>

  <header>
    <img src="mídias/logo2.png" alt="Logo" />
    <h1>MEUS LIVROS CADASTRADOS</h1>
    <div class="linha-decorativa"></div>
  </header>

  <?php while ($livro = $result->fetch_assoc()): ?>
    <div class="livro">
      <img src="<?= htmlspecialchars($livro['imagem']) ?>" alt="Imagem do Livro" />
      <h3><?= htmlspecialchars($livro['titulo']) ?></h3>
      <h4><?= htmlspecialchars($livro['autor']) ?></h4>
      <p><?= htmlspecialchars($livro['descricao']) ?></p>
      <div class="botoes">
        <form action="excluir_livro.php" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir este livro?')">
          <input type="hidden" name="id" value="<?= $livro['id'] ?>" />
          <button type="submit" class="excluir">Excluir</button>
        </form>
      </div>
    </div>
  <?php endwhile; ?>

</body>
</html>
