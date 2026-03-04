<!DOCTYPE html>
<html lang="pt-br">
<meta charset="UTF-8">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Lexend+Exa:wght@100..900&display=swap" rel="stylesheet">
<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
<link rel="stylesheet" href="CSS/cadastrologin.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<title>Esqueceu a senha</title>
<link href="imagens/Logo Sunflower sem bg.png" rel="icon">
<body>
    <style>
        body {
            background-image: url(Imagens/sunflower-cartoon\ gradient.jpg);
            background-size: cover;

        }

        .Navbar {
            font-family: "Lexend Exa", sans-serif;
        }

        #login {
            border-radius: 20px;
        }

        #cadastro {
            border-radius: 20px;
        }
        h2{
            font-size: 20px;
        }
    </style>



    <div class="navbar navbar-expand-lg navbar-light" id="Navbar">

        <ul>
            <div class="logo" id="logo">
                <img src="Imagens/logo_sunflower_at.png" class="logo" alt="logo">
            </div>

            <li><a href="home.php">Home</a></li>
            <li><a href="perfil_paciente.php">Perfil</a></li>
            <li><a href="atividades.php">Página 1</a></li>
            <li><a href="sobre.php">Sobre</a></li>
            <li><a href="contato.php">Contato</a></li>
            <li><a href="login.php">Login</a></li>

            <div class="user">
                <img src="https://blog.editoratabla.com.br/wp-content/uploads/2022/08/TBL-blog-capa-fernando-pessoa.png" class="user">
            </div>
            <div class="searchbar" id="barra_pesquisa">
                <input type="text" placeholder="Pesquisar">
            </div>
        </ul>
    </div>

    <div class="container">
        <div class="form-container" id="login-form">
            <h1>Confirmação de Email</h1>
            <form action="adicionar_login.php" method="post">
                <h2>iremos enviar um Email para confirmarmos o seu Email</h2>
                <h2>Então fique de olho na caixa de entrada ou na caixa de Spam/lixo eletronico</h2>
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="Email">
                <button type="submit" id='confirmar'>confirmar</button>
            </form>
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
</body>

</html>