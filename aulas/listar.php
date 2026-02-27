<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>

<body>
    <?php
    include("config.inc.php");

    $conexao = new PDO(dsn, usuario, senha);

    //Consultar banco de dados
    $sql = 'SELECT * FROM aluno';
    $comando = $conexao->prepare($sql);
    $comando->execute();

    $registros = $comando->fetchAll();
    ?>

    <table>

        <thead>
            <th>Id</th>
            <th>Nome</th>
            <th>Email</th>
            <th>Matricula</th>
            <th>Senha</th>
            <th>Ação</th>
        </thead>

        <tbody>
            <?php
            foreach ($registros as $aluno) {
                echo "<tr>
                    <td>\n" . $aluno['id'] . "</td>" .
                    "<td>\n" . $aluno['nome'] . "</td>" .
                    "<td>\n" . $aluno['email'] . "</td>" .
                    "<td>\n" . $aluno['matricula'] . "</td>" .
                    "<td>\n" . $aluno['senha'] . "</td>" .
                    "<td><a href='alterar.php?id=" . $aluno['id'] . "'>Alterar</a>
                    <a href='excluir.php?id=" . $aluno['id'] . "'>Excluir</a></td>
</tr>";
            };
            ?>
        </tbody>
    </table>
</body>

</html>