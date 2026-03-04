<?php
require 'conexao.php';
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = $_SESSION['user_id'];
$tipoUsuario = $_SESSION['tipo_usuario'];

// Recupera os pacientes apenas se o usuário for um psicopedagogo
if ($tipoUsuario === 'psico') {
    $stmt = $pdo->prepare('SELECT * FROM paciente WHERE id_psico = ?');
    $stmt->execute([$userId]);
    $pacientes = $stmt->fetchAll();
} else {
    // Se for paciente, redireciona para a home
    header('Location: home.php');
    exit;
}

// Verifica se o formulário foi enviado para enviar uma tarefa
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enviar_tarefa'])) {
    $id_paciente = $_POST['id_paciente'];
    $tipo_atv = $_POST['tipo']; // Tipo da atividade
    $tempo = $_POST['tempo']; // Tempo em horas
    $data_entrega = $_POST['data_entrega'];

    // Insira a tarefa no banco de dados
    $stmt = $pdo->prepare('INSERT INTO atividades (tipo, horas, data_ent, id_psico, id_paciente) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$tipo_atv, gmdate("H:i:s", $tempo * 3600), $data_entrega, $userId, $id_paciente]);

    // Insira a notificação para o paciente
    $stmtNotificacao = $pdo->prepare('INSERT INTO notificacoes_paciente (id_paciente, mensagem) VALUES (?, ?)');
    $stmtNotificacao->execute([$id_paciente, 'Você recebeu uma nova tarefa: ' . htmlspecialchars($tipo_atv)]);

    // Redirecione ou mostre uma mensagem de sucesso
    header('Location: home.php'); // Redireciona para a home após o envio
    exit;
}

// Recupera as atividades disponíveis para exibição, caso necessário
$stmtAtv = $pdo->prepare('SELECT DISTINCT tipo FROM atividades');
$stmtAtv->execute();
$atividades = $stmtAtv->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Enviar Tarefas</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@100..900&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Lexend+Exa:wght@100..900&display=swap" rel="stylesheet">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <link rel="stylesheet" href="CSS/loginpag.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="imagens/Logo Sunflower sem bg.png" rel="icon">
    <style>
        body {
            background-image: radial-gradient(circle, #bfa84a, #70533c);
            background-size: cover;
        }

        .Navbar {
            font-family: 'Lexend Exa', sans-serif;
            color: white;
            background-color: blue;
        }

        #nome-logo {
            font-family: "Montserrat";
            color: #4C1908;
            margin-top: 15px;
            font-size: 40px;
            margin-left: 50px;
            margin-right: 300px;
            font-weight: none;
        }

        header {
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            position: relative;
            padding: 20px;
            display: flex;
            align-items: center;
            height: 120px;
            width: auto;
            background-color: #ffffff;
        }

        li {
            float: left;
        }

        #logo {
            position: absolute;
            left: 20px;
        }

        #logo img {
            height: 75px;
            width: 80px;
        }

        .container {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .form-container {
            width: 1000px;
            padding: 50px;
            background-color: whitesmoke;
            border-radius: 40px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            font-family: 'Lexend Exa', sans-serif;
            color: black;
            height: 630px;
            margin-left: 150px;
            margin-top: 100px;
        }

        #sunflower-welcome {
            display: block;
            margin-left: auto;
            margin-right: 600px;
            margin-top: 275px;
            height: 250px;
        }

        .form-control {
            border-radius: 20px;
            width: 350px;
            background-color: #D4D4D4;
            padding-left: 35px;
        }

        #enviar {
            border-radius: 50px;
            height: 60px;
            width: 350px;
            background-color: #321505;
            color: white;
        }

        #enviar:hover {
            color: goldenrod;
        }
    </style>
</head>

<body>
    <header>
        <div id="">
            <ul>
                <div class="logo" id="logo">
                    <img src="Imagens/logosunflower.png" alt="logo">
                </div>
                <li id="nome-logo"><strong>Sunfl❀wer</strong></li>
                <li><a href="home.php"><strong>Home</strong></a></li>
                <li><a href="perfil_paciente.php"><strong>Perfil</strong></a></li>
                <li><a href="atividades.php"><strong>Atividades</strong></a></li>
                <li class="usuario"><a href=""><img src="Imagens/chat-icon.png" width="27px"></a></li>
                <li><img src="Imagens/user.png" class="user"></li>
            </ul>
        </div>
    </header>

    <div class="container" id="container-loginsf">
        <div class="form-container" id="login-form">
            <h1 class="front-high-msg">Enviar tarefa</h1>
            <form action="enviar_tarefa.php" method="post">
                <br>
                <label for="id_paciente">Selecione o Paciente:</label>
                <select name="id_paciente" id="id_paciente" class="form-control" required>
                    <?php foreach ($pacientes as $paciente): ?>
                        <option value="<?php echo $paciente['id']; ?>"><?php echo htmlspecialchars($paciente['nome']); ?></option>
                    <?php endforeach; ?>
                </select>
                <br>
                <label for="tipo">Tipo da Atividade:</label>
                <select name="tipo" id="tipo" class="form-control" required>
                    <option value="caca_palavras">caça palavras</option>
                    <option value="jogo_memoria">jogo da memória</option>
                    <option value="resta_um">resta um</option>
                    <option value="quebra_cabeca">quebra cabeça</option>
                    <!-- Adicione outras atividades aqui, se necessário -->
                </select>
                <br>
                <label for="tempo">Tempo (em horas):</label>
                <input type="number" name="tempo" id="tempo" class="form-control" required>
                <br>
                <label for="data_entrega">Data de Entrega:</label>
                <input type="date" name="data_entrega" id="data_entrega" class="form-control" required>
                <br>
                <button type="submit" name="enviar_tarefa" id="enviar">Enviar Tarefa</button>
            </form>
        </div>
    </div>

</body>

</html>