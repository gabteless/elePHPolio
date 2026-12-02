<?php
require __DIR__ . '/../includes/funcoes.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirecionar('index.php');
}

$id     = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$titulo = trim($_POST['titulo'] ?? '');
$autor  = trim($_POST['autor'] ?? '');
$ano    = trim($_POST['ano_publicacao'] ?? '');
$status = $_POST['status'] ?? 'nao_lido';

$paginaVoltar = $id ? "editar.php?id=$id" : 'index.php';
$erros = [];

if ($titulo === '') {
    $erros[] = 'O nome do livro é obrigatório.';
} elseif (mb_strlen($titulo) > 255) {
    $erros[] = 'O nome do livro pode ter no máximo 255 caracteres.';
}

if (mb_strlen($autor) > 255) {
    $erros[] = 'O nome do autor pode ter no máximo 255 caracteres.';
}

if ($ano === '') {
    $ano = null;
} else {
    $ano = filter_var($ano, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => (int) date('Y')],
    ]);

    if ($ano === false) {
        $erros[] = 'Informe um ano de publicação válido.';
    }
}

if (!statusValido($status)) {
    $erros[] = 'Situação do livro inválida.';
}

if ($erros) {
    mensagem(implode(' ', $erros), 'danger');
    redirecionar($paginaVoltar);
}

$dados = [
    ':titulo' => $titulo,
    ':autor'  => $autor !== '' ? $autor : null,
    ':ano'    => $ano,
    ':status' => $status,
];

if ($id) {
    $dados[':id'] = $id;

    $stmt = $pdo->prepare(
        'UPDATE livros
            SET titulo = :titulo, autor = :autor, ano_publicacao = :ano, status = :status
          WHERE id = :id'
    );
    $stmt->execute($dados);

    if ($stmt->rowCount() === 0) {
        mensagem('Livro não encontrado.', 'danger');
        redirecionar('index.php');
    }

    mensagem('Livro atualizado com sucesso.');
    redirecionar("livro.php?id=$id");
}

$stmt = $pdo->prepare(
    'INSERT INTO livros (titulo, autor, ano_publicacao, status)
     VALUES (:titulo, :autor, :ano, :status)'
);
$stmt->execute($dados);

mensagem('Livro cadastrado com sucesso.');
redirecionar('index.php');
