<?php require __DIR__ . '/partials/header.php'; ?>
<section class="hero">
    <p class="etiqueta">Curadoria analógica</p>
    <h1>Discos que giram com história.</h1>
    <p class="sub">Clássicos prensados em vinil, edições limitadas e novas descobertas entregues na sua vitrola.</p>
</section>

<form class="filtros" method="get" action="<?= BASE_URL ?>index.php">
    <input type="hidden" name="action" value="home">
    <label class="sr-only" for="busca">Buscar disco ou artista</label>
    <input id="busca" type="search" name="busca" value="<?= e($busca) ?>" placeholder="Buscar álbum, artista, gravadora ou ano...">
    <label class="sr-only" for="categoria">Gênero</label>
    <select id="categoria" name="categoria">
        <option value="">Todos os gêneros</option>
        <?php foreach ($categorias as $c): ?>
            <option value="<?= (int)$c['id'] ?>" <?= $catAtual === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['nome']) ?></option>
        <?php endforeach; ?>
    </select>
    <button class="btn" type="submit">Filtrar</button>
</form>

<div id="vitrine-wrap"><?php require __DIR__ . '/partials/vitrine.php'; ?></div>
<?php require __DIR__ . '/partials/footer.php'; ?>
