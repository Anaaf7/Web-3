<?php
include("config.inc.php");

$id = $_GET['id'] ?? 0;
$nome = $_GET['nome'] ?? '';
$email = $_GET['email'] ?? '';
$matricula = $_GET['matricula'] ?? '';
$senha = $_GET['senha'] ?? '';

$conexao = new PDO(dsn, usuario, senha);

$sql = "DELETE FROM aluno
    WHERE id = :id";

$comando = $conexao->prepare($sql);
$comando->bindValue(':id', $id);

if ($comando->execute()) {
    echo 'Excluído com sucesso';
} else {
    echo 'Algo deu errado';
};
