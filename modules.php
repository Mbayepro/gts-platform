<?php
require_once 'config.php';
require_once 'includes/database.php';

$page_title = "Modules – " . SITE_NOM;

$pdo = getDB();

// Filtres optionnels
$niveau_filtre  = $_GET['niveau']  ?? '';
$matiere_filtre = $_GET['matiere'] ?? '';

// On peut réutiliser tes tableaux $niveaux et $matieres depuis config.php
global $niveaux, $matieres;

$filters = [];
if ($niveau_filtre && isset($niveaux[$niveau_filtre])) {
    $filters['niveau'] = $niveau_filtre;
}
if ($matiere_filtre && isset($matieres[$matiere_filtre])) {
    $filters['matiere'] = $matiere_filtre;
}

// Filtrer par niveau de l'élève: modules WHERE niveau = niveau_eleve OR niveau = 'tous'
if (isset($_SESSION['utilisateur_id']) && ($_SESSION['role'] ?? null) === 'eleve') {
    $eleve = getUtilisateurById((int)$_SESSION['utilisateur_id']);
    $niveau_eleve = $eleve['niveau'] ?? '';
    $params = [];
    $sql = "SELECT * FROM modules WHERE statut = 'actif'";
    if ($niveau_eleve !== '') {
        $sql .= " AND (niveau = ? OR niveau = 'tous')";
        $params[] = $niveau_eleve;
    }
    if (!empty($filters['matiere'])) {
        $sql .= " AND matiere = ?";
        $params[] = $filters['matiere'];
    }
    $sql .= " ORDER BY date_creation DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $modules = $stmt->fetchAll();
} else {
    $modules = getModulesActifs($filters);
}

include 'includes/header.php';
?>

<section class="py-4 bg-light">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
                <li class="breadcrumb-item active">Modules</li>
            </ol>
        </nav>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-0">Modules pédagogiques</h2>
                <p class="text-muted mb-0">
                    Révisions ciblées par matière et par thème.
                </p>
            </div>
            <span class="badge bg-primary fs-6">
                <?php echo count($modules); ?> module(s)
            </span>
        </div>

        <div class="row mb-4">
            <div class="col-md-4 mb-2">
                <form method="get" class="d-flex gap-2">
                    <select name="niveau" class="form-select" onchange="this.form.submit()">
                        <option value="">Tous les niveaux</option>
                        <?php foreach ($niveaux as $key => $nom): ?>
                            <option value="<?php echo $key; ?>" 
                                <?php echo ($niveau_filtre === $key) ? 'selected' : ''; ?>>
                                <?php echo $nom; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <select name="matiere" class="form-select" onchange="this.form.submit()">
                        <option value="">Toutes matières</option>
                        <?php foreach ($matieres as $key => $nom): ?>
                            <option value="<?php echo $key; ?>"
                                <?php echo ($matiere_filtre === $key) ? 'selected' : ''; ?>>
                                <?php echo $nom; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>
        </div>

        <?php if (empty($modules)): ?>
            <div class="alert alert-info">
                Aucun module trouvé pour ces critères.
            </div>
        <?php else: ?>

        <div class="row g-4">
            <?php foreach ($modules as $module): ?>
                <?php
                    $niveau_label  = $niveaux[$module['niveau']] ?? ucfirst($module['niveau']);
                    $matiere_label = $matieres[$module['matiere']] ?? ucfirst($module['matiere']);
                    $prix_fcfa     = (int)$module['prix'];   // 3000
                    $prix_xof      = $prix_fcfa;            // même valeur, autre libellé
                ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body d-flex flex-column">

                            <div class="d-flex justify-content-between mb-2">
                                <span class="badge bg-secondary">
                                    <?php echo $matiere_label; ?>
                                </span>
                                <span class="badge bg-info">
                                    <?php echo $niveau_label; ?>
                                </span>
                            </div>

                            <h5 class="card-title mb-2">
                                <?php echo htmlspecialchars($module['nom']); ?>
                            </h5>

                            <p class="text-muted small flex-grow-1">
                                <?php echo nl2br(htmlspecialchars($module['description'] ?? 'Module de révision ciblée.')); ?>
                            </p>

                            <div class="d-flex justify-content-between align-items-center mt-2 mb-3">
                                <div>
                                    <strong class="text-primary">
                                        <?php echo number_format($prix_fcfa, 0, ',', ' '); ?> FCFA
                                    </strong>
                                    <br>
                                    <small class="text-muted">
                                        (= <?php echo $prix_xof; ?> XOF)
                                    </small>
                                </div>
                                <a href="module-detail.php?id=<?php echo $module['id']; ?>"
                                   class="btn btn-outline-primary btn-sm">
                                    Voir le module
                                </a>
                            </div>

                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
