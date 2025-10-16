<?php

abstract class Vehicule 
{
    protected $demarrer = FALSE;
    protected $vitesse = 0;
    protected $vitesseMax;

    // On oblige les classes filles à définir les méthodes abstract
    abstract function decelerer($vitesse);
    abstract function accelerer($vitesse);

    // Fonction pour démarrer le véhicule
    public function demarrer() 
    {
        $this->demarrer = TRUE;
    }

    // Fonction pour éteindre le véhicule
    public function eteindre() 
    {
        $this->demarrer = FALSE;
    }

    // Vérifier si le véhicule est démarré
    public function estDemarre() 
    {
        return $this->demarrer;
    }

    // Vérifier si le véhicule est éteint
    public function estEteint() 
    {
        return !$this->demarrer;
    }

    // Obtenir la vitesse actuelle
    public function getVitesse() 
    {
        return $this->vitesse;
    }

    // Obtenir la vitesse maximale
    public function getVitesseMax() 
    {
        return $this->vitesseMax;
    }

    // Méthode magique toString pour afficher un véhicule
    public function __toString() 
    {
        $chaine = "Ceci est un véhicule <br/>";
        $chaine .= "---------------------- <br/>";
        return $chaine;
    }
}
// classe avion qui hérite de véhicule

    class Avion extends Vehicule
    {
        private $altitude = 0;
        private $vitesseMax = 900; // Vitesse maximale en km/h

        public function __construct()
        {
            // Initialisation si nécessaire
        }

        public function decelerer($vitesse)
        {
            if ($this->estEteint()) {
                echo "L'avion est éteint. Impossible de décélérer.<br/>";
                return;
            }
            if ($vitesse < 0) {
                echo "La vitesse de décélération doit être positive.<br/>";
                return;
            }
            $this->vitesse -= $vitesse;
            if ($this->vitesse < 0) {
                $this->vitesse = 0;
            }
            echo "L'avion décélère de $vitesse km/h. Vitesse actuelle : {$this->vitesse} km/h.<br/>";
        }

        public function accelerer($vitesse)
        {
            if ($this->estEteint()) {
                echo "L'avion est éteint. Impossible d'accélérer.<br/>";
                return;
            }
            if ($vitesse < 0) {
                echo "La vitesse d'accélération doit être positive.<br/>";
                return;
            }
            $this->vitesse += $vitesse;
            if ($this->vitesse > $this->vitesseMax) {
                $this->vitesse = $this->vitesseMax;
            }
            echo "L'avion accélère de $vitesse km/h. Vitesse actuelle : {$this->vitesse} km/h.<br/>";
        }

        public function monter($altitude)
        {
            if ($this->estEteint()) {
                echo "L'avion est éteint. Impossible de monter.<br/>";
                return;
            }
            if ($altitude < 0) {
                echo "L'altitude de montée doit être positive.<br/>";
                return;
            }
            $this->altitude += $altitude;
            echo "L'avion monte de $altitude mètres. Altitude actuelle : {$this->altitude} mètres.<br/>";
        }

        public function descendre($altitude)
        {
            if ($this->estEteint()) {
                echo "L'avion est éteint. Impossible de descendre.<br/>";
                return;
            }
            if ($altitude < 0) {
                echo "L'altitude de descente doit être positive.<br/>";
                return;
            }
            $this->altitude -= $altitude;
            if ($this->altitude < 0) {
                $this->altitude = 0;
            }
            echo "L'avion descend de $altitude mètres. Altitude actuelle : {$this->altitude} mètres.<br/>";
        }
    }
