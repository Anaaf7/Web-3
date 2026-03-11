<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar</title>

</head>
<?php
$tipo = isset($_GET["tipo"]) ? $_GET["tipo"] :"";
$filtro = isset($_GET["filtro"]) ? $_GET["filtro"] :"";
?>
<body>

    <header>
        <a href="form.php">Cadastrar</a>
    </header>

<form action="" method="get">
    <label for="tipo">Tipo:</label>

    <select name="tipo" id="tipo">
        <option value="">Selecionar</option>
         <option value="1">Id</option>
          <option value="2">descricao</option>
    </select><br><br>

      <label for="filtro">Filtrar:</label>
    <input type="text" name="filtro" id="filtro"><br><br>

    <input type="submit" value="filtrar">
</form>

<hr><br><br>

    <?php
    include("config.inc.php");

    $conexao = new PDO(dsn, usuario, senha);

    //Consultar banco de dados
    $sql = 'SELECT * FROM atividade';
    switch ($tipo){
        case 1:
            $sql .= ' WHERE id = :filtro';
            break;
        case 2:
            $sql .= ' WHERE descricao like :filtro';
            $filtro = '%'.$filtro.'%';
            break;
    };

    $comando = $conexao->prepare($sql);

    if($tipo > 0){
     $comando->bindValue(":filtro", $filtro);
      }else{
        echo'Algo deu errado';
    }

    $comando->execute();
    $registros = $comando->fetchAll();
   
    ?>

    <table>

        <thead>
            <th>Id</th>
            <th>descricao</th>
            <th>data_realizacao</th>
            <th>Peso</th>
            <th>Disciplina</th>
            <th>Ação</th>
        </thead>

        <tbody>
            <?php
            foreach ($registros as $aluno) {
                echo "<tr>
                    <td>\n" . $aluno['id'] . "</td>" .
                    "<td>\n" . $aluno['descricao'] . "</td>" .
                    "<td>\n" . $aluno['data_realizacao'] . "</td>" .
                    "<td>\n" . $aluno['peso'] . "</td>" .
                    "<td>\n" . $aluno['disciplina'] . "</td>" .
                    "<td><a href='alterar.php?id=" . $aluno['id'] . "'>Alterar</a>
                    <a href='excluir.php?id=" . $aluno['id'] . "'>Excluir</a></td>
</tr>";
            };
            ?>
        </tbody>
    </table>
</body>

</html>