<?php
session_start(); // Inicia a sessão

$email = $_POST['email'];
$senha = $_POST['senha'];

// Conexão com o banco de dados
$servername = 'localhost';
$banco = 'opina';
$username = 'root';
$password = '';

$conexao = new PDO("mysql:host=$servername;dbname=$banco", $username, $password);

// Comando SQL para buscar o usuário
$comando = "SELECT id, nome FROM usuarios WHERE email = '$email' AND senha = '$senha'";

// Executa o comando
$resultado = $conexao->query($comando);

// Pega o resultado
$linha = $resultado->fetch(PDO::FETCH_ASSOC);

if($linha) {
    $_SESSION['id'] = $linha['id'];
    $_SESSION['nome'] = $linha['nome'];
    echo "Bem-vindo, {$linha['nome']}!";
    echo "<br><a href='mostra.php'>Ir para produtos</a>";
} else {
    echo "Usuário ou senha inválidos";
}
?>
