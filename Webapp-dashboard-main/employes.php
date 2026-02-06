<?php
require_once 'config.php';

// SUPPRESSION
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM employes WHERE id_employes = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: employes.php");
    exit;
}

// AJOUT
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!empty($_POST['nom']) && !empty($_POST['prenom']) && !empty($_POST['email'])) {

        $stmt = $pdo->prepare(
            "INSERT INTO employes (nom, prenom, email) VALUES (?, ?, ?)"
        );

        $stmt->execute([
            htmlspecialchars($_POST['nom']),
            htmlspecialchars($_POST['prenom']),
            htmlspecialchars($_POST['email'])
        ]);

        header("Location: employes.php");
        
    }
}

$employes = $pdo->query("SELECT * FROM employes ORDER BY nom")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des employés</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container-fluid px-4">
    <h1 class="mt-4">Gestion des Employés</h1>

    <div class="card mb-4">
        <div class="card-header">Ajouter un employé</div>
        <div class="card-body">
            <form method="POST" class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="nom" class="form-control" placeholder="Nom" required>
                </div>
                <div class="col-md-4">
                    <input type="text" name="prenom" class="form-control" placeholder="Prénom" required>
                </div>
                <div class="col-md-4">
                    <input type="email" name="email" class="form-control" placeholder="Email" required>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Ajouter</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($employes as $e): ?>
                        <tr>
                            <td><?= htmlspecialchars($e['nom']) ?></td>
                            <td><?= htmlspecialchars($e['prenom']) ?></td>
                            <td><?= htmlspecialchars($e['email']) ?></td>
                            <td>
                                <a href="?delete=<?= $e['id_employes'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Supprimer ?')">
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

</body>
</html>
