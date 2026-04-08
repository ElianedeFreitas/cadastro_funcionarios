<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
}
?>

<h2>Cadastro de Funcionários</h2>

<a href="cadastro.php">Novo Funcionário</a> |
<a href="listar.php">Listagem</a> |
<a href="logout.php">Sair</a>