<?php
include("config.inc.php");

$id = isset($_POST['id']) ? $_POST['id'] : 0;
$nome = isset($_POST['nome']) ? $_POST['nome'] : '';
$email = isset($_POST['email']) ? $_POST['email'] : '';
$matricula = isset($_POST['matricula']) ? $_POST['matricula'] : '';
$senha = isset($_POST['senha']) ? $_POST['senha'] : '';

$conexao = new PDO(dsn, usuario, senha);

$id = $_POST['id'] ?? 0;
$nome = $_POST['nome'] ?? '';
$email = $_POST['email'] ?? '';
$matricula = $_POST['matricula'] ?? '';
$senha = $_POST['senha'] ?? '';

$sql = "DELETE FROM aluno
    WHERE id = :id";

$comando = $conexao->prepare($sql);
$comando->bindValue(':id', $id);

if ($comando->execute()) {
    echo 'Excluído com sucesso';
} else {
    echo 'Algo deu errado';
};
