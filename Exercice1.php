<?php
/**
 * Nom : Rouvroy
 * Prénom : Quentin
 * Fichier : exercice1.php
 * Date : 2025-10-16
 * Description : Gestion de la classe Voiture et de ses règles.
 */

abstract class Vehicule 
{
    protected $demarrer = FALSE;
    protected $vitesse = 0;
    protected $vitesseMax;

    // On oblige les classes filles à définir les méthodes abstracts
    abstract function demarrer();
    abstract function eteindre();
    abstract function decelerer($vitesse);
    abstract function accelerer($vitesse);

    // Méthode magique toString
    public function __toString()
    {
        $chaine = "Ceci est un véhicule <br/>";
        $chaine .= "---------------------- <br/>";
        return $chaine;
    }
}
// classe voiture qui hérite de véhicule
class Voiture extends Vehicule 
{
    private static $nombreVoiture = 0;
    // frein de stationnement : true = activé
    private $freinStationnement = false;

    public function __construct($vitesseMax)
    {
        $this->vitesseMax = $vitesseMax;
        self::$nombreVoiture++;
    }

    public function __destruct()
    {
        // décrémente si on détruit l'objet
        if (self::$nombreVoiture > 0) self::$nombreVoiture--;
    }

    public static function getNombreVoiture()
    {
        return self::$nombreVoiture;
    }

    // Helpers
    public function getVitesse() { return $this->vitesse; }
    public function getVitesseMax() { return $this->vitesseMax; }
    public function estDemarree() { return (bool)$this->demarrer; }
    public function isFreinStationnement() { return (bool)$this->freinStationnement; }

    public function demarrer()
    {
        $this->demarrer = TRUE;
    }

    // Active le frein de stationnement seulement si la voiture est à l'arrêt
    public function activerFreinStationnement()
    {
        if ($this->vitesse != 0) {
            throw new \RuntimeException("Impossible d'activer le frein de stationnement tant que la voiture n'est pas à l'arrêt.");
        }
        $this->freinStationnement = true;
    }

    // Désactive le frein de stationnement
    public function desserrerFreinStationnement()
    {
        $this->freinStationnement = false;
    }

    public function eteindre()
    {
        $this->demarrer = FALSE;
        $this->vitesse = 0;
    }

    public function decelerer($vitesse)
    {
        if ($vitesse <= 0) {
            throw new \InvalidArgumentException("La décélération doit être une valeur positive.");
        }
        // On ne peut pas ralentir de plus de 20 km/h en une seule fois
        $maxDecel = 20;
        $effectiveDecel = $vitesse;
        if ($effectiveDecel > $maxDecel) {
            $effectiveDecel = $maxDecel;
        }

        $this->vitesse -= $effectiveDecel;

        // Les vitesses négatives n'existent pas
        if ($this->vitesse < 0) {
            $this->vitesse = 0;
        }
    }

    public function accelerer($vitesse)
    {
        if ($vitesse <= 0) {
            throw new \InvalidArgumentException("L'accélération doit être une valeur positive.");
        }
        // Si le frein de stationnement est activé, on ne peut pas accélérer
        if ($this->freinStationnement) {
            throw new \RuntimeException("Le frein de stationnement est activé : impossible d'accélérer.");
        }

        // Si la voiture n'est pas démarrée, on ne peut pas accélérer
        if (!$this->demarrer) {
            throw new \RuntimeException("La voiture n'est pas démarrée : impossible d'accélérer.");
        }

        // Règle spéciale : si la vitesse courante est 0, on peut monter au maximum à 10 km/h
        if ($this->vitesse == 0) {
            $vitesseMaxAutorisee = 10;
        } else {
            // sinon, on ne peut pas augmenter de plus de 30% en une fois
            $vitesseMaxAutorisee = $this->vitesse * 1.3;
        }

        $nouvelleVitesse = $this->vitesse + $vitesse;

        // Appliquer la limite autorisée
        if ($nouvelleVitesse > $vitesseMaxAutorisee) {
            $nouvelleVitesse = $vitesseMaxAutorisee;
        }

        // Ne pas dépasser la vitesse max du véhicule
        if ($nouvelleVitesse > $this->vitesseMax) {
            $nouvelleVitesse = $this->vitesseMax;
        }

        // Arrondir à 2 décimales pour l'affichage propre
        $this->vitesse = round($nouvelleVitesse, 2);
    }

    // Override toString to show voiture details
    public function __toString()
    {
        $chaine = "Voiture: ";
        $chaine .= ($this->demarrer) ? "démarrée" : "à l'arrêt";
        $chaine .= " - Vitesse actuelle: " . $this->vitesse . " km/h";
        $chaine .= " - Vitesse max: " . $this->vitesseMax . " km/h<br/>";
        $chaine .= "Frein de stationnement: " . ($this->freinStationnement ? "activé" : "désactivé") . "<br/>";
        return $chaine;
    }
}

try {
    $veh1 = new Voiture(110);
    $veh1->demarrer();
    $veh1->accelerer(40);
    echo $veh1;
    $veh1->accelerer(40);
    echo $veh1;
    $veh1->accelerer(12);
    $veh1->accelerer(40);
    echo $veh1;
    $veh1->accelerer(40);
    $veh1->decelerer(120);
    echo $veh1;

    $veh2 = new Voiture(180);
    echo $veh2;

    echo "############################ <br/>";
    echo "Nombre de voiture instanciée : " . Voiture::getNombreVoiture() . "<br/>";

    // --- Démonstration du frein de stationnement ---
    echo "<br/>--- Démonstration frein de stationnement ---<br/>";
    // Tentative d'activer en roulant -> exception attendue
    echo "Tentative d'activer le frein en roulant : ";
    try {
        $veh1->activerFreinStationnement();
    } catch (\Throwable $e) {
        echo "Attendu: " . htmlspecialchars($e->getMessage()) . "<br/>";
    }
    echo $veh1;

    // Ralentir à l'arrêt
    $veh1->decelerer(200);
    echo "Après décélération: ";
    echo $veh1;

    echo "Activation du frein (maintenant à 0) : ";
    $veh1->activerFreinStationnement();
    echo $veh1;

    echo "Tentative d'accélérer avec frein activé : ";
    try {
        $veh1->accelerer(10);
    } catch (\Throwable $e) {
        echo "Attendu: " . htmlspecialchars($e->getMessage()) . "<br/>";
    }
    echo $veh1;
} catch (\Throwable $e) {
    echo "Erreur: " . htmlspecialchars($e->getMessage()) . "<br/>";
}
