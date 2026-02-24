<?php
// Script simples para criar/atualizar a tabela `livros` via browser/CLI.
require_once 'config.php';

$sql = "CREATE TABLE IF NOT EXISTS livros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    autor VARCHAR(255) NOT NULL,
    isbn VARCHAR(50),
    ano_publicacao INT,
    descricao TEXT,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);";

if ($conn->query($sql) === TRUE) {
    echo "Tabela 'livros' criada/atualizada com sucesso.";
} else {
    echo "Erro ao criar tabela: " . $conn->error;
}

$conn->close();
