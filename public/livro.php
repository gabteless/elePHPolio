<?php
require __DIR__ . '/../includes/funcoes.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$livro = $id ? buscarLivro($pdo, $id) : false;

if (!$livro) {
    mensagem('Livro não encontrado.', 'danger');
    redirecionar('index.php');
}

$stmt = $pdo->prepare('SELECT id, texto, criado_em FROM resenhas WHERE livro_id = :id ORDER BY criado_em DESC');
$stmt->execute([':id' => $livro['id']]);
$resenhas = $stmt->fetchAll();

$lendo = $livro['status'] === 'lendo';
$lido  = $livro['status'] === 'lido';

$titulo = $livro['titulo'];
require __DIR__ . '/../includes/topo.php';
?>

<a href="index.php" class="btn btn-link px-0 mb-3">&larr; Voltar para a estante</a>

<div class="row g-4">
    <div class="col-md-4">
        <?php $capaGrande = true; require __DIR__ . '/../includes/capa.php'; ?>

        <div class="card border-0 shadow-sm mt-3">
            <div class="card-body">
                <h1 class="h5 mb-1"><?= e($livro['titulo']) ?></h1>
                <p class="text-muted mb-3">
                    <?= $livro['autor'] ? e($livro['autor']) : 'Autor não informado' ?>
                    <?= $livro['ano_publicacao'] ? '&middot; ' . e($livro['ano_publicacao']) : '' ?>
                </p>

                <p class="small fw-semibold mb-1">Situação</p>
                <form action="alterar_status.php" method="post" class="btn-group w-100 mb-3">
                    <input type="hidden" name="id" value="<?= $livro['id'] ?>">
                    <?php foreach (STATUS_LIVRO as $valor => $status): ?>
                        <button type="submit" name="status" value="<?= $valor ?>"
                                class="btn btn-sm btn-<?= $valor === $livro['status'] ? '' : 'outline-' ?><?= $status['cor'] ?>">
                            <?= $status['texto'] ?>
                        </button>
                    <?php endforeach; ?>
                </form>

                <div class="d-flex gap-2">
                    <a href="editar.php?id=<?= $livro['id'] ?>" class="btn btn-sm btn-outline-secondary flex-fill">Editar</a>
                    <form action="excluir.php" method="post" class="flex-fill" onsubmit="return confirm('Excluir este livro?');">
                        <input type="hidden" name="id" value="<?= $livro['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-outline-danger w-100">Excluir</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <?php if ($lido): ?>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-primary text-white fw-semibold">Avaliação</div>
                <div class="card-body">
                    <?php if ($livro['nota'] !== null): ?>
                        <div class="estrelas fs-3"><?= estrelas($livro['nota']) ?></div>
                        <?php if ($livro['avaliacao']): ?>
                            <p class="mt-2"><?= nl2br(e($livro['avaliacao'])) ?></p>
                        <?php endif; ?>
                        <hr>
                    <?php endif; ?>

                    <form action="avaliacao_salvar.php" method="post">
                        <input type="hidden" name="livro_id" value="<?= $livro['id'] ?>">

                        <div class="mb-3">
                            <label for="nota" class="form-label">Nota</label>
                            <select class="form-select" id="nota" name="nota">
                                <?php for ($i = 0; $i <= 5; $i++): ?>
                                    <option value="<?= $i ?>" <?= (int) $livro['nota'] === $i ? 'selected' : '' ?>>
                                        <?= estrelas($i) ?> (<?= $i ?>)
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="avaliacao" class="form-label">O que você achou do livro?</label>
                            <textarea class="form-control" id="avaliacao" name="avaliacao" rows="5"><?= e($livro['avaliacao']) ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <?= $livro['nota'] !== null ? 'Atualizar avaliação' : 'Salvar avaliação' ?>
                        </button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-primary text-white fw-semibold d-flex justify-content-between">
                Resenhas da leitura
                <span class="badge bg-light text-primary"><?= count($resenhas) ?></span>
            </div>
            <div class="card-body">
                <?php if ($lendo): ?>
                    <form action="resenha_salvar.php" method="post" class="mb-4">
                        <input type="hidden" name="livro_id" value="<?= $livro['id'] ?>">
                        <textarea class="form-control" id="texto-resenha" name="texto" rows="2" required
                                  maxlength="<?= LIMITE_RESENHA ?>" placeholder="O que está achando da leitura até aqui?"></textarea>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <small class="text-muted"><span id="contador-resenha">0</span>/<?= LIMITE_RESENHA ?></small>
                            <button type="submit" class="btn btn-primary btn-sm">Publicar</button>
                        </div>
                    </form>
                <?php elseif ($lido): ?>
                    <div class="alert alert-secondary small">
                        Leitura concluída: as resenhas estão travadas. Volte a situação para "Lendo" para escrever novamente.
                    </div>
                <?php else: ?>
                    <div class="alert alert-secondary small">
                        Marque o livro como "Lendo" para começar a escrever resenhas.
                    </div>
                <?php endif; ?>

                <?php if (empty($resenhas)): ?>
                    <p class="text-muted mb-0">Nenhuma resenha escrita ainda.</p>
                <?php else: ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($resenhas as $resenha): ?>
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-start gap-3">
                                <div>
                                    <p class="mb-1"><?= nl2br(e($resenha['texto'])) ?></p>
                                    <small class="text-muted"><?= formatarData($resenha['criado_em']) ?></small>
                                </div>
                                <?php if ($lendo): ?>
                                    <form action="resenha_excluir.php" method="post" onsubmit="return confirm('Apagar esta resenha?');">
                                        <input type="hidden" name="id" value="<?= $resenha['id'] ?>">
                                        <input type="hidden" name="livro_id" value="<?= $livro['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-link text-danger p-0">Apagar</button>
                                    </form>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../includes/rodape.php'; ?>
