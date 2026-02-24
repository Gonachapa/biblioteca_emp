<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
require_once 'config.php';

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
        $stmt = $conn->prepare('INSERT INTO livros (titulo, autor, isbn, ano_publicacao, descricao) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('sssds', $titulo, $autor, $isbn, $ano, $descricao);
        if ($stmt->execute()) {
            header('Location: list_books.php?msg=created');
            exit();
        } else {
            $errors[] = 'Erro ao salvar o livro.';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="utf-8">
    <title>Criar Livro</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Criar Livro</h1>
        </div>
    <?php if ($errors): ?>
        <ul style="color:red">
            <?php foreach ($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>'; ?>
        </ul>
    <?php endif; ?>
    <form method="post">
        <div class="form-row">
            <label>Título:</label>
            <input name="titulo" value="<?php echo htmlspecialchars($_POST['titulo'] ?? '') ?>" required>
        </div>
        <div class="form-row">
            <label>Autor:</label>
            <input name="autor" value="<?php echo htmlspecialchars($_POST['autor'] ?? '') ?>" required>
        </div>
        <div class="form-row">
            <label>ISBN:</label>
            <input name="isbn" value="<?php echo htmlspecialchars($_POST['isbn'] ?? '') ?>">
        </div>
        <div class="form-row">
            <label>Ano de publicação:</label>
            <input name="ano" type="number" value="<?php echo htmlspecialchars($_POST['ano'] ?? '') ?>">
        </div>
        <div class="form-row">
            <label>Descrição:</label>
            <textarea name="descricao"><?php echo htmlspecialchars($_POST['descricao'] ?? '') ?></textarea>
        </div>
        <div style="margin-top:10px">
            <button class="btn btn-success" type="submit">Salvar</button>
            <a class="btn" style="background:#6c757d;margin-left:8px" href="list_books.php">Cancelar</a>
        </div>
    </form>
    </div>
</body>
</html>
