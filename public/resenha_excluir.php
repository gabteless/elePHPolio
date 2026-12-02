<?php
require __DIR__ . '/../includes/funcoes.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirecionar('index.php');
}

$id      = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$livroId = filter_input(INPUT_POST, 'livro_id', FILTER_VALIDATE_INT);

$livro = $livroId ? buscarLivro($pdo, $livroId) : false;

if (!$livro) {
    mensagem('Livro não encontrado.', 'danger');
    redirecionar('index.php');
}

if ($livro['status'] !== 'lendo') {
    mensagem('As resenhas estão travadas para este livro.', 'warning');
} elseif ($id) {
    $stmt = $pdo->prepare('DELETE FROM resenhas WHERE id = :id AND livro_id = :livro_id');
    $stmt->execute([':id' => $id, ':livro_id' => $livroId]);

    mensagem('Resenha apagada.');
}

redirecionar("livro.php?id=$livroId");
