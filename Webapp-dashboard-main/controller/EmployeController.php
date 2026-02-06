<?php


class EmployeController {
    private EmployeModel $model;

    public function __construct(PDO $pdo) {
        $this->model = new EmployeModel($pdo);
    }

    public function displayEmployes() {
        if (isset($_POST['addEmploye'])) {
            $this->model->create(sanitize($_POST['nom']), sanitize($_POST['prenom']), sanitize($_POST['email']));
            header("Location: /webapp-board/employes");
            exit;
        }

        if (isset($_GET['delete'])) {
            $this->model->delete((int)$_GET['delete']);
            header("Location: /webapp-board/employes");
            exit;
        }

        $employes = $this->model->readAll();
        $title = "Gestion Employés";
        include './view/header.php';
        include './view/view_employe.php';
        include './view/footer.php';
    }
}