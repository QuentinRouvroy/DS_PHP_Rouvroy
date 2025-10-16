
<?php
/**
 * Nom : Rouvroy
 * Prénom : Quentin
 * Fichier : exercice2.php
 * Date : 2025-10-16
 * Description : Gestion de la classe avion et de ses règles.
 */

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

// ------------------------
// Classe Avion
// ------------------------
class Avion extends Vehicule
{
    // constantes globales
    private const PLAFOND_MAX_GLOBAL = 40000; // mètres
    private const VITESSE_MAX_GLOBAL = 2000;  // km/h

    // état
    private $altitude = 0;          // mètres
    private $plafond;               // mètres (<= PLAFOND_MAX_GLOBAL)
    private $trainSorti = true;     // au sol, train sorti par défaut

    public function __construct(int $vitesseMax, int $plafond)
    {
        // borne les paramètres par les maxima globaux
        $this->vitesseMax = min($vitesseMax, self::VITESSE_MAX_GLOBAL);
        $this->plafond    = min($plafond, self::PLAFOND_MAX_GLOBAL);
    }

    // Accesseurs utiles
    public function getAltitude(): int { return $this->altitude; }
    public function getPlafond(): int { return $this->plafond; }
    public function isTrainSorti(): bool { return $this->trainSorti; }

    // Contrainte d'accélération/décélération spécifiques avion
    // Ici on applique simplement la borne vitesse [0, vitesseMax]
    public function accelerer($vitesse)
    {
        if ($this->estEteint()) {
            throw new \RuntimeException("Impossible d'accélérer : avion éteint");
        }
        $nouvelle = $this->vitesse + (int)$vitesse;
        if ($nouvelle > $this->vitesseMax) $nouvelle = $this->vitesseMax;
        if ($nouvelle < 0) $nouvelle = 0;
        $this->vitesse = $nouvelle;
    }

    public function decelerer($vitesse)
    {
        $nouvelle = $this->vitesse - (int)$vitesse;
        if ($nouvelle < 0) $nouvelle = 0;
        $this->vitesse = $nouvelle;
    }

    // Décoller: nécessite vitesse >= 120 km/h; passage direct à 100 m
    public function decoller(): void
    {
        if ($this->altitude > 0) {
            throw new \RuntimeException("Déjà en vol");
        }
        if ($this->vitesse < 120) {
            throw new \RuntimeException("Décollage impossible : vitesse insuffisante (<120 km/h)");
        }
        $this->altitude = 100; // prise d'altitude immédiate
    }

    // Atterrir: train sorti, vitesse entre 80 et 110, altitude entre 50 et 150
    public function atterrir(): void
    {
        if ($this->altitude == 0) {
            throw new \RuntimeException("Déjà au sol");
        }
        if (!$this->trainSorti) {
            throw new \RuntimeException("Atterrissage impossible : train rentré");
        }
        if ($this->vitesse < 80 || $this->vitesse > 110) {
            throw new \RuntimeException("Atterrissage impossible : vitesse hors plage [80,110] km/h");
        }
        if ($this->altitude < 50 || $this->altitude > 150) {
            throw new \RuntimeException("Atterrissage impossible : altitude hors plage [50,150] m");
        }
        // si tout est OK, on est posé
        $this->altitude = 0;
        $this->vitesse = 0;
    }

    // Pré-vérification d'atterrissage (sans lever d'exception)
    // Retourne [ok=>bool, raisons=>array]
    public function peutAtterrir(): array
    {
        $raisons = [];
        if ($this->altitude == 0) { $raisons[] = "Déjà au sol"; }
        if (!$this->trainSorti) { $raisons[] = "Train rentré"; }
        if ($this->vitesse < 80 || $this->vitesse > 110) { $raisons[] = "Vitesse hors plage [80,110]"; }
        if ($this->altitude < 50 || $this->altitude > 150) { $raisons[] = "Altitude hors plage [50,150]"; }
        return [ 'ok' => count($raisons) === 0, 'raisons' => $raisons ];
    }

