<?php
require_once __DIR__ . '/../conf/pdo/pdo_auth.php';
require_once __DIR__ . '/../conf/pdo/pdo.stock.php';
require_once __DIR__ . '/../conf/mail.php';
require_once __DIR__ . '/../models/Client.php';
require_once __DIR__ . '/../models/Commande.php';

$libellesStatut = [
    'en_attente' => 'En attente',
    'validee' => 'Validée',
    'expediee' => 'Expédiée',
    'livree' => 'Livrée',
    'annulee' => 'Annulée',
];

$transitions = [
    'valider' => ['libelle' => 'Valider', 'de' => ['en_attente'], 'vers' => 'validee', 'mail' => 'envoyerValidationCommand'],
    'expedier' => ['libelle' => 'Expédier', 'de' => ['validee'], 'vers' => 'expediee', 'mail' => 'envoyerCommandEstExpediee'],
    'livrer' => ['libelle' => 'Marquer livrée', 'de' => ['expediee'], 'vers' => 'livree', 'mail' => 'envoyerCommandEstLivree'],
    'annuler' => ['libelle' => 'Annuler', 'de' => ['en_attente', 'validee'], 'vers' => 'annulee', 'mail' => 'envoyerCommandEstAnnulee'],
];

$c = new Commande($pdo_stock);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!is_string($_POST['id_commande'] ?? null) || !is_string($_POST['action'] ?? null) || !isset($transitions[$_POST['action']])) {
        $notif_erreur = "Action invalide";

    } elseif (!$c->RechercheCommande($_POST['id_commande'])) {
        $notif_erreur = "Commande introuvable";

    } elseif (!in_array($c->GetStatut(), $transitions[$_POST['action']]['de'], true)) {
        $notif_erreur = "Cette action n'est pas possible pour cette commande";

    } elseif (!$c->MajStatutCommande($transitions[$_POST['action']]['vers'], $_SESSION['id_utilisateur'])) {
        $notif_erreur = "La mise à jour du statut a échoué";

    } else {
        $notif_erreur = "Statut de la commande mis à jour";

        $cl = new Client($pdo_auth);

        if (!$cl->RechercheClientParId($c->GetIdUtilisateur()) || !$transitions[$_POST['action']]['mail']($cl->GetAdrMail(), $_POST['id_commande'])) {
            $notif_erreur .= " (le mail au client n'a pas pu être envoyé)";
        }
    }
}

$statutFiltre = is_string($_GET['statut'] ?? null) && isset($libellesStatut[$_GET['statut']]) ? $_GET['statut'] : '';

$commandes = $c->ListeCommandes($statutFiltre);

if ($commandes === false) {
    $notif_erreur = "Impossible de charger la liste des commandes";
    $commandes = [];
}

$lignesDetail = is_string($_GET['detail'] ?? null) ? $c->ListeLignes($_GET['detail']) : [];

if (isset($_GET['detail']) && empty($lignesDetail)) {
    $notif_erreur = "Commande introuvable";
    $lignesDetail = [];
}

$urlFiltres = '?' . http_build_query(['a' => 'admin_gestion_command', 'statut' => $statutFiltre]);
