<?php
require_once __DIR__ . '/../traits/Generateur.php';

class Gerer
{
    use Generateur;

    private $pdo;
    private $idGerer;
    private $idUtilisateur;
    private $idProduit;
    private $typeAction;
    private $dateHeure;

    function __construct(PDO $pdo, $idUtilisateur = null, $idProduit = null, $typeAction = null, $dateHeure = null)
    {
        $this->pdo = $pdo;
        $this->idUtilisateur = $idUtilisateur;
        $this->idProduit = $idProduit;
        $this->typeAction = $typeAction;
        $this->dateHeure = $dateHeure;
    }

    // CREATE
    public function Enregistrer()
    {
        try {
            $req = "INSERT INTO Gerer (id_gerer, id_utilisateur, id_produit, type_action, date_heure)
                VALUES (:id_gerer, :id_utilisateur, :id_produit, :type_action, :date_heure)";

            $this->idGerer = $this->GenerationId();

            $stmt = $this->pdo->prepare($req);
            $stmt->bindParam(':id_gerer', $this->idGerer);
            $stmt->bindParam(':id_utilisateur', $this->idUtilisateur);
            $stmt->bindParam(':id_produit', $this->idProduit);
            $stmt->bindParam(':type_action', $this->typeAction);
            $stmt->bindParam(':date_heure', $this->dateHeure);

            return $stmt->execute();
        } catch (PDOException) {
            return false;
        }
    }
}
