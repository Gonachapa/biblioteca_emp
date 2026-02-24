<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$livro_id = $_GET['id'] ?? null;
if (!$livro_id) {
    header("Location: list_books.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $classificacao = intval($_POST['classificacao']); // Nota RF08
    $feedback = trim($_POST['feedback']);            // Feedback RF09
    $user_id = $_SESSION['user_id'];

    if ($classificacao >= 1 && $classificacao <= 5) {
        $stmt = $conn->prepare(
            "INSERT INTO avaliacoes (utilizador_id, livro_id, classificacao, feedback) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("iiis", $user_id, $livro_id, $classificacao, $feedback);
        $stmt->execute();

        header("Location: list_reviews.php"); // Depois mostra todas avaliações RF10
        exit();
    }
}
?>

<h2>⭐ Avaliar Livro</h2>

<form method="POST">
    <label>Classificação (1 a 5):</label><br>
    <input type="number" name="classificacao" min="1" max="5" required><br><br>

    <label>Feedback:</label><br>
    <textarea name="feedback" rows="4" cols="50" placeholder="Escreva o seu comentário..." required></textarea><br><br>

    <button type="submit">Enviar Avaliação + Feedback</button>
</form>

<br>
<a href="list_books.php">⬅ Voltar</a>