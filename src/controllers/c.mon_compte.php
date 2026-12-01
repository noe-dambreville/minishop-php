<?php
require_once __DIR__ . '/../conf/pdo/pdo_auth.php';
require_once __DIR__ . '/../conf/pdo/pdo.stock.php';
require_once __DIR__ . '/../models/Client.php';
require_once __DIR__ . '/../models/Commande.php';

$libellesStatut = [
    'en_attente' => 'En attente',
    'validee' => 'Validée',
    'expediee' => 'Expédiée',
    'livree' => 'Livrée',
    'annulee' => 'Annulée',
];

$c = new Client($pdo_auth);
$co = new Commande($pdo_stock);

$clientTrouve = $c->RechercheClientParId($_SESSION['id_utilisateur']);

if (!$clientTrouve) {
    $notif_erreur = "Impossible de charger votre compte";

} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['Enregistrer'])) {

    if (!is_string($_POST['prenom'] ?? null) || !is_string($_POST['nom'] ?? null)) {
        $notif_erreur = "Informations invalides";

    } elseif (mb_strlen(trim($_POST['prenom'])) > 30) {
        $notif_erreur = "Le prénom ne doit pas dépasser 30 caractères";

    } elseif (mb_strlen(trim($_POST['nom'])) > 20) {
        $notif_erreur = "Le nom ne doit pas dépasser 20 caractères";

    } else {
        $c->SetPrenom(trim($_POST['prenom']));
        $c->SetNom(trim($_POST['nom']));

        $notif_erreur = $c->MajNomClient($_SESSION['id_utilisateur']) ? "Informations enregistrées" : "L'enregistrement a échoué";
    }
}

$commandes = $co->ListeCommandesClient($_SESSION['id_utilisateur']);

if ($commandes === false) {
    $notif_erreur = "Impossible de charger vos commandes";
    $commandes = [];
}

$lignesDetail = is_string($_GET['detail'] ?? null) ? $co->ListeLignes($_GET['detail'], $_SESSION['id_utilisateur']) : [];

if (isset($_GET['detail']) && empty($lignesDetail)) {
    $notif_erreur = "Commande introuvable";
    $lignesDetail = [];
}
