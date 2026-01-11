<?php
require_once '../config.php';
require_once '../includes/database.php';

// --------------------------------------------------------
// Récupération du module
// --------------------------------------------------------
$module_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($module_id <= 0) {
    // id manquant ou invalide -> retour liste
    header('Location: modules.php');
    exit;
}

// On suppose que tu as déjà cette fonction dans includes/database.php
// function getModuleById(int $id): ?array
$module = getModuleById($module_id);

if (!$module) {
    header('Location: modules.php');
    exit;
}

$page_title = 'Module : ' . $module['nom'] . ' - GTS Admin';

// --------------------------------------------------------
// Traitement des actions (ajout / suppression de cours)
// --------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action   = $_POST['action']   ?? '';
    $cours_id = isset($_POST['cours_id']) ? (int)$_POST['cours_id'] : 0;

    if ($action === 'ajouter_cours' && $cours_id > 0) {
        // utilise addCoursToModule(int $module_id, int $cours_id)
        if (addCoursToModule($module_id, $cours_id)) {
            $_SESSION['flash_success'] = "Cours ajouté au module avec succès.";
        } else {
            $_SESSION['flash_error'] = "Erreur lors de l'ajout du cours au module.";
        }
        header('Location: module-items.php?id=' . $module_id);
        exit;
    }

    if ($action === 'supprimer_cours' && $cours_id > 0) {
        // utilise removeCoursFromModule(int $module_id, int $cours_id)
        if (removeCoursFromModule($module_id, $cours_id)) {
            $_SESSION['flash_success'] = "Cours retiré du module.";
        } else {
            $_SESSION['flash_error'] = "Erreur lors de la suppression du cours du module.";
        }
        header('Location: module-items.php?id=' . $module_id);
        exit;
    }
}

// --------------------------------------------------------
// Récupération des cours déjà associés au module
// --------------------------------------------------------
// function getCoursByModule(int $module_id): array
$cours_module = getCoursByModule($module_id);
$ids_deja = array_map(fn($c) => (int)$c['id'], $cours_module);

// --------------------------------------------------------
// Récupération des cours disponibles pour ajouter au module
// (du même niveau que le module, statut = publie, non encore liés)
// --------------------------------------------------------
$pdo = getDB();

$sql = "SELECT * FROM cours WHERE statut = 'publie' AND niveau = :niveau ORDER BY matiere, titre";
$stmt = $pdo->prepare($sql);
$stmt->execute([':niveau' => $module['niveau']]);
$tous_cours_niveau = $stmt->fetchAll(PDO::FETCH_ASSOC);

$cours_disponibles = [];
foreach ($tous_cours_niveau as $c) {
    if (!in_array((int)$c['id'], $ids_deja, true)) {
        $cours_disponibles[] = $c;
    }
}

// --------------------------------------------------------
// HEADER ADMIN
// --------------------------------------------------------
require_once 'includes/header.php';
?>

