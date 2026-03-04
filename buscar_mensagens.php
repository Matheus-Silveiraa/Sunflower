<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'erro', 'message' => 'Usuário não está logado']);
    exit;
}

$id_de = $_SESSION['user_id']; // ID do remetente (usuário logado)
$id_para = $_POST['id_para']; // ID do destinatário

// Conexão com o banco de dados
try {
    $pdo = new PDO('mysql:host=localhost;dbname=tcc2', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Busca as mensagens entre os dois usuários
    $stmt = $pdo->prepare("SELECT m.mensagem, m.data_envio, u.nome 
                           FROM mensagens m
                           JOIN psicopedagogo u ON u.id = m.id_de
                           WHERE (m.id_de = :id_de AND m.id_para = :id_para)
                           OR (m.id_de = :id_para AND m.id_para = :id_de)
                           ORDER BY m.data_envio ASC");
    $stmt->bindParam(':id_de', $id_de);
    $stmt->bindParam(':id_para', $id_para);
    $stmt->execute();

    $mensagens = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Retorna as mensagens como JSON
    echo json_encode($mensagens);

} catch (PDOException $e) {
    echo json_encode(['status' => 'erro', 'message' => $e->getMessage()]);
}
?>
