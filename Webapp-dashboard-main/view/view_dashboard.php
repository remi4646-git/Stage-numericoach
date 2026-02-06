<div class="container-fluid px-4">
    <h1 class="mt-4">Dashboard RH</h1>
    <div class="card mb-4">
        <div class="card-body">
            <table class="table" id="datatablesSimple">
                <thead>
                    <tr><th>Nom</th><th>Prénom</th><th>Email</th><th>Montant</th><th>Description</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($data as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nom']) ?></td>
                        <td><?= htmlspecialchars($row['prenom']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= $row['montant'] ? $row['montant'].' €' : 'N/A' ?></td>
                        <td><?= htmlspecialchars($row['description'] ?? '-') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>