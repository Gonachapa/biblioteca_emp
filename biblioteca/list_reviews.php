<?php
session_start();
require 'config.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$sql = "SELECT a.id,a.classificacao,a.feedback,l.titulo,u.nome,a.data_avaliacao
        FROM avaliacoes a
        JOIN livros l ON a.livro_id=l.id
        JOIN utilizadores u ON a.utilizador_id=u.id
        ORDER BY a.data_avaliacao DESC";
$result = $conn->query($sql);
?>
<h2>Lista de Avaliações</h2>
<a href="index.php">⬅ Voltar</a><br><br>
<?php if($result->num_rows>0): ?>
    <?php while($row=$result->fetch_assoc()): ?>
        <div style="border:1px solid #ccc;padding:10px;margin-bottom:10px;border-radius:6px;">
            <strong>Livro:</strong> <?= htmlspecialchars($row['titulo']) ?><br>
            <strong>Utilizador:</strong> <?= htmlspecialchars($row['nome']) ?><br>
            <strong>Nota:</strong> ⭐ <?= $row['classificacao'] ?>/5<br>
            <strong>Feedback:</strong> <?= htmlspecialchars($row['feedback'] ?: 'Sem feedback ainda') ?><br>
            <small><?= $row['data_avaliacao'] ?></small><br>
            <?php if(!$row['feedback']): ?>
                <a href="feedback.php?id=<?= $row['id'] ?>">➕ Adicionar Feedback</a>
            <?php endif; ?>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p>Ainda não existem avaliações.</p>
<?php endif; ?>