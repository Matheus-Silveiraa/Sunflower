<?php
require 'conexao.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obtém os valores do formulário e remove espaços em branco extras
    $email = trim($_POST['email']);
    $senha = trim($_POST['senha']);
    $tipoUsuario = isset($_POST['tipo_usuario']) ? $_POST['tipo_usuario'] : '';

    // Verifique se os campos estão preenchidos
    if (empty($email) || empty($senha) || empty($tipoUsuario)) {
        echo 'Por favor, preencha todos os campos.';
        exit;
    }

    // Seleciona a tabela de acordo com o tipo de usuário
    if ($tipoUsuario == 'paciente') {
        $stmt = $pdo->prepare('SELECT * FROM paciente WHERE email = ?');
    } elseif ($tipoUsuario == 'psico') {
        $stmt = $pdo->prepare('SELECT * FROM psicopedagogo WHERE email = ?');
    } else {
        echo 'Tipo de usuário inválido.';
        exit;
    }

    // Execute a consulta com o email informado
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // Verifica se o usuário foi encontrado e se a senha corresponde
    if ($user && password_verify($senha, $user['senha'])) {
        // Armazena as informações na sessão
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nome'] = $user['nome'];
        $_SESSION['tipo_usuario'] = $tipoUsuario;

        // Redireciona o usuário para a página home
        header('Location: home.php');
        exit;
    } else {
        echo 'Credenciais inválidas.';
    }
}
?>





<!DOCTYPE html>
<html lang="pt-br">
<meta charset="UTF-8">
<title>Login</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@100..900&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Lexend+Exa:wght@100..900&display=swap" rel="stylesheet">
<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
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
            color: Black;
        }

        .linkcolor:hover {
            color: goldenrod;
        }

        .container {
            position: absolute;
            top: 55%;
            left: 58%;
            transform: translate(-50%, -50%);
        }

        .form-container {
            width: 1000px;
            padding: 80px;
            background-color: whitesmoke;
            border-radius: 40px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            font-family: 'Lexend Exa', sans-serif;
            color: black;
            height: 650px;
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
            font-family: 'Nunito', sans-serif;
            font-optical-sizing: auto;
            font-weight: 900;
            font-style: normal;
            color: #4c1908;
            height: 70px;
        }

        #escolha {
            border-radius: 20px;
            width: 350px;
            background-color: #868686;
            opacity: 35%;
            padding-left: 35px;
            height: 45px;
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
                <li><a href="perfil_paciente.php"><strong>Perfil</strong></a></li>
                <li><a href="atividades.php"><strong>Atividades</strong></a></li>
                <li class="usuario"><a href=""><img src="Imagens/chat-icon.png" width="27px"></a></li>
                <li><img src="Imagens/user.png" class="user"></li>
            </ul>
        </div>
    </header>

    <div class="container" id="container-loginsf">
        <div class="form-container" id="login-form">
            <h1 class="front-high-msg">Login</h1>
            <br>
            <br>
            <br>
            <form action="login.php" id="items-container" method="post">
                <div id="right-align">
                    <div id="input-container">
                        <input type="email" name="email" id="email" class="form-control" placeholder="E-mail">
                        <img src="Imagens/email.png" id="input-img" alt="">
                    </div>
                    <br>

                    <div id="input-container">
                        <input type="password" id="senha" name="senha" class="form-control" placeholder="Senha">
                        <img src="Imagens/senha.png" id="input-img" alt="">
                    </div>
                </div>
                <br>

                <div id="input-container">
                    <div>
                        <label for="">
                            <select name="tipo_usuario" id="escolha">
                                <option value="N/A">Profissional ou Paciente?</option>
                                <option value="paciente">Paciente</option>
                                <option value="psico">Profissional</option>
                            </select>
                        </label>
                    </div>
                </div>


                <br>
                <br>
                <button type="submit" id='login'><strong>Entrar</strong></button>
                <br>
                <br>
                <p class="forgot-password">Esqueceu a
                    <a href="confemail.php" id="esqueceu" class="linkcolor"><strong>senha?</strong></a>
                </p>

                <p class="create-acc">Não tem uma conta?
                    <a href="cadastro.php" id="criar" class="linkcolor"><strong>Crie uma.</strong></a>
                </p>

            </form>
        </div>
    </div>

    <div id="container-img">
        <img id="sunflower-welcome" src="Imagens/Sunflowerlogin.png" alt="">
    </div>