<?php
require_once __DIR__ . '/../traits/Generateur.php';

class Commande
{
    use Generateur;

    private $pdo;
    private $idCommande;
    private $statut;
    private $idUtilisateur;

    function __construct(PDO $pdo, $statut = 'en_attente', $idUtilisateur = null, $idCommande = null)
    {
        $this->pdo = $pdo;
        $this->statut = $statut;
        $this->idUtilisateur = $idUtilisateur;
        $this->idCommande = $idCommande;
    }

    // GETTERS
    public function GetStatut()
    {
        return $this->statut;
    }
    public function GetIdUtilisateur()
    {
        return $this->idUtilisateur;
    }

    // CREATE
    public function CreationCommande($idUtilisateur, $idPanier)
    {
        try {
            $this->pdo->beginTransaction();

            $idCommande = $this->GenerationId();

            $req = "INSERT INTO Commande (id_commande, date_heure, statut, id_utilisateur) VALUES (:id_commande, :date_heure, 'en_attente', :id_utilisateur)";
            $stmt = $this->pdo->prepare($req);
            $stmt->execute([
                ':id_commande' => $idCommande,
                ':date_heure' => (new DateTime())->format('Y-m-d H:i:s'),
                ':id_utilisateur' => $idUtilisateur
            ]);

            $req_in = "INSERT INTO Contenir (id_commande, id_produit, quantite_commandee, prix_unitaire_vente)
                SELECT :id_commande, p.id_produit, c.quantite, p.prix_unitaire
                FROM Composer c JOIN Produit p ON p.id_produit = c.id_produit
                WHERE c.id_panier = :id_panier";
            $stmt = $this->pdo->prepare($req_in);
            $stmt->execute([':id_commande' => $idCommande, ':id_panier' => $idPanier]);
            $nbLignes = $stmt->rowCount();

            $req_up = "UPDATE Produit p JOIN Composer c ON c.id_produit = p.id_produit
                SET p.quantite_stock = p.quantite_stock - c.quantite
                WHERE c.id_panier = :id_panier AND p.statut = 'actif' AND p.quantite_stock >= c.quantite";
            $stmt = $this->pdo->prepare($req_up);
            $stmt->execute([':id_panier' => $idPanier]);

            // une ligne non mise à jour = stock insuffisant ou produit archivé : on annule toute la commande
            if ($nbLignes === 0 || $stmt->rowCount() !== $nbLignes) {
                throw new PDOException('Panier vide, stock insuffisant ou produit indisponible');
            }

            $req_del = "DELETE FROM Composer WHERE id_panier = :id_panier";
            $stmt = $this->pdo->prepare($req_del);
            $stmt->execute([':id_panier' => $idPanier]);

            $this->pdo->commit();
            return true;
        } catch (PDOException) {
            $this->pdo->rollBack();
            return false;
        }
    }

