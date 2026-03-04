<?php
require 'conexao.php';
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Verifica se o ID da notificação foi passado
if (isset($_POST['id_notificacao'])) {
    $id_notificacao = $_POST['id_notificacao'];

    // Atualiza a notificação para marcada como lida
    $stmt = $pdo->prepare('UPDATE notificacoes SET lida = 1 WHERE id = ? AND id_paciente = ?');
    $stmt->execute([$id_notificacao, $_SESSION['user_id']]);
}

// Redireciona de volta para o perfil
header('Location: perfil_paciente.php');
exit;
?>
