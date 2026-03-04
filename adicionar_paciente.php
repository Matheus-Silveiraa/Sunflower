<?php
require 'conexao.php';
session_start();

// Verifica se o usuário está logado e é um psicopedagogo
if (!isset($_SESSION['user_id']) || $_SESSION['tipo_usuario'] != 'psico') {
    header('Location: login.php');
    exit;
}

$userId = $_SESSION['user_id'];

// Obtém o nome do psicopedagogo
$stmt = $pdo->prepare('SELECT nome FROM psicopedagogo WHERE id = ?');
$stmt->execute([$userId]);
$psico = $stmt->fetch();
$nomePsico = $psico['nome'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $idPaciente = trim($_POST['id_paciente']);

    if (!empty($idPaciente)) {
        try {
            // Verifica se o paciente já está associado a um psicopedagogo
            $stmt = $pdo->prepare('SELECT id_psico FROM paciente WHERE id = ?');
            $stmt->execute([$idPaciente]);
            $paciente = $stmt->fetch();

            if ($paciente && $paciente['id_psico'] !== null) {
                echo 'Este paciente já está associado a um psicopedagogo. Remova a associação anterior antes de adicioná-lo novamente.';
            } else {
                // Atualiza o paciente com o id_psico e psico_responsavel
                $stmt = $pdo->prepare('UPDATE paciente SET id_psico = :id_psico, psico_responsavel = :psico_responsavel WHERE id = :id_paciente');
                $stmt->execute([
                    ':id_paciente' => $idPaciente,
                    ':id_psico' => $userId,
                    ':psico_responsavel' => $nomePsico
                ]);

                // Redireciona após a adição
                header('Location: perfil_psico.php');
                exit;
            }
        } catch (PDOException $e) {
            echo 'Erro ao atualizar o paciente: ' . $e->getMessage();
        }
    } else {
        echo 'ID do paciente é obrigatório.';
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<meta charset="UTF-8">
<title>adicionar pacientes</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@100..900&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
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

        #txtbv {
            position: absolute;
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
            display: absolute;
            align-items: center;
            margin-bottom: 13px;
        }

        #logo img {
            height: 75px;
            margin-left: 5px;
            position: absolute;
            width: 80px;
        }

        .user {
            margin-top: 20px;
            margin-left: 300px;
        }

        .linkcolor {
            color: Black;
        }

        .linkcolor:hover {
            color: goldenrod;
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
            padding-right: 100px;
            background-color: whitesmoke;
            border-radius: 40px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            font-family: 'Lexend Exa', sans-serif;
            margin-left: 25px;
            color: black;
            height: 600px;
            margin-left: 150px;
            margin-top: 100px;
        }

        #sunflower-welcome {
            display: block;
            margin-left: auto;
            margin-right: 600px;
            margin-top: 275px;
            animation: rotation 40s infinite linear;
            height: 250px
        }

        .form-control::placeholder {
            color: #000000;
            opacity: 100%;
        }

        .form-control {
            border-radius: 20px;
            margin-left: 25px;
            width: 350px;
            background-color: #D4D4D4;
            opacity: 100%;
            padding-left: 35px;
        }

        #escolha {
            width: 350px;
            height: 35px;
            border-radius: 20px;
            background-color: #D4D4D4;
            margin-left: 25px;
            opacity: 100%;
            padding-left: 35px;
            color: #000000;
        }

        #escolha>option {
            background-color: white;
        }


        #genero {
            width: 350px;
            border-radius: 20px;
            height: 35px;
            background-color: #D4D4D4;
            margin-left: 25px;
            opacity: 100%;
            padding-left: 35px;
        }

        #genero>option {
            background-color: WHITE;
        }

        #adicionar {
            border-radius: 50px;
            height: 60px;
            width: 350px;
            background-color: #321505;
            color: white;
            margin-left: 25px;
        }

        #adicionar:hover {
            color: goldenrod;
        }

        @keyframes rotation {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        .criar {
            margin-left: 55px;
        }

        #input-container {
            position: relative;
            padding: 0;
            margin: 0;
        }

        #input-img {
            position: absolute;
            margin-left: 25px;
            bottom: 9px;
            left: 10px;
            width: 20px;
            height: 20px;
        }

        .front-high-msg {
            padding-left: 60px;
            font-family: "Nunito", sans-serif;
            font-optical-sizing: auto;
            font-weight: 900;
            font-style: normal;
            color: #4c1908;
            height: 70px;

        }
    </style>

    <header>
        <div class="" id="">

            <ul>
                <div class="logo" id="logo">
                    <img src="Imagens/logosunflower.png" class="logo" alt="logo">
                </div>
                <li id="nome-logo"><strong>Sunfl❀wer</strong></li>
                <li><a href="home.php"><strong>Home</strong></a></li>
                <li><a href="perfil_ paciente.php"><strong>Perfil</strong></a></li>
                <li><a href="atividades.php"><strong>Atividades</strong></a></li>
                <li class="usuario"><a href=""><img src="Imagens/chat-icon.png" width="27px"></a></li>
                <li><img src="Imagens/user.png" class="user"></li>
            </ul>
        </div>
    </header>

    <div class="container" id="container-loginsf">
        <div class="form-container" id="login-form">
            <h1 class="front-high-msg">Adicionar Pacientes</h1>
            <form action="adicionar_paciente.php" method="post">
                <label for="id_paciente">ID do Paciente</label>
                <input type="number" id="id_paciente" name="id_paciente" class="form-control" required>
                <br>
                <button type="submit" class="BotEsc" id="adicionar">Adicionar Paciente</button>
            </form>
        </div>
    </div>
    <div id="container-img">
        <img id="sunflower-welcome" src="Imagens/Sunflowerlogin.png" alt="">
    </div>