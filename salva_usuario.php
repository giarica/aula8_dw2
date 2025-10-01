<?php
session_start();

$id_comentador = $_SESSION['id'];
$id_produto = $_POST['id_produto'];
$comentario = $_POST['comentario'];

$servername = 'localhost';
$banco = 'opina';
$username = 'root';
$password = '';

try {
    $conexao = new PDO("mysql:host=$servername;dbname=$banco", $username, $password);
    $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $comando = "INSERT INTO comentarios (comentario, id_produto, id_comentador) 
                VALUES ('$comentario', '$id_produto', '$id_comentador')";

    $sth = $conexao->prepare($comando);
    $resultado = $sth->execute();

    if($resultado) {
        echo "Comentário salvo com sucesso!";
    } else {
        echo "Erro ao salvar comentário.";
    }
} catch(PDOException $e) {
    echo "Erro: " . $e->getMessage();
}
?>
