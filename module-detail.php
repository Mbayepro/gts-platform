<?php
require_once 'config.php';
require_once 'includes/database.php';
require_once 'includes/premium.php';

// Vérification ID Module
$module_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$module = getModuleById($module_id);

if (!$module) {
    die("Module introuvable.");
}

$page_title = $module['nom'] . " – Modules – " . SITE_NOM;

$pdo = getDB();
session_start();

// Récup utilisateur connecté
$utilisateur_id = $_SESSION['utilisateur_id'] ?? 0;
$role = $_SESSION['role'] ?? null;

$is_logged = ($utilisateur_id > 0 && $role === "eleve");

// Vérifie si l'utilisateur possède déjà ce module
$possede_module = false;
if ($is_logged) {
    $possede_module = utilisateurPossedeModule($utilisateur_id, $module_id);
}

// Vérifie si Premium pour ce niveau
$is_premium = false;
if ($is_logged) {
    $premium_info = getAccesPremium($utilisateur_id, $module['niveau']);
    $is_premium = ($premium_info !== null);
}

// Récupère les cours du module
$cours_module = getCoursByModule($module_id);

include 'includes/header.php';
?>

<section class="py-4 bg-light">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
                <li class="breadcrumb-item"><a href="modules.php">Modules</a></li>
                <li class="breadcrumb-item active"><?php echo htmlspecialchars($module['nom']); ?></li>
            </ol>
        </nav>
    </div>
</section>

<section class="py-5">
    <div class="container">

        <div class="row">
            <div class="col-lg-8">

                <h2 class="fw-bold mb-2"><?php echo htmlspecialchars($module['nom']); ?></h2>

                <p class="text-muted">
                    Matière :
                    <strong><?php echo htmlspecialchars($module['matiere']); ?></strong>
                    | Niveau :
                    <strong><?php echo htmlspecialchars($module['niveau']); ?></strong>
                </p>

                <p class="lead">
                    <?php echo nl2br(htmlspecialchars($module['description'] ?? "Module de révision ciblée.")); ?>
                </p>

                <hr>

                <h4 class="mt-4">Cours inclus dans ce module</h4>

                <?php if (empty($cours_module)): ?>
                    <p class="text-muted">Aucun cours n'est encore associé à ce module.</p>
                <?php else: ?>
                    <ul class="list-group mb-4">
                        <?php foreach ($cours_module as $c): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <?php echo htmlspecialchars($c['titre']); ?>
                                <a href="cours-detail.php?id=<?php echo $c['id']; ?>" class="btn btn-outline-primary btn-sm">
                                    Voir le cours
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="card shadow-sm sticky-top" style="top:100px;">
                    <div class="card-body text-center">

                        <h3 class="fw-bold text-primary">
                            <?php echo number_format($module['prix'], 0, ',', ' '); ?> FCFA
                        </h3>
                        <p class="text-muted">= <?php echo $module['prix']; ?> XOF</p>

                        <hr>

                        <?php if (!$is_logged): ?>
                            <a href="connexion.php?redirect=module-detail.php?id=<?php echo $module_id; ?>"
                               class="btn btn-primary w-100 mb-3">
                                Se connecter pour acheter
                            </a>

                            <a href="inscription.php" class="btn btn-outline-secondary w-100">
                                Créer un compte
                            </a>

                        <?php elseif ($is_premium): ?>
                            <div class="alert alert-success">
                                <i class="bi bi-shield-check"></i> Premium actif :
                                <strong>accès gratuit</strong>
                            </div>

                        <?php elseif ($possede_module): ?>
                            <div class="alert alert-info">
                                <i class="bi bi-check-circle"></i> Vous avez déjà acheté ce module !
                            </div>

                        <?php else: ?>
                            <form action="payer-module.php" method="POST">
                                <input type="hidden" name="module_id" value="<?php echo $module_id; ?>">
                                <button class="btn btn-success w-100 btn-lg">
                                    Acheter ce module – <?php echo number_format($module['prix'], 0, ',', ' '); ?> FCFA
                                </button>
                            </form>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

<?php include 'includes/footer.php'; ?>
