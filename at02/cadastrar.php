<?php
include("config.inc.php");

$descricao = $_POST['descricao'] ?? '';
$data_realizacao = $_POST['data_realizacao'] ?? '';
$peso = $_POST['peso'] ?? 0;
$disciplina = $_POST['disciplina'] ?? '';

$conexao = new PDO(dsn, usuario, senha);

$sql = 'INSERT INTO atividade (descricao,data_realizacao,peso,disciplina) values(:descricao,:data_realizacao,:peso,:disciplina)';

$comando = $conexao->prepare($sql);

$comando->bindValue(':descricao', $descricao);
$comando->bindValue(':data_realizacao', $data_realizacao);
$comando->bindValue(':peso', $peso);
$comando->bindValue(':disciplina', $disciplina);

if ($comando->execute()) {
    echo "Dado inserido";
} else {
    echo "Algo deu errado";
}
?>