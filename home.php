<!DOCTYPE html>
<html>
 <?php
  session_start();
  if (!isset($_SESSION['matricula'])) {
      header("Location: login.html");
      exit;
}
?>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>home</title>
  <style>
    body {
      background-color: #bca792;
      margin: 0;
    }

    @font-face {
  font-family: 'Catchy Mager Regular';
  src: url('Catchy Mager Regular.ttf') format('truetype');
  font-weight: normal;
  font-style: normal;
}


    .titulo-container {
      text-align: center;
      margin: 40px 0;

    }

    .titulo-container h1 {
      font-size: 40px;
      border: 2px solid black;
      display: inline-block;
      padding: 10px 40px;
      border-radius: 100px;
      margin: 0;
      font-family: 'Catchy Mager Regular';
      font-weight: normal;
    }

    .opcoes-container {
      display: flex;
      justify-content: center;
      gap: 40px;
      flex-wrap: wrap;
      padding: 0 20px;
      font-family: 'Catchy Mager Regular';
    }

    .opcao-item {
  width: 180px;
  text-align: center;
  text-decoration: none;
  color: inherit;
  transition: transform 0.2s;
}

.opcao-item:hover {
  transform: scale(1.2);
}

.opcao-item img {
  width: 100%;
  border-radius: 15px;
  height: 180px;
  object-fit: cover;
}

.opcao-item p {
  font-size: 20px;
  margin-top: 10px;
  font-family: 'Catchy Mager Regular';
}


    .contato-section {
      display: flex;
      flex-wrap: wrap;
      gap: 80px;
      padding: 40px;
      font-family: 'Catchy Mager Regular';
    }

    .contato-bloco {
      flex: 1 1 300px;
    }

    .contato-bloco h2 {
      font-size: 28px;
      margin-bottom: 10px;
    }

    .contato-email,
    .contato-suporte,
    .contato-redes {
      font-size: 20px;
      margin: 10px 0;
    }

    .contato-redes-icons {
      display: flex;
      gap: 10px;
      margin-top: 10px;
    }

    .contato-redes-icons i {
      font-size: 24px;
    }

    @media (max-width: 600px) {
      .titulo-container h1 {
        font-size: 48px;
      }

      .opcao-item p {
        font-size: 18px;
      }

      .contato-bloco h2 {
        font-size: 24px;
      }

      .contato-email,
      .contato-suporte,
      .contato-redes {
        font-size: 18px;
      }
    }

    .navbar {
  position: fixed;
  top: 0;
  width: 100%;
  background-color: #bca792;
  border-bottom: 2px solid #000000;
  display: flex;
  justify-content: center;
  gap: 40px;
  padding: 15px 0;
  z-index: 999;
}

.navbar a {
  text-decoration: none;
  color: #000000;
  font-size: 30px;
   font-family: 'Catchy Mager Regular';
}

#alerta {
  position: fixed;
  top: 20px;
  right: 20px;
  background: white;
  color: black;
  padding: 15px 25px;
  border-radius: 5px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.3);
  display: none;
  font-family: Arial, sans-serif;
  z-index: 1000;
}

#alerta button {
  margin-left: 15px;
  background: #008CBA;
  border: none;
  color: white;
  padding: 5px 10px;
  border-radius: 3px;
  cursor: pointer;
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

  </style>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>


  <button class="menu-btn" onclick="toggleMenu()">☰</button>

  <div class="side-menu" id="sideMenu">
    <a href="logout.php">Deslogar</a>
    <a href="gerenciar.php">Gerenciar Livros</a>
  </div>

  <script>
    function toggleMenu() {
      document.getElementById('sideMenu').classList.toggle('open');
    }
  </script>


  <div class="navbar">
  <a href="#home">Inicio</a>
  <a href="#opcoes">Opções</a>
  <a href="#contatos">Contatos</a>
</div>

<div id="home">
  <video autoplay loop muted playsinline style="width: 100%; height: auto; display: block;">
    <source src="mídias/home.mp4" type="video/mp4">
  </video>
</div>
  

  <div class="titulo-container" id="opcoes">
    <h1>OPÇÕES</h1>
  </div>

  <div class="opcoes-container">
  <a class="opcao-item" href="catalogo.php">
    <img src="mídias/catalogo.png" alt="Catálogo">
    <p>CATÁLOGO</p>
  </a>
  <a class="opcao-item" href="cadastrar_livro.php">
    <img src="mídias/cadastrar.png" alt="Cadastrar">
    <p>CADASTRAR</p>
  </a>
</div>


  <div class="contato-section">
    <div class="contato-bloco" id="contatos">
      <h2>Contato</h2>
      <div class="contato-email">E-mail para contato</div>
      <div class="contato-email">biblisoftc@gmail.com</div>
    </div>
    <div class="contato-bloco">
      <div class="contato-suporte">Fale com nosso suporte</div>
      <div class="contato-suporte">Tel: (88) 9 9235-0744</div>
    </div>
    <div class="contato-bloco">
      <div class="contato-redes">Siga nossas redes sociais</div>
      <div class="contato-redes-icons">
        <i class="fab fa-facebook"></i>
        <i class="fab fa-instagram"></i>
        <i class="fab fa-youtube"></i>
      </div>
    </div>
  </div>

<div id="alerta">
  Mensagem de alerta
  <button onclick="fecharAlerta()">OK</button>
</div>

<script>
function mostrarAlerta(msg) {
  const alerta = document.getElementById('alerta');
  alerta.childNodes[0].textContent = msg;
  alerta.style.display = 'block';
}

function fecharAlerta() {
  const alerta = document.getElementById('alerta');
  alerta.style.display = 'none';
}

const params = new URLSearchParams(window.location.search);
if (params.get('sucesso') === 'login') {
  mostrarAlerta('Login efetuado com sucesso!');
}
</script>



</body>
</html>
