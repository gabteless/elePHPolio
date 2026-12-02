<?php
// Espera receber a variável $livro (e opcionalmente $capaGrande)
$statusCapa = STATUS_LIVRO[$livro['status']];
?>
<div class="capa capa-<?= e($livro['status']) ?> <?= !empty($capaGrande) ? 'capa-grande' : '' ?>">
    <span class="badge text-bg-<?= $statusCapa['cor'] ?> capa-badge"><?= $statusCapa['texto'] ?></span>
    <div class="capa-titulo"><?= e($livro['titulo']) ?></div>
    <?php if (!empty($livro['autor'])): ?>
        <div class="capa-autor"><?= e($livro['autor']) ?></div>
    <?php endif; ?>
</div>
