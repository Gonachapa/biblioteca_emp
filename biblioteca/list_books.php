<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
require_once 'config.php';

$msg = $_GET['msg'] ?? '';

$result = $conn->query('SELECT * FROM livros ORDER BY data_criacao DESC');
?>
<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="utf-8">
    <title>Lista de Livros</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
    <div class="header">
        <h1>Livros</h1>
        <div class="top-links">
            <a class="btn btn-primary" href="create_book.php">Adicionar novo livro</a>
            <a class="btn" style="background:#6c757d;margin-left:8px" href="index.php">Voltar</a>
        </div>
    </div>

    <?php if ($msg === 'created'): ?><div class="msg msg-success">Livro criado com sucesso.</div><?php endif; ?>
    <?php if ($msg === 'updated'): ?><div class="msg msg-success">Livro atualizado com sucesso.</div><?php endif; ?>
    <?php if ($msg === 'deleted'): ?><div class="msg msg-success">Livro apagado com sucesso.</div><?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Autor</th>
                <th>Ano</th>
                <th>ISBN</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id'] ?></td>
                <td><?php echo htmlspecialchars($row['titulo']) ?></td>
                <td><?php echo htmlspecialchars($row['autor']) ?></td>
                <td><?php echo htmlspecialchars($row['ano_publicacao']) ?></td>
                <td><?php echo htmlspecialchars($row['isbn']) ?></td>
                <td class="actions">
                    <a href="edit_book.php?id=<?php echo $row['id'] ?>">Editar</a>
                    <a class="btn btn-danger" href="delete_book.php?id=<?php echo $row['id'] ?>" onclick="return confirm('Apagar este livro?')" style="margin-left:8px">Apagar</a>
                    <!-- NOVO BOTÃO PARA AVALIAR LIVRO -->
                    <a class="btn btn-warning" href="avaliar.php?id=<?php echo $row['id'] ?>" style="margin-left:8px">Avaliar Livro</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>