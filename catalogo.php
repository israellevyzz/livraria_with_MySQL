<?php
session_start();
if (!isset($_SESSION['matricula'])) {
  header("Location: login.php");
  exit();
}
$matricula = $_SESSION['matricula'];
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Catálogo de Livros</title>
  <style>
    @font-face {
      font-family: 'Catchy Mager';
      src: url('CatchyMager-Regular.ttf') format('truetype');
    }
    body {
      background-color: #c2b19d;
      font-family: 'Catchy Mager';
      text-align: center;
      margin: 0;
      padding: 0;
      font-weight: normal;
    }
    header {
      padding: 30px 0 10px;
    }
    header img {
      width: 150px;
      margin-bottom: 10px;
    }
    h1 {
      font-size: 36px;
      letter-spacing: 2px;
      margin-bottom: 5px;
      font-weight: normal;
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
    .container {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 30px;
      padding: 20px;
    }
    .livro {
      background-color: #c2b19d;
      border: 2px solid #444;
      border-radius: 12px;
      width: 250px;
      padding: 15px;
      box-shadow: 2px 2px 10px rgba(0,0,0,0.2);
      position: relative;
      display: flex;
      flex-direction: column;
      align-items: center;
    }
    .livro img {
      width: 100%;
      height: 300px;
      object-fit: cover;
      border-radius: 8px;
      margin-bottom: 15px;
    }
    .livro h3 {
      font-size: 18px;
      margin: 0;
      text-transform: uppercase;
    }
    .livro h4 {
      font-size: 16px;
      font-weight: normal;
      margin: 5px 0;
    }
    .livro p {
      font-size: 14px;
      color: #444;
      margin-bottom: 15px;
    }
    
    .menu-btn {
      position: fixed;
      top: 15px;
      left: 15px;
      font-size: 28px;
      cursor: pointer;
      z-index: 1100;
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
      z-index: 1000;
    }
    .side-menu.ativo {
      left: 0;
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
    #busca {
      position: relative;
      top: -74px;
      margin-top: 90px;
      width: 90%;
      padding: 10px;
      font-size: 16px;
      font-family: Arial;
      border: 2px solid #444;
      border-radius: 20px;
      background-color: #f3ede6;
    }
  </style>
</head>
<body>

<button class="menu-btn" onclick="alternarMenu()">☰</button>

<div class="side-menu" id="sideMenu">
  <a href="home.php">Inicio</a>
  <a href="gerenciar.php">Gerenciar meus livros</a>
  <a href="cadastrar_livro.php">Adicionar livros</a>
  <a href="logout.php">Deslogar</a> 
</div>

<input type="text" id="busca" placeholder="Buscar por título ou autor">

<header>
  <img src="mídias/logo2.png" alt="Logo">
  <h1>CATÁLOGO DE LIVROS</h1>
  <div class="linha-decorativa"></div>
</header>

<div class="container" id="catalogo"></div>

<script>
  let livros = [];

  function alternarMenu() {
    document.getElementById('sideMenu').classList.toggle('ativo');
  }


  function exibirLivros(lista) {
    let html = '';
    for (let livro of lista) {
      const favorito = livro.favorito == 1;
      html += `
        <div class="livro">
          <img src="${livro.imagem}" alt="Imagem do Livro">
          <h3>${livro.titulo}</h3>
          <h4>${livro.autor}</h4>
          <p>${livro.descricao}</p>
          <h4><strong>Contato:</strong> ${livro.contato}</h4>
        </div>
      `;
    }
    document.getElementById('catalogo').innerHTML = html;
  }

  fetch('obter_livros.php')
    .then(r => r.json())
    .then(data => {
      livros = data;
      exibirLivros(livros);
    });

  document.getElementById('busca').addEventListener('input', () => {
    const termo = document.getElementById('busca').value.toLowerCase();
    const filtrados = livros.filter(l =>
      l.titulo.toLowerCase().includes(termo) ||
      l.autor.toLowerCase().includes(termo)
    );
    exibirLivros(filtrados);
  });
</script>

</body>
</html>
