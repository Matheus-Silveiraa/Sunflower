<?php
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Inclua o arquivo de conexão com o banco de dados
require 'conexao.php'; // Certifique-se de que o caminho do arquivo está correto

// Se o nome não estiver definido, você pode definir um valor padrão ou lidar com isso de outra forma
$nome = isset($_SESSION['nome']) ? $_SESSION['nome'] : 'Usuário';
$tipo_usuario = isset($_SESSION['tipo_usuario']) ? $_SESSION['tipo_usuario'] : '';

// Certifique-se de que $id_paciente está definido corretamente, pode ser que ele esteja salvo na sessão
$id_paciente = $_SESSION['user_id'];

// Verifica se a conexão com o banco de dados ($pdo) foi bem-sucedida
if (isset($pdo)) {
    $stmtNotificacoes = $pdo->prepare('SELECT mensagem, data_criacao FROM notificacoes_paciente WHERE id_paciente = ? AND lida = 0 ORDER BY data_criacao DESC');
    $stmtNotificacoes->execute([$id_paciente]);
    $notificacoes = $stmtNotificacoes->fetchAll(PDO::FETCH_ASSOC);
} else {
    echo "Erro ao conectar ao banco de dados.";
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<meta charset="UTF-8">
<title>Atividades</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@100..900&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@100..900&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Lexend+Exa:wght@100..900&display=swap" rel="stylesheet">
<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
<link rel="stylesheet" href="CSS/loginpag.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<link href="imagens/Logo Sunflower sem bg.png" rel="icon">

<body>
    <style>
        body {
            background-color: whitesmoke;

            background-size: cover;

        }

        .Navbar {
            font-family: 'Lexend Exa', sans-serif;
            color: white;
            background-color: blue;
        }

        #nome-logo {
            font-family: "Nunito", sans-serif;
            color: #4C1908;
            margin-top: 10px;
            font-size: 40px;
            margin-left: 50px;
            margin-right: 300px;
            font-weight: none;
        }

        #txtbv {
            position: absolute;
        }

        header {
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            position: relative;
            padding: 20px;
            display: solid;
            align-items: justify;
            height: 100px;
            width: auto;
        }

        li {
            float: left;
        }

        #logo {
            position: absolute;
            left: 20px;
            display: absolute;
            align-items: center;
            margin-bottom: 13px;
        }

        #logo img {
            height: 75px;
            margin-left: 5px;
            position: absolute;
            width: 80px;
            margin-top: -3px;
        }

        .user {
            margin-top: 18px;
            height: 6%;
            width: 6%;
            margin-left: 160px;
        }

        .linkcolor {
            color: black;
            text-decoration: none;
        }

        .linkcolor:hover {
            color: goldenrod;
        }

        .form-container {
            width: 1000px;
            padding: 80px;
            background-color: whitesmoke;
            border-radius: 40px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            font-family: 'Lexend Exa', sans-serif;
            color: black;
            height: 600px;
            text-align: right;
        }

        .form-control {
            border-radius: 20px;
            width: 95%;
            background-color: #868686;
            opacity: 35%;
            padding-left: 35px;
            height: 45px;
        }

        #sunflower-welcome {
            display: block;
            margin-left: auto;
            margin-right: 1050px;
            margin-top: 270px;
            animation: rotation 40s infinite linear;
            height: 250px;
        }

        #login {
            border-radius: 50px;
            height: 60px;
            width: 350px;
            background-color: #4c1908;
            color: white;
            font-size: 25px;
        }

        #login:hover {
            color: goldenrod;
        }

        #input-container {
            position: relative;
            padding: 0;
            margin: 0;
        }

        #input-img {
            position: absolute;
            bottom: 12px;
            left: 10px;
            width: 22px;
            height: 20px;
        }

        #right-align {
            text-align: right;
            padding-left: 500px;
        }

        .forgot-password {
            padding-right: 80px;
        }

        .create-acc {
            padding-right: 20px;
        }

        @keyframes rotation {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        .front-high-msg {
            padding-right: 115px;
        }

        .container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 80px;
            margin-left: 350px;
        }

        .card {
            position: relative;
            width: 500px;
            height: 200px;
            border-radius: 10px;
            overflow: hidden;
            text-align: center;
            font-family: Arial, sans-serif;
            color: white;
            cursor: pointer;
            margin-top: 70px
        }

        .card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.8;
        }

        .card h2 {
            position: absolute;
            bottom: 80px;
            left: -240px;
            right: 0;
            margin: 0;
            font-size: 30px;
            color: White;
            font-weight: bold;
        }

        .infojog {
            position: absolute;
            bottom: 2px;
            left: 50%;
            transform: translateX(-50%);
            background-color: rgba(0, 0, 0, 0.5);
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
            cursor: pointer;
        }

        .botjog {
            position: absolute;
            bottom: 2px;
            left: 30%;
            transform: translateX(-50%);

            background-color: rgba(0, 0, 0, 0.5);
            border: none;
            border-radius: 10px;
            width: 130px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            background-color: white;
            opacity: 70%;
            font-size: 18px;
            cursor: pointer;
        }

        .card button:hover {
            background-color: rgba(0, 0, 0, 0.8);
        }

        /* Estilos do popup */
        .popup {
            position: fixed;
            height: 750px;
            width: 1100px;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #59423900;
            border-radius: 10px;
            padding: 20px;
            display: none;
            z-index: 1000;
            font-family: Arial, sans-serif;
            color: #333;

        }

        .popup h3 {
            margin-top: 0;
            color: whitesmoke;
            margin-left: 30px;
        }

        .popup p {
            margin-bottom: 20px;
            color: whitesmoke;
            text-align: right;
        }

        .popup button {
            background-color: #4a3932;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .popup button:hover {
            background-color: #555;
        }

        /* Background escuro quando o popup estiver ativo */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: none;
            z-index: 900;
        }

        .FundoAtividades {
            background: url('Imagens/FundoAtv.png') no-repeat center center;
            background-size: cover;
            height: 130px;
        }

        .FundoAtividades h1 {
            color: white;
            font-family: "League Spartan", sans-serif;
            font-weight: 900;
            font-size: 75px;
            padding-left: 40px;
        }

        .Voltar {
            background-color: none;
            color: #4c1908;
            border: none;
            cursor: pointer;
            font-size: 28px;
            font-family: 'Lexend Exa', sans-serif;
            text-decoration: none;
        }

        .Voltar:hover {
            color: goldenrod;

        }

        #line {
            border: none;
            height: 2px;
            background-color: #000;
            /* Cor da linha */
            width: 50%;
            /* Largura da linha */
            margin: 20px auto;
            /* Centraliza a linha e adiciona margens */
            border-radius: 2%;
        }
    </style>

    <header>
        <div class="" id="">

            <ul>
                <div class="logo" id="logo">
                    <img src="Imagens/logosunflower.png" class="logo" alt="logo">
                </div>
                <li id="nome-logo">Sunfl❀wer</li>
                <li><a href="home.php"><strong>Home</strong></a></li>
                <li>
                    <?php if ($tipo_usuario === 'paciente'): ?>
                <li><a href="perfil_paciente.php"><strong><?php echo htmlspecialchars($nome); ?></strong></a></li>
            <?php elseif ($tipo_usuario === 'psico'): ?>
                <li><a href="perfil_psico.php"><strong><?php echo htmlspecialchars($nome); ?></strong></a></li>
            <?php else: ?>
                <li><a href="login.php">Página Inicial</a></li>
            <?php endif; ?>
            </li>
            <li><a href="atividades.php"><strong>Atividades</strong></a></li>
            <li class="usuario"><a href="http://172.16.6.16:3000/"><img src="Imagens/chat-icon.png" width="27px"></a></li>
            <li><img src="Imagens/user.png" class="user"></li>
            </ul>
        </div>
    </header>
    <header class="FundoAtividades">

        <h1>
            Atividades
        </h1>
    </header>
    <a href="home.php" class="Voltar">&larr; Voltar</a>




    <!-- Cards -->
    <div class="container">
        <!-- Card 1 -->
        <div class="card" style="background-color: gray;">
            <img src="Imagens/Quebracabeca.png" alt="Caça Palavras">
            <h2>Caça Palavras</h2>
            <button class="infojog" onclick="showPopup('', '', 'Imagens/popup1.png')">&#10069;</button>
            <button class="botjog" id="botao1"><a class="linkcolor" href="/jogos/cacapalavras2/Cacapalavra.html">▶</a></button>
        </div>

        <!-- Card 2 -->
        <div class="card" style="background-color: gray;">
            <img src="Imagens/Memoria.png" alt="Jogo da Memória">
            <h2>Jogo da Memória</h2>
            <button class="infojog" onclick="showPopup('', '', 'Imagens/popup2.png')">&#10069;</button>
            <button class="botjog" id="botao2"><a class="linkcolor" href="/jogos/Jogo_da_Memoria/jogo_memoria.html">▶</a>
        </div>
    </div>

    <hr id="line">

    <div class="container">
        <!-- Card 3 -->
        <div class="card" style="background-color: gray;">
            <img src="Imagens/Resta_Um.png" alt="Resta Um">
            <h2>Resta Um</h2>
            <button class="infojog" onclick="showPopup('', '', 'Imagens/popup3.png')">&#10069;</button>
            <button class="botjog" id="botao3"><a class="linkcolor" href="/jogos/resta_um/resta_um.html">▶</a></button>
        </div>

        <!-- Card 4 -->
        <div class="card" style="background-color: gray;">
            <img src="Imagens/Quebracabeca_Numerico.png" alt="Quebra Cabeça">
            <h2>Quebra Cabeça <br> Numérico</h2>
            
            <button class="infojog" onclick="showPopup('', '', 'Imagens/popup4.png')">&#10069;</button>
            <button class="botjog" id="botao4"><a class="linkcolor" href="/jogos/quebra_cabeça_num 2/quebrac_num.html">▶</a></button>
        </div>
    </div>

    <!-- Popup e Overlay -->
    <div class="overlay" id="overlay" onclick="closePopup()"></div>
    <div class="popup" id="popup">
        <h3 id="popupTitle">Título do Jogo</h3>
        <img id="popupImage" src="Imagens/popup1.png" alt="Imagem Jogo" style="height: 600px; margin-bottom: 20px; margin-right:500px; border-radius: 40px;">
        <p id="popupDescription">Descrição do jogo:</p>
        <button onclick="closePopup()"><strong>FECHAR</strong></button>
    </div>

    <script>
        // Função para mostrar o popup com título, descrição e imagem dinâmicos
        function showPopup(title, description, imageSrc) {
            document.getElementById('popupTitle').textContent = title;
            document.getElementById('popupDescription').textContent = description;
            document.getElementById('popupImage').src = imageSrc; // Atualiza a imagem no popup
            document.getElementById('popup').style.display = 'block';
            document.getElementById('overlay').style.display = 'block';
        }

        // Função para fechar o popup
        function closePopup() {
            document.getElementById('popup').style.display = 'none';
            document.getElementById('overlay').style.display = 'none';
        }

        const b1 = document.getElementById("botao1");
        b1.addEventListener("click", function() {
            window.location.href = "/jogos/caçapalavras2/Cacapalavra.html";
        });

        const b2 = document.getElementById("botao2");
        b2.addEventListener("click", function() {
            window.location.href = "/jogos/Jogo_da_Memoria/jogo_memoria.html";
        });

        const b3 = document.getElementById("botao3");
        b3.addEventListener("click", function() {
            window.location.href = "/jogos/resta_um/resta_um.html";
        });

        const b4 = document.getElementById("botao4");
        b4.addEventListener("click", function() {
            window.location.href = "/jogos/quebra_cabeça_num 2/quebrac_num.html";
        });
    </script>
</body>

</html>