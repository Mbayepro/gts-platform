<?php
require_once '../config.php';
require_once '../includes/database.php';
require_once 'includes/header.php';

$page_title = 'Gestion des Utilisateurs - GTS';
$message = '';
$erreur = '';

$pdo = getDB();

// Traitement des actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'modifier') {
        $id = intval($_POST['id'] ?? 0);
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');
        $role = $_POST['role'] ?? 'eleve';
        $statut = $_POST['statut'] ?? 'actif';
        
        if (empty($nom) || empty($prenom) || empty($email)) {
            $erreur = 'Veuillez remplir tous les champs obligatoires';
        } else {
            // Vérifier si l'email existe déjà pour un autre utilisateur
            $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ? AND id != ?");
            $stmt->execute([$email, $id]);
            if ($stmt->fetch()) {
                $erreur = 'Cet email est déjà utilisé';
            } else {
                $stmt = $pdo->prepare("UPDATE utilisateurs SET nom = ?, prenom = ?, email = ?, telephone = ?, role = ?, statut = ? WHERE id = ?");
                if ($stmt->execute([$nom, $prenom, $email, $telephone, $role, $statut, $id])) {
                    $message = 'Utilisateur modifié avec succès !';
                } else {
                    $erreur = 'Erreur lors de la modification';
                }
            }
        }
    }
    
    if ($action === 'supprimer') {
        $id = intval($_POST['id'] ?? 0);
        if ($id == $_SESSION['utilisateur_id']) {
            $erreur = 'Vous ne pouvez pas supprimer votre propre compte';
        } else {
            $stmt = $pdo->prepare("DELETE FROM utilisateurs WHERE id = ?");
            if ($stmt->execute([$id])) {
                $message = 'Utilisateur supprimé avec succès !';
            } else {
                $erreur = 'Erreur lors de la suppression';
            }
        }
    }
    
    if ($action === 'changer_mot_de_passe') {
        $id = intval($_POST['id'] ?? 0);
        $nouveau_mot_de_passe = $_POST['nouveau_mot_de_passe'] ?? '';
        
        if (strlen($nouveau_mot_de_passe) < 6) {
            $erreur = 'Le mot de passe doit contenir au moins 6 caractères';
        } else {
            $hash = password_hash($nouveau_mot_de_passe, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE utilisateurs SET mot_de_passe = ? WHERE id = ?");
            if ($stmt->execute([$hash, $id])) {
                $message = 'Mot de passe modifié avec succès !';
            } else {
                $erreur = 'Erreur lors de la modification du mot de passe';
            }
        }
    }
}

// Récupération des utilisateurs
$recherche = $_GET['recherche'] ?? '';
$filtre_role = $_GET['role'] ?? '';

$sql = "SELECT * FROM utilisateurs WHERE 1=1";
$params = [];

if ($recherche) {
    $sql .= " AND (nom LIKE ? OR prenom LIKE ? OR email LIKE ?)";
    $params[] = "%$recherche%";
    $params[] = "%$recherche%";
    $params[] = "%$recherche%";
}

if ($filtre_role) {
    $sql .= " AND role = ?";
    $params[] = $filtre_role;
}

$sql .= " ORDER BY date_inscription DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$utilisateurs = $stmt->fetchAll();

// Utilisateur à modifier
$utilisateur_edit = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id = ?");
    $stmt->execute([$id]);
    $utilisateur_edit = $stmt->fetch();
}
?>

