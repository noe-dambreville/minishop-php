<?php include_once __DIR__ . '/componants/admin_header.php'; ?>

<div>
    <h1>Gestion des commandes</h1>

    <?php include_once __DIR__ . '/componants/notif.php'; ?>

    <form action="" method="GET">
        <input type="hidden" name="a" value="admin_gestion_command">

        <select name="statut">
            <option value="">Tous les statuts</option>
            <?php foreach ($libellesStatut as $valeur => $libelle): ?>
                <option value="<?= htmlspecialchars($valeur) ?>" <?= $statutFiltre === $valeur ? 'selected' : '' ?>>
                    <?= htmlspecialchars($libelle) ?></option>
            <?php endforeach; ?>
        </select>
        <input type="submit" value="Filtrer">
        <a href="?a=admin_gestion_command">Réinitialiser</a>
    </form>

    <p><?= count($commandes) ?> commande(s)</p>

    <?php if (empty($commandes)): ?>
        <p>Aucune commande.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Date</th>
                    <th>Client</th>
                    <th>Statut</th>
                    <th>Total</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($commandes as $ligneCommande): ?>
                    <tr>
                        <td><?= htmlspecialchars($ligneCommande['id_commande']) ?></td>
                        <td><?= (new DateTime($ligneCommande['date_heure']))->format('d/m/Y H:i') ?></td>
                        <td><?= htmlspecialchars($ligneCommande['adr_mail']) ?></td>
                        <td><?= htmlspecialchars($libellesStatut[$ligneCommande['statut']] ?? $ligneCommande['statut']) ?></td>
                        <td><?= number_format((float) $ligneCommande['total'], 2, ',', ' ') ?> €</td>
                        <td>
                            <a href="<?= htmlspecialchars($urlFiltres . '&detail=' . urlencode($ligneCommande['id_commande'])) ?>">Détail</a>
                            <form action="<?= htmlspecialchars($urlFiltres) ?>" method="POST">
                                <?= champCsrf() ?>
                                <input type="hidden" name="id_commande" value="<?= htmlspecialchars($ligneCommande['id_commande']) ?>">
                                <?php foreach ($transitions as $action => $transition): ?>
                                    <?php if (in_array($ligneCommande['statut'], $transition['de'], true)): ?>
                                        <button type="submit" name="action" value="<?= htmlspecialchars($action) ?>"><?= htmlspecialchars($transition['libelle']) ?></button>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <?php if (!empty($lignesDetail)): ?>
        <h2>Détail de la commande <?= htmlspecialchars($_GET['detail']) ?></h2>
        <table>
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Quantité</th>
                    <th>Prix unitaire</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lignesDetail as $ligneDetail): ?>
                    <tr>
                        <td><?= htmlspecialchars($ligneDetail['nom']) ?></td>
                        <td><?= $ligneDetail['quantite_commandee'] ?></td>
                        <td><?= number_format((float) $ligneDetail['prix_unitaire_vente'], 2, ',', ' ') ?> €</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
