<?php
include("config.inc.php");

$nome = $_POST['nome'] ?? '';
$email = $_POST['email'] ?? '';
$matricula = $_POST['matricula'] ?? '';
$senha = $_POST['senha'] ?? '';

$conexao = new PDO(dsn, usuario, senha);

$sql = 'INSERT INTO aluno (nome,email,matricula,senha) values(:nome,:email,:matricula,:senha)';

$comando = $conexao->prepare($sql);

$comando->bindValue(':nome', $nome);
$comando->bindValue(':email', $email);
$comando->bindValue(':matricula', $matricula);
$comando->bindValue(':senha', md5($senha));

if ($comando->execute()) {
    echo "Dado inserido";
} else {
    echo "Algo deu errado";
}
?>