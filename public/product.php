
<!-- détail du produit -->

<?php

require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/helpers.php';
require __DIR__ . '/../src/products.php';

// validation de l'id du URL : doit être un entier positif

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1]
]);
$product = $id ? getProduct($pdo, $id) : null;

// si le produit n'existe pas, on affiche une page 404

if (!$product) {
    http_response_code(404);
    $pageTitle = 'Produit introuvable';
    require __DIR__ . '/../templates/header.php';
    echo '<h1>Produit introuvable</h1><p><a href="/products.php"> Retour à la liste des produits</a></p>';
    require __DIR__ . '/../templates/footer.php';
    exit;
}

// titre de la page = nom du produit

$pageTitle = $product['name'];
require __DIR__ . '/../templates/header.php';
?>

<!-- poids et origine du produit -->
<p class="muted"><?= e($product['origin']) ?> . <?= (int) $product['weight_g'] ?>g</p>


<!-- détail du produit -->

<div class="product">
    <div>
        <?php if ($product['image']): ?>
            <img src="<?= e($product['image']) ?>" alt="<?= e($product['name']) ?>">
        <?php else: ?>
            <div class="img-placeholder"> Photo du produit </div>
        <?php endif; ?>
    </div>


<div class="product-info">
    <h1><?= e($product['name']) ?></h1>
    <strong class="price"><?= formatPrice((int) $product['price_cents']) ?></strong>
    <P><?= n12br(e($product['description'])) ?></p>
    
    
    <dl class="specs">
        <dt>Origine</dt><dd><?= e($product['origin']) ?></dd>
        <dt>Torréfaction</dt><dd><?= e($roastLabels[$product['roast']]) ?? $product['roast'] ?></dd>
        <?php if (empty($product['variety'])): ?>
            <dt>Variété</dt><dd><?= e($product['variety']) ?></dd>
        <?php endif; ?>
        <?php if (empty($product['process'])): ?>
            <dt>Process</dt><dd><?= e($product['process']) ?></dd>
        <?php endif; ?>
        <dt>Poids</dt><dd><?= (int) $product['weight_g'] ?>g</dd>
        <dt>Stock</dt><dd><?= $product['stock'] > 0 ? 'Disponible' : 'Rupture de stock' ?></dd>
    </dl>

    <!-- formulaire d'ajout au panier -->
<?php if ($product['stock'] > 0): ?>
    <form action="/cart.php" method="post">
        <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
        <label for="quantity">Quantité</label>
        <input type="number" name="quantity" id="quantity" value="1" min="1" max="<?= (int) $product['stock'] ?>">
</label>
        <button type="btn btn-large">Ajouter au panier</button>
    </form>
<?php endif; ?>
</div>
</div>
<?php require __DIR__ . '/../templates/footer.php'; ?>