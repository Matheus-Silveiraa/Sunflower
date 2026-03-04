<?php
session_start();
require_once 'conexao.php';

// Verifica se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Puxa os dados do usuário
$stmt = $pdo->prepare("SELECT nome, email, genero FROM psicopedagogo WHERE id = :id");
$stmt->bindParam(':id', $user_id, PDO::PARAM_INT);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo "Usuário não encontrado.";
    exit;
}

// Processa o formulário
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $genero = $_POST['genero'];

    // Atualiza os dados no banco
    $stmt = $pdo->prepare("UPDATE psicopedagogo SET nome = :nome, email = :email, genero = :genero WHERE id = :id");
    $stmt->bindParam(':nome', $nome);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':genero', $genero);
    $stmt->bindParam(':id', $user_id, PDO::PARAM_INT);

    if ($stmt->execute()) {
        echo "Perfil atualizado com sucesso!";
        header("Location: perfil_psico.php");
        exit;
    } else {
        echo "Erro ao atualizar perfil.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<meta charset="UTF-8">
<title>Editar perfil</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@100..900&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Lexend+Exa:wght@100..900&display=swap" rel="stylesheet">
<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
<link rel="stylesheet" href="CSS/loginpag.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<link href="imagens/Logo Sunflower sem bg.png" rel="icon">


<body>
    <style>
        body {
            margin: 0;
            padding: 0;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            background-image: radial-gradient(circle, #bfa84a, #70533c);
            background-size: cover;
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
        header {
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            position: fixed;
            top: 0;
            width: 100%;
            padding: 20px;
            background-color: whitesmoke;
            display: solid;
            justify-content: space-between;
            /* Distribui itens uniformemente */
            align-items: center;
            z-index: 100;
            /* Para ficar sobre outros elementos */
            align-items: justify;
            height: 100px;
           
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
            margin-top: 22px;
            height: 7%;
            width: 7%;
        }

        .linkcolor {
            color: Black;
        }

        .linkcolor:hover {
            color: goldenrod;
        }

        /* Estilo da div branca */
        .perfil-container {
            width: 70%;
            /* Aumentando a largura da div */
            height: 80%;
            /* Aumentando a altura da div */
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: center;
            /* Centraliza o conteúdo horizontalmente */
            align-items: center;
            /* Centraliza o conteúdo verticalmente */
            padding: 20px;
            margin-top: 200px;
        }

        /* Estilo do conteúdo dentro da div */
        .perfil-content {
            text-align: center;
        }

        .perfil-content img {
            width: 150px;
            border-radius: 50%;
        }

        .perfil-content h2 {
            font-size: 24px;
            margin-top: 10px;
        }

        .perfil-content p {
            font-size: 18px;
            color: #666;
        }

        .perfil-content a {
            text-decoration: none;
            color: #333;
            margin-top: 20px;
            display: inline-block;
            background-color: #d1af68;
            padding: 10px 20px;
            border-radius: 5px;
            color: white;
            font-weight: bold;
        }

        /* Estilo da seção da imagem e botão */
        .perfil-left {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .perfil-left img {
            width: 150px;
            border-radius: 50%;
            margin-bottom: 20px;
        }

        .perfil-left a {
            text-decoration: none;
            color: #fff;
            background-color: #d1af68;
            padding: 10px 20px;
            border-radius: 5px;
            font-weight: bold;
            display: inline-block;
        }

        /* Estilo da seção de edição de perfil */
        .perfil-right {
            flex-grow: 1;
            padding-left: 40px;
        }

        .perfil-right h2 {
            font-size: 24px;
            margin-bottom: 20px;
        }

        .perfil-right form {
            display: flex;
            flex-direction: column;
        }

        .perfil-right label {
            font-weight: bold;
            margin-top: 10px;
        }

        .perfil-right input,
        .perfil-right textarea,
        .perfil-right select {
            padding: 10px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 16px;
            width: 100%;
            box-sizing: border-box;
        }

        .perfil-right textarea {
            resize: none;
            height: 100px;
        }

        .perfil-right button {
            margin-top: 20px;
            padding: 10px;
            background-color: #d1af68;
            color: white;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .perfil-right button:hover {
            background-color: goldenrod;
        }

        @media (max-width: 768px) {
            .perfil-container {
                flex-direction: column;
                align-items: center;
            }

            .perfil-right {
                padding-left: 0;
                margin-top: 20px;
            }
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
                <li><a href="perfil_paciente.php"><strong>Perfil</strong></a></li>
                <li><a href="atividades.php"><strong>Atividades</strong></a></li>
                <li class="usuario"><a href=""><img src="Imagens/chat-icon.png" width="27px"></a></li>
                <li><img src="Imagens/user.png" class="user"></li>
            </ul>
        </div>
    </header>

    <div class="perfil-container">
        <div class="perfil-left">
            <img src="Imagens/user.png" alt="Imagem de perfil">
            <a href="#">Alterar Imagem</a>
        </div>

        <div class="perfil-right">
            <h2>Editar Perfil</h2>
            <form method="POST" action="">
                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($user['nome']); ?>" required>

                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

                <label for="genero">Gênero</label>
                <select id="genero" name="genero" required>
                    <option value="M" <?php echo $user['genero'] == 'M' ? 'selected' : ''; ?>>Masculino</option>
                    <option value="F" <?php echo $user['genero'] == 'F' ? 'selected' : ''; ?>>Feminino</option>
                </select>

                <button type="submit">Salvar Alterações</button>
            </form>
        </div>
    </div>

</body>

</html>