    // Monter: interdit si pas décollé; au-dessus de 300 m, le train doit être rentré
    public function prendreAltitude(int $delta): void
    {
        if ($this->altitude == 0) {
            throw new \RuntimeException("Impossible de monter : l'avion n'a pas décollé");
        }
        if ($delta <= 0) return;
        $cible = $this->altitude + $delta;
        if ($cible > $this->plafond) {
            $cible = $this->plafond;
        }
        if ($cible > 300 && $this->trainSorti) {
            throw new \RuntimeException("Impossible de prendre de l'altitude au-dessus de 300 m avec le train sorti");
        }
        $this->altitude = $cible;
    }

    // Descendre: interdit si pas décollé; jamais sous 0
    public function perdreAltitude(int $delta): void
    {
        if ($this->altitude == 0) {
            throw new \RuntimeException("Impossible de descendre : l'avion n'a pas décollé");
        }
        if ($delta <= 0) return;
        $cible = $this->altitude - $delta;
        if ($cible < 0) $cible = 0;
        $this->altitude = $cible;
    }

    // Gestion du train d'atterrissage
    public function sortirTrain(): void { $this->trainSorti = true; }
    public function rentrerTrain(): void { $this->trainSorti = false; }

    public function __toString()
    {
        $chaine  = "Avion: ";
        $chaine .= $this->estDemarre() ? "démarré" : "éteint";
        $chaine .= " - Vitesse: " . $this->vitesse . " km/h";
        $chaine .= " - Altitude: " . $this->altitude . " m";
        $chaine .= " - Plafond: " . $this->plafond . " m";
        $chaine .= " - VMax: " . $this->vitesseMax . " km/h";
        $chaine .= " - Train: " . ($this->trainSorti ? "sorti" : "rentré") . "<br/>";
        return $chaine;
    }
}

// ------------------------
// Démo rapide
// ------------------------
try {
    $a320 = new Avion(950, 12000);
    $a320->demarrer();
    $a320->accelerer(130);
    $a320->decoller();
    echo $a320;
    // on monte avec train sorti jusqu'à 250 m OK
    $a320->prendreAltitude(150); // 100 -> 250
    echo $a320;
    // Au-dessus de 300 m, il faut rentrer le train
    // ceci va lever une exception si on tente de dépasser 300 avec train sorti
    try {
        $a320->prendreAltitude(200); // 250 -> 450, train encore sorti => exception
    } catch (\Throwable $e) {
        echo "Attendu: " . $e->getMessage() . "<br/>";
    }
    $a320->rentrerTrain();
    $a320->prendreAltitude(200); // 250 -> 450 OK
    echo $a320;

    // Préparer l'atterrissage: descendre vers ~100 m, ajuster vitesse [80,110], sortir train
    $a320->perdreAltitude(350); // 450 -> 100
    $a320->sortirTrain();
    $a320->decelerer(30); // ajuster vitesse
    $a320->accelerer(0); // noop
    // assertions basiques
    if ($a320->getVitesse() < 80) { $a320->accelerer(80 - $a320->getVitesse()); }
    if ($a320->getVitesse() > 110) { $a320->decelerer($a320->getVitesse() - 110); }
    // Affiche les préconditions avant atterrissage
    echo "Pré-atterrissage: V=".$a320->getVitesse()." km/h, Alt=".$a320->getAltitude()." m, Train=".($a320->isTrainSorti()?"sorti":"rentré")."<br/>";
    echo $a320;
    // Utiliser la pré-vérification
    $check = $a320->peutAtterrir();
    if (!$check['ok']) {
        echo 'Pré-vérif atterrissage KO: '.htmlspecialchars(implode(', ', $check['raisons']))."<br/>";
    }
    $a320->atterrir();
    echo $a320;
} catch (\Throwable $e) {
    echo "Erreur: " . htmlspecialchars($e->getMessage()) . "<br/>";
}
