<?php

session_start();
date_default_timezone_set('America/Sao_Paulo');

require __DIR__ . '/../config/conexao.php';

const LIMITE_RESENHA = 120;

const STATUS_LIVRO = [
    'nao_lido' => ['texto' => 'Não lido', 'cor' => 'danger'],
    'lendo'    => ['texto' => 'Lendo',    'cor' => 'warning'],
    'lido'     => ['texto' => 'Lido',     'cor' => 'success'],
];

// Escapa textos antes de exibir no HTML
function e($texto)
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

function redirecionar($url)
{
    header("Location: $url");
    exit;
}

// Guarda uma mensagem na sessão para ser exibida na próxima página
function mensagem($texto, $tipo = 'success')
{
    $_SESSION['mensagem'] = ['texto' => $texto, 'tipo' => $tipo];
}

function exibirMensagem()
{
    if (empty($_SESSION['mensagem'])) {
        return;
    }

    $msg = $_SESSION['mensagem'];
    unset($_SESSION['mensagem']);

    echo '<div class="alert alert-' . e($msg['tipo']) . ' alert-dismissible fade show" role="alert">';
    echo e($msg['texto']);
    echo '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>';
    echo '</div>';
}

function statusValido($status)
{
    return array_key_exists($status, STATUS_LIVRO);
}

function buscarLivro(PDO $pdo, $id)
{
    $stmt = $pdo->prepare('SELECT * FROM livros WHERE id = :id');
    $stmt->execute([':id' => $id]);

    return $stmt->fetch();
}

function estrelas($nota)
{
    $nota = (int) $nota;

    return str_repeat('★', $nota) . str_repeat('☆', 5 - $nota);
}

function formatarData($data)
{
    return date('d/m/Y H:i', strtotime($data));
}
