<?php
$host = 'localhost';
$db = 'tcc2'; 
$user = 'root'; 
$pass = ''; 

try {
    $pdo = new PDO('mysql:host=localhost;dbname=tcc2', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Erro ao conectar com o banco de dados: " . $e->getMessage();
    exit();
}

?>
