<?php
session_start();
require 'config.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$livro_id = $_GET['id'] ?? null;
if (!$livro_id) { header("Location: list_books.php"); exit(); }
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $classificacao = intval($_POST['classificacao']);
    $user_id = $_SESSION['user_id'];
    if ($classificacao >=1 && $classificacao <=5) {
        $stmt = $conn->prepare("INSERT INTO avaliacoes (utilizador_id, livro_id, classificacao) VALUES (?,?,?)");
        $stmt->bind_param("iii",$user_id,$livro_id,$classificacao);
        $stmt->execute();
        header("Location: list_reviews.php");
        exit();
    }
}
?>
<h2>Submeter Avaliação</h2>
<form method="POST">
    Nota (1-5): <input type="number" name="classificacao" min="1" max="5" required><br><br>
    <button type="submit">Enviar Avaliação</button>
</form>
<a href="list_books.php">⬅ Voltar</a>