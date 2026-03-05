<h1 class="h3 mb-3">Utilisateurs</h1>
<div class="table-responsive">
    <table class="table table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>Nom</th><th>Prénom</th><th>Téléphone</th><th>Email</th><th>Admin</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
            <tr>
                <td><?= htmlspecialchars($u['last_name']) ?></td>
                <td><?= htmlspecialchars($u['first_name']) ?></td>
                <td><?= htmlspecialchars($u['phone']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= ((int)$u['is_admin'] === 1) ? 'Oui' : 'Non' ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>