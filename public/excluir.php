<?php
require __DIR__ . '/../includes/funcoes.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirecionar('index.php');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if ($id) {
    // As resenhas são apagadas junto por causa do ON DELETE CASCADE
    $stmt = $pdo->prepare('DELETE FROM livros WHERE id = :id');
    $stmt->execute([':id' => $id]);

    if ($stmt->rowCount() > 0) {
        mensagem('Livro excluído.');
        redirecionar('index.php');
    }
}

mensagem('Livro não encontrado.', 'danger');
redirecionar('index.php');
