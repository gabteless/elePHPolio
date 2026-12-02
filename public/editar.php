<?php
require __DIR__ . '/../includes/funcoes.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$livroForm = $id ? buscarLivro($pdo, $id) : false;

if (!$livroForm) {
    mensagem('Livro não encontrado.', 'danger');
    redirecionar('index.php');
}

$titulo = 'Editar livro';
require __DIR__ . '/../includes/topo.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-primary text-white fw-semibold">Editar livro</div>
            <div class="card-body">
                <?php require __DIR__ . '/../includes/form_livro.php'; ?>
                <a href="livro.php?id=<?= $livroForm['id'] ?>" class="btn btn-link w-100 mt-2">Cancelar</a>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../includes/rodape.php'; ?>
