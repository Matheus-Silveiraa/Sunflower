<?php
require 'conexao.php';
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['user_id']) || $_SESSION['tipo_usuario'] != 'psico') {
    header('Location: login.php');
    exit;
}

// Verifica se o ID da notificação foi passado
if (isset($_POST['id_notificacao'])) {
    $id_notificacao = $_POST['id_notificacao'];

    // Atualiza a notificação para marcada como lida
    $stmt = $pdo->prepare('UPDATE notificacoes SET lida = 1 WHERE id = ? AND id_psico = ?'); 
    $stmt->execute([$id_notificacao, $_SESSION['user_id']]);

    if ($stmt->rowCount() > 0) {
        echo 'Notificação marcada como lida com sucesso.';
    } else {
        echo 'Erro: Notificação não encontrada ou já marcada como lida.';
    }
} else {
    echo 'ID da notificação não enviado.';
}

// Redireciona de volta para o perfil do psicopedagogo
header('Location: perfil_psico.php');
exit;
?>
