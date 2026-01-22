<?php
$path_prefix = '../';
include '../includes/header.php';
require_once('../config/db_config.php');

try {

    $stmt = $pdo-> query("SELECT * FROM users");
    $users = $stmt-> fetchAll(PDO :: FETCH_ASSOC);
} catch (PDOException $e){
    echo "Erro fetching users: " . $e->getMessage();
    exit;
}
?>

<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">Liste des Utilisateurs</h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Prénom</th>
                                    <th>Pseudo</th>
                                    <th>Poste</th>
                                    <th>Ministère</th>
                                    <th>État</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($users)): ?>
                                    <?php foreach ($users as $user): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($user['nom']); ?></td>
                                            <td><?php echo htmlspecialchars($user['prenom']); ?></td>
                                            <td><?php echo htmlspecialchars($user['pseudo']); ?></td>
                                            <td><?php echo htmlspecialchars($user['poste']); ?></td>
                                            <td><?php echo htmlspecialchars($user['ministere']); ?></td>
                                            <td><?php echo htmlspecialchars($user['etat']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center">Aucun utilisateur trouvé.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo $path_prefix;?>assets/js/bootstrap.bundle.min.js"></script>
</body>