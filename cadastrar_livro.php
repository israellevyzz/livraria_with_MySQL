<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Cadastrar Livro</title>
  <style>
    @font-face {
      font-family: 'Catchy Mager';
      src: url('CatchyMager-Regular.ttf') format('truetype');
    }
    body {
      margin: 0;
      padding: 0;
      background-color: #c2b19d;
      font-family: Arial, sans-serif;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      font-family: 'Catchy Mager';
    }

    #form {
      position: relative;
      top: 20px;
      background-color: #c2b19d;
      border: 2px solid #000;
      border-radius: 25px;
      padding: 40px 30px;
      max-width: 500px;
      width: 90%;
      margin-top: -50px;
      box-sizing: border-box;
    }

    #form label {
      display: block;
      font-size: 18px;
      margin-bottom: 1px;
      text-align: left;
    }

    #form input[type="text"],
    #form input[type="file"] {
      width: 100%;
      padding: 10px 18px;
      border: 2px solid #000;
      border-radius: 30px;
      box-sizing: border-box;
      font-size: 16px;
      outline: none;
      background-color: white;
    }

    #form input[type="file"] {
      padding: 8px 18px;
    }

    #form input[type="file"]::-webkit-file-upload-button {
      background-color: #a98d73;
      border: none;
      border-radius: 20px;
      color: white;
      padding: 8px 16px;
      font-family: 'Catchy Mager';
      font-size: 16px;
      cursor: pointer;
    }

    #form input[type="file"]::-webkit-file-upload-button:hover {
      background-color: black;
    }

    #bt01 {
      width: 100%;
      margin-top: -10px;
    }

    #bt01 button {
      width: 100%;
      padding: 12px 0;
      border: 2px solid #000;
      border-radius: 30px;
      font-size: 20px;
      font-family: 'Catchy Mager';
      background-color: white;
      color: black;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    #bt01 button:hover {
      background-color: black;
      color: white;
    }

    h2 {
      font-weight: normal;
      font-size: 40px;
    }

    .logo {
      margin-top: 30px;
    }

    .logo img {
      max-width: 150px;
      height: auto;
    }

    .menu-btn {
      position: fixed;
      top: 20px;
      left: 20px;
      font-size: 28px;
      cursor: pointer;
      z-index: 2;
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
      z-index: 1;
    }

    .side-menu a {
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

    #file-info {
      margin-top: 5px;
      font-size: 14px;
      font-family: 'Catchy Mager';
    }
  </style>
</head>
<body>

<?php
session_start();
if (!isset($_SESSION['matricula'])) {
    header("Location: login.html");
    exit;
}
?>

<button class="menu-btn" onclick="toggleMenu()">☰</button>

<div class="side-menu" id="sideMenu">
  <a href="home.php">Inicio</a>
</div>

<script>
  function toggleMenu() {
    document.getElementById('sideMenu').classList.toggle('open');
  }

  function updateFileInfo(input) {
    const info = document.getElementById('file-info');
    if (input.files.length > 0) {
      info.textContent = input.files[0].name;
    } else {
      info.textContent = 'Nenhum livro selecionado';
    }
  }
</script>

<div class="logo">
  <img src="mídias/logo2.png" alt="Logo">
</div>

<h2 id="title">Cadastrar Novo Livro</h2>
<form action="salvar_livro.php" method="post" enctype="multipart/form-data" id="form">
  <label>Título:</label><br>
  <input type="text" name="titulo" required><br><br>

  <label>Autor:</label><br>
  <input type="text" name="autor" required><br><br>

  <label>Categoria:</label><br>
  <input type="text" name="descricao" required><br><br>

  <label>Contato:</label><br>
  <input type="text" name="contato" required><br><br>

  <label>Imagem:</label><br>
  <input type="file" name="imagem" accept="image/*" required onchange="updateFileInfo(this)"><br>
  <div id="file-info">Nenhum livro selecionado</div><br>

  <div id="bt01">
    <button type="submit">Cadastrar</button>
  </div>
</form>
</body>
</html>
