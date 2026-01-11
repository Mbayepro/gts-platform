<?php
require_once '../config.php';
require_once '../includes/database.php';

$page_title = 'Gestion des Cours - GTS';
$message = '';
$erreur  = '';

$pdo = getDB();

/**
 * Upload d'un fichier unique (image / vidéo / audio / pdf)
 * Retourne le chemin relatif (ex: 'uploads/cours/monfichier.mp4') ou null
 */
function uploadSingleMedia(string $inputName, array $extensionsAutorisees): ?string
{
    if (
        !isset($_FILES[$inputName]) ||
        !is_array($_FILES[$inputName]) ||
        $_FILES[$inputName]['error'] !== UPLOAD_ERR_OK ||
        !is_uploaded_file($_FILES[$inputName]['tmp_name'])
    ) {
        return null;
    }

    $nomOriginal = $_FILES[$inputName]['name'];
    $tmp         = $_FILES[$inputName]['tmp_name'];
    $ext         = strtolower(pathinfo($nomOriginal, PATHINFO_EXTENSION));

    if (!in_array($ext, $extensionsAutorisees, true)) {
        return null;
    }

    // Dossier d'upload
    $racine    = realpath(__DIR__ . '/..');
    $uploadDir = $racine . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'cours';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0775, true);
    }

    $base      = preg_replace('/[^a-zA-Z0-9_\.\-]/', '_', pathinfo($nomOriginal, PATHINFO_FILENAME));
    $finalName = 'cours_main_' . uniqid() . '_' . $base . '.' . $ext;
    $dest      = $uploadDir . DIRECTORY_SEPARATOR . $finalName;

    if (move_uploaded_file($tmp, $dest)) {
        // Chemin relatif utilisable dans <img src="">, <video src="">, etc.
        return 'uploads/cours/' . $finalName;
    }

    return null;
}

/**
 * S'assure que la table cours_medias existe
 */
