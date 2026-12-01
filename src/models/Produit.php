<?php
require_once __DIR__ . '/../traits/Generateur.php';
require_once __DIR__ . '/Gerer.php';

class Produit
{
    use Generateur;
    private $pdo;
    private $idProduit;
    private $nom;
    private $description;
    private $prixUnitaire;
    private $quantiteStock;
    private $statut;
    public const SEUIL_STOCK_BAS = 5;

    function __construct(PDO $pdo, $nom = null, $description = null, $prixUnitaire = null, $quantiteStock = null, $statut = 'actif', $idProduit = null)
    {
        $this->pdo = $pdo;
        $this->nom = $nom;
        $this->description = $description;
        $this->prixUnitaire = $prixUnitaire;
        $this->quantiteStock = $quantiteStock;
        $this->statut = $statut;
        $this->idProduit = $idProduit;
    }

    // GETTERS
    public function GetIdProduit()
    {
        return $this->idProduit;
    }
    public function GetNom()
    {
        return $this->nom;
    }
    public function GetDescription()
    {
        return $this->description;
    }
    public function GetPrixUnitaire()
    {
        return $this->prixUnitaire;
    }
    public function GetQuantiteStock()
    {
        return $this->quantiteStock;
    }
    public function GetStatut()
    {
        return $this->statut;
    }

    // SETTERS
    public function SetIdProduit($idProduit)
    {
        $this->idProduit = $idProduit;
    }
    public function SetNom($nom)
    {
        $this->nom = $nom;
    }
    public function SetDescription($description)
    {
        $this->description = $description;
    }
    public function SetPrixUnitaire($prixUnitaire)
    {
        $this->prixUnitaire = $prixUnitaire;
    }
    public function SetQuantiteStock($quantiteStock)
    {
        $this->quantiteStock = $quantiteStock;
    }
    public function SetStatut($statut)
    {
        $this->statut = $statut;
    }

    // CREATE
    public function CreationProduit($idAdmin)
    {
        $this->idProduit = $this->GenerationId();

        $req = "INSERT INTO Produit (id_produit, nom, description, prix_unitaire, quantite_stock, statut) VALUES (:id_produit, :nom, :description, :prix_unitaire, :quantite_stock, :statut)";

        return $this->EcrireEtJournaliser($req, [
            ':id_produit' => $this->idProduit,
            ':nom' => $this->nom,
            ':description' => $this->description,
            ':prix_unitaire' => $this->prixUnitaire,
            ':quantite_stock' => $this->quantiteStock,
            ':statut' => $this->statut,
        ], $this->idProduit, $idAdmin, 'creation');
    }

    // READ
    public function RechercheProduit($idProduit)
    {
        try {
            $req = "SELECT nom, description, prix_unitaire, quantite_stock, statut FROM Produit WHERE id_produit = :id_produit";

            $stmt = $this->pdo->prepare($req);
            $stmt->bindValue(':id_produit', $idProduit);
            $stmt->execute();

            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$row) {
                return false;
            }

            $this->idProduit = $idProduit;
            $this->nom = $row['nom'];
            $this->description = $row['description'];
            $this->prixUnitaire = $row['prix_unitaire'];
            $this->quantiteStock = $row['quantite_stock'];
            $this->statut = $row['statut'];

            return true;
        } catch (PDOException) {
            return false;
        }
    }

    public function ListeProduits($statut = '')
    {
        try {
            $req = "SELECT id_produit, nom, description, prix_unitaire, quantite_stock, statut FROM Produit 
                WHERE (:statut_vide = '' OR statut = :statut) ORDER BY nom";

            $stmt = $this->pdo->prepare($req);
            $stmt->bindValue(':statut_vide', $statut);
            $stmt->bindValue(':statut', $statut);
            $stmt->execute();

            $produits = [];
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $p = new Produit($this->pdo);
                $p->SetIdProduit($row['id_produit']);
                $p->SetNom($row['nom']);
                $p->SetDescription($row['description']);
                $p->SetPrixUnitaire($row['prix_unitaire']);
                $p->SetQuantiteStock($row['quantite_stock']);
                $p->SetStatut($row['statut']);
                $produits[] = $p;
            }

            return $produits;
        } catch (PDOException) {
            return false;
        }
    }

    // READ
    public function ListeStockBas()
    {
        try {
            $req = "SELECT id_produit, nom, quantite_stock FROM Produit WHERE statut = 'actif' AND quantite_stock <= :seuil
                ORDER BY quantite_stock, nom";

            $stmt = $this->pdo->prepare($req);
            $stmt->bindValue(':seuil', self::SEUIL_STOCK_BAS, PDO::PARAM_INT);
            $stmt->execute();

            $produits = [];
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $p = new Produit($this->pdo);
                $p->SetIdProduit($row['id_produit']);
                $p->SetNom($row['nom']);
                $p->SetQuantiteStock($row['quantite_stock']);
                $produits[] = $p;
            }

            return $produits;
        } catch (PDOException) {
            return false;
        }
    }

    // UPDATE
    public function MajProduit($idProduit, $idAdmin)
    {
        $req = "UPDATE Produit SET nom = :nom, description = :description, prix_unitaire = :prix_unitaire, quantite_stock = :quantite_stock
            WHERE id_produit = :id_produit";

        return $this->EcrireEtJournaliser($req, [
            ':id_produit' => $idProduit,
            ':nom' => $this->nom,
            ':description' => $this->description,
            ':prix_unitaire' => $this->prixUnitaire,
            ':quantite_stock' => $this->quantiteStock,
        ], $idProduit, $idAdmin, 'modification');
    }

    public function MajStatutProduit($idProduit, $statut, $idAdmin)
    {
        $req = "UPDATE Produit SET statut = :statut WHERE id_produit = :id_produit";

        return $this->EcrireEtJournaliser($req, [
            ':id_produit' => $idProduit,
            ':statut' => $statut,
        ], $idProduit, $idAdmin, $statut === 'archive' ? 'archivage' : 'reactivation');
    }

    private function EcrireEtJournaliser($req, array $parametres, $idProduit, $idAdmin, $typeAction)
    {
        try {
            $this->pdo->beginTransaction();

            $this->pdo->prepare($req)->execute($parametres);

            $journal = new Gerer($this->pdo, $idAdmin, $idProduit, $typeAction, (new DateTime())->format('Y-m-d H:i:s'));
            if (!$journal->Enregistrer()) {
                throw new PDOException('Journalisation impossible');
            }

            $this->pdo->commit();
            return true;
        } catch (PDOException) {
            $this->pdo->rollBack();
            return false;
        }
    }
}
