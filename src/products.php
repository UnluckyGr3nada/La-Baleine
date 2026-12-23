<!-- Fonctions pour récupérer les produits -->
<?php

function getActiveProducts(PDO $pdo): array {
    $stmt = $pdo->query(' SELECT * FROM products WHERE is_active = 1 ORDER BY created_at DESC ');
    return $stmt->fetchAll();
}

function getProducts(PDO $pdo, int $id): ?array {
    $stmt = $pdo->query(' SELECT * FROM products WHERE id = :id AND is_active =1 ');
    $stmt->execute(['id' => $id]);
    return $stmt->fetch() ?: null;
}
