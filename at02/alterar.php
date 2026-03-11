<?php
include("config.inc.php");

$id = isset($_GET["id"]) ? ($_GET["id"]) : 0;

if ($id > 0) {
    $conexao = new PDO(dsn, usuario, senha);

    //Consultar banco de dados
    $sql = 'SELECT * FROM atividade WHERE id = :id';
    $comando = $conexao->prepare($sql);
    $comando->bindValue(":id", $id);

    $comando->execute();

    $atividade = $comando->fetch();
} else {
    echo "Nenhum atividade ainda";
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
        <a href="listar.php">Listar</a>
    </header>

    <div class="flex justify-center items-center w-full h-screen font-mono">

        <form action="atualizar.php" method="post" class="flex flex-col border-2 rounded-xl px-10 py-5 gap-5 shadow-lg transition duration-500 hover:scale-105">

            <h1 class="text-3xl text-center font-bold">Insira seus dados</h1>

             <div class="flex gap-5">
                <label for="id" class="font-bold text-lg">id:</label>
                <input type="number" id="id" name="id" value="<?= isset($atividade) ? $atividade['id'] : 0 ?>" class="border rounded-xl px-2 w-full" placeholder="">
            </div>

            <div class="flex gap-5">
                <label for="descricao" class="font-bold text-lg">descricao:</label>
                <input type="text" id="descricao" name="descricao" value="<?= isset($atividade) ? $atividade['descricao'] : 0 ?>" class="border rounded-xl px-2 w-full" placeholder="Seu descricao...">
            </div>

            <div class="flex gap-5">
                <label for="data_realizacao" class="font-bold text-lg">data_realizacao:</label>
                <input type="date" id="data_realizacao" name="data_realizacao" value="<?= isset($atividade) ? $atividade['data_realizacao'] : 0 ?>" class="border rounded-xl px-2 w-full" placeholder="Seu data_realizacao...">
            </div>

            <div class="flex gap-5">
                <label for="peso" class="font-bold text-lg">peso:</label>
                <input type="number" id="peso" name="peso" value="<?= isset($atividade) ? $atividade['peso'] : 0 ?>" class="border rounded-xl px-2 w-full" placeholder="Sua peso...">
            </div>

            <div class="flex gap-5">
                <label for="descricao" class="font-bold text-lg">descricao:</label>
                <input type="text" id="descricao" name="descricao" value="<?= isset($atividade) ? $atividade['descricao'] : 0 ?>" class="border rounded-xl px-2 w-full" placeholder="***">
            </div>

            <input type="submit" value="Enviar" class="bg-red-600/60 rounded-xl text-white py-2 shadow-md transition duration-500 hover:bg-red-600">
        </form>

        <div class="fixed bottom-0 text-center bg-black w-full text-white">
            <span>anaaf LTDA</span>
        </div>
    </div>
</body>

</html>