<!DOCTYPE html>
<html lang="pt-br">
<meta charset="UTF-8">
<title>Cadastrar</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@100..900&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Lexend+Exa:wght@100..900&display=swap" rel="stylesheet">
<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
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
        #nome-logo{
            color:#4C1908;
            font-size: 55px;
            margin-left: 50px;
            margin-right: 300px;
        }
        #txtbv{
            position: absolute;
        }
        header{
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            position: relative;
            padding: 20px;
            display: flex;
            align-items: center;
            height: 120px;
            width: auto;
            background-color: #ffffff;
        }
        li{
            float: left;
        }
        #logo{
            position: absolute;
            left: 20px;
            display: flex;
            align-items: center;
        }
        #logo img{
            height: 80px;
        }
        .user{
            margin-top: 20px;
            margin-left: 300px;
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
            width: 800px;
            
            padding: 50px;
            background-color: whitesmoke;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            font-family: 'Lexend Exa',sans-serif;
            color: black;
            height: 600px;
        }
        #sunflower-welcome{
            display: block;
            margin-left: auto;
            margin-right: 230px;
            margin-top: 110px;
            animation: rotation 400s infinite linear;
        }
        .form-control::placeholder{            
            color: #000000;
            opacity: 100%;
        }
        .form-control{
            border-radius: 20px;
            width: 50%;
            background-color: #868686;
            opacity: 35%;
        }
        #escolha{
            width: 350px;
            border-radius: 20px;
            height: 35px;
            background-color: #868686;
            opacity: 35%;
        }
        #escolha>option{
            background-color: whitesmoke; 
        }
        #genero{
            width: 350px;
            border-radius: 20px;
            height: 35px;
            background-color: #868686;
            opacity: 35%;
        }
        #genero>option{
            background-color: whitesmoke; 
        }
        #login{
            border-radius: 50px;
            height: 60px;
            width: 350px;
            background-color: #321505;
            color: white;
        }
        #login:hover{
            color: goldenrod;
        }
        #criar
        @keyframes rotation{
            from {
                transform: rotate(0deg);
            }
            to{
                transform: rotate(360deg);
            }
        }
        #items-container{}
    </style>

<header>
    <div class="" id="">

        <ul>
            <div class="logo" id="logo">
                <img src="Imagens/logosunflower.png" class="logo" alt="logo">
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
        <h1>Cadastro Psicologo (a)</h1>
            <form action="adicionar_login.php" method="post">
                
                <input type="text" id="nome" name="nome" class="form-control" placeholder="Nome">
                <br>
                <input type="email" name="email" id="email" class="form-control" placeholder="E-mail">
                <br>
                <input type="password" id="senha" name="senha" class="form-control" placeholder="Senha">
                <br>
                <input type="text" id="nascimento" nome="nascimento" class="form-control" placeholder="Data de Nascimento">

                <label for="escolhapac" class="form-label">Escolha:</label>

                <div>
                    <label for="">
                        <select name="escolha" id="escolha">
                            <option value="N/A">Profissional ou Paciente?</option>
                            <option value="Paciente">Paciente</option>
                            <option value="Psicologo">Profissional</option>
                        </select>
                    </label>
                </div>

                <label for="genero" class="form-label">Gênero</label>
                
                <div>
                    <label for="">
                        <select name="genero" id="genero">
                            <option value="M">Masculino</option>
                            <option value="F">Feminino</option>
                            <option value="N">Prefiro não informar</option>
                        </select>
                    </label>
                </div>
                <br>
                <button type="submit" class="BotEsc" id='login'>Cadastrar</button>

                <p>Já tem uma conta?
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