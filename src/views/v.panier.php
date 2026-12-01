<?php include_once __DIR__ . '/componants/header.php'; ?>

<div>
    <h1>Mon panier</h1>

    <?php include_once __DIR__ . '/componants/notif.php'; ?>

    <?php if (empty($lignes)): ?>
        <p>Votre panier est vide.</p>
        <p><a href="?a=catalogue">Voir nos produits</a></p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Prix</th>
                    <th>Quantité</th>
                    <th>Sous-total</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lignes as $ligne): ?>
                    <tr>
                        <td>
                            <?= htmlspecialchars($ligne['nom']) ?>
                            <?= $ligne['statut'] !== 'actif' ? '(indisponible)' : '' ?>
                        </td>
                        <td><?= number_format($ligne['prix_unitaire'], 2, ',', ' ') ?> €</td>
                        <td>
                            <form action="?a=panier" method="POST">
                                <?= champCsrf() ?>
                                <input type="hidden" name="action" value="modifier">
                                <input type="hidden" name="idProduit" value="<?= htmlspecialchars($ligne['id_produit']) ?>">
                                <input type="number" name="quantite" value="<?= $ligne['quantite'] ?>" min="1">
                                <input type="submit" value="Modifier">
                            </form>
                        </td>
                        <td><?= number_format($ligne['prix_unitaire'] * $ligne['quantite'], 2, ',', ' ') ?> €</td>
                        <td>
                            <form action="?a=panier" method="POST">
                                <?= champCsrf() ?>
                                <input type="hidden" name="action" value="retirer">
                                <input type="hidden" name="idProduit" value="<?= htmlspecialchars($ligne['id_produit']) ?>">
                                <input type="submit" value="Retirer">
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <p>Total : <?= number_format($total, 2, ',', ' ') ?> €</p>

        <form action="?a=panier" method="POST">
            <?= champCsrf() ?>
            <input type="hidden" name="action" value="commander">
            <input type="submit" value="Passer la commande">
        </form>
    <?php endif; ?>
</div>