<div class="container-fluid mb-4">

    <!-- En-tête page -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">
                <i class="bi bi-collection me-2"></i>
                Contenu du module
            </h4>
            <p class="text-muted mb-0 small">
                Gestion des cours associés au module :
                <strong><?php echo htmlspecialchars($module['nom']); ?></strong>
                (Niveau : <?php echo htmlspecialchars($module['niveau']); ?>)
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="modules.php" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Retour aux modules
            </a>
        </div>
    </div>

    <!-- Informations module -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body d-flex flex-wrap align-items-center gap-3">

            <?php if (!empty($module['image'])): ?>
                <div style="width: 120px;">
                    <img src="<?php echo htmlspecialchars($module['image']); ?>"
                         alt="Image module"
                         class="img-fluid rounded border">
                </div>
            <?php endif; ?>

            <div class="flex-grow-1">
                <h5 class="mb-1"><?php echo htmlspecialchars($module['nom']); ?></h5>

                <div class="d-flex flex-wrap gap-2 mb-2">
                    <span class="badge bg-info">
                        Niveau : <?php echo htmlspecialchars($module['niveau']); ?>
                    </span>
                    <span class="badge bg-secondary">
                        Matière : <?php echo htmlspecialchars($module['matiere']); ?>
                    </span>

                    <?php if ((int)$module['actif'] === 1): ?>
                        <span class="badge bg-success">Actif</span>
                    <?php else: ?>
                        <span class="badge bg-warning text-dark">Inactif</span>
                    <?php endif; ?>

                    <span class="badge bg-<?php
                        echo $module['statut'] === 'actif'
                            ? 'success'
                            : ($module['statut'] === 'archive' ? 'secondary' : 'primary');
                    ?>">
                        Statut : <?php echo ucfirst($module['statut']); ?>
                    </span>
                </div>

                <div class="text-muted small">
                    Prix :
                    <strong>
                        <?php echo number_format((int)$module['prix'], 0, ',', ' '); ?> FCFA
                    </strong>
                    &nbsp; | Créé le :
                    <strong><?php echo htmlspecialchars($module['date_creation']); ?></strong>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">

        <!-- Colonne gauche : Cours du module -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">
                        <i class="bi bi-journal-text me-2 text-primary"></i>
                        Cours dans ce module
                    </h6>
                    <span class="badge bg-light text-muted">
                        <?php echo count($cours_module); ?> cours
                    </span>
                </div>
                <div class="card-body">

                    <?php if (empty($cours_module)): ?>
                        <p class="text-muted small mb-0">
                            Aucun cours n'est encore associé à ce module.
                        </p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Titre du cours</th>
                                        <th>Matière</th>
                                        <th>Type</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($cours_module as $cours): ?>
                                    <?php
                                        $isPremium = ((int)$cours['prix'] > 0);
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">
                                                <?php echo htmlspecialchars($cours['titre']); ?>
                                            </div>
                                            <?php if (!empty($cours['description'])): ?>
                                                <div class="text-muted small">
                                                    <?php echo htmlspecialchars(mb_strimwidth($cours['description'], 0, 70, '...')); ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                <?php echo htmlspecialchars($cours['matiere']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($isPremium): ?>
                                                <span class="badge bg-dark">Premium</span>
                                            <?php else: ?>
                                                <span class="badge bg-success">Gratuit</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <div class="btn-group">
                                                <a href="cours-detail.php?cours_id=<?php echo (int)$cours['id']; ?>"
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <form method="POST" class="d-inline"
                                                      onsubmit="return confirm('Retirer ce cours du module ?');">
                                                    <input type="hidden" name="action" value="supprimer_cours">
                                                    <input type="hidden" name="cours_id" value="<?php echo (int)$cours['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="bi bi-x-circle"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>

        <!-- Colonne droite : Ajouter un cours -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h6 class="mb-0">
                        <i class="bi bi-plus-circle me-2 text-primary"></i>
                        Ajouter un cours existant
                    </h6>
                </div>
                <div class="card-body">

                    <?php if (empty($cours_disponibles)): ?>
                        <p class="text-muted small mb-0">
                            Aucun autre cours publié pour le niveau
                            <strong><?php echo htmlspecialchars($module['niveau']); ?></strong>
                            à ajouter dans ce module.
                        </p>
                    <?php else: ?>
                        <form method="POST" class="row g-2">
                            <input type="hidden" name="action" value="ajouter_cours">

                            <div class="col-12">
                                <label class="form-label small mb-1">Sélectionner un cours</label>
                                <select name="cours_id" class="form-select" required>
                                    <option value="">-- Choisir un cours --</option>
                                    <?php foreach ($cours_disponibles as $c): ?>
                                        <option value="<?php echo (int)$c['id']; ?>">
                                            [<?php echo htmlspecialchars($c['matiere']); ?>]
                                            <?php echo htmlspecialchars($c['titre']); ?>
                                            <?php if (!empty($c['prix']) && (int)$c['prix'] > 0): ?>
                                                - <?php echo number_format((int)$c['prix'], 0, ',', ' '); ?> FCFA
                                            <?php else: ?>
                                                - Gratuit
                                            <?php endif; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-12 text-end mt-2">
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-circle me-1"></i>
                                    Ajouter au module
                                </button>
                            </div>
                        </form>
                    <?php endif; ?>

                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="mb-2">
                        <i class="bi bi-lightbulb me-2 text-warning"></i>
                        Astuce pédagogique
                    </h6>
                    <p class="small text-muted mb-1">
                        Un même cours peut être utilisé dans plusieurs modules
                        (ex: module <strong>"Révision BAC"</strong>, module <strong>"Devoirs Maison"</strong>, etc.).
                    </p>
                    <p class="small text-muted mb-0">
                        Tu peux continuer à créer des cours dans <strong>Gestion Cours</strong>,
                        puis revenir ici pour les associer.
                    </p>
                </div>
            </div>
        </div>

    </div> <!-- /row -->

</div> <!-- /container-fluid -->

<?php require_once 'includes/footer.php'; ?>
