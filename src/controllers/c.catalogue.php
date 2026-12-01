<?php
require_once __DIR__ . '/../conf/pdo/pdo.stock.php';
require_once __DIR__ . '/../models/Produit.php';

$p = new Produit($pdo_stock);
$produits = $p->ListeProduits('actif');

if ($produits === false) {
    $notif_erreur = "Impossible de charger les produits";
    $produits = [];
}
