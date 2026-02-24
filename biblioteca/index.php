<?php 
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Início - Biblioteca</title>
<link rel="stylesheet" href="assets/style.css">
<style>
/* Estilos básicos */
body {font-family:Arial,sans-serif;background:#f5f5f5;margin:0;padding:0;}
.container {max-width:700px;margin:40px auto;padding:20px;background:white;border-radius:10px;box-shadow:0 5px 20px rgba(0,0,0,0.1);}
h1,h2,h3 {color:#333;}
.user-info p {margin:2px 0;}
.btn {display:inline-block;padding:8px 12px;border-radius:6px;color:#fff;text-decoration:none;margin:5px;}
.btn-primary {background:#667eea;}
.btn-success {background:#28a745;}
.btn-warning {background:#ffc107;color:#000;}
.logout-btn {background:#dc3545;color:#fff;padding:5px 10px;border-radius:5px;text-decoration:none;}
</style>
</head>
<body>
<div class="container">
    <h1>📚 Biblioteca</h1>
    <div class="user-info">
        <p>Olá, <strong><?= htmlspecialchars($_SESSION['user_nome']); ?></strong></p>
        <p><?= htmlspecialchars($_SESSION['user_email']); ?></p>
        <a href="?logout=1" class="logout-btn">Sair</a>
    </div>
    <hr>
    <div class="content">
        <h3>Gestão de Livros</h3>
        <a href="list_books.php" class="btn btn-primary">📖 Listar Livros</a>
        <a href="create_book.php" class="btn btn-success">➕ Criar Livro</a>
        <hr>
        <h3>Avaliações</h3>
        <a href="list_reviews.php" class="btn btn-warning">⭐ Ver Avaliações</a>
    </div>
</div>
</body>
</html>