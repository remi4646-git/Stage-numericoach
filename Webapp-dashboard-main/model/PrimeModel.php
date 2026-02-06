<?php
// webapp-board/Model/PrimeModel.php
class PrimeModel {
    private PDO $bdd;

    public function __construct(PDO $bdd) {
        $this->bdd = $bdd;
    }

    public function readAll(): array {
        return $this->bdd->query("SELECT * FROM primes ORDER BY montant DESC")->fetchAll();
    }

    public function create(float $montant, string $description): void {
        $stmt = $this->bdd->prepare("INSERT INTO primes (montant, description) VALUES (?, ?)");
        $stmt->execute([$montant, $description]);
    }

    public function assignToEmploye(int $empId, int $primeId): void {
        $stmt = $this->bdd->prepare("INSERT INTO employe_prime (employe_id, prime_id) VALUES (?, ?)");
        $stmt->execute([$empId, $primeId]);
    }

    public function delete(int $id): void {
        $stmt = $this->bdd->prepare("DELETE FROM primes WHERE id_primes = ?");
        $stmt->execute([$id]);
    }
public function readPrimes(): array {
        $sql = "SELECT id_primes, montant, description FROM primes ORDER BY id_primes ASC";
        $stmt = $this->bdd->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function assign(int $empId, int $primeId): void {
    $this->assignToEmploye($empId, $primeId);
}
} 
 
