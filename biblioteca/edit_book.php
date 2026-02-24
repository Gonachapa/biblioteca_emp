<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
require_once 'config.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: list_books.php');
    exit();
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $autor = trim($_POST['autor'] ?? '');
    $isbn = trim($_POST['isbn'] ?? '');
    $ano = intval($_POST['ano'] ?? 0);
    $descricao = trim($_POST['descricao'] ?? '');

    if ($titulo === '') $errors[] = 'O título é obrigatório.';
    if ($autor === '') $errors[] = 'O autor é obrigatório.';

    if (empty($errors)) {
        $stmt = $conn->prepare('UPDATE livros SET titulo=?, autor=?, isbn=?, ano_publicacao=?, descricao=? WHERE id=?');
        $stmt->bind_param('sssdis', $titulo, $autor, $isbn, $ano, $descricao, $id);
        if ($stmt->execute()) {
            header('Location: list_books.php?msg=updated');
            exit();
        } else {
            $errors[] = 'Erro ao atualizar o livro.';
        }
        $stmt->close();
    }
}

$stmt = $conn->prepare('SELECT * FROM livros WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$book = $res->fetch_assoc();
$stmt->close();
if (!$book) {
    header('Location: list_books.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="utf-8">
    <title>Editar Livro</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Editar Livro</h1>
        </div>
    <?php if ($errors): ?>
        <ul style="color:red">
            <?php foreach ($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>'; ?>
        </ul>
    <?php endif; ?>
    <form method="post">
        <div class="form-row">
            <label>Título:</label>
            <input name="titulo" value="<?php echo htmlspecialchars($_POST['titulo'] ?? $book['titulo']) ?>" required>
        </div>
        <div class="form-row">
            <label>Autor:</label>
            <input name="autor" value="<?php echo htmlspecialchars($_POST['autor'] ?? $book['autor']) ?>" required>
        </div>
        <div class="form-row">
            <label>ISBN:</label>
            <input name="isbn" value="<?php echo htmlspecialchars($_POST['isbn'] ?? $book['isbn']) ?>">
        </div>
        <div class="form-row">
            <label>Ano de publicação:</label>
            <input name="ano" type="number" value="<?php echo htmlspecialchars($_POST['ano'] ?? $book['ano_publicacao']) ?>">
        </div>
        <div class="form-row">
            <label>Descrição:</label>
            <textarea name="descricao"><?php echo htmlspecialchars($_POST['descricao'] ?? $book['descricao']) ?></textarea>
        </div>
        <div style="margin-top:10px">
            <button class="btn btn-primary" type="submit">Atualizar</button>
            <a class="btn" style="background:#6c757d;margin-left:8px" href="list_books.php">Cancelar</a>
        </div>
    </form>
    </div>
</body>
</html>
