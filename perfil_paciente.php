<?php
require 'conexao.php';
session_start();

// Verifica se o usuário está logado e é um paciente
if (!isset($_SESSION['user_id']) || $_SESSION['tipo_usuario'] != 'paciente') {
    header('Location: login.php');
    exit;
}

// O ID do paciente deve ser o mesmo que o ID do usuário logado
$id_paciente = $_SESSION['user_id'];

// Obtém as informações do paciente
$stmt = $pdo->prepare('SELECT id, nome, idade, email, genero, id_psico FROM paciente WHERE id = ?');
$stmt->execute([$id_paciente]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

// Verifica se o paciente foi encontrado
$nome = $usuario ? $usuario['nome'] : "Usuário não encontrado";
$idade = $usuario ? $usuario['idade'] : "N/A";
$email = $usuario ? $usuario['email'] : "N/A";
$genero = $usuario ? $usuario['genero'] : "N/A";
$id = $usuario ? $usuario['id'] : "ID não encontrado";
$id_psico = $usuario ? $usuario['id_psico'] : "N/A";

$stmtPsico = $pdo->prepare('SELECT nome FROM psicopedagogo WHERE id = ?');
$stmtPsico->execute([$id_psico]);
$psico = $stmtPsico->fetch(PDO::FETCH_ASSOC);
$nome_psico = $psico ? $psico['nome'] : "Psicopedagogo não encontrado";

// Obtém as tarefas pendentes do paciente
$stmtTarefas = $pdo->prepare('SELECT id_atv, tipo FROM atividades WHERE id_paciente = ? AND status != "concluida"');
$stmtTarefas->execute([$id_paciente]);
$tarefasPendentes = $stmtTarefas->fetchAll(PDO::FETCH_ASSOC);

// Concluir tarefa
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['concluir'])) {
    $id_tarefa = $_POST['concluir'];

    // Atualiza o status da tarefa para concluída
    $stmt = $pdo->prepare('UPDATE atividades SET status = ? WHERE id_atv = ?');
    $stmt->execute(['concluida', $id_tarefa]);

    // Obtém o id do psicopedagogo associado à tarefa
    $stmtPsico = $pdo->prepare('SELECT id_psico FROM atividades WHERE id_atv = ?');
    $stmtPsico->execute([$id_tarefa]);
    $id_psico = $stmtPsico->fetchColumn();

    // Adiciona uma notificação para o psicopedagogo
    $mensagem = "O paciente concluiu uma tarefa: ID Tarefa $id_tarefa.";
    $stmtNotificacaoPsico = $pdo->prepare('INSERT INTO notificacoes_psico (id_psico, mensagem, lida, tipo, id_referencia, prioridade) VALUES (?, ?, 0, ?, ?, ?)');
    $stmtNotificacaoPsico->execute([$id_psico, $mensagem, 'conclusao_tarefa', $id_tarefa, 'media']);

    // Adiciona uma notificação para o paciente
    $mensagemPaciente = "Você concluiu uma tarefa: ID Tarefa $id_tarefa.";
    $stmtNotificacaoPaciente = $pdo->prepare('INSERT INTO notificacoes_paciente (id_paciente, mensagem, lida) VALUES (?, ?, 0)');
    $stmtNotificacaoPaciente->execute([$id_paciente, $mensagemPaciente]);

    // Redireciona para evitar reenvio do formulário
    header('Location: perfil_paciente.php');
    exit;
}

// Consulta para obter as notificações destinadas ao paciente
$stmtNotificacoes = $pdo->prepare('SELECT id, mensagem, DATE_FORMAT(data_criacao, "%d/%m/%Y %H:%i") as data_formatada FROM notificacoes_paciente WHERE id_paciente = ? ORDER BY data_criacao DESC');
$stmtNotificacoes->execute([$id_paciente]);
$notificacoesPaciente = $stmtNotificacoes->fetchAll(PDO::FETCH_ASSOC);

// Marcar notificação como lida (deletar do banco de dados)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['marcar_lida'])) {
    $id_notificacao = $_POST['marcar_lida'];

    // Deleta a notificação do banco de dados
    $stmt = $pdo->prepare('DELETE FROM notificacoes_paciente WHERE id = ?');
    $stmt->execute([$id_notificacao]);

    // Redireciona para evitar reenvio do formulário
    header('Location: perfil_paciente.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<meta charset="UTF-8">
<title>Pagina de perfil do paciente</title>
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

            background-image: url("Imagens/anime.gif");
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

        #nome {
            font-size: 50px;
            
        }
        strong{
            color: #4c1908;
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
                <li><a href="perfil_paciente.php"><strong><?php echo htmlspecialchars($nome); ?></strong></a></li>
                <li><a href="atividades.php"><strong>Atividades</strong></a></li>
                <li class="usuario"><a href="http://172.16.6.16:3000/"><img src="Imagens/chat-icon.png" width="27px"></a></li>
                <li><img src="Imagens/user.png" class="user"></li>
            </ul>
        </div>
    </header>

    <div class="container">
        <div class="perfil">
            <h2><strong>Perfil do Paciente</strong></h2>
            <img class="Imgperfil" src="Imagens/user.png" alt="Imagem-de-Perfil">
            <h3><strong><?php echo htmlspecialchars($nome); ?> </strong></h3><h4>ID: <?php echo htmlspecialchars($id); ?></h4>
            <h4>Paciente de: <?php echo htmlspecialchars($nome_psico); ?></h4>
            <button class="b-button" id="botao2"><a href="editarperfil_paciente.php" class="linkcolor">Editar Perfil</a></button>
            <br>
            <br>
            <button class="b-button" id="botao1"><a href="logoff.php" class="linkcolor">Sair da conta</a></button>
        </div>

        <div class="box">
            <h2><strong>Tarefas Pendentes</strong></h2>
            <?php if (!empty($tarefasPendentes)): ?>
                <ul>
                    <?php foreach ($tarefasPendentes as $tarefa): ?>
                        <li>
                            <?= htmlspecialchars($tarefa['tipo']) ?>
                            <form method="POST" style="display:inline;">
                                <button type="submit" name="concluir" value="<?= htmlspecialchars($tarefa['id_atv']) ?>">Concluir</button>
                            </form>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>Não há tarefas pendentes.</p>
            <?php endif; ?>
        </div>

        <div class="notificacoes">
            <h2><strong>Notificações</strong></h2>
            <?php if (!empty($notificacoesPaciente)): ?>
                <ul>
                    <?php foreach ($notificacoesPaciente as $notificacao): ?>
                        <li>
                            <?= htmlspecialchars($notificacao['mensagem']) ?> - <em><?= htmlspecialchars($notificacao['data_formatada']) ?></em>
                            <form method="POST" style="display:inline;">
                                <button type="submit" name="marcar_lida" value="<?= htmlspecialchars($notificacao['id']) ?>">Marcar como lida</button>
                            </form>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>Não há notificações.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
<script>
    const b1 = document.getElementById("botao1");
    b1.addEventListener("click", function() {
        window.location.href = "logoff.php";
    });

    const b2 = document.getElementById("botao2");
    b2.addEventListener("click", function() {
        window.location.href = "editarperfil_paciente.php";
    });
</script>
</html>