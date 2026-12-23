<!-- Fonctions utilitaires -->

<?php

// échappe les caractères spéciaux pour éviter les failles XSS
function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'utf-8');
}

//  prix en centimes -> prix en euros
function formatPrice(int $cents): string {
    return number_format($cents / 100, 2, ',', ' ') . ' €';
}

// changements de roast en franncais 
$roastLabels= [ 'light' => 'légère', 'medium' => 'moyenne', 'dark' => 'foncée' ];