<?php if ($message): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle"></i> <?php echo htmlspecialchars($message); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($erreur): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-triangle"></i> <?php echo htmlspecialchars($erreur); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card-admin">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4><i class="bi bi-people me-2"></i>Gestion des Utilisateurs</h4>
    </div>
    
    <!-- Filtres -->
    <form method="GET" class="mb-4">
        <div class="row g-3">
            <div class="col-md-6">
                <input type="text" class="form-control" name="recherche" placeholder="Rechercher par nom, prénom ou email..." value="<?php echo htmlspecialchars($recherche); ?>">
            </div>
            <div class="col-md-4">
                <select class="form-select" name="role">
                    <option value="">Tous les rôles</option>
                    <option value="eleve" <?php echo $filtre_role === 'eleve' ? 'selected' : ''; ?>>Élève</option>
                    <option value="admin" <?php echo $filtre_role === 'admin' ? 'selected' : ''; ?>>Admin</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Rechercher</button>
            </div>
        </div>
    </form>
    
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Rôle</th>
                    <th>Statut</th>
                    <th>Inscription</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($utilisateurs)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted">Aucun utilisateur trouvé</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($utilisateurs as $user): ?>
                        <tr>
                            <td><?php echo $user['id']; ?></td>
                            <td><?php echo htmlspecialchars($user['prenom'] . ' ' . $user['nom']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['telephone'] ?? '-'); ?></td>
                            <td>
                                <span class="badge bg-<?php echo $user['role'] === 'admin' ? 'danger' : 'primary'; ?>">
                                    <?php echo ucfirst($user['role']); ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-<?php echo $user['statut'] === 'actif' ? 'success' : ($user['statut'] === 'inactif' ? 'warning' : 'secondary'); ?>">
                                    <?php echo ucfirst($user['statut']); ?>
                                </span>
                            </td>
                            <td><?php echo date('d/m/Y', strtotime($user['date_inscription'])); ?></td>
                            <td>
                                <a href="?edit=<?php echo $user['id']; ?>" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#modalPassword<?php echo $user['id']; ?>">
                                    <i class="bi bi-key"></i>
                                </button>
                                <?php if ($user['id'] != $_SESSION['utilisateur_id']): ?>
                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Supprimer cet utilisateur ?');">
                                        <input type="hidden" name="action" value="supprimer">
                                        <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                        
                        <!-- Modal Mot de passe -->
                        <div class="modal fade" id="modalPassword<?php echo $user['id']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Changer le mot de passe</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form method="POST">
                                        <div class="modal-body">
                                            <input type="hidden" name="action" value="changer_mot_de_passe">
                                            <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                                            <div class="mb-3">
                                                <label class="form-label">Nouveau mot de passe</label>
                                                <input type="password" class="form-control" name="nouveau_mot_de_passe" required minlength="6">
                                                <small class="text-muted">Minimum 6 caractères</small>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                            <button type="submit" class="btn btn-primary">Modifier</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Modification -->
<?php if ($utilisateur_edit): ?>
<div class="modal fade show" id="modalEdit" tabindex="-1" style="display: block;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Modifier l'Utilisateur</h5>
                <a href="utilisateurs.php" class="btn-close"></a>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="modifier">
                    <input type="hidden" name="id" value="<?php echo $utilisateur_edit['id']; ?>">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nom <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nom" required
                                   value="<?php echo htmlspecialchars($utilisateur_edit['nom']); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Prénom <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="prenom" required
                                   value="<?php echo htmlspecialchars($utilisateur_edit['prenom']); ?>">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" name="email" required
                               value="<?php echo htmlspecialchars($utilisateur_edit['email']); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Téléphone</label>
                        <input type="tel" class="form-control" name="telephone"
                               value="<?php echo htmlspecialchars($utilisateur_edit['telephone'] ?? ''); ?>">
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Rôle</label>
                            <select class="form-select" name="role">
                                <option value="eleve" <?php echo $utilisateur_edit['role'] === 'eleve' ? 'selected' : ''; ?>>Élève</option>
                                <option value="admin" <?php echo $utilisateur_edit['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Statut</label>
                            <select class="form-select" name="statut">
                                <option value="actif" <?php echo $utilisateur_edit['statut'] === 'actif' ? 'selected' : ''; ?>>Actif</option>
                                <option value="inactif" <?php echo $utilisateur_edit['statut'] === 'inactif' ? 'selected' : ''; ?>>Inactif</option>
                                <option value="suspendu" <?php echo $utilisateur_edit['statut'] === 'suspendu' ? 'selected' : ''; ?>>Suspendu</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="utilisateurs.php" class="btn btn-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary">Modifier</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal-backdrop fade show"></div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>

