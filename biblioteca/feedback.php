<?php
session_start();
require 'config.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$avaliacao_id = $_GET['id'] ?? null;
if (!$avaliacao_id) { header("Location: list_reviews.php"); exit(); }
if ($_SERVER["REQUEST_METHOD"]=="POST") {
    $feedback = trim($_POST['feedback']);
    $stmt = $conn->prepare("UPDATE avaliacoes SET feedback=? WHERE id=?");
    $stmt->bind_param("si",$feedback,$avaliacao_id);
    $stmt->execute();
    header("Location: list_reviews.php");
    exit();
}
?>
<h2>Enviar Feedback</h2>
<form method="POST">
    Feedback:<br>
    <textarea name="feedback" rows="4" cols="50" required></textarea><br><br>
    <button type="submit">Enviar Feedback</button>
</form>
<a href="list_reviews.php">⬅ Voltar</a>