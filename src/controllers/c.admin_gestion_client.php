<?php
require_once __DIR__ . '/../conf/pdo/pdo_auth.php';
require_once __DIR__ . '/../models/Client.php';

$libellesStatut = [
    'nonValide' => 'Non validé',
    'valide' => 'Valide',
    'suspendu' => 'Suspendu',
    'ban' => 'Banni',
];

$statutsParAction = [
    'suspendre' => 'suspendu',
    'bannir' => 'ban',
    'reactiver' => 'valide',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (is_string($_POST['id_utilisateur'] ?? null) && is_string($_POST['action'] ?? null)) {

        $idCible = trim($_POST['id_utilisateur']);
        $action = $_POST['action'];

        $c = new Client($pdo_auth);

        if ($idCible === '' || !isset($statutsParAction[$action])) {
            $notif_erreur = "Action invalide";

        } elseif (!$c->RechercheClientParId($idCible)) {
            $notif_erreur = "Client introuvable";

        } elseif ($c->MajStatutClient($idCible, $statutsParAction[$action])) {
            $notif_erreur = "Statut du client mis à jour";

        } else {
            $notif_erreur = "La mise à jour du statut a échoué";
        }

    } else {
        $notif_erreur = "Action invalide";
    }
}

$recherche = is_string($_GET['recherche'] ?? null) ? trim($_GET['recherche']) : '';

$statutFiltre = is_string($_GET['statut'] ?? null) ? $_GET['statut'] : '';
if (!isset($libellesStatut[$statutFiltre])) {
    $statutFiltre = '';
}

$jours = is_string($_GET['jours'] ?? null) ? $_GET['jours'] : 0;
if (!in_array($jours, [7, 30], true)) {
    $jours = 0;
}

$c = new Client($pdo_auth);
$clients = $c->ListeClients($recherche, $statutFiltre, $jours);

if ($clients === false) {
    $notif_erreur = "Impossible de charger la liste des clients";
    $clients = [];
}

$urlFiltres = '?' . http_build_query([
    'a' => 'admin_gestion_client',
    'recherche' => $recherche,
    'statut' => $statutFiltre,
    'jours' => $jours,
]);
