<?php
require_once '../config.php';
require_once '../includes/database.php';
require_once 'includes/header.php';

$page_title = "Gestion des Chapitres - GTS";

// Récupérer liste des cours
$pdo = getDB();
$cours_liste = $pdo->query("SELECT id, titre, niveau, matiere FROM cours ORDER BY date_creation DESC")->fetchAll();

// Sélection d’un cours
$cours_id = isset($_GET['cours']) ? (int)$_GET['cours'] : 0;

$chapitres = [];
if ($cours_id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM chapitres WHERE cours_id = ? ORDER BY ordre ASC");
    $stmt->execute([$cours_id]);
    $chapitres = $stmt->fetchAll();
}

// Ajouter chapitre
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === "ajouter") {
    $titre = trim($_POST['titre']);
    $description = trim($_POST['description']);
    $duree = trim($_POST['duree']);

    $stmt = $pdo->prepare("SELECT COALESCE(MAX(ordre),0)+1 FROM chapitres WHERE cours_id = ?");
    $stmt->execute([$cours_id]);
    $ordre = $stmt->fetchColumn();

    $stmt = $pdo->prepare("INSERT INTO chapitres (cours_id, titre, description, duree, ordre) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$cours_id, $titre, $description, $duree, $ordre]);

    header("Location: chapitres.php?cours=".$cours_id);
    exit;
}

// Delete chapitre
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM chapitres WHERE id = ?");
    $stmt->execute([(int)$_GET['delete']]);
    header("Location: chapitres.php?cours=".$cours_id);
    exit;
}

?>

<div class="card p-4">

    <h3 class="mb-4"><i class="bi bi-list-ol"></i> Gestion des chapitres</h3>

    <form method="GET" class="mb-4">
        <label class="form-label fw-bold">Choisir le cours :</label>
        <select name="cours" class="form-select" onchange="this.form.submit()">
            <option value="">Sélectionner...</option>
            <?php foreach ($cours_liste as $c): ?>
                <option value="<?php echo $c['id']; ?>" <?php echo $cours_id == $c['id'] ? 'selected' : '' ?>>
                    <?php echo htmlspecialchars($c['titre']); ?> (<?php echo $c['matiere']; ?>, <?php echo $c['niveau']; ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </form>

    <?php if ($cours_id > 0): ?>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="text-primary">Chapitres du cours</h5>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalChapitre">
                <i class="bi bi-plus-circle"></i> Ajouter un chapitre
            </button>
        </div>

        <ul class="list-group" id="sortable">
            <?php foreach ($chapitres as $ch): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center draggable"
                    draggable="true" data-id="<?php echo $ch['id']; ?>">
                    <div>
                        <i class="bi bi-grip-vertical me-2 text-muted"></i>
                        <strong><?php echo htmlspecialchars($ch['titre']); ?></strong>
                        <?php if (!empty($ch['duree'])): ?>
                            <small class="text-muted"> – <?php echo htmlspecialchars($ch['duree']); ?></small>
                        <?php endif; ?>
                        <div class="text-muted small"><?php echo htmlspecialchars($ch['description']); ?></div>
                    </div>

                    <a href="?cours=<?php echo $cours_id; ?>&delete=<?php echo $ch['id']; ?>" 
                       class="btn btn-sm btn-danger"
                       onclick="return confirm('Supprimer ce chapitre ?');">
                        <i class="bi bi-trash"></i>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>

    <?php endif; ?>

</div>

<!-- Modal Ajouter -->
<div class="modal fade" id="modalChapitre" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Ajouter un Chapitre</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="action" value="ajouter">

                    <label class="form-label fw-bold">Titre :</label>
                    <input type="text" class="form-control" name="titre" required>

                    <label class="form-label mt-3">Description :</label>
                    <textarea class="form-control" name="description" rows="3"></textarea>

                    <label class="form-label mt-3">Durée :</label>
                    <input type="text" class="form-control" name="duree" placeholder="ex : 2h30">
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button class="btn btn-primary" type="submit">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const list = document.getElementById("sortable");

let dragging;

list.addEventListener("dragstart", e => {
    dragging = e.target;
    e.dataTransfer.effectAllowed = "move";
});

list.addEventListener("dragover", e => {
    e.preventDefault();
    const after = [...list.querySelectorAll(".draggable")].find(item =>
        e.clientY <= item.offsetTop + item.offsetHeight / 2);
    if (after) list.insertBefore(dragging, after);
    else list.appendChild(dragging);
});

list.addEventListener("drop", () => {
    const ordered = [...list.querySelectorAll(".draggable")].map(i => i.dataset.id);

    fetch("save-order-chapitres.php", {
        method: "POST",
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({ordre: ordered})
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
