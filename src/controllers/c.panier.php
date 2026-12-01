<?php
require_once __DIR__ . '/../conf/pdo/pdo.stock.php';
require_once __DIR__ . '/../models/Panier.php';
require_once __DIR__ . '/../models/Produit.php';
require_once __DIR__ . '/../models/Commande.php';

$lignes = [];
$total = 0;

$pa = new Panier($pdo_stock, $_SESSION['id_utilisateur']);

if (!$pa->RecherchePanier($_SESSION['id_utilisateur'])) {
    $pa->CreationPanier();
}

if ($pa->GetIdPanier() === null) {
    $notif_erreur = "Impossible d'ouvrir le panier";

} else {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
        $idProduit = is_string($_POST['idProduit'] ?? null) ? $_POST['idProduit'] : '';
        $quantite = is_string($_POST['quantite'] ?? null) && ctype_digit($_POST['quantite']) ? $_POST['quantite'] : 0;

        $p = new Produit($pdo_stock);

        if ($action === 'ajouter') {
            if (!$p->RechercheProduit($idProduit) || $p->GetStatut() !== 'actif') {
                $notif_erreur = "Produit introuvable";

            } elseif ($quantite < 1) {
                $notif_erreur = "Quantité invalide";

            } elseif ($quantite > $p->GetQuantiteStock()) {
                $notif_erreur = "Stock insuffisant";

            } elseif ($pa->AjouterProduit($idProduit, $quantite)) {
                header('Location: ?a=panier');
                exit;

            } else {
                $notif_erreur = "L'ajout au panier a échoué";
            }

        } elseif ($action === 'modifier') {
            if (!$p->RechercheProduit($idProduit) || $p->GetStatut() !== 'actif') {
                $notif_erreur = "Produit introuvable";

            } elseif ($quantite < 1) {
                $notif_erreur = "Quantité invalide (utilisez Retirer pour supprimer la ligne)";

            } elseif ($quantite > $p->GetQuantiteStock()) {
                $notif_erreur = "Stock insuffisant (" . $p->GetQuantiteStock() . " disponible(s))";

            } elseif ($pa->ChangerQuantite($idProduit, $quantite)) {
                $notif_erreur = "Quantité mise à jour";

            } else {
                $notif_erreur = "La mise à jour de la quantité a échoué";
            }

        } elseif ($action === 'retirer') {
            $notif_erreur = $pa->RetirerProduit($idProduit) ? "Produit retiré du panier" : "Le produit n'a pas pu être retiré";

        } elseif ($action === 'commander') {
            $c = new Commande($pdo_stock);

            if ($c->CreationCommande($_SESSION['id_utilisateur'], $pa->GetIdPanier())) {
                $notif_erreur = "Commande enregistrée, elle sera validée prochainement";
            } else {
                $notif_erreur = "La commande a échoué : panier vide, stock insuffisant ou produit indisponible";
            }

        } else {
            $notif_erreur = "Action invalide";
        }
    }

    $lignes = $pa->ListeLignes();

    if ($lignes === false) {
        $notif_erreur = "Impossible de charger le panier";
        $lignes = [];
    }

    foreach ($lignes as $ligne) {
        $total += $ligne['prix_unitaire'] * $ligne['quantite'];
    }
}
