<?php
include("../config.inc.php");

$id = isset($_GET["id"]) ? ($_GET["id"]) : 0;

if ($id > 0) {
    $conexao = new PDO(dsn, usuario, senha);

    //Consultar banco de dados
    $sql = 'SELECT * FROM aluno WHERE id = :id';
    $comando = $conexao->prepare($sql);
    $comando->bindValue(":id", $id);

    $comando->execute();

    $aluno = $comando->fetch();
} else {
    echo "Nenhum aluno ainda";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar dados</title>
</head>
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

<body>

    <header>
        <a href="form.php">Cadastrar</a>
    </header>

    <div class="flex justify-center items-center w-full h-screen font-mono">

        <form action="atualizar.php" method="post" class="flex flex-col border-2 rounded-xl px-10 py-5 gap-5 shadow-lg transition duration-500 hover:scale-105">

            <h1 class="text-3xl text-center font-bold">Insira seus dados</h1>

             <div class="flex gap-5">
                <label for="id" class="font-bold text-lg">id:</label>
                <input type="text" id="id" name="id" value="<?= isset($aluno) ? $aluno['id'] : 0 ?>" class="border rounded-xl px-2 w-full" placeholder="">
            </div>

            <div class="flex gap-5">
                <label for="nome" class="font-bold text-lg">nome:</label>
                <input type="text" id="nome" name="nome" value="<?= isset($aluno) ? $aluno['nome'] : 0 ?>" class="border rounded-xl px-2 w-full" placeholder="Seu nome...">
            </div>

            <div class="flex gap-5">
                <label for="email" class="font-bold text-lg">email:</label>
                <input type="email" id="email" name="email" value="<?= isset($aluno) ? $aluno['email'] : 0 ?>" class="border rounded-xl px-2 w-full" placeholder="Seu email...">
            </div>

            <div class="flex gap-5">
                <label for="matricula" class="font-bold text-lg">matricula:</label>
                <input type="text" id="matricula" name="matricula" value="<?= isset($aluno) ? $aluno['matricula'] : 0 ?>" class="border rounded-xl px-2 w-full" placeholder="Sua matricula...">
            </div>

            <div class="flex gap-5">
                <label for="senha" class="font-bold text-lg">senha:</label>
                <input type="password" id="senha" name="senha" value="<?= isset($aluno) ? $aluno['senha'] : 0 ?>" class="border rounded-xl px-2 w-full" placeholder="***">
            </div>

            <input type="submit" value="Enviar" class="bg-red-600/60 rounded-xl text-white py-2 shadow-md transition duration-500 hover:bg-red-600">
        </form>

        <div class="fixed bottom-0 text-center bg-black w-full text-white">
            <span>anaaf LTDA</span>
        </div>
    </div>
</body>

</html>