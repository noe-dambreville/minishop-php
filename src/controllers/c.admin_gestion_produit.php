<?php
require_once __DIR__ . '/../conf/pdo/pdo.stock.php';
require_once __DIR__ . '/../models/Produit.php';

$p = new Produit($pdo_stock);
$idProduit = $nomProduit = $description = $prixUnitaire = $quantiteStock = '';

// CREATION ET MODIFICATION (idProduit vide = création)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['Enregistrer'])) {

    if (is_string($_POST['nomProduit'] ?? null) && is_string($_POST['description'] ?? null) && is_string($_POST['prixUnitaire'] ?? null) && is_string($_POST['quantiteStock'] ?? null)) {

        $idProduit = is_string($_POST['idProduit'] ?? null) ? trim($_POST['idProduit']) : '';
        $nomProduit = trim($_POST['nomProduit']);
        $description = trim($_POST['description']);
        $prixUnitaire = str_replace(',', '.', trim($_POST['prixUnitaire']));
        $quantiteStock = trim($_POST['quantiteStock']);

        if ($nomProduit === '' || mb_strlen($nomProduit) > 50) {
            $notif_erreur = "Le nom est obligatoire (50 caractères maximum)";

        } elseif (!is_numeric($prixUnitaire) || $prixUnitaire < 0) {
            $notif_erreur = "Le prix doit être un nombre positif";

        } elseif (!ctype_digit($quantiteStock)) {
            $notif_erreur = "Le stock doit être un entier positif";

        } elseif ($idProduit !== '' && !$p->RechercheProduit($idProduit)) {
            $notif_erreur = "Produit introuvable";

        } else {
            $p->SetNom($nomProduit);
            $p->SetDescription($description);
            $p->SetPrixUnitaire($prixUnitaire);
            $p->SetQuantiteStock($quantiteStock);

            if ($idProduit === '' && $p->CreationProduit($_SESSION['id_utilisateur'])) {
                $notif_erreur = "Produit ajouté";
                $nomProduit = $description = $prixUnitaire = $quantiteStock = ''; // Réinitialiser le formulaire

            } elseif ($idProduit !== '' && $p->MajProduit($idProduit, $_SESSION['id_utilisateur'])) {
                $notif_erreur = "Produit modifié";
                $idProduit = $nomProduit = $description = $prixUnitaire = $quantiteStock = ''; // Réinitialiser le formulaire

            } else {
                $notif_erreur = "L'enregistrement du produit a échoué";
            }
        }
    }
}

// MODIFICATION : le bouton Modifier charge le produit dans le formulaire
if ($_SERVER['REQUEST_METHOD'] === 'GET' && is_string($_GET['modifier'] ?? null)) {

    if ($p->RechercheProduit($_GET['modifier'])) {
        $idProduit = $p->GetIdProduit();
        $nomProduit = $p->GetNom();
        $description = $p->GetDescription();
        $prixUnitaire = $p->GetPrixUnitaire();
        $quantiteStock = $p->GetQuantiteStock();
    } else {
        $notif_erreur = "Produit introuvable";
    }
}

// ARCHIVAGE ET REACTIVATION
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['Archiver']) || isset($_POST['Reactiver']))) {

    $nouveauStatut = isset($_POST['Archiver']) ? 'archive' : 'actif';

    if (!is_string($_POST['idProduit'] ?? null) || !$p->RechercheProduit($_POST['idProduit'])) {
        $notif_erreur = "Produit introuvable";

    } elseif ($p->GetStatut() === $nouveauStatut) {
        $notif_erreur = "Le produit est déjà dans ce statut";

    } elseif ($p->MajStatutProduit($_POST['idProduit'], $nouveauStatut, $_SESSION['id_utilisateur'])) {
        $notif_erreur = $nouveauStatut === 'archive' ? "Produit archivé" : "Produit réactivé";

    } else {
        $notif_erreur = "La mise à jour du statut a échoué";
    }
}

// RECUPERATION DE DONNEES
$produits = $p->ListeProduits();

if ($produits === false) {
    $notif_erreur = "Impossible de charger la liste des produits";
    $produits = [];
}
