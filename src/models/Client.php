<?php
require_once __DIR__ . '/../models/Utilisateur.php';

class Client extends Utilisateur
{
    private $adrMail;
    private $prenom;
    private $nom;

    function __construct(PDO $pdo, $adrMail = null, $prenom = null, $nom = null, $idUtilisateur = null, $mdp = null, $statut = null, $token = null, $tokenExpire = null, $dateCreation = null)
    {
        parent::__construct($pdo, $idUtilisateur, $mdp, $statut, $token, $tokenExpire, $dateCreation, 'client');
        $this->adrMail = $adrMail;
        $this->prenom = $prenom;
        $this->nom = $nom;
    }

    // GETTERS
    public function GetAdrMail()
    {
        return $this->adrMail;
    }
    public function GetPrenom()
    {
        return $this->prenom;
    }
    public function GetNom()
    {
        return $this->nom;
    }
    public function GetAdrMailMasque()
    {
        $adrMail = $this->adrMail;
        $positionArobase = mb_strpos($adrMail, '@');

        if ($positionArobase === false) {
            return str_repeat('*', mb_strlen($adrMail));
        }

        $partieLocale = mb_substr($adrMail, 0, $positionArobase);
        $domaine = mb_substr($adrMail, $positionArobase);

        return mb_substr($partieLocale, 0, 1) . str_repeat('*', max(mb_strlen($partieLocale) - 1, 1)) . $domaine;
    }

    // SETTERS
    public function SetAdrMail($adrMail)
    {
        $this->adrMail = $adrMail;
    }
    public function SetPrenom($prenom)
    {
        $this->prenom = $prenom;
    }
    public function SetNom($nom)
    {
        $this->nom = $nom;
    }

    // CREATE
    public function CreationClient()
    {
        try {
            $this->pdo->beginTransaction();

            if (!parent::CreationUtilisateur()) {
                $this->pdo->rollBack();
                return false;
            }

            $req = "INSERT INTO Client (id_utilisateur, adr_mail, prenom, nom) VALUES (:id_utilisateur, :adr_mail, :prenom, :nom)";
            $stmt = $this->pdo->prepare($req);
            $stmt->bindParam(':id_utilisateur', $this->idUtilisateur);
            $stmt->bindParam(':adr_mail', $this->adrMail);
            $stmt->bindParam(':prenom', $this->prenom);
            $stmt->bindParam(':nom', $this->nom);
            $stmt->execute();

            $this->pdo->commit();
            return true;
        } catch (PDOException) {
            $this->pdo->rollBack();
            return false;
        }
    }

    // READ
    // Récupère un client à partir de son adresse mail (page de connexion)
    public function RechercheClient($adrMail)
    {
        try {
            $req = "SELECT id_utilisateur, adr_mail, prenom, nom FROM Client WHERE adr_mail = :adr_mail";

            $stmt = $this->pdo->prepare($req);
            $stmt->bindValue(':adr_mail', $adrMail);
            $stmt->execute();

            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$row) {
                return false;
            }

            $this->adrMail = $row['adr_mail'];
            $this->prenom = $row['prenom'];
            $this->nom = $row['nom'];

            return parent::RechercheUtilisateur($row['id_utilisateur']);
        } catch (PDOException) {
            return false;
        }
    }

    public function RechercheClientParId($idUtilisateur)
    {
        try {
            $req = "SELECT id_utilisateur, adr_mail, prenom, nom FROM Client WHERE id_utilisateur = :id_utilisateur";

            $stmt = $this->pdo->prepare($req);
            $stmt->bindValue(':id_utilisateur', $idUtilisateur);
            $stmt->execute();

            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$row) {
                return false;
            }

            $this->adrMail = $row['adr_mail'];
            $this->prenom = $row['prenom'];
            $this->nom = $row['nom'];

            return parent::RechercheUtilisateur($row['id_utilisateur']);
        } catch (PDOException) {
            return false;
        }
    }

    public function ListeClients($recherche = '', $statut = '', $jours = 0)
    {
        try {
            $req = "SELECT c.id_utilisateur, c.adr_mail, c.prenom, c.nom, u.statut, u.date_creation FROM Client c JOIN Utilisateur u ON u.id_utilisateur = c.id_utilisateur
                WHERE (c.adr_mail LIKE :motif_mail OR c.prenom LIKE :motif_prenom OR c.nom LIKE :motif_nom)
                AND (:statut_vide = '' OR u.statut = :statut)
                AND u.date_creation >= :debut
                ORDER BY u.date_creation DESC";

            $s = '%' . addcslashes($recherche, '%_\\') . '%';

            $stmt = $this->pdo->prepare($req);
            $stmt->bindValue(':motif_mail', $s);
            $stmt->bindValue(':motif_prenom', $s);
            $stmt->bindValue(':motif_nom', $s);
            $stmt->bindValue(':statut_vide', $statut);
            $stmt->bindValue(':statut', $statut);
            $stmt->bindValue(':debut', $jours > 0 ? (new DateTime())->modify('-' . $jours . ' days')->format('Y-m-d H:i:s') : '1970-01-01 00:00:00');
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException) {
            return false;
        }
    }

    // UPDATE
    public function MajClient($idUtilisateur)
    {
        try {
            $this->pdo->beginTransaction();

            if (!parent::MajUtilisateur($idUtilisateur)) {
                $this->pdo->rollBack();
                return false;
            }

            $req = "UPDATE Client SET adr_mail = :adr_mail, prenom = :prenom, nom = :nom WHERE id_utilisateur = :id_utilisateur";
            $stmt = $this->pdo->prepare($req);
            $stmt->bindValue(':id_utilisateur', $idUtilisateur);
            $stmt->bindParam(':adr_mail', $this->adrMail);
            $stmt->bindParam(':prenom', $this->prenom);
            $stmt->bindParam(':nom', $this->nom);
            $stmt->execute();

            $this->pdo->commit();
            return true;
        } catch (PDOException) {
            $this->pdo->rollBack();
            return false;
        }
    }

    public function MajNomClient($idUtilisateur)
    {
        try {
            $req = "UPDATE Client SET prenom = :prenom, nom = :nom WHERE id_utilisateur = :id_utilisateur";

            $stmt = $this->pdo->prepare($req);
            $stmt->bindValue(':id_utilisateur', $idUtilisateur);
            $stmt->bindValue(':prenom', $this->prenom);
            $stmt->bindValue(':nom', $this->nom);

            return $stmt->execute();
        } catch (PDOException) {
            return false;
        }
    }

    public function MajStatutClient($idUtilisateur, $statut)
    {
        try {
            $req = "UPDATE Utilisateur u JOIN Client c ON c.id_utilisateur = u.id_utilisateur SET u.statut = :statut
                WHERE u.id_utilisateur = :id_utilisateur";

            $stmt = $this->pdo->prepare($req);
            $stmt->bindValue(':statut', $statut);
            $stmt->bindValue(':id_utilisateur', $idUtilisateur);

            return $stmt->execute();
        } catch (PDOException) {
            return false;
        }
    }
}
