<?php
session_start();
require 'conexao.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$nome = $_SESSION['nome'] ?? 'Usuário';
$tipo_usuario = $_SESSION['tipo_usuario'] ?? '';
$id_usuario = $_SESSION['user_id'];

$notificacoes = [];
$atividadesPendentes = [];
$pacientes = [];

// Checando se a conexão com o BD foi bem-sucedida
if (isset($pdo)) {
    if ($tipo_usuario === 'paciente') {
        // Notificações para o paciente
        $stmtNotificacoes = $pdo->prepare('SELECT mensagem, data_criacao FROM notificacoes_paciente WHERE id_paciente = ? AND lida = 0 ORDER BY data_criacao DESC');
        $stmtNotificacoes->execute([$id_usuario]);
        $notificacoes = $stmtNotificacoes->fetchAll(PDO::FETCH_ASSOC);

        // Tarefas pendentes para o paciente
        $stmtTarefasPendentes = $pdo->prepare('SELECT * FROM atividades WHERE id_paciente = ? AND status = "pendente"');
        $stmtTarefasPendentes->execute([$id_usuario]);
        $atividadesPendentes = $stmtTarefasPendentes->fetchAll(PDO::FETCH_ASSOC);
    } elseif ($tipo_usuario === 'psicopedagogo') {
        // Pacientes e contagem de tarefas pendentes
        $stmtPacientes = $pdo->prepare('
            SELECT p.id, p.nome, COUNT(a.id_atv) AS tarefas_pendentes 
            FROM paciente p 
            LEFT JOIN atividades a ON p.id = a.id_paciente AND a.status = "pendente" 
            WHERE p.id_psico = ? 
            GROUP BY p.id
        ');
        $stmtPacientes->execute([$id_usuario]);
        $pacientes = $stmtPacientes->fetchAll(PDO::FETCH_ASSOC);

        // Notificações para o psicopedagogo
        $stmtNotificacoes = $pdo->prepare('SELECT mensagem, data_criacao FROM notificacoes_psico WHERE id_psicopedagogo = ? AND lida = 0 ORDER BY data_criacao DESC');
        $stmtNotificacoes->execute([$id_usuario]);
        $notificacoes = $stmtNotificacoes->fetchAll(PDO::FETCH_ASSOC);
    }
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
<link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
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
            font-family: 'Nunito', sans-serif;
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
            border-radius: 10%;
            width: 100px;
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
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 300px;
            background-color: white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            border-radius: 10px;
            padding: 20px;
            display: none;
            z-index: 1000;
            font-family: Arial, sans-serif;
            color: #333;
        }

        .popup h3 {
            margin-top: 0;
        }

        .popup p {
            margin-bottom: 20px;
        }

        .popup button {
            background-color: #333;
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
            height: 250px;
        }

        .FundoAtividades h1 {
            color: white;
            font-family: "League Spartan", sans-serif;
            font-weight: 900;
            font-size: 75px;
            padding-left: 40px;
            margin-top: 30px;
        }







        .info-section {
            display: flex;
            justify-content: space-around;
            padding: 40px 20px;
            margin-top: 60px;
        }

        .info-box {
            background-color: #f4e3c2;
            width: 30%;
            padding: 20px;
            text-align: center;
            border-radius: 10px;
        }

        .info-box h3 {
            color: #6b421a;
            margin-bottom: 20px;
        }

        .notificacoes img {
            width: 50px;
            margin-top: 0px;
            width: 40%;
            margin-left: 150px;
            float: right;
            margin-bottom: 10px;
        }

        .tarefas img {
            width: 50px;
            margin-top: 15px;
            width: 30%;
            margin-left: 100px;
            margin-right: 20px;
            float: right;
            margin-bottom: 10px;
        }

        .motivacao img {
            width: 50px;
            margin-top: 20px;
        }

        .motivacao img {
            width: 40%;
            margin-left: 150px;
            float: right;
        }

        h6 {
            margin-top: 0;
            margin-bottom: 1rem;
            margin-left: 20px;
            text-align: justify;
            font-family: "Nunito", sans-serif;
            font-weight: 700;
            color: #4C1908;
            font-size: 150%;
        }

        #nome_home {
            margin-top: 0;
            margin-bottom: 1rem;
            text-align: left;
            font-family: "Nunito", sans-serif;
            font-weight: 700;
            color: #FBC63F;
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

        #tarefa {
            border-radius: 50px;
            height: 60px;
            width: 350px;
            background-color: #4c1908;
            color: white;
            font-size: 25px;
        }

        #motivational-quote {
            font-size: 20px;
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

        <h1>Seja Bem-Vindo <br>
            <p id="nome_home"><?php echo htmlspecialchars($nome); ?>!</p>
        </h1>


    </header>

    <main>

        <section class="info-section">

            <div class="info-box tarefas">
                <?php if ($tipo_usuario === 'paciente'): ?>
                    <h3>Tarefas</h3>
                    <?php if (count($atividadesPendentes) > 0): ?>
                        <p>Você tem <?php echo count($atividadesPendentes); ?> tarefa(s) pendente(s).</p>
                    <?php else: ?>
                        <h6>
                            <img src="Imagens/certo.png" alt="Ícone de Tarefas">
                            <br>
                            Parabéns! Você já concluiu a sua última tarefa!
                        </h6>
                    <?php endif; ?>
                <?php else: ?>
                    <h3>Tarefas</h3>
                    <button type="submit" id='tarefa'><strong>Enviar tarefa</strong></button>
                <?php endif; ?>
            </div>

            <div class="info-box notificacoes">
                <h3>Notificações</h3>
                <h6>
                    <img src="Imagens/notificacao.png" alt="Ícone de Notificações">
                    <p>Você tem <?= count($notificacoes) ?> notificações novas.</p>
                    <?php if (!empty($notificacoes)): ?>
                    <?php else: ?>
                        <p>Sem notificações.</p>
                    <?php endif; ?>
                </h6>
            </div>

            <div class="info-box motivacao">
                <div>
                    <h3>Motivação</h3>
                    <h6>
                        <img src="Imagens/brilha.png" alt="Ícone de Motivação">
                        <span id="motivational-quote"></span>
                    </h6>
                </div>
            </div>

    </main>
    <script>
        // Identifica o tipo de usuário do lado do servidor
        const tipoUsuario = <?php echo json_encode($tipo_usuario); ?>;

        // Array com frases motivacionais
        const motivationalQuotes = [
            "Comece onde você está, use o que você tem e faça o que você pode.",
            "O único modo de fazer um excelente trabalho é amar o que você faz.",
            "Acredite em si mesmo e todo o resto virá naturalmente.",
            "Não espere por uma oportunidade, crie-a.",
            "A persistência é o caminho do êxito.",
            "Tudo o que você pode imaginar é real.",
            "O sucesso é a soma de pequenos esforços repetidos dia após dia.",
            "A única maneira de fazer um ótimo trabalho é amar o que você faz.",
            "Faça o que você pode, com o que você tem, onde você está.",
            "O maior erro que você pode cometer é ter medo de cometer um erro."
        ];

        // Função para escolher uma frase aleatória
        function getRandomQuote() {
            const randomIndex = Math.floor(Math.random() * motivationalQuotes.length);
            return motivationalQuotes[randomIndex];
        }

        // Atualiza o conteúdo da página com uma frase aleatória para todos os usuários
        if (tipoUsuario === 'paciente' || tipoUsuario === 'psico') {
            document.getElementById("motivational-quote").textContent = getRandomQuote();
        }

        // Oculta o botão "Enviar tarefa" para pacientes
        const botaoTarefa = document.getElementById("tarefa");
        if (tipoUsuario === 'paciente' && botaoTarefa) {
            botaoTarefa.style.display = "none";
        }

        const b1 = document.getElementById("tarefa");
        b1.addEventListener("click", function() {
            window.location.href = "enviar_tarefa.php";
        });
    </script>