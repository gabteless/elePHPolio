<?php
require __DIR__ . '/../includes/funcoes.php';

$livros = $pdo->query('SELECT id, titulo, autor, ano_publicacao, status FROM livros ORDER BY criado_em DESC')->fetchAll();

$titulo = 'Meus livros';
require __DIR__ . '/../includes/topo.php';
?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-primary text-white fw-semibold">Cadastrar livro</div>
            <div class="card-body">
                <?php require __DIR__ . '/../includes/form_livro.php'; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <h1 class="h4 mb-3">
            Minha estante
            <span class="badge bg-secondary align-middle"><?= count($livros) ?></span>
        </h1>

        <?php if (empty($livros)): ?>
            <div class="alert alert-info">Nenhum livro cadastrado ainda. Que tal começar pelo formulário ao lado?</div>
        <?php else: ?>
            <div class="row row-cols-2 row-cols-md-3 g-3">
                <?php foreach ($livros as $livro): ?>
                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm card-livro">
                            <a href="livro.php?id=<?= $livro['id'] ?>" class="text-decoration-none">
                                <?php require __DIR__ . '/../includes/capa.php'; ?>
                            </a>
                            <div class="card-body p-2 small text-muted">
                                <?= $livro['ano_publicacao'] ? 'Publicado em ' . e($livro['ano_publicacao']) : 'Ano não informado' ?>
                            </div>
                            <div class="card-footer bg-white border-0 d-flex gap-1 p-2 pt-0">
                                <a href="livro.php?id=<?= $livro['id'] ?>" class="btn btn-sm btn-primary flex-fill">Abrir</a>
                                <a href="editar.php?id=<?= $livro['id'] ?>" class="btn btn-sm btn-outline-secondary">Editar</a>
                                <form action="excluir.php" method="post" onsubmit="return confirm('Excluir este livro?');">
                                    <input type="hidden" name="id" value="<?= $livro['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Excluir</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/../includes/rodape.php'; ?>
