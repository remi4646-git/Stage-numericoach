<div class="container-fluid px-4">
    <h1 class="mt-4">Gestion des Employés</h1>
    <div class="card mb-4">
        <div class="card-header">Ajouter un employé</div>
        <div class="card-body">
            <form method="POST" class="row g-3">
                <div class="col-md-4"><input type="text" name="nom" class="form-control" placeholder="Nom" required></div>
                <div class="col-md-4"><input type="text" name="prenom" class="form-control" placeholder="Prénom" required></div>
                <div class="col-md-4"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
                <div class="col-12"><button type="submit" name="addEmploye" class="btn btn-primary">Ajouter</button></div>
            </form>
        </div>
    </div>
    <table class="table">
        <thead><tr><th>Nom</th><th>Prénom</th><th>Email</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($employes as $e): ?>
            <tr>
                <td><?= htmlspecialchars($e['nom']) ?></td>
                <td><?= htmlspecialchars($e['prenom']) ?></td>
                <td><?= htmlspecialchars($e['email']) ?></td>
                <td><a href="?delete=<?= $e['id_employes'] ?>" class="btn btn-danger btn-sm">Supprimer</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>