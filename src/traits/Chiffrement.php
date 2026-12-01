<?php
require_once __DIR__ . '/../conf/env.php';

trait Chiffrement
{
    // hasher -> sallage + poivrage    
    public function Hasher($mdp)
    {
        $poivre = $_ENV['APP_CLEF'] ?? '';
        $sel = password_hash($mdp . $poivre, PASSWORD_DEFAULT);
        return $sel;
    }

    public function MdpVerif($mdp)
    {
        return $this->Verifier($mdp, $this->mdp);
    }

    // Vérifie une valeur saisie contre un hash stocké (mdp, code PIN, etc.)
    public function Verifier($valeurSaisie, $hashStocke)
    {
        $poivre = $_ENV['APP_CLEF'] ?? '';
        return $hashStocke !== null && password_verify($valeurSaisie . $poivre, $hashStocke);
    }
}