function ensureCoursMediasTable(PDO $pdo): void
{
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS cours_medias (
            id INT AUTO_INCREMENT PRIMARY KEY,
            cours_id INT NOT NULL,
            chemin VARCHAR(255) NOT NULL,
            nom_original VARCHAR(255) NOT NULL,
            type_mime VARCHAR(100) NOT NULL,
            taille INT NOT NULL,
            date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX(cours_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
}

require_once 'includes/header.php';

// Traitement des actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    /*
    |--------------------------------------------------
    | CRÉATION D'UN COURS
    |--------------------------------------------------
    */
    if ($action === 'creer') {
        $titre              = trim($_POST['titre'] ?? '');
        $description        = trim($_POST['description'] ?? '');
        $description_longue = trim($_POST['description_longue'] ?? '');
        $niveau             = $_POST['niveau'] ?? '';
        $matiere            = $_POST['matiere'] ?? '';
        $type_cours         = $_POST['type_cours'] ?? 'gratuit';

        // Champs texte (liens éventuels)
        $video_url   = trim($_POST['video_url'] ?? '');
        $audio_url   = trim($_POST['audio_url'] ?? '');
        $pdf_url     = trim($_POST['pdf_url'] ?? '');
        $objectifs   = trim($_POST['objectifs'] ?? '');
        $duree       = trim($_POST['duree'] ?? '');
        $image_champ = trim($_POST['image'] ?? '');
        $statut      = $_POST['statut'] ?? 'brouillon';

        // Prix automatique : 0 si gratuit, 10 000 si premium
        $prix = ($type_cours === 'premium') ? 10000 : 0;

        if (empty($titre) || empty($niveau) || empty($matiere)) {
            $erreur = 'Veuillez remplir tous les champs obligatoires (Titre, Niveau, Matière).';
        } else {
            // Upload image principale (optionnel) – priorité au fichier envoyé
            $image_upload = uploadSingleMedia('image_upload', ['jpg', 'jpeg', 'png', 'webp']);
            if ($image_upload) {
                $image = $image_upload;
            } elseif ($image_champ !== '') {
                // URL / chemin saisi à la main
                $image = $image_champ;
            } else {
                $image = 'assets/img/cours/default.jpg';
            }

            // Upload vidéo, audio, PDF (si fichiers envoyés, ils écrasent les liens texte)
            $video_upload = uploadSingleMedia('video_upload', ['mp4', 'webm', 'mov', 'mkv']);
            $audio_upload = uploadSingleMedia('audio_upload', ['mp3', 'm4a', 'ogg', 'wav']);
            $pdf_upload   = uploadSingleMedia('pdf_upload',   ['pdf']);

            if ($video_upload) {
                $video_url = $video_upload;
            }
            if ($audio_upload) {
                $audio_url = $audio_upload;
            }
            if ($pdf_upload) {
                $pdf_url = $pdf_upload;
            }

            // INSERT adapté à la nouvelle table cours
            $stmt = $pdo->prepare("
                INSERT INTO cours 
                (titre, description, description_longue, video_url, audio_url, pdf_url, image, duree, objectifs, 
                 niveau, matiere, prix, statut)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");

            if ($stmt->execute([
                $titre,
                $description,
                $description_longue,
                $video_url,
                $audio_url,
                $pdf_url,
                $image,
                $duree,
                $objectifs,
                $niveau,
                $matiere,
                $prix,
                $statut
            ])) {
                $cours_id = (int)$pdo->lastInsertId();

                // S'assurer que la table cours_medias existe
                ensureCoursMediasTable($pdo);

                // Upload des ressources multiples (images / pdf / audio / vidéos)
                $racine    = realpath(__DIR__ . '/..');
                $uploadDir = $racine . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'cours';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0775, true);
                }

                if (isset($_FILES['ressources']) && is_array($_FILES['ressources']['name'])) {
                    $allowed = ['jpg','jpeg','png','mp3','m4a','ogg','wav','pdf','mp4','webm','mov','mkv'];
                    $total   = count($_FILES['ressources']['name']);

                    for ($i = 0; $i < $total; $i++) {
                        $name  = $_FILES['ressources']['name'][$i];
                        $tmp   = $_FILES['ressources']['tmp_name'][$i];
                        $size  = (int)$_FILES['ressources']['size'][$i];
                        $error = (int)$_FILES['ressources']['error'][$i];

                        if ($error !== UPLOAD_ERR_OK || !is_uploaded_file($tmp)) {
                            continue;
                        }

                        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                        if (!in_array($ext, $allowed, true)) {
                            continue;
                        }

                        $base      = preg_replace('/[^a-zA-Z0-9_\.\-]/','_', pathinfo($name, PATHINFO_FILENAME));
                        $finalName = 'cours_' . $cours_id . '_' . uniqid() . '_' . $base . '.' . $ext;
                        $dest      = $uploadDir . DIRECTORY_SEPARATOR . $finalName;

                        $mime = function_exists('mime_content_type')
                            ? mime_content_type($tmp)
                            : ($_FILES['ressources']['type'][$i] ?? 'application/octet-stream');

                        if (move_uploaded_file($tmp, $dest)) {
                            // Chemin relatif cohérent avec le reste
                            $cheminRelatif = 'uploads/cours/' . $finalName;

                            $stmtMedia = $pdo->prepare("
                                INSERT INTO cours_medias (cours_id, chemin, nom_original, type_mime, taille)
                                VALUES (?, ?, ?, ?, ?)
                            ");
                            $stmtMedia->execute([$cours_id, $cheminRelatif, $name, $mime, $size]);
                        }
                    }
                }

                $message = 'Cours créé avec succès !';
            } else {
                $erreur = 'Erreur lors de la création du cours.';
            }
        }
    }

    /*
    |--------------------------------------------------
    | MODIFICATION D'UN COURS
    |--------------------------------------------------
    */
    if ($action === 'modifier') {
        $id                 = intval($_POST['id'] ?? 0);
        $titre              = trim($_POST['titre'] ?? '');
        $description        = trim($_POST['description'] ?? '');
        $description_longue = trim($_POST['description_longue'] ?? '');
        $niveau             = $_POST['niveau'] ?? '';
        $matiere            = $_POST['matiere'] ?? '';
        $type_cours         = $_POST['type_cours'] ?? 'gratuit';

        $video_url = trim($_POST['video_url'] ?? '');
        $audio_url = trim($_POST['audio_url'] ?? '');
        $pdf_url   = trim($_POST['pdf_url'] ?? '');
        $objectifs = trim($_POST['objectifs'] ?? '');
        $duree     = trim($_POST['duree'] ?? '');
        $image_champ = trim($_POST['image'] ?? '');
        $statut      = $_POST['statut'] ?? 'brouillon';

        // Prix automatique
        $prix = ($type_cours === 'premium') ? 10000 : 0;

        if (empty($titre) || empty($niveau) || empty($matiere)) {
            $erreur = 'Veuillez remplir tous les champs obligatoires (Titre, Niveau, Matière).';
        } else {
            // On récupère l'ancien cours pour conserver les anciens chemins si besoin
            $stmtOld = $pdo->prepare("SELECT * FROM cours WHERE id = ?");
            $stmtOld->execute([$id]);
            $old = $stmtOld->fetch(PDO::FETCH_ASSOC);

            if (!$old) {
                $erreur = "Cours introuvable.";
            } else {
                // Image principale
                $image_upload = uploadSingleMedia('image_upload', ['jpg', 'jpeg', 'png', 'webp']);
                if ($image_upload) {
                    $image = $image_upload;
                } elseif ($image_champ !== '') {
                    $image = $image_champ;
                } else {
                    $image = $old['image'] ?: 'assets/img/cours/default.jpg';
                }

                // Fichiers uploadés : s'il y a un nouveau fichier, on écrase l'ancien chemin
                $video_upload = uploadSingleMedia('video_upload', ['mp4', 'webm', 'mov', 'mkv']);
                $audio_upload = uploadSingleMedia('audio_upload', ['mp3', 'm4a', 'ogg', 'wav']);
                $pdf_upload   = uploadSingleMedia('pdf_upload',   ['pdf']);

                if ($video_upload) {
                    $video_url = $video_upload;
                } elseif ($video_url === '' && !empty($old['video_url'])) {
                    // si champ texte vide mais ancien chemin existant, on le garde
                    $video_url = $old['video_url'];
                }

                if ($audio_upload) {
                    $audio_url = $audio_upload;
                } elseif ($audio_url === '' && !empty($old['audio_url'])) {
                    $audio_url = $old['audio_url'];
                }

                if ($pdf_upload) {
                    $pdf_url = $pdf_upload;
                } elseif ($pdf_url === '' && !empty($old['pdf_url'])) {
                    $pdf_url = $old['pdf_url'];
                }

                $stmt = $pdo->prepare("
                    UPDATE cours 
                    SET titre = ?, 
                        description = ?, 
                        description_longue = ?, 
                        video_url = ?, 
                        audio_url = ?, 
                        pdf_url = ?, 
                        image = ?, 
                        duree = ?, 
                        objectifs = ?, 
                        niveau = ?, 
                        matiere = ?, 
                        prix = ?, 
                        statut = ?
                    WHERE id = ?
                ");

                if ($stmt->execute([
                    $titre,
                    $description,
                    $description_longue,
                    $video_url,
                    $audio_url,
                    $pdf_url,
                    $image,
                    $duree,
                    $objectifs,
                    $niveau,
                    $matiere,
                    $prix,
                    $statut,
                    $id
                ])) {
                    // S'assurer que la table cours_medias existe
                    ensureCoursMediasTable($pdo);

                    // Upload de nouvelles ressources éventuelles
                    $racine    = realpath(__DIR__ . '/..');
                    $uploadDir = $racine . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'cours';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0775, true);
                    }

                    if (isset($_FILES['ressources']) && is_array($_FILES['ressources']['name'])) {
                        $allowed = ['jpg','jpeg','png','mp3','m4a','ogg','wav','pdf','mp4','webm','mov','mkv'];
                        $total   = count($_FILES['ressources']['name']);

                        for ($i = 0; $i < $total; $i++) {
                            $name  = $_FILES['ressources']['name'][$i];
                            $tmp   = $_FILES['ressources']['tmp_name'][$i];
                            $size  = (int)$_FILES['ressources']['size'][$i];
                            $error = (int)$_FILES['ressources']['error'][$i];

                            if ($error !== UPLOAD_ERR_OK || !is_uploaded_file($tmp)) {
                                continue;
                            }

                            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                            if (!in_array($ext, $allowed, true)) {
                                continue;
                            }

                            $base      = preg_replace('/[^a-zA-Z0-9_\.\-]/','_', pathinfo($name, PATHINFO_FILENAME));
                            $finalName = 'cours_' . $id . '_' . uniqid() . '_' . $base . '.' . $ext;
                            $dest      = $uploadDir . DIRECTORY_SEPARATOR . $finalName;

                            $mime = function_exists('mime_content_type')
                                ? mime_content_type($tmp)
                                : ($_FILES['ressources']['type'][$i] ?? 'application/octet-stream');

                            if (move_uploaded_file($tmp, $dest)) {
                                $cheminRelatif = 'uploads/cours/' . $finalName;

                                $stmtMedia = $pdo->prepare("
                                    INSERT INTO cours_medias (cours_id, chemin, nom_original, type_mime, taille)
                                    VALUES (?, ?, ?, ?, ?)
                                ");
                                $stmtMedia->execute([$id, $cheminRelatif, $name, $mime, $size]);
                            }
                        }
                    }

                    $message = 'Cours modifié avec succès !';
                } else {
                    $erreur = 'Erreur lors de la modification du cours.';
                }
            }
        }
    }

    /*
    |--------------------------------------------------
    | SUPPRESSION D'UN COURS
    |--------------------------------------------------
    */
    if ($action === 'supprimer') {
        $id = intval($_POST['id'] ?? 0);
        $stmt = $pdo->prepare("DELETE FROM cours WHERE id = ?");
        if ($stmt->execute([$id])) {
            $message = 'Cours supprimé avec succès !';
        } else {
            $erreur = 'Erreur lors de la suppression du cours.';
        }
    }
}

// Récupération des cours
$cours_liste = $pdo->query("SELECT * FROM cours ORDER BY date_creation DESC")->fetchAll(PDO::FETCH_ASSOC);

// Cours à modifier
$cours_edit = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = $pdo->prepare("SELECT * FROM cours WHERE id = ?");
    $stmt->execute([$id]);
    $cours_edit = $stmt->fetch(PDO::FETCH_ASSOC);
}

