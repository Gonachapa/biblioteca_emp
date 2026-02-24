<?php 
// Configuração da Base de Dados
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bibEmprestimo";

// Conectar à base de dados
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar a ligação
if ($conn->connect_error) {
    die("Erro de ligação: " . $conn->connect_error);
}

// Definir charset
$conn->set_charset("utf8");

// Garantir que a tabela `livros` existe
$create_books_sql = "CREATE TABLE IF NOT EXISTS livros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    autor VARCHAR(255) NOT NULL,
    isbn VARCHAR(50),
    ano_publicacao INT,
    descricao TEXT,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if (! $conn->query($create_books_sql)) {
    error_log('Falha ao criar/verificar tabela livros: ' . $conn->error);
}

// Garantir que a tabela `avaliacoes` existe
$create_reviews_sql = "CREATE TABLE IF NOT EXISTS avaliacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilizador_id INT NOT NULL,
    livro_id INT NOT NULL,
    classificacao INT NOT NULL,
    feedback TEXT,
    data_avaliacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilizador_id) REFERENCES utilizadores(id) ON DELETE CASCADE,
    FOREIGN KEY (livro_id) REFERENCES livros(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

if (! $conn->query($create_reviews_sql)) {
    error_log('Falha ao criar/verificar tabela avaliacoes: ' . $conn->error);
}
?>