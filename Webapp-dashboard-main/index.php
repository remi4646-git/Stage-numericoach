 <?php

 // Report all PHP errors
error_reporting(-1);
session_start();

require_once './utils/functions.php';
require_once './config.php';
// On charge les définitions de classes UNE SEULE FOIS ici
require_once './Controller/DashboardController.php';
require_once './Controller/EmployeController.php'; // Assurez-vous qu'ils existent
require_once './Controller/PrimeController.php';

$url = parse_url($_SERVER['REQUEST_URI']);
$path = $url['path'] ?? "/webapp-board/";
echo "Path détecté : '" . $path . "'"; // Ajoutez ceci temporairement

switch($path){
    case "/webapp-board/" :
    case "/webapp-board/dashboard" :
        
        $ctrl = new DashboardController($pdo);
        $ctrl->displayDashboard();
        break;

    case "/webapp-board/employes" :
        $ctrl = new EmployeController($pdo);
        $ctrl->displayEmployes();
        break;

    case "/webapp-board/primes" :
        $ctrl = new PrimeController($pdo);
        $ctrl->displayPrimes();
        break;

    default :
        http_response_code(404);
        echo "<h1>Erreur 404 : Page introuvable</h1>";
        break;
} 