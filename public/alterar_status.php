<?php
require __DIR__ . '/../includes/funcoes.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirecionar('index.php');
}

$id     = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$status = $_POST['status'] ?? '';

if (!$id || !statusValido($status)) {
    mensagem('Não foi possível alterar a situação do livro.', 'danger');
    redirecionar('index.php');
}

$stmt = $pdo->prepare('UPDATE livros SET status = :status WHERE id = :id');
$stmt->execute([':status' => $status, ':id' => $id]);

if ($status === 'lido') {
    mensagem('Leitura concluída! Agora você já pode avaliar o livro.');
} else {
    mensagem('Situação alterada para "' . STATUS_LIVRO[$status]['texto'] . '".');
}

redirecionar("livro.php?id=$id");
