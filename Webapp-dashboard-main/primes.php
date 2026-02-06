<?php
require_once 'config.php';

// 1. Création d'une prime
if (isset($_POST['create_prime'])) {
    $stmt = $pdo->prepare("INSERT INTO primes (montant, description) VALUES (?,?)");
    $stmt->execute([$_POST['montant'], $_POST['description']]);
    header("Location: primes.php"); // Redirection pour éviter le repost
    exit;
}

// 2. Attribution d'une prime à un employé
if (isset($_POST['assign_prime'])) {
    try {
        $stmt = $pdo->prepare("INSERT INTO employe_prime (employe_id, prime_id) VALUES (?,?)");
        $stmt->execute([$_POST['employe_id'], $_POST['prime_id']]);
        echo "Prime attribuée !";
    } catch (PDOException $e) {
        echo "Erreur SQL : " . $e->getMessage();
    }
}

// 3. Suppression d'une prime
if (isset($_GET['delete_prime'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM primes WHERE id_primes = ?");
        $stmt->execute([$_GET['delete_prime']]);
        header("Location: primes.php"); 
        exit;
    } catch (PDOException $e) {
        echo "Erreur SQL : " . $e->getMessage();
    }
}

// Récupération des données
$employes = $pdo->query("SELECT * FROM employes ORDER BY nom ASC")->fetchAll();
$primes = $pdo->query("SELECT * FROM primes ORDER BY montant DESC")->fetchAll();
?>

<div class="container-fluid px-4">


    <!-- Lien pour revenir à l'accueil -->
    <div class="mb-3">
        <a href="index.php" class="btn btn-primary">&larr; Retour à l'accueil</a>
    </div>

    
    <h1 class="mt-4">Gestion des Primes</h1>
    
    <div class="row">
        <!-- Créer une prime -->
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">1. Créer une Prime</div>
                <div class="card-body">
                    <form method="POST">
                        <input type="number" name="montant" class="form-control mb-2" placeholder="Montant €" required>
                        <input type="text" name="description" class="form-control mb-2" placeholder="Description">
                        <button type="submit" name="create_prime" class="btn btn-success">Créer</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Attribuer une prime -->
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">2. Attribuer à un Employé</div>
                <div class="card-body">
                    <form method="POST">
                        <select name="employe_id" class="form-select mb-2">
                            <?php foreach($employes as $e): ?>
                                <option value="<?= $e['id_employes'] ?>"><?= $e['nom']." ".$e['prenom'] ?></option>
                            <?php endforeach; ?>
                        </select>
                        <select name="prime_id" class="form-select mb-2">
                            <?php foreach($primes as $p): ?>
                                <option value="<?= $p['id_primes'] ?>"><?= $p['montant'] ?>€ - <?= $p['description'] ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" name="assign_prime" class="btn btn-warning">Attribuer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des primes avec option supprimer -->
    <div class="card mb-4">
        <div class="card-header">Primes existantes</div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Montant</th>
                        <th>Description</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($primes as $p): ?>
                    <tr>
                        <td><?= htmlspecialchars($p['montant']) ?>€</td>
                        <td><?= htmlspecialchars($p['description']) ?></td>
                        <td>
                            <a href="?delete_prime=<?= $p['id_primes'] ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Supprimer cette prime ?')">
                               Supprimer
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
