<?php
require_once '../config.php';
require_once '../includes/database.php';
require_once 'includes/header.php';

// Titre de la page
$page_title = 'Gestion des Modules - GTS';

// Récupération filtres
$matiere_filtre = $_GET['matiere'] ?? '';
$niveau_filtre  = $_GET['niveau'] ?? '';
$recherche      = trim($_GET['q'] ?? '');

// Build SQL
$pdo = getDB();
$sql = "SELECT * FROM modules WHERE 1";
$params = [];

if ($matiere_filtre !== '') {
    $sql .= " AND matiere = ?";
    $params[] = $matiere_filtre;
}

if ($niveau_filtre !== '') {
    $sql .= " AND niveau = ?";
    $params[] = $niveau_filtre;
}

if ($recherche !== '') {
    $sql .= " AND (nom LIKE ? OR description LIKE ?)";
    $params[] = "%$recherche%";
    $params[] = "%$recherche%";
}

$sql .= " ORDER BY date_creation DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$modules = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fonction image module
function moduleImage($mod) {
    if (!empty($mod['image']) && file_exists("../uploads/modules/" . $mod['image'])) {
        return "../uploads/modules/" . $mod['image'];
    }

    // Images auto si aucune
    $auto = [
        'math' => '../assets/images/modules/math.png',
        'pc' => '../assets/images/modules/pc.png',
        'svt' => '../assets/images/modules/svt.png',
        'fr' => '../assets/images/modules/francais.png'
    ];

    return $auto[$mod['matiere']] ?? '../assets/images/modules/default.png';
}
?>

<style>
.module-card {
    border-radius: 12px;
    overflow: hidden;
    background: white;
    box-shadow: 0 3px 12px rgba(0,0,0,0.07);
    transition: .3s;
}
.module-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}
.badge-actif { background: #28a745; }
.badge-inactif { background: #dc3545; }
.badge-module { background: #ffc107; color: #111; font-weight: 600; }
</style>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Gestion des Modules</h2>

        <a href="module-ajouter.php" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Ajouter un module
        </a>
    </div>

    <!-- Filtres -->
    <form method="GET" class="row bg-light p-3 rounded mb-4">

        <div class="col-md-3">
            <input class="form-control" type="text" name="q" placeholder="Recherche..." value="<?php echo htmlspecialchars($recherche); ?>">
        </div>

        <div class="col-md-3">
            <select name="matiere" class="form-select">
                <option value="">Toutes matières</option>
                <?php foreach ($matieres as $k => $m): ?>
                    <option value="<?php echo $k; ?>" <?php echo ($k === $matiere_filtre ? 'selected' : ''); ?>><?php echo $m; ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-3">
            <select name="niveau" class="form-select">
                <option value="">Tous niveaux</option>
                <?php foreach ($niveaux as $k => $n): ?>
                    <option value="<?php echo $k; ?>" <?php echo ($k === $niveau_filtre ? 'selected' : ''); ?>><?php echo $n; ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-3">
            <button class="btn btn-secondary w-100">Filtrer</button>
        </div>

    </form>

    <!-- Vue TABLE -->
    <h5>Vue Liste</h5>
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Module</th>
                <th>Matière</th>
                <th>Niveau</th>
                <th>Prix</th>
                <th>Statut</th>
                <th width="200">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($modules)): ?>
                <tr><td colspan="7" class="text-center">Aucun module trouvé.</td></tr>
            <?php else: ?>
                <?php foreach ($modules as $m): ?>
                    <tr>
                        <td><?php echo $m['id']; ?></td>
                        <td><?php echo htmlspecialchars($m['nom']); ?></td>
                        <td><?php echo $matieres[$m['matiere']] ?? ucfirst($m['matiere']); ?></td>
                        <td><?php echo $niveaux[$m['niveau']] ?? ucfirst($m['niveau']); ?></td>
                        <td><?php echo number_format($m['prix'], 0, ',', ' '); ?> FCFA</td>
                        <td>
                            <span class="badge <?php echo $m['actif'] ? 'badge-actif' : 'badge-inactif'; ?>">
                                <?php echo $m['actif'] ? 'Actif' : 'Inactif'; ?>
                            </span>
                        </td>
                        <td>
                            <a href="module-items.php?id=<?php echo $m['id']; ?>" class="btn btn-sm btn-warning">Gérer Contenu</a>
                            <a href="module-modifier.php?id=<?php echo $m['id']; ?>" class="btn btn-sm btn-primary">Modifier</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <hr>

    <h5>Vue Cartes</h5>

    <div class="row g-4">
        <?php foreach ($modules as $m): ?>
            <div class="col-md-4">
                <div class="module-card">

                    <img src="<?php echo moduleImage($m); ?>" class="w-100" style="height:150px;object-fit:cover;">

                    <div class="p-3">
                        <h5 class="fw-bold"><?php echo htmlspecialchars($m['nom']); ?></h5>
                        <span class="badge bg-secondary"><?php echo $matieres[$m['matiere']] ?? $m['matiere']; ?></span>
                        <span class="badge bg-info text-dark"><?php echo $niveaux[$m['niveau']] ?? $m['niveau']; ?></span>

                        <p class="mt-2 mb-2">
                            <strong><?php echo number_format($m['prix'], 0, ',', ' '); ?> FCFA</strong>
                        </p>

                        <span class="badge <?php echo $m['actif'] ? 'badge-actif' : 'badge-inactif'; ?>">
                            <?php echo $m['actif'] ? 'Actif' : 'Inactif'; ?>
                        </span>

                        <div class="mt-3 d-flex gap-2">
                            <a href="module-items.php?id=<?php echo $m['id']; ?>" class="btn btn-warning btn-sm w-50">Contenu</a>
                            <a href="module-modifier.php?id=<?php echo $m['id']; ?>" class="btn btn-primary btn-sm w-50">Modifier</a>
                        </div>

                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

</div>

<?php require_once 'includes/footer.php'; ?>
