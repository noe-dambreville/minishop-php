<?php
require_once __DIR__ . '/../traits/Generateur.php';

class Panier
{
    use Generateur;

    private $pdo;
    private $idPanier;
    private $idUtilisateur;

    function __construct(PDO $pdo, $idUtilisateur = null, $idPanier = null)
    {
        $this->pdo = $pdo;
        $this->idUtilisateur = $idUtilisateur;
        $this->idPanier = $idPanier;
    }

    // GETTERS
    public function GetIdPanier()
    {
        return $this->idPanier;
    }

    // CREATE
    public function CreationPanier()
    {
        try {
            $idPanier = $this->GenerationId();
            $maintenant = (new DateTime())->format('Y-m-d H:i:s');

            $req = "INSERT INTO Panier (id_panier, date_creation, date_maj, id_utilisateur) VALUES (:id_panier, :date_creation, :date_maj, :id_utilisateur)";

            $stmt = $this->pdo->prepare($req);
            $stmt->bindValue(':id_panier', $idPanier);
            $stmt->bindValue(':date_creation', $maintenant);
            $stmt->bindValue(':date_maj', $maintenant);
            $stmt->bindValue(':id_utilisateur', $this->idUtilisateur);
            $stmt->execute();

            $this->idPanier = $idPanier;

            return true;
        } catch (PDOException) {
            return false;
        }
    }

    // READ
    public function RecherchePanier($idUtilisateur)
    {
        try {
            $req = "SELECT id_panier FROM Panier WHERE id_utilisateur = :id_utilisateur";

            $stmt = $this->pdo->prepare($req);
            $stmt->bindValue(':id_utilisateur', $idUtilisateur);
            $stmt->execute();

            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$row) {
                return false;
            }

            $this->idUtilisateur = $idUtilisateur;
            $this->idPanier = $row['id_panier'];

            return true;
        } catch (PDOException) {
            return false;
        }
    }

    public function ListeLignes()
    {
        try {
            $req = "SELECT p.id_produit, p.nom, p.prix_unitaire, p.quantite_stock, p.statut, c.quantite
                FROM Composer c JOIN Produit p ON p.id_produit = c.id_produit
                WHERE c.id_panier = :id_panier
                ORDER BY p.nom";

            $stmt = $this->pdo->prepare($req);
            $stmt->bindValue(':id_panier', $this->idPanier);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException) {
            return false;
        }
    }

    // UPDATE
    public function AjouterProduit($idProduit, $quantite)
    {
        $req = "INSERT INTO Composer (id_produit, id_panier, quantite) VALUES (:id_produit, :id_panier, :quantite)
            ON DUPLICATE KEY UPDATE quantite = quantite + :quantite_ajoutee";

        return $this->EcrireLigne($req, [
            ':id_produit' => $idProduit,
            ':id_panier' => $this->idPanier,
            ':quantite' => $quantite,
            ':quantite_ajoutee' => $quantite,
        ]);
    }

    public function ChangerQuantite($idProduit, $quantite)
    {
        $req = "UPDATE Composer SET quantite = :quantite WHERE id_produit = :id_produit AND id_panier = :id_panier";

        return $this->EcrireLigne($req, [
            ':id_produit' => $idProduit,
            ':id_panier' => $this->idPanier,
            ':quantite' => $quantite,
        ]);
    }

    // DELETE
    public function RetirerProduit($idProduit)
    {
        $req = "DELETE FROM Composer WHERE id_produit = :id_produit AND id_panier = :id_panier";

        return $this->EcrireLigne($req, [
            ':id_produit' => $idProduit,
            ':id_panier' => $this->idPanier,
        ]);
    }

    private function EcrireLigne($req, array $parametres)
    {
        try {
            $this->pdo->prepare($req)->execute($parametres);

            $stmt = $this->pdo->prepare("UPDATE Panier SET date_maj = :date_maj WHERE id_panier = :id_panier");
            $stmt->bindValue(':date_maj', (new DateTime())->format('Y-m-d H:i:s'));
            $stmt->bindValue(':id_panier', $this->idPanier);

            return $stmt->execute();
        } catch (PDOException) {
            return false;
        }
    }
}
