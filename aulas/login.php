<?php
include("config.inc.php");

$usuario = $_POST['usuario'] ?? '';
$senha = $_POST['senha'] ?? '';

$conexao = new PDO(dsn, usuario, senha);

$sql = 'SELECT id, nome 
            FROM aluno
        WHERE email = :usuario
            AND senha = :senha
            ';

$comando = $conexao->prepare($sql);

$comando->bindValue(':usuario', $usuario);
$comando->bindValue(':senha', md5($senha));

$comando->execute();
$registro = $comando->fetch();

if($registro){
    session_start();
    $_SESSION['id'] = $registro['id'];
    $_SESSION['nome'] = $registro['nome'];

      header("location: listar.php");
}else{
    header("location: login.html?auth_error=Usuario não encontrado");
}
?>