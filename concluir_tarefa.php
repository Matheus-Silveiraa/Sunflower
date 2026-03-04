<?php
require 'conexao.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['concluir'])) {
    $id_tarefa = $_POST['concluir'];

    // Atualiza o status da tarefa para 'concluida'
    $stmt = $pdo->prepare('UPDATE atividades SET status = "concluida" WHERE id_atv = ?');
    $stmt->execute([$id_tarefa]);
}

// Redireciona de volta para o perfil do paciente
header('Location: perfil_paciente.php');
exit;
?>
