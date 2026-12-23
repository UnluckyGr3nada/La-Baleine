<!-- catalogue de cafés -->

<?php

require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/helpers.php';
require __DIR__ . '/../src/products.php';

$pageTitle= 'Cafés';
$products = getProducts($pdo);

require __DIR__ . '/../templates/header.php';
?>

<h1><?= $pageTitle ?></h1>

<?php if (!$products): ?>
<p> Aucun produit disponible.</p>
<?php else: ?>
<div class="grid">
    <?php foreach ($products as $p): ?>
        <article class="card">
            <a href="/product.php?id=<?= $p['id'] ?>">
                <img src="<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>">
                <?php if ($p['image']): ?>
                    <div class="img-placeholder"> Photo du café </div>                    
                <?php endif; ?>    
            </a>
            <div class="card-body">
                <span class="muted"><?= e($p['origin']) ?> . <?= (int) $p['weight_g'] ?>g</span>
                <h2><a href="/products.php?id=<?=  (int) $p['id'] ?>"><?= e($p['name']) ?></a></h2>
                <span class="muted"> Torréfaction <?= e($roastLabels[$p['roast']]) ?? $p['roast'] ?></span>
                <div class="card-footer">
                    <strong><?= formatPrice((int) $p['price_cents']) ?></strong>
                    <?php if ($p['stock'] > 0): ?>
                        <a class="btn" href="/product.php?id=<?= (int) $p['id'] ?>">Voir le produit</a>
                    <?php else: ?>
                        <span class="muted">Rupture de stock</span>
                    <?php endif; ?>
                </div>
            </div>
        </article>
    <?php endforeach; ?>
</div>
<?php endif; ?>
<?php require __DIR__ . '/../templates/footer.php'; ?>



