<?php

require_once 'model/PrimeModel.php';
require_once 'model/EmployeModel.php';

class PrimeController {
    private PrimeModel $model;
    private EmployeModel $empModel;

    public function __construct(PDO $pdo) {
        $this->model = new PrimeModel($pdo);
        $this->empModel = new EmployeModel($pdo);
    }

    public function displayPrimes() {
        if (isset($_POST['create_prime'])) {
            $this->model->create($_POST['montant'], sanitize($_POST['description']));
            header("Location: /webapp-board/primes");
            exit;
        }

        if (isset($_POST['assign_prime'])) {
            $this->model->assign($_POST['employe_id'], $_POST['prime_id']);
            header("Location: /webapp-board/primes");
            exit;
        }

        if (isset($_GET['delete_prime'])) {
            $this->model->delete((int)$_GET['delete_prime']);
            header("Location: /webapp-board/primes");
            exit;
        }

        $primes = $this->model->readPrimes();
        $employes = $this->empModel->readAll();
        $title = "Gestion des Primes";
        include './view/header.php';
        include './view/view_primes.php';
        include './view/footer.php';
    }
}