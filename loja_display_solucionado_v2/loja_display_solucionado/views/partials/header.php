<?php
$semNav = $semNav ?? false;
$pagina = $pagina ?? '';
$ativo = fn(string $p) => $pagina === $p ? ' aria-current="page"' : '';
$qtdCarrinho = carrinho_qtd_total();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(($titulo ?? 'Loja de discos') . ' · Loja Display') ?></title>
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>views/img/logo.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>views/css/reset.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>views/css/style.css">
</head>
<body class="<?= $semNav ? 'auth' : 'page-' . e($pagina) ?>">
<?php if (!$semNav): ?>
<header class="navbar">
    <div class="home-container">
        <a class="logo-wrapper" href="<?= rota('home') ?>" aria-label="Loja Display — página inicial">
            <img src="<?= BASE_URL ?>views/img/logo.png" alt="" onerror="this.style.display='none'">
            <span>Loja Display</span>
        </a>
        <input type="checkbox" id="menu-toggle" class="menu-toggle" aria-label="Abrir menu">
        <label for="menu-toggle" class="menu-botao" aria-hidden="true"><i></i><i></i><i></i></label>
        <nav class="nav-links" aria-label="Menu principal">
            <a href="<?= rota('home') ?>"<?= $ativo('home') ?>>Discos</a>
            <?php if (!is_staff()): ?>
                <a href="<?= rota('carrinho') ?>"<?= $ativo('carrinho') ?>>
                    Carrinho<?= $qtdCarrinho > 0 ? ' (' . $qtdCarrinho . ')' : '' ?>
                </a>
            <?php endif; ?>
            <?php if (logado()): ?>
                <?php if (!is_staff()): ?>
                    <a href="<?= rota('meus_pedidos') ?>"<?= $ativo('pedidos') ?>>Meus pedidos</a>
                <?php else: ?>
                    <a href="<?= rota('admin') ?>"<?= $ativo('admin') ?>><?= is_admin() ? 'Administração' : 'Painel Vendedor' ?></a>
                <?php endif; ?>
                <a class="nav-sair" href="<?= rota('logout') ?>">Sair (<?= e(explode(' ', $_SESSION['usuario_nome'])[0]) ?>)</a>
            <?php else: ?>
                <a class="nav-admin" href="<?= rota('login') ?>">Entrar</a>
                <a class="nav-cadastro" href="<?= rota('cadastro') ?>">Criar conta</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">
<?php endif; ?>
<?php if ($f = pegar_flash()): ?>
    <div class="alerta <?= e($f['tipo']) ?>" role="status"><?= e($f['msg']) ?></div>
<?php endif; ?>
