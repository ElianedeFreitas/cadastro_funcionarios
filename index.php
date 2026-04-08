<?php
session_start();
include("conexao.php");

if ($_POST) {
    $usuario = $_POST['usuario'];
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM usuarios WHERE usuario='$usuario' AND senha='$senha'";
    $result = pg_query($conn, $sql);

    if (pg_num_rows($result) > 0) {
        $_SESSION['usuario'] = $usuario;
        header("Location: home.php");
        exit;
    } else {
        echo "<p style='color:red;'>Login inválido</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Cadastro de Funcionários</title>
    <link rel="stylesheet" type="text/css" href="css/estilo.css">
</head>
<body>
    <form method="post">
        <h2>Cadastro de Funcionários</h2>
        <input type="text" name="usuario" placeholder="Usuário"><br>
        <input type="password" name="senha" placeholder="Senha"><br>
        <button type="submit">Entrar</button>
    </form>
    <?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include("conexao.php")
</body>

</html>