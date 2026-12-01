<?php include_once __DIR__ . '/componants/admin_header.php'; ?>

<div>
    <h1>Gestion des clients</h1>

    <?php include_once __DIR__ . '/componants/notif.php'; ?>

    <form action="" method="GET">
        <input type="hidden" name="a" value="admin_gestion_client">
        
        <input type="text" name="recherche" value="<?= htmlspecialchars($recherche) ?>" placeholder="Mail, prénom ou nom">
        <select name="statut">
            <option value="">Tous les statuts</option>
            <?php foreach ($libellesStatut as $valeur => $libelle): ?>
                <option value="<?= htmlspecialchars($valeur) ?>" <?= $statutFiltre === $valeur ? 'selected' : '' ?>>
                    <?= htmlspecialchars($libelle) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="jours">
            <option value="0">Toutes les dates</option>
            <option value="7" <?= $jours === 7 ? 'selected' : '' ?>>Nouveaux : 7 derniers jours</option>
            <option value="30" <?= $jours === 30 ? 'selected' : '' ?>>Nouveaux : 30 derniers jours</option>
        </select>
        <input type="submit" value="Filtrer">
        <a href="?a=admin_gestion_client">Réinitialiser</a>
    </form>

    <p><?= count($clients) ?> client(s)</p>

    <?php if (empty($clients)): ?>
        <p>Aucun client ne correspond à la recherche.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Mail</th>
                    <th>Prénom</th>
                    <th>Nom</th>
                    <th>Statut</th>
                    <th>Inscrit le</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($clients as $client): ?>
                    <tr>
                        <td><?= htmlspecialchars($client['adr_mail']) ?></td>
                        <td><?= htmlspecialchars($client['prenom'] ?? '') ?></td>
                        <td><?= htmlspecialchars($client['nom'] ?? '') ?></td>
                        <td><?= htmlspecialchars($libellesStatut[$client['statut']] ?? $client['statut']) ?></td>
                        <td><?= $client['date_creation'] ? (new DateTime($client['date_creation']))->format('d/m/Y H:i') : '' ?>
                        </td>
                        <td>
                            <form action="<?= htmlspecialchars($urlFiltres) ?>" method="POST">
                                <?= champCsrf() ?>
                                <input type="hidden" name="id_utilisateur"
                                    value="<?= htmlspecialchars($client['id_utilisateur']) ?>">
                                <?php if ($client['statut'] !== 'suspendu' && $client['statut'] !== 'ban'): ?>
                                    <button type="submit" name="action" value="suspendre">Suspendre</button>
                                <?php endif; ?>
                                <?php if ($client['statut'] !== 'ban'): ?>
                                    <button type="submit" name="action" value="bannir">Bannir</button>
                                <?php endif; ?>
                                <?php if ($client['statut'] === 'suspendu' || $client['statut'] === 'ban'): ?>
                                    <button type="submit" name="action" value="reactiver">Réactiver</button>
                                <?php endif; ?>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>