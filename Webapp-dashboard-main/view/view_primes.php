<div class="container-fluid px-4">
    <h1 class="mt-4">Primes</h1>
    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">Créer Prime</div>
                <div class="card-body">
                    <form method="POST">
                        <input type="number" name="montant" class="form-control mb-2" required>
                        <input type="text" name="description" class="form-control mb-2">
                        <button type="submit" name="create_prime" class="btn btn-success">Créer</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">Attribuer Prime</div>
                <div class="card-body">
                    <form method="POST">
                        <select name="employe_id" class="form-select mb-2">
                            <?php foreach($employes as $e): ?>
                                <option value="<?= $e['id_employes'] ?>"><?= $e['nom'] ?></option>
                            <?php endforeach; ?>
                        </select>
                        <select name="prime_id" class="form-select mb-2">
                            <?php foreach($primes as $p): ?>
                                <option value="<?= $p['id_primes'] ?>"><?= $p['montant'] ?>€</option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" name="assign_prime" class="btn btn-warning">Attribuer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>