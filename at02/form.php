<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário</title>
</head>
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

<body>

    <header>
        <a href="listar.php">Listagem</a>
    </header>

    <div class="flex justify-center items-center w-full h-screen font-mono">

        <form action="cadastrar.php" method="post" class="flex flex-col border-2 rounded-xl px-10 py-5 gap-5 shadow-lg transition duration-500 hover:scale-105">

            <h1 class="text-3xl text-center font-bold">Insira os dados da atividade</h1>

            <div class="flex gap-5">
                <label for="descricao" class="font-bold text-lg">descricao:</label>
                <input type="text" id="descricao" name="descricao" class="border rounded-xl px-2 w-full" placeholder="descricao...">
            </div>

            <div class="flex gap-5">
                <label for="data_realizacao" class="font-bold text-lg">data_realizacao:</label>
                <input type="date" id="data_realizacao" name="data_realizacao" class="border rounded-xl px-2 w-full">
            </div>

            <div class="flex gap-5">
                <label for="peso" class="font-bold text-lg">peso:</label>
                <input type="number" id="peso" name="peso" class="border rounded-xl px-2 w-full" placeholder="Sua peso...">
            </div>

            <div class="flex gap-5">
                <label for="disciplina" class="font-bold text-lg">disciplina:</label>
                <input type="text" id="disciplina" name="disciplina" class="border rounded-xl px-2 w-full" placeholder="">
            </div>

            <input type="submit" value="Enviar" class="bg-red-600/60 rounded-xl text-white py-2 shadow-md transition duration-500 hover:bg-red-600">
        </form>

        <div class="fixed bottom-0 text-center bg-black w-full text-white">
            <span>anaaf LTDA</span>
        </div>
    </div>
</body>

</html>