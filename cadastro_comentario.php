<?php
session_start();

if (!isset($_SESSION['id'])) {
    echo "Você precisa estar logado para comentar.";
    exit;
}

$id_produto = $_GET['id_produto'] ?? null;

if (!$id_produto) {
    echo "Produto inválido.";
    exit;
}
?>

<form action="salva_comentario.php" method="post">
    <input type="hidden" name="id_produto" value="<?php echo $id_produto; ?>">
    <label for="">Comentário:</label>
    <textarea name="comentario"></textarea><br>
    <input type="submit" value="Enviar Comentário">
</form>