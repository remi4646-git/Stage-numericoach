<?php
// // webapp-board/Controller/DashboardController.php

// class DashboardController {
//     private PDO $pdo;
    

//     public function __construct(PDO $pdo) {
//         $this->pdo = $pdo;
//     }

//     public function displayDashboard(): void {
//         $title = "Tableau de Bord RH";
        
//         // Extraction des données pour le tableau
//         $stmt = $this->pdo->query("SELECT nom, prenom, email, montant, description, date_attribution FROM v_dashboard_rh");
//         $data = $stmt->fetchAll();
    
//         include './view/header.php';
//         include './view/view_dashboard.php';
//         include './view/footer.php';
//     }
// }



class DashboardController {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function displayDashboard(): void {
        $title = "Tableau de Bord RH";
        
        try {
            $stmt = $this->pdo->query("SELECT nom, prenom, email, montant, description, date_attribution FROM v_dashboard_rh");
            $data = $stmt->fetchAll();
        } catch (PDOException $e) {
            die("Erreur SQL : " . $e->getMessage());
        }

        // Vérifiez que ces chemins sont corrects par rapport à index.php
        include './view/header.php';
        include './view/view_dashboard.php';
        include './view/footer.php';
    }
}
