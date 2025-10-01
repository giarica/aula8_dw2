<?php
$servername = 'localhost';
$banco = 'opina';
$username = 'root';
$password = '';

try {
    // Conexão com o banco
    $conexao = new PDO("mysql:host=$servername;dbname=$banco", $username, $password);
    $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Consulta produtos
    $comando = "SELECT * FROM produtos";
    $resultado = $conexao->query($comando);

    echo "<h2>Lista de Produtos</h2>";
    
    // Mostra cada produto
    while ($linha = $resultado->fetch(PDO::FETCH_ASSOC)) {
        echo "ID: " . $linha['id'] . " | Nome: " . $linha['nome'] . "<br>";
    }

} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage();
}
?>
