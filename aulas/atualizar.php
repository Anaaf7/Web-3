<?php
include("config.inc.php");

$id = isset($_POST['id']) ? $_POST['id'] : 0;
$nome = isset($_POST['nome']) ? $_POST['nome'] : '';
$email = isset($_POST['email']) ? $_POST['email'] : '';
$matricula = isset($_POST['matricula']) ? $_POST['matricula'] : '';
$senha = isset($_POST['senha']) ? $_POST['senha'] : '';

$conexao = new PDO(dsn, usuario, senha);

$sql = "UPDATE aluno
    SET nome = :nome,
        email = :email,
        matricula = :matricula,
        senha = :senha
    WHERE id = :id";

$comando = $conexao->prepare($sql);
$comando->bindValue(':id', $id);
$comando->bindValue(':nome', $nome);
$comando->bindValue(':email', $email);
$comando->bindValue(':matricula', $matricula);
$comando->bindValue(':senha', $senha);

if ($comando->execute()) {
    echo 'Dados atualizados';
} else {
    echo 'Algo deu errado';
};
