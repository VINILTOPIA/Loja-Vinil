<?php
$qtdCarrinho = carrinho_qtd_total();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($titulo ?? 'Loja-Vinil') ?> — Loja-Vinil</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>views/css/reset.css">
<link rel="stylesheet" href="<?= BASE_URL ?>views/css/style.css">
<?php if (($pagina ?? '') === 'admin'): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js" defer></script>
<?php endif; ?>
<script src="<?= BASE_URL ?>views/js/app.js" defer></script>
</head>
<body>
<header class="topo">
    <div class="topo-inner">
        <a class="marca" href="<?= rota('home') ?>">
            <span class="marca-icone" aria-hidden="true">
                <img src="<?= BASE_URL ?>views/img/logo.png" alt="Loja-Vinil">
            </span>
            <span>Loja-Vinil</span>
        </a>
        <nav class="nav" aria-label="Menu principal">
            <a href="<?= rota('home') ?>" class="<?= ($pagina ?? '') === 'home' ? 'ativo' : '' ?>">Discos</a>
            <a href="<?= rota('carrinho') ?>" class="<?= ($pagina ?? '') === 'carrinho' ? 'ativo' : '' ?>">
                Carrinho<?php if ($qtdCarrinho > 0): ?> <span class="badge-cart"><?= $qtdCarrinho ?></span><?php endif; ?>
            </a>
            <?php if (logado()): ?>
                <?php if (is_staff()): ?>
                    <a href="<?= rota('admin') ?>" class="<?= ($pagina ?? '') === 'admin' ? 'ativo' : '' ?>">Painel</a>
                <?php else: ?>
                    <a href="<?= rota('meus_pedidos') ?>" class="<?= ($pagina ?? '') === 'pedidos' ? 'ativo' : '' ?>">Meus pedidos</a>
                <?php endif; ?>
                <span class="usuario">Olá, <?= e($_SESSION['usuario_nome']) ?></span>
                <a class="sair" href="<?= rota('logout') ?>">Sair</a>
            <?php else: ?>
                <a href="<?= rota('cadastro') ?>" class="<?= ($pagina ?? '') === 'cadastro' ? 'ativo' : '' ?>">Cadastrar</a>
                <a class="entrar" href="<?= rota('login') ?>">Entrar</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">
<?php if ($f = pegar_flash()): ?>
    <div class="alerta <?= e($f['tipo']) ?>" role="alert"><?= e($f['msg']) ?></div>
<?php endif; ?>
