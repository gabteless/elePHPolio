<?php
require __DIR__ . '/../includes/funcoes.php';

$totais = ['nao_lido' => 0, 'lendo' => 0, 'lido' => 0];

$linhas = $pdo->query('SELECT status, COUNT(*) AS total FROM livros GROUP BY status')->fetchAll();
foreach ($linhas as $linha) {
    $totais[$linha['status']] = (int) $linha['total'];
}

$totalLivros = array_sum($totais);
$percentualLido = $totalLivros > 0 ? round($totais['lido'] / $totalLivros * 100) : 0;

$mediaNotas = $pdo->query("SELECT ROUND(AVG(nota), 1) FROM livros WHERE status = 'lido' AND nota IS NOT NULL")->fetchColumn();

$titulo = 'Relatório';
require __DIR__ . '/../includes/topo.php';
?>

<h1 class="h4 mb-4">Relatório de leitura</h1>

<div class="row g-3 mb-4">
    <?php foreach (STATUS_LIVRO as $valor => $status): ?>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm border-start border-5 border-<?= $status['cor'] ?>">
                <div class="card-body">
                    <p class="text-muted mb-1"><?= $status['texto'] ?></p>
                    <p class="fs-2 fw-bold mb-0"><?= $totais[$valor] ?></p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-primary text-white fw-semibold">Proporção da estante</div>
            <div class="card-body d-flex justify-content-center">
                <?php if ($totalLivros === 0): ?>
                    <p class="text-muted my-5">Cadastre alguns livros para ver o gráfico.</p>
                <?php else: ?>
                    <div class="grafico">
                        <canvas id="grafico-status"></canvas>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-primary text-white fw-semibold">Resumo</div>
            <div class="card-body">
                <p>Livros cadastrados: <strong><?= $totalLivros ?></strong></p>
                <p>Você já concluiu <strong><?= $percentualLido ?>%</strong> da sua estante.</p>
                <div class="progress mb-3" role="progressbar" aria-valuenow="<?= $percentualLido ?>" aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-bar bg-success" style="width: <?= $percentualLido ?>%"></div>
                </div>
                <p class="mb-0">
                    Média das avaliações:
                    <?php if ($mediaNotas !== null): ?>
                        <strong><?= e($mediaNotas) ?></strong> <span class="estrelas"><?= estrelas(round($mediaNotas)) ?></span>
                    <?php else: ?>
                        <span class="text-muted">nenhum livro avaliado ainda</span>
                    <?php endif; ?>
                </p>
            </div>
        </div>
    </div>
</div>

<?php if ($totalLivros > 0): ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        new Chart(document.getElementById('grafico-status'), {
            type: 'pie',
            data: {
                labels: ['Não lidos', 'Lendo', 'Lidos'],
                datasets: [{
                    data: <?= json_encode(array_values($totais)) ?>,
                    backgroundColor: ['#dc3545', '#ffc107', '#198754']
                }]
            },
            options: {
                plugins: { legend: { position: 'bottom' } }
            }
        });
    </script>
<?php endif; ?>

<?php require __DIR__ . '/../includes/rodape.php'; ?>
