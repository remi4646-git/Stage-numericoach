<?php
class EmployeModel {
    private PDO $bdd;

    public function __construct(PDO $bdd) {
        $this->bdd = $bdd;
    }

    public function readAll() {
        return $this->bdd->query("SELECT * FROM employes ORDER BY nom ASC")->fetchAll();
    }

    public function create($nom, $prenom, $email) {
        $stmt = $this->bdd->prepare("INSERT INTO employes (nom, prenom, email) VALUES (?, ?, ?)");
        $stmt->execute([$nom, $prenom, $email]);
    }

    public function delete($id) {
        $stmt = $this->bdd->prepare("DELETE FROM employes WHERE id_employes = ?");
        $stmt->execute([$id]);
    }
}