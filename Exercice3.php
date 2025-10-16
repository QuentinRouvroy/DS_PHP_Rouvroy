<?php 
/**
 * Nom : Rouvroy
 * Prénom : Quentin
 * Fichier : Exercice3.php
 * Date : 2025-10-16
 * Description : ORM simple (Avion + Manager) dans un seul fichier.
 */
class Avion
{
	private ?int $id = null;              // PK en base
	private string $nom = '';
	private string $pays = '';
	private int $annee_service = 0;
	private string $constructeur = '';

	public function __construct(array $data = [])
	{
		if (!empty($data)) {
			$this->hydrate($data);
		}
	}

	// Remplit l'objet via un tableau associatif (issus de la DB ou d'un formulaire)
	public function hydrate(array $data): void
	{
		$map = [
			'id' => 'setId',
			'nom' => 'setNom',
			'pays' => 'setPays',
			'annee_service' => 'setAnneeService',
			'constructeur' => 'setConstructeur',
		];
		foreach ($map as $key => $setter) {
			if (array_key_exists($key, $data)) {
				$this->$setter($data[$key]);
			}
		}
	}

	// Getters
	public function getId(): ?int { return $this->id; }
	public function getNom(): string { return $this->nom; }
	public function getPays(): string { return $this->pays; }
	public function getAnneeService(): int { return $this->annee_service; }
	public function getConstructeur(): string { return $this->constructeur; }

	// Setters (retourne $this pour chaînage)
	public function setId($id): self { $this->id = ($id === null || $id === '') ? null : (int)$id; return $this; }
	public function setNom(string $nom): self { $this->nom = trim($nom); return $this; }
	public function setPays(string $pays): self { $this->pays = trim($pays); return $this; }
	public function setAnneeService($annee): self { $this->annee_service = (int)$annee; return $this; }
	public function setConstructeur(string $constructeur): self { $this->constructeur = trim($constructeur); return $this; }

	public function __toString(): string
	{
		return sprintf(
			'Avion #%s: %s (%s, %d) - %s',
			$this->id ?? '∅',
			$this->nom,
			$this->pays,
			$this->annee_service,
			$this->constructeur
		);
	}

	// Validation simple des champs métier
	public function validate(): void
	{
		$errors = [];
		if ($this->nom === '') $errors[] = 'nom requis';
		if ($this->pays === '') $errors[] = 'pays requis';
		if ($this->annee_service <= 0) $errors[] = 'annee_service doit être > 0';
		if ($this->constructeur === '') $errors[] = 'constructeur requis';
		if ($errors) {
			throw new \InvalidArgumentException('Avion invalide: '.implode(', ', $errors));
		}
	}
}

// ==================================
// Manager DAO (CRUD via PDO) Avion
// ==================================
class ManagerAvion
{
	private \PDO $pdo;

	public function __construct(\PDO $pdo)
	{
		$this->pdo = $pdo;
		$this->pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
		$this->pdo->setAttribute(\PDO::ATTR_DEFAULT_FETCH_MODE, \PDO::FETCH_ASSOC);
	}

	public function insert(Avion $a): Avion
	{
		$a->validate();
		$sql = 'INSERT INTO avions (nom, pays, annee_service, constructeur) VALUES (:nom, :pays, :annee_service, :constructeur)';
		$stmt = $this->pdo->prepare($sql);
		$stmt->execute([
			':nom' => $a->getNom(),
			':pays' => $a->getPays(),
			':annee_service' => $a->getAnneeService(),
			':constructeur' => $a->getConstructeur(),
		]);
		$a->setId((int)$this->pdo->lastInsertId());
		return $a;
	}

	public function update(Avion $a): Avion
	{
		if ($a->getId() === null) {
			throw new \InvalidArgumentException('Impossible de mettre à jour un Avion sans id');
		}
		$a->validate();
		$sql = 'UPDATE avions SET nom = :nom, pays = :pays, annee_service = :annee_service, constructeur = :constructeur WHERE id = :id';
		$stmt = $this->pdo->prepare($sql);
		$stmt->execute([
			':id' => $a->getId(),
			':nom' => $a->getNom(),
			':pays' => $a->getPays(),
			':annee_service' => $a->getAnneeService(),
			':constructeur' => $a->getConstructeur(),
		]);
		return $a;
	}

	public function deleteById(int $id): void
	{
		$stmt = $this->pdo->prepare('DELETE FROM avions WHERE id = :id');
		$stmt->execute([':id' => $id]);
	}

	public function findById(int $id): ?Avion
	{
		$stmt = $this->pdo->prepare('SELECT * FROM avions WHERE id = :id');
		$stmt->execute([':id' => $id]);
		$row = $stmt->fetch();
		return $row ? new Avion($row) : null;
	}

	public function findAll(): array
	{
		$rows = $this->pdo->query('SELECT * FROM avions ORDER BY id ASC')->fetchAll();
		return array_map(fn($r) => new Avion($r), $rows);
	}
}

// =========================
// Démo rapide (console/web)
// =========================
echo "<h3>Démo entité Avion (sans DB)</h3>";
$a1 = new Avion([
	'nom' => 'F4U Corsair',
	'pays' => 'États-Unis',
	'annee_service' => 1943,
	'constructeur' => 'Chance Vought Aircraft Division',
]);
$a2 = new Avion();
$a2->setNom('Spitfire')
   ->setPays('Royaume-Uni')
   ->setAnneeService(1938)
   ->setConstructeur('Supermarine');
echo $a1 . '<br/>';
echo $a2 . '<br/>';

// Démo DB (optionnelle): activez en mettant $USE_DB = true et en adaptant le DSN/identifiants
$USE_DB = false; // passez à true si votre base est prête
if ($USE_DB) {
	echo "<h3>Démo ManagerAvion (avec DB)</h3>";
	try {
		// Adaptez à votre environnement WAMP/phpMyAdmin
	// Base de données fournie par l'utilisateur
	$dsn = 'mysql:host=localhost;dbname=aviation_db;charset=utf8mb4';
		$user = 'root';
		$pass = '';
		$pdo = new \PDO($dsn, $user, $pass);
		$manager = new ManagerAvion($pdo);

		// insert
		$a1 = $manager->insert($a1);
		$a2 = $manager->insert($a2);
		echo 'Insérés: ' . $a1 . '<br/>';
		echo 'Insérés: ' . $a2 . '<br/>';

		// update exemple
		$a2->setConstructeur('Vickers-Armstrongs');
		$manager->update($a2);
		echo 'Après update: ' . $manager->findById($a2->getId()) . '<br/>';

		// list all
		foreach ($manager->findAll() as $av) {
			echo $av . '<br/>';
		}

		// delete exemple
		// $manager->deleteById($a1->getId());

	} catch (\Throwable $e) {
		echo '<strong>DB non disponible:</strong> ' . htmlspecialchars($e->getMessage()) . '<br/>';
	}
} else {
	echo '<em>(DB désactivée: mettez $USE_DB = true et adaptez le DSN pour tester la persistance)</em><br/>';
}

?>