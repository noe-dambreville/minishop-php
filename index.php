<?php
require 'src/conf/ini.php';
require_once 'src/conf/pdo/pdo_auth.php';
require_once 'src/conf/csrf.php';

$action = isset($_GET['a']) && is_string($_GET['a']) ? strtolower($_GET['a']) : 'accueil';

$fiche_ctrl = 'src/controllers/c.' . $action . '.php';
$fiche_view = 'src/views/v.' . $action . '.php';

if (!preg_match('/^[a-z0-9_]+$/', $action)) {
    header("location:?a=erreurs&code=404");
    exit;
}

if (!file_exists($fiche_ctrl) || !file_exists($fiche_view)) {
    header('Location: ?a=erreurs&code=404');
    exit;
}

require 'src/conf/route.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !csrfValide()) {
    header('Location: ?a=erreurs&code=403');
    exit;
}

require $fiche_ctrl;
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Boutique de café</title>
    <link href="public/css/index.css" rel="stylesheet" />
</head>

<body> <?php require $fiche_view; ?> </body>

</html>