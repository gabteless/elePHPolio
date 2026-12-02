<?php
// Formulário usado tanto no cadastro quanto na edição.
// Na edição, a variável $livroForm vem preenchida com os dados do livro.
$livroForm = $livroForm ?? null;
$statusSelecionado = $livroForm['status'] ?? 'nao_lido';
?>
<form action="salvar.php" method="post">
    <?php if ($livroForm): ?>
        <input type="hidden" name="id" value="<?= (int) $livroForm['id'] ?>">
    <?php endif; ?>

    <div class="mb-3">
        <label for="titulo" class="form-label">Nome do livro <span class="text-danger">*</span></label>
        <input type="text" class="form-control" id="titulo" name="titulo" maxlength="255" required
               value="<?= e($livroForm['titulo'] ?? '') ?>">
    </div>

    <div class="mb-3">
        <label for="autor" class="form-label">Autor</label>
        <input type="text" class="form-control" id="autor" name="autor" maxlength="255"
               value="<?= e($livroForm['autor'] ?? '') ?>">
    </div>

    <div class="mb-3">
        <label for="ano_publicacao" class="form-label">Ano de publicação</label>
        <input type="number" class="form-control" id="ano_publicacao" name="ano_publicacao" min="1" max="<?= date('Y') ?>"
               value="<?= e($livroForm['ano_publicacao'] ?? '') ?>">
    </div>

    <div class="mb-3">
        <label for="status" class="form-label">Situação</label>
        <select class="form-select" id="status" name="status">
            <?php foreach (STATUS_LIVRO as $valor => $status): ?>
                <option value="<?= $valor ?>" <?= $valor === $statusSelecionado ? 'selected' : '' ?>>
                    <?= $status['texto'] ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <button type="submit" class="btn btn-primary w-100">
        <?= $livroForm ? 'Salvar alterações' : 'Cadastrar livro' ?>
    </button>
</form>
