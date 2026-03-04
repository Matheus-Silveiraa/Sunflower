<?php
require 'conexao.php';
session_start();

// Verifica se o usuário está logado e é um psicopedagogo
if (!isset($_SESSION['user_id']) || $_SESSION['tipo_usuario'] != 'psico') {
    header('Location: login.php');
    exit;
}

$userId = $_SESSION['user_id'];

// Obtém as informações do psicopedagogo
$stmt = $pdo->prepare('SELECT nome, genero FROM psicopedagogo WHERE id = ?');
$stmt->execute([$userId]);
$psico = $stmt->fetch();

if ($psico) {
    $nomePsico = htmlspecialchars($psico['nome']);
    $generoPsico = htmlspecialchars($psico['genero']);
} else {
    echo 'Psicopedagogo não encontrado.';
    exit;
}

// Verifica se o botão de remoção foi clicado
if (isset($_GET['remove_id'])) {
    $removeId = intval($_GET['remove_id']);
    $stmtRemove = $pdo->prepare('UPDATE paciente SET id_psico = NULL WHERE id = ?');
    $stmtRemove->execute([$removeId]);
    header('Location: perfil_psico.php');
    exit;
}

// Consulta para obter os pacientes associados ao psicopedagogo, incluindo a contagem de tarefas pendentes
$stmtPacientes = $pdo->prepare('
    SELECT p.id, p.nome, p.genero, COUNT(a.id_atv) AS tarefas_pendentes 
    FROM paciente p 
    LEFT JOIN atividades a ON p.id = a.id_paciente AND a.status = "pendente" 
    WHERE p.id_psico = ? 
    GROUP BY p.id
');

$stmtPacientes->execute([$userId]);
$pacientes = $stmtPacientes->fetchAll(PDO::FETCH_ASSOC);

// Obtém notificações de cada paciente e armazena em um array
$notificacoesPorPaciente = [];
foreach ($pacientes as $paciente) {
    $stmtNotificacoes = $pdo->prepare('
        SELECT n.id, n.mensagem, n.data_criacao, p.nome AS nome_paciente 
        FROM notificacoes_paciente n 
        JOIN paciente p ON n.id_paciente = p.id 
        WHERE n.id_psico = ? AND n.id_paciente = ? AND n.lida = 0 
        ORDER BY n.data_criacao DESC
    ');
    $stmtNotificacoes->execute([$userId, $paciente['id']]);
    $notificacoesPorPaciente[$paciente['id']] = $stmtNotificacoes->fetchAll(PDO::FETCH_ASSOC);
}

// Corrigindo a consulta de notificações
$stmtNotificacoesPsico = $pdo->prepare("SELECT * FROM notificacoes_psico WHERE id_psico = :id_psico AND lida = 0");
$stmtNotificacoesPsico->bindParam(':id_psico', $userId, PDO::PARAM_INT);
$stmtNotificacoesPsico->execute();
$notificacoes = $stmtNotificacoesPsico->fetchAll(PDO::FETCH_ASSOC);

// Deletar notificação ao marcar como lida
if (isset($_GET['marcar_lido_id'])) {
    $marcarLidoId = intval($_GET['marcar_lido_id']);
    $stmtDeletarNotificacao = $pdo->prepare('DELETE FROM notificacoes_psico WHERE id = ? AND id_psico = ?');
    $stmtDeletarNotificacao->execute([$marcarLidoId, $userId]);

    header('Location: perfil_psico.php');  // Evita reenvio do formulário
    exit;
}
?>







<!DOCTYPE html>
<html lang="pt-br">
<meta charset="UTF-8">
<title>Perfil</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@100..900&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Lexend+Exa:wght@100..900&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
<link rel="stylesheet" href="CSS/loginpag.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<link href="imagens/Logo Sunflower sem bg.png" rel="icon">

<body>
    <style>
        body {
           
            background-image: url("Imagens/anime.gif") ;
            background-size: cover;
            background-color: black;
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
            background-color: whitesmoke;
        }

        li {
            float: left;
        }

        #logo {
            float: left;
            display: block;
            height: auto;
            width: 100px;
        }

        #logo img {
            height: 75px;
            margin-left: -27px;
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
            color: Whitesmoke;
            text-decoration: none;
            font-family: 'nunito', sans-serif;
            font-weight: 400;
            font-style: normal;
            font-optical-sizing: auto;
        }

        .linkcolor-2 {
            color: black;
            text-decoration: none;
            font-family: 'nunito', sans-serif;
            font-weight: 400;
            font-style: normal;
            font-optical-sizing: auto;

        }

        .linkcolor-2:hover {
            color: goldenrod;
            cursor: pointer;
        }

        .linkcolor:hover {
            color: goldenrod;
        }

        .container {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 10px;
        }

        .box {
            flex: 1;
            margin: 10px;
            padding: 20px;
            background-color: #f4f4f4;
            border: 1px solid #ccc;
            border-radius: 8px;
            height: 740px;
            font-family: 'nunito', sans-serif;
            font-weight: 1000;
            font-style: normal;
            font-optical-sizing: auto;
            box-shadow: -8px 11px 32px 1px rgba(0,0,0,0.75);
        }

        .perfil {
            margin: 10px;
            padding: 20px;
            background-color: #f4f4f4;
            border: 1px solid #ccc;
            border-radius: 8px;
            height: 740px;
            width: 1300px;
            font-family: 'nunito', sans-serif;
            font-weight: 1000;
            font-style: normal;
            font-optical-sizing: auto;
            text-align: center;
            box-shadow: -8px 11px 32px 1px rgba(0,0,0,0.75);
        }

        .perfil .Imgperfil {
            height: 300px;
            width: 300px;
            margin-top: 50px;
            margin-bottom: 40px;
        }

        .perfil h3,
        h4 {
            margin-left: 30px;
        }

        .font-nunito {
            font-family: 'nunito', sans-serif;
            font-weight: 400;
            font-style: normal;
            font-optical-sizing: auto;
            margin-right: 35px;
            /* margin-left: 95px; */
        }

        .b-button {
            background-color: #4c1908;
            border-radius: 30px;
            width: 200px;
            height: 40px;
            margin-left: 30px;
            border: black;
            margin-right: 35px;
        }

        .notificacoes {
            flex: 1;
            margin: 10px;
            padding: 20px;
            background-color: #f4f4f4;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-shadow: -8px 11px 32px 1px rgba(0,0,0,0.75);
        }

        .notificacao-item {
            display: flex;
            align-items: center;
            padding: 10px;
            background-color: #FFF4CC;
            border-left: 10px solid #FFCC00;
            margin-bottom: 10px;
            border-radius: 30px;
        }

        .notificacao-item i {
            margin-right: 10px;
        }

        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }
        }

        td {
            padding: 8px;
            /* Adiciona espaço interno para melhor legibilidade */
            margin: 5px;
            /* Adiciona um pequeno espaço entre as células */
            background-color: #f9f9f9;
            /* Cor de fundo opcional */
            border: 1px solid #ccc;
            /* Borda opcional */
        }

        table {
            border-collapse: separate;
            /* Permite o uso de margens */
        }

        #tarefa {
            font-size: 13px;
        }

        a {
            color: rgb(123 66 15);
            text-decoration: none;
        }

        th {
            font-size: 15px;
        }

        #nome {
            font-size: 50px;
            
        }
    </style>

    <script src="https://kit.fontawesome.com/d232b23caf.js" crossorigin="anonymous"></script>

    <header>
        <div class="" id="">

            <ul>
                <div class="logo" id="logo">
                    <img src="Imagens/logosunflower.png" class="logo" alt="logo">
                </div>
                <li id="nome-logo">Sunfl❀wer</li>
                <li><a href="home.php"><strong>Home</strong></a></li>
                <li><a href="perfil.php"><strong><?= htmlspecialchars($nomePsico) ?></strong></a></li>
                <li><a href="atividades.php"><strong>Atividades</strong></a></li>
                <li class="usuario"><a href="http://172.16.6.16:3000/"><img src="Imagens/chat-icon.png" width="27px"></a></li>
                <li><img src="Imagens/user.png" class="user"></li>
            </ul>
        </div>
    </header>

    <div class="container">
        <div class="perfil">
            <h2>Perfil do Profissional</h2>
            <img class="Imgperfil" src="Imagens/user.png" alt="Imagem-de-Perfil">
            <h3 class="font-nunito"><strong id="nome"> <?= htmlspecialchars($nomePsico) ?></strong></h3>
            <h4 class="font-nunito">Profissional</h4>
            <button class="b-button" id="botao1"><a href="editarperfil_psico.php" class="linkcolor">Editar Perfil</a></button>
            <br>
            <br>
            <button class="b-button" id="botao2"><a href="logoff.php" class="linkcolor">Sair da conta</a></button>
            <br>

        </div>

        <div class="box">
            <h2>Envio de Tarefas</h2>
            <button class="b-button" id="botao3"><a href="enviar_tarefa.php" class="linkcolor">➜ Enviar Tarefas</a></button>
            <br>
            <br>
            <button class="b-button" id="botao4"><a href="adicionar_paciente.php" class="linkcolor">➜ Adicionar Paciente</a></button>
            <br>
            <?php
            if (!$pacientes) {
                echo "sem pacientes";
            }
            ?>
            <br>
            <br>
            <br>
            <br>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Gênero</th>
                        <th>Tarefas</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pacientes as $paciente) : ?>
                        <tr>
                            <td><?= htmlspecialchars($paciente['id']) ?></td>
                            <td><?= htmlspecialchars($paciente['nome']) ?></td>
                            <td><?= htmlspecialchars($paciente['genero']) ?></td>
                            <td><?= $paciente['tarefas_pendentes'] ?></td>
                            <td>
                                <a href="?remove_id=<?= $paciente['id'] ?>" class="linkcolor-2" onclick="return confirm('Tem certeza que deseja remover este paciente?');">Remover</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="notificacoes">
            <h2>Notificações</h2>
            <?php if (empty($notificacoes)) : ?>
                <p>Sem notificações novas.</p>
            <?php else : ?>
                <?php foreach ($notificacoes as $notificacao): ?>
                    <div>
                        <p><?= htmlspecialchars($notificacao['mensagem']) ?></p>
                        <a href="perfil_psico.php?marcar_lido_id=<?= $notificacao['id'] ?>">Marcar como lido</a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>

<script>
    const b1 = document.getElementById("botao1");
    b1.addEventListener("click", function() {
        window.location.href = "editarperfil_psico.php";
    });

    const b2 = document.getElementById("botao2");
    b2.addEventListener("click", function() {
        window.location.href = "logoff.php";
    });

    const b3 = document.getElementById("botao3");
    b3.addEventListener("click", function() {
        window.location.href = "enviar_tarefa.php";
    });

    const b4 = document.getElementById("botao4");
    b4.addEventListener("click", function() {
        window.location.href = "adicionar_paciente.php";
    });
</script>