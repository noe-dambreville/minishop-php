<?php include_once __DIR__ . '/componants/admin_header.php'; ?>

<div>
    <h1>Tableau de bord</h1>

    <?php include_once __DIR__ . '/componants/notif.php'; ?>

    <h2>Commandes en attente</h2>
    <p>
        <?= $commandesEnAttente === false ? '—' : $commandesEnAttente ?>
        <a href="?a=admin_gestion_command">Voir les commandes</a>
    </p>

    <h2>Chiffre d'affaires</h2>
    <p><?= $chiffreAffaires === false ? '—' : number_format((float) $chiffreAffaires, 2, ',', ' ') . ' €' ?></p>
    <p>Commandes validées, expédiées et livrées, au prix de vente.</p>

    <h2>Produits en stock bas</h2>
    <?php if (empty($produitsStockBas)): ?>
        <p>Aucun produit en stock bas.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Stock</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produitsStockBas as $produit): ?>
                    <tr>
                        <td><?= htmlspecialchars($produit->GetNom()) ?></td>
                        <td><?= $produit->GetQuantiteStock() ?><?= $produit->GetQuantiteStock() <= 0 ? ' (Rupture)' : '' ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p><a href="?a=admin_gestion_produit">Gérer le stock</a></p>
    <?php endif; ?>
</div>
