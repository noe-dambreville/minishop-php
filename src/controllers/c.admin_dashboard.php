<?php
require_once __DIR__ . '/../conf/pdo/pdo.stock.php';
require_once __DIR__ . '/../models/Commande.php';
require_once __DIR__ . '/../models/Produit.php';

$c = new Commande($pdo_stock);
$p = new Produit($pdo_stock);

$commandesEnAttente = $c->NombreParStatut('en_attente');
$chiffreAffaires = $c->ChiffreAffaires();
$produitsStockBas = $p->ListeStockBas();

if ($commandesEnAttente === false || $chiffreAffaires === false || $produitsStockBas === false) {
    $notif_erreur = "Certaines statistiques n'ont pas pu être chargées";
}
