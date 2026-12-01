<?php include_once __DIR__ . '/componants/admin_header.php'; ?>

<div>
    <h1>Gestion des produits</h1>

    <?php include_once __DIR__ . '/componants/notif.php'; ?>

    <h2><?= $idProduit === '' ? 'Enregistrer un produit' : 'Modifier le produit' ?></h2>

    <form action="?a=admin_gestion_produit" method="POST">
        <?= champCsrf() ?>
        <input type="hidden" name="idProduit" value="<?= htmlspecialchars($idProduit) ?>">
        <div>Nom du produit<input name="nomProduit" type="text" value="<?= htmlspecialchars($nomProduit) ?>" required></div>
        <div>Description<textarea name="description" required><?= htmlspecialchars($description) ?></textarea></div>
        <div>Prix unitaire <input name="prixUnitaire" type="text" value="<?= htmlspecialchars($prixUnitaire) ?>" required></div>
        <div>Stock<input name="quantiteStock" type="text" value="<?= htmlspecialchars($quantiteStock) ?>" required></div>

        <input type="submit" name="Enregistrer" value="Enregistrer">
        <?php if ($idProduit !== ''): ?><a href="?a=admin_gestion_produit">Annuler</a><?php endif; ?>
    </form>

    <h2>Produits</h2>
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prix</th>
                <th>Stock</th>
                <th>Statut</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            
            <?php foreach($produits as $produit): ?>
            <tr>
                <td><?= htmlspecialchars($produit->GetNom()) ?></td>
                <td><?= htmlspecialchars($produit->GetPrixUnitaire()) ?> €</td>
                <td><?= htmlspecialchars($produit->GetQuantiteStock()) ?></td>
                <td><?= $produit->GetStatut() === 'archive' ? 'Archivé' : 'Actif' ?></td>
                <td>
                    <a href="?a=admin_gestion_produit&modifier=<?= urlencode($produit->GetIdProduit()) ?>">Modifier</a>
                    <form action="?a=admin_gestion_produit" method="POST">
                        <?= champCsrf() ?>
                        <input type="hidden" name="idProduit" value="<?= htmlspecialchars($produit->GetIdProduit()) ?>">
                        <?php if ($produit->GetStatut() === 'archive'): ?>
                            <input type="submit" name="Reactiver" value="Réactiver">
                        <?php else: ?>
                            <input type="submit" name="Archiver" value="Archiver">
                        <?php endif; ?>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
