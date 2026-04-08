<?php
include("conexao.php");

$busca = isset($_GET['busca']) ? $_GET['busca'] : '';

$sql = "SELECT * FROM funcionarios WHERE nome ILIKE '%$busca%' ORDER BY id";
$result = pg_query($conn, $sql);
?>

<form method="get">
    <input type="text" name="busca" placeholder="Buscar funcionário">
    <button type="submit">Pesquisar</button>
</form>

<a href="cadastro.php">Novo Funcionário</a>

<table border="1">
<tr>
    <th>ID</th>
    <th>Nome</th>
    <th>Cargo</th>
    <th>Email</th>
    <th>Situação</th>
    <th>Ações</th>
</tr>

<?php while ($row = pg_fetch_assoc($result)) { ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['nome']; ?></td>
    <td><?php echo $row['cargo']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['situacao']; ?></td>
    <td>
        <a href="excluir.php?id=<?php echo $row['id']; ?>">Excluir</a>
    </td>
</tr>
<?php } ?>

</table>