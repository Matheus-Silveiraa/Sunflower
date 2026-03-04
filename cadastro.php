<?php
// Adicione o seu código de conexão ao banco de dados aqui.
try {
    $pdo = new PDO('mysql:host=localhost;dbname=tcc2', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Conexão falhou: ' . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = trim($_POST['senha']);
    $genero = $_POST['genero'];
    $tipoUsuario = $_POST['tipo_usuario'];
    $dataNascimento = $_POST['data_nascimento'] ?? null; // Agora acessa corretamente

    if (!empty($nome) && !empty($email) && !empty($senha) && !empty($genero) && !empty($tipoUsuario)) {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $senhaHash = password_hash($senha, PASSWORD_BCRYPT);

            // Calcula a idade com base na data de nascimento
            $idade = null;
            if ($dataNascimento) {
                $dataNascimento = new DateTime($dataNascimento);
                $hoje = new DateTime();
                $idade = $hoje->diff($dataNascimento)->y;
            }

            try {
                if ($tipoUsuario == 'paciente') {
                    $stmt = $pdo->prepare('INSERT INTO paciente (nome, email, senha, genero, idade) VALUES (:nome, :email, :senha, :genero, :idade)');
                } elseif ($tipoUsuario == 'psico') {
                    $stmt = $pdo->prepare('INSERT INTO psicopedagogo (nome, email, senha, genero) VALUES (:nome, :email, :senha, :genero)');
                }

                $params = [
                    ':nome' => $nome,
                    ':email' => $email,
                    ':senha' => $senhaHash,
                    ':genero' => $genero
                ];

                if ($tipoUsuario == 'paciente') {
                    $params[':idade'] = $idade;
                }

                $stmt->execute($params);

                echo 'Cadastro realizado com sucesso!';
                header('Location: login.php');
                exit;
            } catch (PDOException $e) {
                echo 'Erro ao registrar o usuário: ' . $e->getMessage();
            }
        } else {
            echo 'Email inválido.';
        }
    } else {
        echo 'Todos os campos são obrigatórios.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<meta charset="UTF-8">
<title>Cadastrar</title>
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
            font-family: "Nunito", sans-serif;
            color: #4C1908;
            margin-top: 10px;
            font-size: 40px;
            margin-left: 50px;
            margin-right: 300px;
            font-weight: none;
        }
        #txtbv{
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
        li{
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
        .linkcolor{
            color: Black;
        }
        .linkcolor:hover{
            color: goldenrod;
        }
        .container{
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }
        .form-container{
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
        #sunflower-welcome{
            display: block;
            margin-left: auto;
            margin-right: 600px;
            margin-top: 275px;
            animation: rotation 40s infinite linear;
            height: 250px
        }
        .form-control::placeholder{            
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
        #escolha{
            width: 350px;
            height: 35px;
            border-radius: 20px;
            background-color: #D4D4D4;
            margin-left: 25px;
            opacity: 100%;
            padding-left: 35px;
            color: #000000;
        }
        #escolha>option{
            background-color: white; 
        }


        #genero{
            width: 350px;
            border-radius: 20px;
            height: 35px;
            background-color: #D4D4D4;
            margin-left: 25px;
            opacity: 100%;
            padding-left: 35px;
        }
        #genero>option{
            background-color: WHITE; 
        }
        #login{
            border-radius: 50px;
            height: 60px;
            width: 350px;
            background-color: #321505;
            color: white;
            margin-left: 25px;
        }
        #login:hover{
            color: goldenrod;
        }
        @keyframes rotation{
            from {
                transform: rotate(0deg);
            }
            to{
                transform: rotate(360deg);
            }
        }
        .criar{
            margin-left: 55px;
        }
        #input-container{
            position:relative;
            padding: 0;
            margin: 0;
        }
        #input-img{
            position: absolute;
            margin-left: 25px;
            bottom: 9px;
            left: 10px;
            width: 20px;
            height: 20px;
        }
        .front-high-msg{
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
            <li id="nome-logo">Sunfl❀wer</li>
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
        <h1 class="front-high-msg">Crie sua Conta</h1>
            <form action="cadastro.php" method="post">
                
                <div id="input-container">
                    <input type="text" id="nome" name="nome" class="form-control" placeholder="Nome">
                    <img src="Imagens/user-login.png" id="input-img" alt="">
                </div>
                
                <br>
                <div id="input-container">
                    <input type="email" name="email" id="email" class="form-control" placeholder="E-mail">
                    <img src="Imagens/email.png" id="input-img" alt="">
                </div>
                
                <br>
                <div id="input-container">
                    <input type="password" id="senha" name="senha" class="form-control" placeholder="Senha">
                    <img src="Imagens/senha.png" id="input-img" alt="">
                </div>
                
                <br>
                <div id="input-container">
                    <input type="text" id="nascimento" name="data_nascimento" class="form-control" placeholder="Data de Nascimento" onfocus="(this.type='date')" onblur="(this.type='text')">
                    <img src="Imagens/calendar.png" id="input-img" alt="">
                </div>
                

                <br>

                <div id="input-container">
                <div>
                <img src="Imagens/up-arrow.png" id="input-img" alt="">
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
                <div id="input-container">
                    <div>
                        <img src="Imagens/genders.png" id="input-img" alt="">
                        <label for="">
                            <select name="genero" id="genero">
                                <option value="N/A">Gênero</option>
                                <option value="M">Masculino</option>
                                <option value="F">Feminino</option>
                                <option value="N">Prefiro não informar</option>
                         </select>
                        </label>
                    </div>
                </div>
                
                <br>
                <button type="submit" class="BotEsc" id='login'>Cadastrar</button>

                <p class="criar">Já tem uma conta?
                    <a href="login.php" id="criar" class="linkcolor"><strong>Entre.</strong></a>
                </p>
            </form>
    </div>
</div>
      <div id="container-img">
        <img id="sunflower-welcome" src="Imagens/Sunflowerlogin.png" alt="">
      </div>

      <script>
            const loginForm = document.getElementById('login-form');
            const signupForm = document.getElementById('signup-form');
            const loginLink = document.getElementById('login-link');
            const signupLink = document.getElementById('signup-link');

            loginLink.addEventListener('click', (event) => {
                event.preventDefault();
                signupForm.style.display = 'none';
                loginForm.style.display = 'block';

                setTimeout(() => {
                    signupForm.style.opacity = 0;
                    loginForm.style.opacity = 1;
                }, 10);
            });

            signupLink.addEventListener('click', (event) => {
                event.preventDefault();
                loginForm.style.display = 'none';
                signupForm.style.display = 'block';

                setTimeout(() => {
                    loginForm.style.opacity = 0;
                    signupForm.style.opacity = 1;
                }, 10);
            });
        </script>