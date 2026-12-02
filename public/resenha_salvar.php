<?php
require __DIR__ . '/../includes/funcoes.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirecionar('index.php');
}

$livroId = filter_input(INPUT_POST, 'livro_id', FILTER_VALIDATE_INT);
$texto   = str_replace("\r\n", "\n", trim($_POST['texto'] ?? ''));

$livro = $livroId ? buscarLivro($pdo, $livroId) : false;

if (!$livro) {
    mensagem('Livro não encontrado.', 'danger');
    redirecionar('index.php');
}

if ($livro['status'] !== 'lendo') {
    mensagem('Resenhas só podem ser escritas enquanto o livro está como "Lendo".', 'warning');
} elseif ($texto === '') {
    mensagem('A resenha não pode ficar em branco.', 'danger');
} elseif (mb_strlen($texto) > LIMITE_RESENHA) {
    mensagem('A resenha pode ter no máximo ' . LIMITE_RESENHA . ' caracteres.', 'danger');
} else {
    $stmt = $pdo->prepare('INSERT INTO resenhas (livro_id, texto) VALUES (:livro_id, :texto)');
    $stmt->execute([':livro_id' => $livroId, ':texto' => $texto]);

    mensagem('Resenha publicada.');
}

redirecionar("livro.php?id=$livroId");
