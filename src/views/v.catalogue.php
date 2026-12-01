<?php include_once __DIR__ . '/componants/header.php'; ?>

<div>
    <h1>Nos produits</h1>

    <?php include_once __DIR__ . '/componants/notif.php'; ?>

    <?php if (empty($produits)): ?>
        <p>Aucun produit disponible pour le moment.</p>
    <?php endif; ?>

    <?php foreach ($produits as $produit): ?>
        <div>
            <h2><?= htmlspecialchars($produit->GetNom()) ?></h2>
            <p><?= htmlspecialchars($produit->GetDescription() ?? '') ?></p>
            <p><?= number_format((float) $produit->GetPrixUnitaire(), 2, ',', ' ') ?> €</p>

            <?php if ($produit->GetQuantiteStock() < 1): ?>
                <p>Rupture de stock</p>
            <?php elseif (isset($_SESSION['id_utilisateur'])): ?>
                <form action="?a=panier" method="POST">
                    <?= champCsrf() ?>
                    <input type="hidden" name="action" value="ajouter">
                    <input type="hidden" name="idProduit" value="<?= htmlspecialchars($produit->GetIdProduit()) ?>">
                    <input type="number" name="quantite" value="1" min="1" max="<?= $produit->GetQuantiteStock() ?>">
                    <input type="submit" value="Ajouter au panier">
                </form>
            <?php else: ?>
                <p><a href="?a=connexion">Connectez-vous pour commander</a></p>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>
