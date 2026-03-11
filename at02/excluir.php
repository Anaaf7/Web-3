<?php
include("config.inc.php");

$id = $_GET['id'] ?? 0;
$descricao = $_GET['descricao'] ?? '';
$data_realizacao = $_GET['data_realizacao'] ?? '';
$peso = $_GET['peso'] ?? '';
$disciplina = $_GET['disciplina'] ?? '';

$conexao = new PDO(dsn, usuario, senha);

$sql = "DELETE FROM atividade
    WHERE id = :id";

$comando = $conexao->prepare($sql);
$comando->bindValue(':id', $id);

if ($comando->execute()) {
    echo 'Excluído com sucesso';
} else {
    echo 'Algo deu errado';
};
