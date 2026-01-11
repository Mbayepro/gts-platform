<?php
require_once '../config.php';
require_once '../includes/database.php';
require_once 'includes/header.php';

$page_title = "Ajouter un Module - GTS";

// Variables par défaut
$nom = $description = $matiere = $niveau = "";
$prix = 0;
$actif = 1;
$image_upload = "";

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom']);
    $description = trim($_POST['description']);
    $matiere = $_POST['matiere'];
    $niveau = $_POST['niveau'];
    $prix = (int) $_POST['prix'];
    $actif = isset($_POST['actif']) ? 1 : 0;
    $slug = isset($_POST['slug']) ? trim($_POST['slug']) : '';

    // Génération slug côté serveur si vide
    $slug = $slug !== '' ? $slug : strtolower(
        preg_replace(
            ['/[^a-z0-9]+/','/^-+|-+$/'],
            ['-',''],
            iconv('UTF-8','ASCII//TRANSLIT', $nom)
        )
    );

    // Validation
    if ($nom === "") $errors[] = "Le nom du module est obligatoire.";
    if ($matiere === "") $errors[] = "Veuillez sélectionner une matière.";
    if ($niveau === "") $errors[] = "Veuillez sélectionner un niveau.";
    if ($slug === "") $errors[] = "Le slug généré est vide. Merci de saisir un nom valide.";

    // Gestion upload image facultatif
    if (!empty($_FILES['image']['name'])) {
        $dossier = "../uploads/modules/";
        if (!is_dir($dossier)) mkdir($dossier, 0777, true);

        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image_upload = "module_" . time() . "." . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], $dossier . $image_upload);
    }

    // Si pas d'erreurs → Préparer slug unique puis Insert
    if (empty($errors)) {
        $pdo = getDB();

        // Rendre le slug unique si nécessaire
        $slugBase = $slug;
        $suffix = 2;
        $stmtCheck = $pdo->prepare("SELECT id FROM modules WHERE slug = ? LIMIT 1");
        while (true) {
            $stmtCheck->execute([$slug]);
            if (!$stmtCheck->fetch()) break;
            $slug = $slugBase . '-' . $suffix;
            $suffix++;
        }

        $stmt = $pdo->prepare("\n            INSERT INTO modules (nom, slug, description, matiere, niveau, prix, actif, image, date_creation)\n            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())\n        ");

        $stmt->execute([
            $nom,
            $slug,
            $description,
            $matiere,
            $niveau,
            $prix,
            $actif,
            $image_upload
        ]);
        $newId = $pdo->lastInsertId();
if ($image_upload === "") {
    $image_upload = getModuleImageAuto($matiere);
    $pdo->prepare("UPDATE modules SET image = ? WHERE id = ?")
        ->execute([$image_upload, $newId]);
}

        $success = "Module ajouté avec succès.";
        $nom = $description = "";
        $prix = 0;
        $image_upload = "";
    }
}
?>

<div class="container py-4">
    <h2 class="mb-4">Ajouter un Module</h2>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $err) echo "- " . $err . "<br>"; ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="card p-4 shadow-lg">

        <div class="mb-3">
            <label class="form-label">Nom du module *</label>
            <input type="text" id="nom" name="nom" class="form-control" value="<?php echo htmlspecialchars($nom); ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4"><?php echo htmlspecialchars($description); ?></textarea>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Matière *</label>
                <select name="matiere" class="form-select">
                    <option value="">Sélectionner...</option>
                    <?php foreach ($matieres as $k => $label): ?>
                        <option value="<?php echo $k; ?>"><?php echo $label; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Niveau *</label>
                <select name="niveau" class="form-select">
                    <option value="">Sélectionner...</option>
                    <?php foreach ($niveaux as $k => $label): ?>
                        <option value="<?php echo $k; ?>"><?php echo $label; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Prix (FCFA)</label>
            <input type="number" name="prix" min="0" class="form-control" value="<?php echo $prix; ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Image du module (facultatif)</label>
            <input type="file" name="image" accept="image/*" class="form-control">
            <small class="text-muted">
                Si aucune image n’est envoyée, une image automatique sera utilisée selon la matière.
            </small>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" name="actif" class="form-check-input" checked>
            <label class="form-check-label">Activer ce module</label>
        </div>

        <button class="btn btn-primary w-100">Créer le module</button>
    </form>
    
</div>
<script>
document.addEventListener("DOMContentLoaded", () => {
    const nomInput  = document.getElementById("nom");
    const slugInput = document.getElementById("slug");
    if (!nomInput || !slugInput) return;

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
        <div class="mb-3">
            <label class="form-label">Slug (URL)</label>
            <input type="text" id="slug" name="slug" class="form-control" value="<?php echo htmlspecialchars($slug ?? ''); ?>" placeholder="ex: module-de-maths">
            <small class="text-muted">Généré automatiquement à partir du nom. Vous pouvez le modifier.</small>
        </div>
