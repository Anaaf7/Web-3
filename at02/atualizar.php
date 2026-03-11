<?php
include("config.inc.php");

$id = $_POST['id'] ?? 0;
$descricao = $_POST['descricao'] ?? '';
$data_realizacao = $_POST['data_realizacao'] ?? '';
$peso = $_POST['peso'] ?? '';
$disciplina = $_POST['disciplina'] ?? '';

$conexao = new PDO(dsn, usuario, senha);

$sql = "UPDATE atividade
    SET descricao = :descricao,
        data_realizacao = :data_realizacao,
        peso = :peso,
        disciplina = :disciplina
    WHERE id = :id";

$comando = $conexao->prepare($sql);
$comando->bindValue(':id', $id);
$comando->bindValue(':descricao', $descricao);
$comando->bindValue(':data_realizacao', $data_realizacao);
$comando->bindValue(':peso', $peso);
$comando->bindValue(':disciplina', $disciplina);

if ($comando->execute()) {
    echo 'Dados atualizados';
} else {
    echo 'Algo deu errado';
};
?>
