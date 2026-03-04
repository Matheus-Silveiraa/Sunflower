<?php
require 'conexao.php';
$nome = filter_input(INPUT_POST, 'nome');
$cpf = filter_input(INPUT_POST, 'cpf');
$email = filter_input(INPUT_POST,'email', FILTER_VALIDATE_EMAIL);
$senha = filter_input(INPUT_POST, 'senha');
$genero = filter_input(INPUT_POST, 'genero');
if($nome && $email){
    $sql= $pdo->prepare("SELECT * FROM usuarios WHERE email = :email");
    $sql->bindValue(':email', $email);
    $sql->execute();

    if($sql->rowCount()===0){
        $sql = $pdo->prepare("INSERT INTO usuarios (nome, cpf, email, senha, genero) VALUES (:nome, :cpf, :email, :senha, :genero)");
        $sql->bindValue(':nome', $nome);
        $sql->bindValue(':cpf', $cpf);
        $sql->bindValue(':email', $email);
        $sql->bindValue(':senha', $senha);
        $sql->bindValue(':genero', $genero);
        $sql->execute();
        header('Location: home.php');
        exit;
    }else{
        header('Location: login.php');
        exit;
    }
}else{
    header('Location: login.php');
    exit;
}