    // READ
    public function RechercheCommande($idCommande)
    {
        try {
            $req = "SELECT statut, id_utilisateur FROM Commande WHERE id_commande = :id_commande";

            $stmt = $this->pdo->prepare($req);
            $stmt->bindValue(':id_commande', $idCommande);
            $stmt->execute();

            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$row) {
                return false;
            }

            $this->idCommande = $idCommande;
            $this->statut = $row['statut'];
            $this->idUtilisateur = $row['id_utilisateur'];

            return true;
        } catch (PDOException) {
            return false;
        }
    }

    public function ListeCommandes($statut = '')
    {
        try {
            $req = "SELECT c.id_commande, c.date_heure, c.statut, cl.adr_mail, COALESCE(SUM(ct.quantite_commandee * ct.prix_unitaire_vente), 0) AS total FROM Commande c
                JOIN Client cl ON cl.id_utilisateur = c.id_utilisateur
                LEFT JOIN Contenir ct ON ct.id_commande = c.id_commande
                WHERE (:statut_vide = '' OR c.statut = :statut)
                GROUP BY c.id_commande, c.date_heure, c.statut, cl.adr_mail
                ORDER BY c.date_heure DESC";

            $stmt = $this->pdo->prepare($req);
            $stmt->bindValue(':statut_vide', $statut);
            $stmt->bindValue(':statut', $statut);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException) {
            return false;
        }
    }

    public function ListeCommandesClient($idUtilisateur)
    {
        try {
            $req = "SELECT c.id_commande, c.date_heure, c.statut, COALESCE(SUM(ct.quantite_commandee * ct.prix_unitaire_vente), 0) AS total FROM Commande c
                LEFT JOIN Contenir ct ON ct.id_commande = c.id_commande
                WHERE c.id_utilisateur = :id_utilisateur
                GROUP BY c.id_commande, c.date_heure, c.statut
                ORDER BY c.date_heure DESC";

            $stmt = $this->pdo->prepare($req);
            $stmt->bindValue(':id_utilisateur', $idUtilisateur);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException) {
            return false;
        }
    }

    // idUtilisateur facultatif : s'il est donné, la commande doit lui appartenir
    public function ListeLignes($idCommande, $idUtilisateur = '')
    {
        try {
            $req = "SELECT p.nom, ct.quantite_commandee, ct.prix_unitaire_vente FROM Contenir ct
                JOIN Produit p ON p.id_produit = ct.id_produit
                JOIN Commande c ON c.id_commande = ct.id_commande
                WHERE ct.id_commande = :id_commande
                AND (:utilisateur_vide = '' OR c.id_utilisateur = :id_utilisateur)
                ORDER BY p.nom";

            $stmt = $this->pdo->prepare($req);
            $stmt->bindValue(':id_commande', $idCommande);
            $stmt->bindValue(':utilisateur_vide', $idUtilisateur);
            $stmt->bindValue(':id_utilisateur', $idUtilisateur);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException) {
            return false;
        }
    }

    public function NombreParStatut($statut)
    {
        try {
            $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM Commande WHERE statut = :statut');
            $stmt->bindValue(':statut', $statut);
            $stmt->execute();

            return $stmt->fetchColumn();
        } catch (PDOException) {
            return false;
        }
    }

    public function ChiffreAffaires()
    {
        try {
            $req = "SELECT COALESCE(SUM(ct.quantite_commandee * ct.prix_unitaire_vente), 0) FROM Commande c JOIN Contenir ct ON ct.id_commande = c.id_commande
                WHERE c.statut IN ('validee', 'expediee', 'livree')";

            return $this->pdo->query($req)->fetchColumn();
        } catch (PDOException) {
            return false;
        }
    }

    // UPDATE
    public function MajStatutCommande($nouveauStatut, $idAdmin)
    {
        try {
            $this->pdo->beginTransaction();

            // la condition sur l'ancien statut empêche d'appliquer deux fois la même action
            $req = "UPDATE Commande SET statut = :nouveau_statut WHERE id_commande = :id_commande AND statut = :ancien_statut";
            $stmt = $this->pdo->prepare($req);
            $stmt->execute([
                ':nouveau_statut' => $nouveauStatut,
                ':id_commande' => $this->idCommande,
                ':ancien_statut' => $this->statut
            ]);

            if ($stmt->rowCount() !== 1) {
                throw new PDOException('Statut de la commande déjà modifié');
            }

            if ($nouveauStatut === 'validee') {
                $req_in = "INSERT INTO Valider (id_commande, date_validation, id_utilisateur) VALUES (:id_commande, :date_validation, :id_utilisateur)";
                $stmt = $this->pdo->prepare($req_in);
                $stmt->execute([
                    ':id_commande' => $this->idCommande,
                    ':date_validation' => (new DateTime())->format('Y-m-d H:i:s'),
                    ':id_utilisateur' => $idAdmin
                ]);
            }

            if ($nouveauStatut === 'annulee') {
                $req_up = "UPDATE Produit p JOIN Contenir ct ON ct.id_produit = p.id_produit
                    SET p.quantite_stock = p.quantite_stock + ct.quantite_commandee
                    WHERE ct.id_commande = :id_commande";
                $stmt = $this->pdo->prepare($req_up);
                $stmt->execute([':id_commande' => $this->idCommande]);
            }

            $this->pdo->commit();
            return true;
        } catch (PDOException) {
            $this->pdo->rollBack();
            return false;
        }
    }
}
