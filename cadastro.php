<form action="salvar.php" method="post">
    Nome: <input type="text" name="nome"><br>
    
    Cargo:
    <select name="cargo">
        <option>Administrador</option>
        <option>Gerente</option>
        <option>Assistente</option>
    </select><br>

    Email: <input type="text" name="email"><br>
    Telefone: <input type="text" name="telefone"><br>

    Situação:
    <input type="radio" name="situacao" value="Ativo" checked> Ativo
    <input type="radio" name="situacao" value="Inativo"> Inativo
    <br><br>

    <button type="submit">Salvar</button>
</form>