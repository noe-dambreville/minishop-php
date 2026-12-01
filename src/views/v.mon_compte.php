<?php include_once __DIR__ . '/componants/header.php'; ?>

<div>
    <h1>Mon compte</h1>

    <?php include_once __DIR__ . '/componants/notif.php'; ?>

    <?php if ($clientTrouve): ?>
        <h2>Mes informations</h2>
        <p>Adresse mail : <?= htmlspecialchars($c->GetAdrMail()) ?></p>

        <form action="?a=mon_compte" method="POST">
            <?= champCsrf() ?>
            <div><label>Prénom <input name="prenom" type="text" maxlength="30" value="<?= htmlspecialchars($c->GetPrenom() ?? '') ?>"></label></div>
            <div><label>Nom <input name="nom" type="text" maxlength="20" value="<?= htmlspecialchars($c->GetNom() ?? '') ?>"></label></div>
            <input type="submit" name="Enregistrer" value="Enregistrer">
        </form>
    <?php endif; ?>

    <h2>Mes commandes</h2>
    <?php if (empty($commandes)): ?>
        <p>Vous n'avez pas encore passé de commande.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Date</th>
                    <th>Statut</th>
                    <th>Total</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($commandes as $ligneCommande): ?>
                    <tr>
                        <td><?= htmlspecialchars($ligneCommande['id_commande']) ?></td>
                        <td><?= (new DateTime($ligneCommande['date_heure']))->format('d/m/Y H:i') ?></td>
                        <td><?= htmlspecialchars($libellesStatut[$ligneCommande['statut']] ?? $ligneCommande['statut']) ?></td>
                        <td><?= number_format((float) $ligneCommande['total'], 2, ',', ' ') ?> €</td>
                        <td><a href="?a=mon_compte&detail=<?= urlencode($ligneCommande['id_commande']) ?>">Détail</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <?php if (!empty($lignesDetail)): ?>
        <h3>Détail de la commande <?= htmlspecialchars($_GET['detail']) ?></h3>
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
