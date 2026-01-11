<?php
require_once '../config.php';
require_once '../includes/database.php';
require_once 'includes/header.php';

$page_title = 'Gestion des Achats - GTS';
$message = '';
$erreur = '';

$pdo = getDB();

// Traitement des actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'modifier_statut') {
        $id = intval($_POST['id'] ?? 0);
        $statut = $_POST['statut'] ?? '';
        
        $stmt = $pdo->prepare("UPDATE achats SET statut = ?, date_paiement = ? WHERE id = ?");
        $date_paiement = ($statut === 'paye') ? date('Y-m-d H:i:s') : null;
        
        if ($stmt->execute([$statut, $date_paiement, $id])) {
            $message = 'Statut de l\'achat modifié avec succès !';
        } else {
            $erreur = 'Erreur lors de la modification';
        }
    }
    
    if ($action === 'supprimer') {
        $id = intval($_POST['id'] ?? 0);
        $stmt = $pdo->prepare("DELETE FROM achats WHERE id = ?");
        if ($stmt->execute([$id])) {
            $message = 'Achat supprimé avec succès !';
        } else {
            $erreur = 'Erreur lors de la suppression';
        }
    }
}

// Filtres
$filtre_statut = $_GET['statut'] ?? '';
$recherche = $_GET['recherche'] ?? '';

$sql = "SELECT a.*, u.prenom, u.nom, u.email,
               c.titre as cours_titre, c.prix as cours_prix,
               m.nom as module_nom
        FROM achats a
        JOIN utilisateurs u ON a.utilisateur_id = u.id
        LEFT JOIN cours c ON a.cours_id = c.id
        LEFT JOIN modules m ON a.module_id = m.id
        WHERE 1=1";
$params = [];

if ($filtre_statut) {
    $sql .= " AND a.statut = ?";
    $params[] = $filtre_statut;
}

if ($recherche) {
    $sql .= " AND (u.nom LIKE ? OR u.prenom LIKE ? OR u.email LIKE ? OR c.titre LIKE ? OR m.nom LIKE ?)";
    $params[] = "%$recherche%";
    $params[] = "%$recherche%";
    $params[] = "%$recherche%";
    $params[] = "%$recherche%";
    $params[] = "%$recherche%";
}

$sql .= " ORDER BY a.date_achat DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$achats = $stmt->fetchAll();

// Statistiques
$stmt = $pdo->query("SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN statut = 'paye' THEN 1 ELSE 0 END) as payes,
    SUM(CASE WHEN statut = 'paye' THEN prix_paye ELSE 0 END) as revenus
    FROM achats");
$stats = $stmt->fetch();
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

<!-- Statistiques -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card-admin">
            <h6 class="text-muted">Total Achats</h6>
            <h3 class="mb-0"><?php echo number_format($stats['total']); ?></h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-admin">
            <h6 class="text-muted">Achats Payés</h6>
            <h3 class="mb-0 text-success"><?php echo number_format($stats['payes']); ?></h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-admin">
            <h6 class="text-muted">Revenus Totaux</h6>
            <h3 class="mb-0 text-primary"><?php echo number_format($stats['revenus'] ?? 0, 0, ',', ' '); ?> FCFA</h3>
        </div>
    </div>
</div>

<div class="card-admin">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4><i class="bi bi-cart-check me-2"></i>Gestion des Achats</h4>
    </div>
    
    <!-- Filtres -->
    <form method="GET" class="mb-4">
        <div class="row g-3">
            <div class="col-md-6">
                <input type="text" class="form-control" name="recherche" placeholder="Rechercher..." value="<?php echo htmlspecialchars($recherche); ?>">
            </div>
            <div class="col-md-4">
                <select class="form-select" name="statut">
                    <option value="">Tous les statuts</option>
                    <option value="en_attente" <?php echo $filtre_statut === 'en_attente' ? 'selected' : ''; ?>>En attente</option>
                    <option value="paye" <?php echo $filtre_statut === 'paye' ? 'selected' : ''; ?>>Payé</option>
                    <option value="annule" <?php echo $filtre_statut === 'annule' ? 'selected' : ''; ?>>Annulé</option>
                    <option value="rembourse" <?php echo $filtre_statut === 'rembourse' ? 'selected' : ''; ?>>Remboursé</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Filtrer</button>
            </div>
        </div>
    </form>
    
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Élève</th>
                    <th>Produit</th>
                    <th>Prix Payé</th>
                    <th>Méthode</th>
                    <th>Date Achat</th>
                    <th>Date Paiement</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($achats)): ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted">Aucun achat trouvé</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($achats as $achat): ?>
                        <tr>
                            <td><?php echo $achat['id']; ?></td>
                            <td>
                                <?php echo htmlspecialchars($achat['prenom'] . ' ' . $achat['nom']); ?><br>
                                <small class="text-muted"><?php echo htmlspecialchars($achat['email']); ?></small>
                            </td>
                            <td>
                                <?php
                                if ($achat['type_achat'] === 'annuel') {
                                    echo 'Premium ' . htmlspecialchars($achat['niveau'] ?? '-');
                                } elseif ($achat['type_achat'] === 'module') {
                                    echo 'Module: ' . htmlspecialchars($achat['module_nom'] ?? ('#' . ($achat['module_id'] ?? '-')));
                                } else {
                                    echo htmlspecialchars($achat['cours_titre'] ?? '-');
                                }
                                ?>
                            </td>
                            <td><?php echo number_format($achat['prix_paye'], 0, ',', ' '); ?> FCFA</td>
                            <td><?php echo htmlspecialchars($achat['methode_paiement'] ?? '-'); ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($achat['date_achat'])); ?></td>
                            <td><?php echo $achat['date_paiement'] ? date('d/m/Y H:i', strtotime($achat['date_paiement'])) : '-'; ?></td>
                            <td>
                                <span class="badge bg-<?php 
                                    echo $achat['statut'] === 'paye' ? 'success' : 
                                        ($achat['statut'] === 'en_attente' ? 'warning' : 
                                        ($achat['statut'] === 'annule' ? 'danger' : 'secondary')); 
                                ?>">
                                    <?php echo ucfirst($achat['statut']); ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalStatut<?php echo $achat['id']; ?>">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Supprimer cet achat ?');">
                                    <input type="hidden" name="action" value="supprimer">
                                    <input type="hidden" name="id" value="<?php echo $achat['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        
                        <!-- Modal Modifier Statut -->
                        <div class="modal fade" id="modalStatut<?php echo $achat['id']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Modifier le Statut</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form method="POST">
                                        <div class="modal-body">
                                            <input type="hidden" name="action" value="modifier_statut">
                                            <input type="hidden" name="id" value="<?php echo $achat['id']; ?>">
                                            <div class="mb-3">
                                                <label class="form-label">Statut</label>
                                                <select class="form-select" name="statut" required>
                                                    <option value="en_attente" <?php echo $achat['statut'] === 'en_attente' ? 'selected' : ''; ?>>En attente</option>
                                                    <option value="paye" <?php echo $achat['statut'] === 'paye' ? 'selected' : ''; ?>>Payé</option>
                                                    <option value="annule" <?php echo $achat['statut'] === 'annule' ? 'selected' : ''; ?>>Annulé</option>
                                                    <option value="rembourse" <?php echo $achat['statut'] === 'rembourse' ? 'selected' : ''; ?>>Remboursé</option>
                                                </select>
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

<?php require_once 'includes/footer.php'; ?>

