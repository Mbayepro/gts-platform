<?php
require_once '../config.php';
require_once '../includes/database.php';

// Le header admin gère déjà la session + vérification admin
$page_title = "Modifier un Module - GTS";
$pdo = getDB();

// ----------------------------------------------------
// 1) Récupération de l'ID module
// ----------------------------------------------------
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: modules.php');
    exit;
}

$module_id = (int) $_GET['id'];

// On utilise la fonction déjà définie dans database.php
$module = getModuleById($module_id);
if (!$module) {
    header('Location: modules.php');
    exit;
}

// ----------------------------------------------------
// 2) Traitement du formulaire de modification
// ----------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom         = trim($_POST['nom'] ?? '');
    $slug        = trim($_POST['slug'] ?? '');
    $matiere     = trim($_POST['matiere'] ?? '');
    $niveau      = trim($_POST['niveau'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $prix        = (float)($_POST['prix'] ?? 0);
    $statut      = $_POST['statut'] ?? 'actif';
    $actif       = isset($_POST['actif']) ? 1 : 0;

    // Validation simple
    if ($nom === '' || $matiere === '' || $niveau === '') {
        $_SESSION['flash_error'] = "Veuillez remplir tous les champs obligatoires.";
    }

    // Générer slug si vide côté serveur
    if ($slug === '' && $nom !== '') {
        $slug = strtolower(
            preg_replace(
                ['/[^a-z0-9]+/','/^-+|-+$/'],
                ['-',''],
                iconv('UTF-8','ASCII//TRANSLIT', $nom)
            )
        );
    }

    // Assurer unicité du slug (hors module courant)
    $stmtCheck = $pdo->prepare("SELECT id FROM modules WHERE slug = ? AND id != ? LIMIT 1");
    $slugBase = $slug;
    $suffix = 2;
    while ($slug !== '') {
        $stmtCheck->execute([$slug, $module_id]);
        if (!$stmtCheck->fetch()) break;
        $slug = $slugBase . '-' . $suffix;
        $suffix++;
    }

    if ($slug === '') {
        $_SESSION['flash_error'] = "Veuillez remplir tous les champs obligatoires.";
    } else {

        // ---------------------------
        // Gestion de l'image
        // ---------------------------
        $image = $module['image']; // valeur actuelle par défaut

        // Upload d'une nouvelle image si fournie
        if (
            isset($_FILES['image_upload']) &&
            is_uploaded_file($_FILES['image_upload']['tmp_name']) &&
            $_FILES['image_upload']['error'] === UPLOAD_ERR_OK
        ) {
            $tmp  = $_FILES['image_upload']['tmp_name'];
            $name = $_FILES['image_upload']['name'];

            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','webp'];

            if (in_array($ext, $allowed, true)) {
                $racine    = realpath(__DIR__ . '/..');
                $uploadDir = $racine . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'modules';

                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0775, true);
                }

                $base      = preg_replace('/[^a-zA-Z0-9_\.\-]/','_', pathinfo($name, PATHINFO_FILENAME));
                $finalName = 'module_' . $module_id . '_' . uniqid() . '_' . $base . '.' . $ext;
                $dest      = $uploadDir . DIRECTORY_SEPARATOR . $finalName;

                if (move_uploaded_file($tmp, $dest)) {
                    // Chemin relatif stocké en base
                    $image = 'uploads/modules/' . $finalName;
                }
            }
        }

        // ---------------------------
        // UPDATE dans la table modules
        // (adapté à ta structure : pas de date_modification)
        // ---------------------------
        $stmt = $pdo->prepare("
            UPDATE modules 
            SET nom = ?, 
                slug = ?, 
                description = ?, 
                matiere = ?, 
                niveau = ?, 
                prix = ?, 
                image = ?, 
                actif = ?, 
                statut = ?
            WHERE id = ?
        ");

        $ok = $stmt->execute([
            $nom,
            $slug,
            $description,
            $matiere,
            $niveau,
            $prix,
            $image,
            $actif,
            $statut,
            $module_id
        ]);

        if ($ok) {
            $_SESSION['flash_success'] = "Module mis à jour avec succès.";
            header('Location: modules.php');
            exit;
        } else {
            $_SESSION['flash_error'] = "Erreur lors de l'enregistrement du module.";
        }
    }

    // On recharge les nouvelles valeurs en cas d’erreur
    $module = array_merge($module, [
        'nom'         => $nom,
        'slug'        => $slug,
        'description' => $description,
        'matiere'     => $matiere,
        'niveau'      => $niveau,
        'prix'        => $prix,
        'image'       => $image ?? $module['image'],
        'actif'       => $actif,
        'statut'      => $statut,
    ]);
}

