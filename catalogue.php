<?php
require_once 'config.php';
require_once 'includes/database.php';

$page_title = 'Catalogue des Cours - ' . SITE_NOM;
$page_description = 'Découvrez tous nos cours en ligne.';

$pdo = getDB();

// Session pour savoir si l'utilisateur est connecté
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$utilisateur_id = $_SESSION['utilisateur_id'] ?? null;

// ----------------------------------------
// Récup Premium Annuel de l'utilisateur
// ----------------------------------------
$premium_niveaux = [];

if ($utilisateur_id) {
    $stmtPrem = $pdo->prepare("
        SELECT niveau 
        FROM acces_premium 
        WHERE utilisateur_id = :id
          AND statut = 'actif'
          AND date_fin > NOW()
    ");
    $stmtPrem->execute([':id' => $utilisateur_id]);
    $premium_niveaux = $stmtPrem->fetchAll(PDO::FETCH_COLUMN);
}

// Récupération des filtres
$niveau_filtre  = $_GET['niveau']  ?? '';
$matiere_filtre = $_GET['matiere'] ?? '';
$type_filtre    = $_GET['type']    ?? '';
$recherche      = trim($_GET['q']  ?? '');

// -------------------------------------------------
// Construction SQL cours
// -------------------------------------------------
$sql = "SELECT * FROM cours WHERE 1";
$params = [];

// Filtre niveau
if ($niveau_filtre !== '' && isset($niveaux[$niveau_filtre])) {
    $sql .= " AND niveau = :niveau";
    $params[':niveau'] = $niveau_filtre;
}

// Filtre matière
if ($matiere_filtre !== '' && isset($matieres[$matiere_filtre])) {
    $sql .= " AND matiere = :matiere";
    $params[':matiere'] = $matiere_filtre;
}

// Filtre gratuit/premium
if ($type_filtre === 'gratuit') {
    $sql .= " AND prix = 0";
} elseif ($type_filtre === 'premium') {
    $sql .= " AND prix > 0";
}

// Filtre recherche
if ($recherche !== '') {
    $sql .= " AND (titre LIKE :q OR description LIKE :q)";
    $params[':q'] = "%$recherche%";
}

$sql .= " ORDER BY date_creation DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$cours_filtres = $stmt->fetchAll(PDO::FETCH_ASSOC);

// -------------------------------------------------
// Construction SQL modules (NOUVEAU BLOC)
// -------------------------------------------------
$sqlModules = "SELECT * FROM modules WHERE actif = 1";
$paramsModules = [];

// Filtre niveau pour modules
if ($niveau_filtre !== '' && isset($niveaux[$niveau_filtre])) {
    $sqlModules .= " AND niveau = :niveau_mod";
    $paramsModules[':niveau_mod'] = $niveau_filtre;
}

// Filtre matière pour modules
if ($matiere_filtre !== '' && isset($matieres[$matiere_filtre])) {
    $sqlModules .= " AND matiere = :matiere_mod";
    $paramsModules[':matiere_mod'] = $matiere_filtre;
}

// Filtre type gratuit/premium pour modules
if ($type_filtre === 'gratuit') {
    $sqlModules .= " AND prix = 0";
} elseif ($type_filtre === 'premium') {
    $sqlModules .= " AND prix > 0";
}

// Recherche sur nom / description module
if ($recherche !== '') {
    $sqlModules .= " AND (nom LIKE :q_mod OR description LIKE :q_mod)";
    $paramsModules[':q_mod'] = "%$recherche%";
}

$sqlModules .= " ORDER BY date_creation DESC";

$stmtMod = $pdo->prepare($sqlModules);
$stmtMod->execute($paramsModules);
$modules_filtres = $stmtMod->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>

<section class="py-4 bg-light">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
                <li class="breadcrumb-item active">Catalogue</li>
            </ol>
        </nav>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row">

            <!-- Filtres -->
            <div class="col-lg-3 mb-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-funnel"></i> Filtres</h5>
                    </div>

                    <div class="card-body">

                        <form method="get" class="mb-4">
                            <input type="text" name="q" class="form-control mb-2"
                                   placeholder="Recherche..."
                                   value="<?php echo htmlspecialchars($recherche); ?>">
                            <button class="btn btn-outline-primary w-100">Chercher</button>
                        </form>

                        <!-- Niveau -->
                        <h6 class="fw-bold mb-3">Niveau</h6>
                        <div class="list-group mb-4">
                            <a href="catalogue.php"
                               class="list-group-item list-group-item-action <?php echo !$niveau_filtre ? 'active' : ''; ?>">
                                Tous les niveaux
                            </a>
                            <?php foreach ($niveaux as $key => $nom): ?>
                                <a href="catalogue.php?niveau=<?php echo $key; ?>"
                                   class="list-group-item list-group-item-action <?php echo $niveau_filtre === $key ? 'active' : ''; ?>">
                                    <?php echo $nom; ?>
                                </a>
                            <?php endforeach; ?>
                        </div>

                        <!-- Matière -->
                        <h6 class="fw-bold mb-3">Matière</h6>
                        <div class="list-group mb-4">
                            <a href="catalogue.php<?php echo $niveau_filtre ? '?niveau='.$niveau_filtre : ''; ?>"
                               class="list-group-item list-group-item-action <?php echo !$matiere_filtre ? 'active' : ''; ?>">
                                Toutes matières
                            </a>
                            <?php foreach ($matieres as $key => $nom): ?>
                                <a href="catalogue.php?matiere=<?php echo $key; ?><?php echo $niveau_filtre ? '&niveau='.$niveau_filtre : ''; ?>"
                                   class="list-group-item list-group-item-action <?php echo $matiere_filtre === $key ? 'active' : ''; ?>">
                                    <?php echo $nom; ?>
                                </a>
                            <?php endforeach; ?>
                        </div>

                        <!-- Type -->
                        <h6 class="fw-bold mb-3">Type</h6>
                        <div class="list-group">
                            <a href="catalogue.php"
                               class="list-group-item list-group-item-action <?php echo $type_filtre === '' ? 'active' : ''; ?>">
                                Tous
                            </a>

                            <a href="catalogue.php?type=gratuit"
                               class="list-group-item list-group-item-action <?php echo $type_filtre === 'gratuit' ? 'active' : ''; ?>">
                                Cours gratuits
                            </a>

                            <a href="catalogue.php?type=premium"
                               class="list-group-item list-group-item-action <?php echo $type_filtre === 'premium' ? 'active' : ''; ?>">
                                Cours Premium
                            </a>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Contenu principal -->
            <div class="col-lg-9">

                <!-- ================== MODULES EN PREMIER ================== -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="section-title mb-0">Modules disponibles</h2>
                    <span class="badge bg-primary fs-6"><?php echo count($modules_filtres); ?> modules</span>
                </div>

                <?php if (empty($modules_filtres)): ?>
                    <div class="alert alert-info text-center mb-5">
                        <i class="bi bi-info-circle" style="font-size: 2rem;"></i>
                        <h5 class="mt-2">Aucun module trouvé</h5>
                        <p class="text-muted mb-0">Ajustez les filtres pour voir d'autres modules.</p>
                    </div>
                <?php else: ?>
                    <div class="row g-4 mb-5">
                        <?php foreach ($modules_filtres as $mod): ?>
                            <?php
                                $mod_est_gratuit   = ((int)$mod['prix'] === 0);
                                $mod_niveau_label  = $niveaux[$mod['niveau']] ?? ucfirst($mod['niveau']);
                                $mod_matiere_label = $matieres[$mod['matiere']] ?? ucfirst($mod['matiere']);

                                $a_premium_niveau = in_array($mod['niveau'], $premium_niveaux, true);
                            ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100">
                                    <div class="card-body d-flex flex-column">

                                        <div class="mb-2">
                                            <span class="badge bg-secondary">
                                                <?php echo htmlspecialchars($mod_niveau_label); ?>
                                            </span>
                                            <span class="badge bg-light text-dark ms-1">
                                                <?php echo htmlspecialchars($mod_matiere_label); ?>
                                            </span>

                                            <?php if ($a_premium_niveau): ?>
                                                <span class="badge bg-warning text-dark ms-1">
                                                    <i class="bi bi-crown"></i> GTS Premium – Annuel
                                                </span>
                                            <?php elseif ($mod_est_gratuit): ?>
                                                <span class="badge bg-success ms-1">Gratuit</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger ms-1">
                                                    <i class="bi bi-lock-fill"></i> Module Premium
                                                </span>
                                            <?php endif; ?>
                                        </div>

                                        <h5 class="card-title">
                                            <?php echo htmlspecialchars($mod['nom']); ?>
                                        </h5>

                                        <p class="text-muted small flex-grow-1">
                                            <?php echo htmlspecialchars($mod['description'] ?? 'Module de révision complet.'); ?>
                                        </p>

                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <?php if ($mod_est_gratuit || $a_premium_niveau): ?>
                                                <span class="fw-bold text-success">Accès inclus</span>
                                            <?php else: ?>
                                                <span class="fw-bold text-primary">
                                                    <?php echo number_format($mod['prix'], 0, ',', ' '); ?> FCFA
                                                </span>
                                            <?php endif; ?>
                                        </div>

                                        <a href="module-detail.php?id=<?php echo $mod['id']; ?>"
                                           class="btn btn-outline-primary w-100 mt-auto">
                                            Voir le module
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- ================== COURS ENSUITE ================== -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="section-title mb-0">Cours disponibles</h2>
                    <span class="badge bg-primary fs-6"><?php echo count($cours_filtres); ?> cours</span>
                </div>

                <?php if (empty($cours_filtres)): ?>
                    <div class="alert alert-info text-center py-5">
                        <i class="bi bi-info-circle" style="font-size: 3rem;"></i>
                        <h5 class="mt-3">Aucun cours trouvé</h5>
                        <p class="text-muted">Essayez de modifier les filtres.</p>
                    </div>
                <?php else: ?>

                    <div class="row g-4">
                        <?php foreach ($cours_filtres as $cours): ?>
                            <?php
                                $est_gratuit   = ((int)$cours['prix'] === 0);
                                $niveau_label  = $niveaux[$cours['niveau']] ?? ucfirst($cours['niveau']);
                                $matiere_label = $matieres[$cours['matiere']] ?? ucfirst($cours['matiere']);

                                $a_premium_niveau_cours = in_array($cours['niveau'], $premium_niveaux, true);
                            ?>

                            <div class="col-md-6 col-lg-4">
                                <div class="card cours-card h-100 cours-<?php echo htmlspecialchars($cours['matiere']); ?>">

                                    <img src="<?php echo htmlspecialchars($cours['image']); ?>"
                                         class="card-img-top"
                                         alt="<?php echo htmlspecialchars($cours['titre']); ?>">

                                    <div class="card-body d-flex flex-column">

                                        <div class="mb-2">
                                            <span class="badge-niveau badge-<?php echo htmlspecialchars($cours['niveau']); ?>">
                                                <?php echo $niveau_label; ?>
                                            </span>
                                            <span class="badge badge-matiere badge-<?php echo htmlspecialchars($cours['matiere']); ?> ms-2">
                                                <?php echo $matiere_label; ?>
                                            </span>

                                            <?php if ($a_premium_niveau_cours && !$est_gratuit): ?>
                                                <span class="badge bg-warning text-dark ms-2">
                                                    <i class="bi bi-crown"></i> GTS Premium – Annuel
                                                </span>
                                            <?php elseif ($est_gratuit): ?>
                                                <span class="badge-gratuit ms-2">Gratuit</span>
                                            <?php else: ?>
                                                <span class="badge-premium ms-2">Premium</span>
                                            <?php endif; ?>
                                        </div>

                                        <h5 class="card-title">
                                            <?php echo htmlspecialchars($cours['titre']); ?>
                                        </h5>

                                        <p class="text-muted small flex-grow-1">
                                            <?php echo htmlspecialchars($cours['description']); ?>
                                        </p>

                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <small class="text-muted">
                                                <i class="bi bi-clock"></i>
                                                <?php echo htmlspecialchars($cours['duree']); ?>
                                            </small>

                                            <?php if ($est_gratuit): ?>
                                                <span class="badge-gratuit">Gratuit</span>
                                            <?php elseif ($a_premium_niveau_cours): ?>
                                                <span class="badge bg-warning text-dark">
                                                    Inclus Premium
                                                </span>
                                            <?php else: ?>
                                                <span class="badge-premium">Premium</span>
                                            <?php endif; ?>
                                        </div>

                                        <a href="cours-detail.php?id=<?php echo $cours['id']; ?>"
                                           class="btn btn-primary w-100">
                                           Voir le cours
                                        </a>
                                    </div>
                                </div>
                            </div>

                        <?php endforeach; ?>
                    </div>

                <?php endif; ?>

            </div>

        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