$prix_edit       = $cours_edit ? (int)$cours_edit['prix'] : 0;
$is_premium_edit = $cours_edit && $prix_edit > 0;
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

<div class="card-admin shadow-sm border-0 mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1">
                    <i class="bi bi-book me-2"></i>Gestion des Cours
                </h4>
                <p class="text-muted mb-0 small">
                    Crée, organise et pilote tous les cours GTS (gratuits et premium).
                </p>
            </div>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCours">
                <i class="bi bi-plus-circle me-1"></i> Nouveau Cours
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;">ID</th>
                        <th>Titre</th>
                        <th>Niveau</th>
                        <th>Matière</th>
                        <th>Type</th>
                        <th>Prix</th>
                        <th>Statut</th>
                        <th>Créé le</th>
                        <th class="text-end" style="width: 80px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($cours_liste)): ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            <i class="bi bi-inbox mb-2" style="font-size: 1.5rem;"></i><br>
                            Aucun cours trouvé pour le moment.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($cours_liste as $cours): ?>
                        <?php
                            $isPremium = ((int)$cours['prix'] > 0);
                        ?>
                        <tr>
                            <td class="text-muted">#<?php echo (int)$cours['id']; ?></td>
                            <td>
                                <div class="fw-semibold">
                                    <?php echo htmlspecialchars($cours['titre']); ?>
                                </div>
                                <?php if (!empty($cours['description'])): ?>
                                    <div class="text-muted small">
                                        <?php echo htmlspecialchars(mb_strimwidth($cours['description'], 0, 80, '...')); ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-info">
                                    <?php echo htmlspecialchars($cours['niveau']); ?>
                                </span>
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
                            <td>
                                <?php if ((int)$cours['prix'] === 0): ?>
                                    <span class="text-success fw-semibold">0 FCFA</span>
                                <?php else: ?>
                                    <span class="fw-bold">
                                        <?php echo number_format($cours['prix'], 0, ',', ' '); ?> FCFA
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-<?php 
                                    echo $cours['statut'] === 'publie' ? 'success' : 
                                         ($cours['statut'] === 'brouillon' ? 'warning' : 'secondary');
                                ?>">
                                    <?php echo ucfirst($cours['statut']); ?>
                                </span>
                            </td>
                            <td class="text-muted small">
                                <?php echo htmlspecialchars($cours['date_creation']); ?>
                            </td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-light border dropdown-toggle"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a class="dropdown-item"
                                               href="cours-detail.php?cours_id=<?php echo (int)$cours['id']; ?>">
                                                <i class="bi bi-eye me-2"></i> Détails du cours
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item"
                                               href="?edit=<?php echo (int)$cours['id']; ?>">
                                                <i class="bi bi-pencil-square me-2"></i> Modifier
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item"
                                               href="chapitres.php?cours_id=<?php echo (int)$cours['id']; ?>">
                                                <i class="bi bi-list-ul me-2"></i> Gérer les chapitres
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form method="POST" onsubmit="return confirm('Supprimer ce cours ?');">
                                                <input type="hidden" name="action" value="supprimer">
                                                <input type="hidden" name="id" value="<?php echo (int)$cours['id']; ?>">
                                                <button type="submit" class="dropdown-item text-danger">
                                                    <i class="bi bi-trash me-2"></i> Supprimer
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Création/Modification -->
<div class="modal fade" id="modalCours" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <?php echo $cours_edit ? 'Modifier le Cours' : 'Nouveau Cours'; ?>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="action" value="<?php echo $cours_edit ? 'modifier' : 'creer'; ?>">
                    <?php if ($cours_edit): ?>
                        <input type="hidden" name="id" value="<?php echo (int)$cours_edit['id']; ?>">
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-lg-8">
                            <div class="mb-3">
                                <label class="form-label">Titre <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="titre" required
                                       value="<?php echo $cours_edit ? htmlspecialchars($cours_edit['titre']) : ''; ?>">
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Niveau <span class="text-danger">*</span></label>
                                    <select class="form-select" name="niveau" required>
                                        <option value="">Sélectionner</option>
                                        <option value="seconde_s"    <?php echo ($cours_edit && $cours_edit['niveau'] === 'seconde_s') ? 'selected' : ''; ?>>Seconde S</option>
                                        <option value="premiere_s1"  <?php echo ($cours_edit && $cours_edit['niveau'] === 'premiere_s1') ? 'selected' : ''; ?>>Première S1</option>
                                        <option value="premiere_s2"  <?php echo ($cours_edit && $cours_edit['niveau'] === 'premiere_s2') ? 'selected' : ''; ?>>Première S2</option>
                                        <option value="terminale_s1" <?php echo ($cours_edit && $cours_edit['niveau'] === 'terminale_s1') ? 'selected' : ''; ?>>Terminale S1</option>
                                        <option value="terminale_s2" <?php echo ($cours_edit && $cours_edit['niveau'] === 'terminale_s2') ? 'selected' : ''; ?>>Terminale S2</option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Matière <span class="text-danger">*</span></label>
                                    <select class="form-select" name="matiere" required>
                                        <option value="">Sélectionner</option>
                                        <option value="mathematiques" <?php echo ($cours_edit && $cours_edit['matiere'] === 'mathematiques') ? 'selected' : ''; ?>>Mathématiques</option>
                                        <option value="physique"      <?php echo ($cours_edit && $cours_edit['matiere'] === 'physique') ? 'selected' : ''; ?>>Physique-Chimie</option>
                                        <option value="svt"           <?php echo ($cours_edit && $cours_edit['matiere'] === 'svt') ? 'selected' : ''; ?>>SVT</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Description courte</label>
                                <textarea class="form-control" name="description" rows="2"><?php echo $cours_edit ? htmlspecialchars($cours_edit['description']) : ''; ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Description longue</label>
                                <textarea class="form-control" name="description_longue" rows="4"><?php echo $cours_edit ? htmlspecialchars($cours_edit['description_longue']) : ''; ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Objectifs du cours</label>
                                <textarea class="form-control" name="objectifs" rows="3"
                                          placeholder="Ex : Maîtriser les limites et la continuité des fonctions..."><?php
                                    echo $cours_edit ? htmlspecialchars($cours_edit['objectifs']) : '';
                                ?></textarea>
                            </div>

                        </div>

                        <!-- Colonne droite : type de cours + média principaux -->
                        <div class="col-lg-4">
                            <div class="border rounded p-3 mb-3">
                                <label class="form-label fw-bold">Type du cours</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="type_cours" id="type_gratuit"
                                           value="gratuit" <?php echo (!$cours_edit || $prix_edit === 0) ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="type_gratuit">Gratuit</label>
                                </div>
                                <div class="form-check mt-1">
                                    <input class="form-check-input" type="radio" name="type_cours" id="type_premium"
                                           value="premium" <?php echo ($cours_edit && $is_premium_edit) ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="type_premium">Premium – 10 000 FCFA</label>
                                </div>
                                <small class="text-muted d-block mt-1">
                                    Le prix est calculé automatiquement selon le type.
                                </small>

                                <div class="mt-3">
                                    <label class="form-label">Prix (automatique)</label>
                                    <input type="number" id="prix" class="form-control"
                                           value="<?php echo $cours_edit ? (int)$prix_edit : 0; ?>" readonly>
                                </div>

                                <div class="mt-3">
                                    <label class="form-label">Durée (ex : 20 heures)</label>
                                    <input type="text" class="form-control" name="duree"
                                           value="<?php echo $cours_edit ? htmlspecialchars($cours_edit['duree']) : ''; ?>">
                                </div>

                                <div class="mt-3">
                                    <label class="form-label">URL Image (optionnel)</label>
                                    <input type="url" class="form-control" name="image"
                                           placeholder="Ou laissez vide si upload"
                                           value="<?php echo $cours_edit ? htmlspecialchars($cours_edit['image']) : ''; ?>">
                                </div>

                                <div class="mt-3">
                                    <label class="form-label">Image (upload)</label>
                                    <input type="file" class="form-control" name="image_upload" accept=".jpg,.jpeg,.png,.webp">
                                </div>

                                <div class="mt-3">
                                    <label class="form-label">Statut</label>
                                    <select class="form-select" name="statut">
                                        <option value="brouillon" <?php echo ($cours_edit && $cours_edit['statut'] === 'brouillon') ? 'selected' : ''; ?>>Brouillon</option>
                                        <option value="publie"    <?php echo ($cours_edit && $cours_edit['statut'] === 'publie') ? 'selected' : ''; ?>>Publié</option>
                                        <option value="archive"   <?php echo ($cours_edit && $cours_edit['statut'] === 'archive') ? 'selected' : ''; ?>>Archivé</option>
                                    </select>
                                </div>
                            </div>

                            <div class="border rounded p-3">
                                <h6 class="fw-bold mb-2">Média principaux</h6>

                                <div class="mb-3">
                                    <label class="form-label">Vidéo (lien externe)</label>
                                    <input type="url" class="form-control" name="video_url"
                                           placeholder="Lien YouTube / autre (facultatif)"
                                           value="<?php echo $cours_edit ? htmlspecialchars($cours_edit['video_url']) : ''; ?>">
                                    <small class="text-muted">Ou uploadez un fichier vidéo ci-dessous.</small>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Vidéo (upload)</label>
                                    <input type="file" class="form-control" name="video_upload" 
                                           accept=".mp4,.webm,.mov,.mkv">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Audio (lien externe)</label>
                                    <input type="url" class="form-control" name="audio_url"
                                           placeholder="Lien audio (facultatif)"
                                           value="<?php echo $cours_edit ? htmlspecialchars($cours_edit['audio_url']) : ''; ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Audio (upload)</label>
                                    <input type="file" class="form-control" name="audio_upload" 
                                           accept=".mp3,.m4a,.ogg,.wav">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">PDF (lien externe)</label>
                                    <input type="url" class="form-control" name="pdf_url"
                                           placeholder="Lien PDF (facultatif)"
                                           value="<?php echo $cours_edit ? htmlspecialchars($cours_edit['pdf_url']) : ''; ?>">
                                </div>
                                <div class="mb-1">
                                    <label class="form-label">PDF (upload)</label>
                                    <input type="file" class="form-control" name="pdf_upload" accept=".pdf">
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="mb-3">
                        <h6 class="mb-2">Ressources supplémentaires (multiples)</h6>
                        <input type="file" class="form-control" name="ressources[]" multiple 
                               accept=".jpg,.jpeg,.png,.mp3,.m4a,.ogg,.wav,.pdf,.mp4,.webm,.mov,.mkv">
                        <small class="text-muted">
                            Vous pouvez ajouter plusieurs images, audios, PDF ou vidéos supplémentaires pour ce cours.
                        </small>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i> <?php echo $cours_edit ? 'Modifier' : 'Créer'; ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if ($cours_edit): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var modal = new bootstrap.Modal(document.getElementById('modalCours'));
    modal.show();
});
</script>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const prixField    = document.getElementById('prix');
    const radioGratuit = document.getElementById('type_gratuit');
    const radioPremium = document.getElementById('type_premium');

    function updatePrix() {
        if (radioGratuit && radioGratuit.checked) {
            prixField.value = 0;
        } else if (radioPremium && radioPremium.checked) {
            prixField.value = 10000;
        }
    }

    if (radioGratuit) radioGratuit.addEventListener('change', updatePrix);
    if (radioPremium) radioPremium.addEventListener('change', updatePrix);

    updatePrix();
});
</script>

<?php require_once 'includes/footer.php'; ?>
