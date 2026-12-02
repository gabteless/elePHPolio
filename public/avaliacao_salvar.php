<?php
require __DIR__ . '/../includes/funcoes.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirecionar('index.php');
}

$livroId   = filter_input(INPUT_POST, 'livro_id', FILTER_VALIDATE_INT);
$nota      = filter_input(INPUT_POST, 'nota', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 0, 'max_range' => 5],
]);
$avaliacao = trim($_POST['avaliacao'] ?? '');

$livro = $livroId ? buscarLivro($pdo, $livroId) : false;

if (!$livro) {
    mensagem('Livro não encontrado.', 'danger');
    redirecionar('index.php');
}

if ($livro['status'] !== 'lido') {
    mensagem('Só é possível avaliar livros marcados como "Lido".', 'warning');
} elseif ($nota === false || $nota === null) {
    mensagem('Escolha uma nota de 0 a 5 estrelas.', 'danger');
} else {
    $stmt = $pdo->prepare('UPDATE livros SET nota = :nota, avaliacao = :avaliacao WHERE id = :id');
    $stmt->execute([
        ':nota'      => $nota,
        ':avaliacao' => $avaliacao !== '' ? $avaliacao : null,
        ':id'        => $livroId,
    ]);

    mensagem('Avaliação salva.');
}

redirecionar("livro.php?id=$livroId");
