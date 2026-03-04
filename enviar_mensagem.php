<?php
// enviar_mensagem.php

// Simulando que os dados foram recebidos e processados
if (isset($_POST['id_para']) && isset($_POST['mensagem'])) {
    // Simulando que a mensagem foi salva no banco de dados
    $id_para = $_POST['id_para'];
    $mensagem = $_POST['mensagem'];

    // Aqui você adicionaria o código para salvar a mensagem no banco

    // Simulação de sucesso
    echo json_encode(["status" => "sucesso"]);
} else {
    // Se os dados não foram enviados corretamente
    echo json_encode(["status" => "erro", "message" => "Dados não recebidos corretamente."]);
}
?>
