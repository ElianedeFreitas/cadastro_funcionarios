<?php
// Dados de conexão
$host = "localhost";      
$port = "5432";           
$dbname = "funcionarios"; 
$user = "postgres";       
$password = "123456";       

$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

if (!$conn) {
    die("Erro de conexão: " . pg_last_error());
}
?>