require_once 'includes/header.php';
?>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Modifier le module</h2>
            <p class="text-muted mb-0 small">
                ID #<?php echo (int)$module['id']; ?> — créé le <?php echo htmlspecialchars($module['date_creation']); ?>
            </p>
        </div>
        <a href="modules.php" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Retour aux modules
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">

            <form method="POST" enctype="multipart/form-data" class="card shadow-sm border-0">
                <div class="card-body">

                    <div class="mb-3">
                        <label class="form-label">Nom du module <span class="text-danger">*</span></label>
                        <input type="text" id="nom" name="nom" class="form-control"
                               value="<?php echo htmlspecialchars($module['nom']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Slug <span class="text-danger">*</span></label>
                        <input type="text" id="slug" name="slug" class="form-control"
                               value="<?php echo htmlspecialchars($module['slug']); ?>" required>
                        <small class="text-muted">Utilisé dans les URLs. Exemple : revision-maths-ts1</small>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Matière <span class="text-danger">*</span></label>
                            <select name="matiere" class="form-select" required>
                                <option value="mathematiques" <?php echo $module['matiere']==='mathematiques'?'selected':''; ?>>Mathématiques</option>
                                <option value="physique"      <?php echo $module['matiere']==='physique'?'selected':''; ?>>Physique</option>
                                <option value="svt"           <?php echo $module['matiere']==='svt'?'selected':''; ?>>SVT</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Niveau <span class="text-danger">*</span></label>
                            <select name="niveau" class="form-select" required>
                                <option value="seconde_s"   <?php echo $module['niveau']==='seconde_s'?'selected':''; ?>>Seconde S</option>
                                <option value="premiere_s1" <?php echo $module['niveau']==='premiere_s1'?'selected':''; ?>>Première S1</option>
                                <option value="premiere_s2" <?php echo $module['niveau']==='premiere_s2'?'selected':''; ?>>Première S2</option>
                                <option value="terminale_s1"<?php echo $module['niveau']==='terminale_s1'?'selected':''; ?>>Terminale S1</option>
                                <option value="terminale_s2"<?php echo $module['niveau']==='terminale_s2'?'selected':''; ?>>Terminale S2</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="4"><?php
                            echo htmlspecialchars($module['description'] ?? '');
                        ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Prix (FCFA)</label>
                            <input type="number" name="prix" class="form-control"
                                   value="<?php echo (int)$module['prix']; ?>">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Statut</label>
                            <select name="statut" class="form-select">
                                <option value="actif"   <?php echo $module['statut']==='actif'?'selected':''; ?>>Actif</option>
                                <option value="inactif" <?php echo $module['statut']==='inactif'?'selected':''; ?>>Inactif</option>
                                <option value="archive" <?php echo $module['statut']==='archive'?'selected':''; ?>>Archivé</option>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3 d-flex align-items-end">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="actif" name="actif"
                                       <?php echo ((int)$module['actif'] === 1) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="actif">
                                    Visible sur le site
                                </label>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="mb-3">
                        <label class="form-label">Image du module</label><br>
                        <?php if (!empty($module['image'])): ?>
                            <img src="<?php echo htmlspecialchars($module['image']); ?>"
                                 alt="Image module"
                                 style="max-width: 180px;" class="img-thumbnail mb-2">
                            <br>
                        <?php endif; ?>
                        <input type="file" name="image_upload" class="form-control"
                               accept=".jpg,.jpeg,.png,.webp">
                        <small class="text-muted">
                            Laissez vide pour conserver l'image actuelle.
                        </small>
                    </div>

                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="modules.php" class="btn btn-outline-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i> Enregistrer les modifications
                    </button>
                </div>
                
            </form>

            
        </div>
    </div>

</div>
<script>
document.addEventListener("DOMContentLoaded", () => {
    const nomInput  = document.getElementById("nom");
    const slugInput = document.getElementById("slug");

    let manuel = false; // false = auto, true = l’admin modifie

    function slugify(txt) {
        return txt.toString()
            .normalize("NFD").replace(/[\u0300-\u036f]/g, "") 
            .toLowerCase()
            .replace(/[^a-z0-9]+/g, "-")
            .replace(/^-+|-+$/g, "");
    }

    nomInput.addEventListener("input", () => {
        if (!manuel) {
            slugInput.value = slugify(nomInput.value);
        }
    });

    slugInput.addEventListener("input", () => {
        manuel = true; // l'utilisateur a touché → on ne met plus à jour auto
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
