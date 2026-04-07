# Cadastro de Funcionários - Mini Sistema Web

Este é um mini sistema web para **Cadastro de Funcionários**, desenvolvido com **PHP**, **PostgreSQL**, **HTML** e **CSS**.  
O sistema permite:

- Autenticação de usuário  
- Cadastro de funcionários  
- Listagem e busca de funcionários  

> Desenvolvido sem frameworks, apenas PHP puro e CSS.

---

## 📂 Estrutura do Projeto


Cadastro de Funcionarios/
│
├─ index.php ← Tela de login
├─ home.php ← Página inicial após login
├─ cadastro.php ← Formulário para cadastrar funcionários
├─ listar.php ← Listagem e busca de funcionários
├─ conexao.php ← Conexão com PostgreSQL
├─ logout.php ← Encerrar sessão
├─ css/
│ └─ estilo.css ← Arquivo de estilos


---

## 💻 Requisitos

- PHP 5 ou superior (recomenda-se PHP 8.2)  
- PostgreSQL (versão 9.6 ou superior)  
- Navegador moderno (Chrome, Edge, Firefox)  
- VS Code (ou outro editor de código)  

> ⚠️ Não é necessário instalar nenhum framework.

---

## ⚙️ Instalação e Configuração

1. Clone ou copie o projeto para seu computador:

```bash
git clone <URL-do-repositório>
Crie o banco de dados no PostgreSQL:
CREATE DATABASE funcionarios;
Crie a tabela de usuários mínima:
CREATE TABLE usuarios (
    id SERIAL PRIMARY KEY,
    usuario VARCHAR(50) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL
);

INSERT INTO usuarios (usuario, senha) VALUES ('admin', '123');
Configure a conexão em conexao.php:
<?php
$host = "localhost";
$port = "5432";
$dbname = "funcionarios";
$user = "postgres";
$password = "123";

$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

if (!$conn) {
    die("Erro de conexão: " . pg_last_error());
}
?>
▶️ Executando o Projeto
Abra o terminal no VS Code e navegue até a pasta do projeto:
cd C:\Users\aluno\Desktop\Cadastro de Funcionarios
Inicie o servidor PHP:
C:\php\php.exe -S localhost:8000
Abra o navegador e acesse:
http://localhost:8000/index.php
Faça login com o usuário cadastrado (admin / 123) e teste o sistema.
