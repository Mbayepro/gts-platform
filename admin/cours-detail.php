<?php
require_once '../config.php';
require_once '../includes/database.php';

$page_title = 'Détail du Cours (Admin) - ' . SITE_NOM;
$message = '';
$erreur  = '';

$pdo = getDB();

// Récupération ID cours via GET (cohérent avec cours.php)
$cours_id = isset($_GET['cours_id']) ? (int)$_GET['cours_id'] : 0;

if ($cours_id <= 0) {
    header('Location: cours.php');
    exit;
}

// Récupération des données du cours
$cours = getCoursById($cours_id);

if (!$cours) {
    header('Location: cours.php');
    exit;
}

// Récupération chapitres, médias, objectifs
$chapitres = getChapitresByCours($cours_id);     // id, titre, description, duree, ordre...
$medias    = getMediasByCours($cours_id);        // id, chemin, nom_original, type_mime, taille
// Les objectifs seront récupérés plus bas dans le bloc d'affichage via getObjectifsByCours($cours_id)

// Libellés de niveaux (facultatif, pour affichage)
$libelles_niveaux = [
    'seconde_s'    => 'Seconde S',
    'premiere_s1'  => 'Première S1',
    'premiere_s2'  => 'Première S2',
    'terminale_s1' => 'Terminale S1',
    'terminale_s2' => 'Terminale S2',
];

$niveau_cours   = $cours['niveau'] ?? '';
$libelle_niveau = $libelles_niveaux[$niveau_cours] ?? ucfirst($niveau_cours ?: 'N/A');

$est_gratuit = ((int)$cours['prix'] === 0);

// Gestion des actions POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    /*
    |--------------------------------------------------
    | AJOUT D'UN CHAPITRE
    |--------------------------------------------------
    */
    if ($action === 'ajouter_chapitre') {
        $titre       = trim($_POST['titre'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $duree       = trim($_POST['duree'] ?? '');

        if ($titre === '') {
            $erreur = 'Le titre du chapitre est obligatoire.';
        } else {
            $stmtOrdre = $pdo->prepare("SELECT MAX(ordre) AS max_ordre FROM chapitres WHERE cours_id = ?");
            $stmtOrdre->execute([$cours_id]);
            $rowOrdre = $stmtOrdre->fetch(PDO::FETCH_ASSOC);
            $maxOrdre = $rowOrdre ? (int)$rowOrdre['max_ordre'] : 0;
            $newOrdre = $maxOrdre + 1;

            $stmtInsert = $pdo->prepare("
                INSERT INTO chapitres (cours_id, titre, description, duree, ordre, date_creation)
                VALUES (?, ?, ?, ?, ?, NOW())
            ");
            if ($stmtInsert->execute([$cours_id, $titre, $description, $duree, $newOrdre])) {
                $message   = 'Chapitre ajouté avec succès.';
                $chapitres = getChapitresByCours($cours_id);
            } else {
                $erreur = 'Erreur lors de l\'ajout du chapitre.';
            }
        }
    }

    /*
    |--------------------------------------------------
    | SUPPRESSION D'UN CHAPITRE
    |--------------------------------------------------
    */
    if ($action === 'supprimer_chapitre') {
        $chapitre_id = isset($_POST['chapitre_id']) ? (int)$_POST['chapitre_id'] : 0;

        if ($chapitre_id > 0) {
            $stmtDel = $pdo->prepare("DELETE FROM chapitres WHERE id = ? AND cours_id = ?");
            if ($stmtDel->execute([$chapitre_id, $cours_id])) {
                $message   = 'Chapitre supprimé avec succès.';
                $chapitres = getChapitresByCours($cours_id);
            } else {
                $erreur = 'Erreur lors de la suppression du chapitre.';
            }
        }
    }

    /*
    |--------------------------------------------------
    | SUPPRESSION D'UNE RESSOURCE MEDIA
    |--------------------------------------------------
    */
    if ($action === 'supprimer_media') {
        $media_id = isset($_POST['media_id']) ? (int)$_POST['media_id'] : 0;

        if ($media_id > 0) {
            $stmtMedia = $pdo->prepare("SELECT * FROM cours_medias WHERE id = ? AND cours_id = ?");
            $stmtMedia->execute([$media_id, $cours_id]);
            $media = $stmtMedia->fetch(PDO::FETCH_ASSOC);

            if ($media) {
                $cheminRelatif = $media['chemin']; // ex: uploads/cours/xxx.mp4
                $fichierPath   = realpath(__DIR__ . '/../' . $cheminRelatif);

                if ($fichierPath && strpos($fichierPath, realpath(__DIR__ . '/..')) === 0) {
                    @unlink($fichierPath);
                }

                $stmtDelMedia = $pdo->prepare("DELETE FROM cours_medias WHERE id = ? AND cours_id = ?");
                if ($stmtDelMedia->execute([$media_id, $cours_id])) {
                    $message = 'Ressource supprimée avec succès.';
                    $medias  = getMediasByCours($cours_id);
                } else {
                    $erreur = 'Erreur lors de la suppression de la ressource.';
                }
            }
        }
    }

    /*
    |--------------------------------------------------
    | OBJECTIFS : AJOUT / SUPPRESSION / MODIFICATION
    |--------------------------------------------------
    */

    // AJOUTER OBJECTIF
    if ($action === 'ajouter_objectif') {
        $texte = trim($_POST['objectif'] ?? '');

        if ($texte !== '') {
            $stmtOrdre = $pdo->prepare("SELECT MAX(ordre) AS max_ord FROM objectifs_cours WHERE cours_id = ?");
            $stmtOrdre->execute([$cours_id]);
            $maxOrdre = (int)($stmtOrdre->fetch()['max_ord'] ?? 0);

            $stmtAdd = $pdo->prepare("INSERT INTO objectifs_cours (cours_id, objectif, ordre) VALUES (?, ?, ?)");
            if ($stmtAdd->execute([$cours_id, $texte, $maxOrdre + 1])) {
                $message = "Objectif ajouté.";
            } else {
                $erreur = "Erreur lors de l'ajout de l'objectif.";
            }
        }
    }

    // SUPPRIMER OBJECTIF
    if ($action === 'supprimer_objectif') {
        $idObj = (int)($_POST['objectif_id'] ?? 0);
        if ($idObj > 0) {
            $stmtDelObj = $pdo->prepare("DELETE FROM objectifs_cours WHERE id = ? AND cours_id = ?");
            if ($stmtDelObj->execute([$idObj, $cours_id])) {
                $message = "Objectif supprimé.";
            } else {
                $erreur = "Erreur lors de la suppression de l'objectif.";
            }
        }
    }

    // MODIFIER OBJECTIF
    if ($action === 'modifier_objectif') {
        $idObj = (int)($_POST['objectif_id'] ?? 0);
        $texte = trim($_POST['objectif_modif'] ?? '');

        if ($idObj > 0 && $texte !== '') {
            $stmtUpd = $pdo->prepare("UPDATE objectifs_cours SET objectif = ? WHERE id = ? AND cours_id = ?");
            if ($stmtUpd->execute([$texte, $idObj, $cours_id])) {
                $message = "Objectif modifié.";
            } else {
                $erreur = "Erreur lors de la modification de l'objectif.";
            }
        }
    }
}

require_once 'includes/header.php';

// Fonctions utilitaires pour URLs d'images / médias (admin → remonter d'un niveau)
function admin_media_url(?string $path): ?string {
    if (!$path) {
        return null;
    }
    if (preg_match('~^https?://~i', $path)) {
        return $path;
    }
    return '../' . ltrim($path, '/');
}

$image_cours_url = admin_media_url($cours['image'] ?? '');
$video_cours_url = admin_media_url($cours['video_url'] ?? '');
$pdf_cours_url   = admin_media_url($cours['pdf_url'] ?? '');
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

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">
            <i class="bi bi-book-half me-2"></i>
            Détail du cours – Admin
        </h4>
        <p class="text-muted mb-0 small">
            Gestion du cours <strong><?php echo htmlspecialchars($cours['titre']); ?></strong> (ID #<?php echo (int)$cours['id']; ?>)
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="cours.php" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Retour à la liste
        </a>
        <a href="cours.php?edit=<?php echo (int)$cours['id']; ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-pencil-square me-1"></i> Modifier le cours
        </a>
    </div>
</div>

<div class="row g-4">

    <!-- Colonne principale -->
    <div class="col-lg-8">

        <!-- Carte infos cours -->
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex gap-3">
                    <?php if ($image_cours_url): ?>
                        <div style="width: 120px;">
                            <img src="<?php echo htmlspecialchars($image_cours_url); ?>"
                                 alt="Image du cours"
                                 class="img-fluid rounded">
                        </div>
                    <?php endif; ?>

                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="mb-1"><?php echo htmlspecialchars($cours['titre']); ?></h5>
                                <div class="d-flex flex-wrap gap-2">
                                    <span class="badge bg-info"><?php echo $libelle_niveau; ?></span>
                                    <span class="badge bg-secondary">
                                        <?php echo htmlspecialchars($cours['matiere'] ?? 'Matière ?'); ?>
                                    </span>
                                    <?php if ($est_gratuit): ?>
                                        <span class="badge bg-success">Gratuit</span>
                                    <?php else: ?>
                                        <span class="badge bg-dark">Premium</span>
                                    <?php endif; ?>
                                    <span class="badge bg-<?php 
                                        echo $cours['statut'] === 'publie' ? 'success' : 
                                             ($cours['statut'] === 'brouillon' ? 'warning' : 'secondary');
                                    ?>">
                                        Statut : <?php echo ucfirst($cours['statut']); ?>
                                    </span>
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold">
                                    <?php if ($est_gratuit): ?>
                                        0 FCFA
                                    <?php else: ?>
                                        <?php echo number_format((int)$cours['prix'], 0, ',', ' '); ?> FCFA
                                    <?php endif; ?>
                                </div>
                                <small class="text-muted">Prix automatique</small>
                            </div>
                        </div>

                        <div class="row mt-3 text-muted small">
                            <div class="col-md-4 mb-2">
                                <i class="bi bi-clock me-1"></i>
                                Durée : <strong><?php echo htmlspecialchars($cours['duree'] ?: 'Non précisé'); ?></strong>
                            </div>
                            <div class="col-md-4 mb-2">
                                <i class="bi bi-people me-1"></i>
                                Inscrits : <strong><?php echo (int)($cours['nombre_inscrits'] ?? 0); ?></strong>
                            </div>
                            <div class="col-md-4 mb-2">
                                <i class="bi bi-star-fill me-1 text-warning"></i>
                                Note : <strong><?php echo number_format((float)($cours['note_moyenne'] ?? 0), 1, ',', ' '); ?>/5</strong>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if (!empty($cours['description'])): ?>
                    <hr>
                    <p class="mb-0 text-muted">
                        <?php echo nl2br(htmlspecialchars($cours['description'])); ?>
                    </p>
                <?php endif; ?>
            </div>
        </div>

        <!-- OBJECTIFS DU COURS -->
        <div class="card mb-4 border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">
                        <i class="bi bi-bullseye text-primary me-2"></i>
                        Ce que l'élève va apprendre
                    </h6>
                    <small class="text-muted">Drag & Drop pour réorganiser l'ordre des objectifs</small>
                </div>
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalAjouterObjectif">
                    <i class="bi bi-plus-circle me-1"></i> Ajouter
                </button>
            </div>

            <div class="card-body">
                <?php $objectifs = getObjectifsByCours($cours_id); ?>

                <?php if (empty($objectifs)): ?>
                    <p class="text-muted small mb-0">Aucun objectif enregistré pour ce cours.</p>
                <?php else: ?>
                    <ul id="listeObjectifs" class="list-group">
                        <?php foreach ($objectifs as $objectif): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center objectif-item"
                                data-id="<?php echo (int)$objectif['id']; ?>"
                                draggable="true">

                                <span class="handle text-muted me-3" style="cursor:grab;">
                                    <i class="bi bi-grip-vertical"></i>
                                </span>

                                <span class="flex-grow-1">
                                    <?php echo htmlspecialchars($objectif['objectif']); ?>
                                </span>

                                <div class="d-flex gap-2">
                                    <!-- Modifier -->
                                    <button class="btn btn-outline-secondary btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalModifierObjectif"
                                            data-id="<?php echo (int)$objectif['id']; ?>"
                                            data-text="<?php echo htmlspecialchars($objectif['objectif'], ENT_QUOTES); ?>">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    <!-- Supprimer -->
                                    <form method="POST" onsubmit="return confirm('Supprimer cet objectif ?');">
                                        <input type="hidden" name="action" value="supprimer_objectif">
                                        <input type="hidden" name="objectif_id" value="<?php echo (int)$objectif['id']; ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>

                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>

        <!-- Médias principaux -->
        <?php if ($image_cours_url || $video_cours_url || $pdf_cours_url): ?>
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="mb-0">
                        <i class="bi bi-collection-play me-2 text-primary"></i>
                        Médias principaux du cours
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <?php if ($image_cours_url): ?>
                            <div class="col-md-6">
                                <h6 class="small text-muted mb-1">
                                    <i class="bi bi-image me-1"></i>Image principale
                                </h6>
                                <img src="<?php echo htmlspecialchars($image_cours_url); ?>"
                                     class="img-fluid rounded border">
                            </div>
                        <?php endif; ?>

                        <?php if ($video_cours_url): ?>
                            <div class="col-md-6">
                                <h6 class="small text-muted mb-1">
                                    <i class="bi bi-camera-video me-1"></i>Vidéo principale
                                </h6>
                                <video controls class="w-100 rounded border" style="max-height: 260px;">
                                    <source src="<?php echo htmlspecialchars($video_cours_url); ?>">
                                </video>
                            </div>
                        <?php endif; ?>

                        <?php if ($pdf_cours_url): ?>
                            <div class="col-12 mt-2">
                                <h6 class="small text-muted mb-1">
                                    <i class="bi bi-file-earmark-pdf me-1"></i>Document principal (PDF)
                                </h6>
                                <a href="<?php echo htmlspecialchars($pdf_cours_url); ?>" target="_blank"
                                   class="btn btn-outline-danger btn-sm">
                                    Ouvrir le PDF principal
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Ressources multiples -->
        <div class="card mb-4 border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    <i class="bi bi-folder2-open me-2 text-primary"></i>
                    Ressources supplémentaires
                </h6>
                <span class="badge bg-light text-muted">
                    <?php echo count($medias); ?> fichier(s)
                </span>
            </div>
            <div class="card-body">
                <?php if (empty($medias)): ?>
                    <p class="text-muted mb-0 small">Aucune ressource supplémentaire pour ce cours.</p>
                <?php else: ?>
                    <?php foreach ($medias as $media): ?>
                        <?php
                            $mime      = $media['type_mime'];
                            $urlMedia  = admin_media_url($media['chemin']);
                            $nom       = $media['nom_original'];
                            $mediaId   = (int)$media['id'];

                            $type      = 'Autre';
                            $icon      = 'bi-question-circle';
                            $badgeClass = 'bg-secondary';

                            if (strpos($mime, 'video') !== false) {
                                $type       = 'Vidéo';
                                $icon       = 'bi-camera-video';
                                $badgeClass = 'bg-primary';
                            } elseif (strpos($mime, 'audio') !== false) {
                                $type       = 'Audio';
                                $icon       = 'bi-music-note-beamed';
                                $badgeClass = 'bg-success';
                            } elseif (strpos($mime, 'image') !== false) {
                                $type       = 'Image';
                                $icon       = 'bi-image';
                                $badgeClass = 'bg-info';
                            } elseif (stripos($mime, 'pdf') !== false) {
                                $type       = 'PDF';
                                $icon       = 'bi-file-earmark-pdf';
                                $badgeClass = 'bg-danger';
                            }
                        ?>
                        <div class="d-flex align-items-center justify-content-between border rounded-3 p-2 mb-2">
                            <div class="d-flex align-items-center">
                                <span class="badge <?php echo $badgeClass; ?> me-2">
                                    <i class="bi <?php echo $icon; ?>"></i>
                                </span>
                                <div>
                                    <div class="small fw-semibold">
                                        <?php echo htmlspecialchars($nom); ?>
                                    </div>
                                    <div class="small text-muted">
                                        <?php echo htmlspecialchars($type . ' • ' . $mime); ?>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <a href="<?php echo htmlspecialchars($urlMedia); ?>" target="_blank"
                                   class="btn btn-light btn-sm">
                                    <i class="bi bi-box-arrow-up-right"></i>
                                </a>
                                <form method="POST" onsubmit="return confirm('Supprimer cette ressource ?');">
                                    <input type="hidden" name="action" value="supprimer_media">
                                    <input type="hidden" name="media_id" value="<?php echo $mediaId; ?>">
                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Chapitres + Drag & Drop -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">
                        <i class="bi bi-journal-text me-2 text-primary"></i>
                        Chapitres du cours
                    </h6>
                    <small class="text-muted">Glisser / déposer pour réorganiser l’ordre.</small>
                </div>
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalChapitre">
                    <i class="bi bi-plus-circle me-1"></i> Ajouter un chapitre
                </button>
            </div>
            <div class="card-body">

                <?php if (empty($chapitres)): ?>
                    <p class="text-muted mb-0 small">Aucun chapitre pour le moment.</p>
                <?php else: ?>

                    <div class="accordion" id="accordionChapitres">
                        <div id="chaptersList">
                            <?php foreach ($chapitres as $index => $chapitre): ?>
                                <?php
                                    $chapitreId = (int)$chapitre['id'];
                                    $ordre      = (int)$chapitre['ordre'];
                                ?>
                                <div class="accordion-item mb-2 sortable-chapter"
                                     data-chapitre-id="<?php echo $chapitreId; ?>"
                                     draggable="true">
                                    <h2 class="accordion-header" id="heading<?php echo $chapitreId; ?>">
                                        <button class="accordion-button collapsed d-flex align-items-center"
                                                type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#collapse<?php echo $chapitreId; ?>">
                                            <span class="me-2 text-muted drag-handle">
                                                <i class="bi bi-grip-vertical"></i>
                                            </span>
                                            <span class="me-2 fw-bold">
                                                <?php echo ($index + 1) . '.'; ?>
                                            </span>
                                            <span>
                                                <?php echo htmlspecialchars($chapitre['titre']); ?>
                                                <?php if (!empty($chapitre['duree'])): ?>
                                                    <small class="text-muted ms-2">
                                                        (<?php echo htmlspecialchars($chapitre['duree']); ?>)
                                                    </small>
                                                <?php endif; ?>
                                            </span>
                                        </button>
                                    </h2>
                                    <div id="collapse<?php echo $chapitreId; ?>"
                                         class="accordion-collapse collapse"
                                         data-bs-parent="#accordionChapitres">
                                        <div class="accordion-body">
                                            <?php if (!empty($chapitre['description'])): ?>
                                                <p class="text-muted">
                                                    <?php echo nl2br(htmlspecialchars($chapitre['description'])); ?>
                                                </p>
                                            <?php else: ?>
                                                <p class="text-muted small fst-italic">
                                                    Pas de description pour ce chapitre.
                                                </p>
                                            <?php endif; ?>

                                            <div class="d-flex justify-content-between align-items-center mt-3">
                                                <div class="small text-muted">
                                                    Ordre actuel : <strong><?php echo $ordre; ?></strong>
                                                </div>
                                                <div class="d-flex gap-2">
                                                    <form method="POST"
                                                          onsubmit="return confirm('Supprimer ce chapitre ?');">
                                                        <input type="hidden" name="action" value="supprimer_chapitre">
                                                        <input type="hidden" name="chapitre_id" value="<?php echo $chapitreId; ?>">
                                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                                            <i class="bi bi-trash me-1"></i> Supprimer
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Colonne latérale -->
    <div class="col-lg-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-speedometer2 me-2 text-primary"></i> Résumé rapide</h6>
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-3 small">
                    <li class="d-flex justify-content-between mb-2">
                        <span>Cours ID</span>
                        <strong>#<?php echo (int)$cours['id']; ?></strong>
                    </li>
                    <li class="d-flex justify-content-between mb-2">
                        <span>Chapitres</span>
                        <strong><?php echo count($chapitres); ?></strong>
                    </li>
                    <li class="d-flex justify-content-between mb-2">
                        <span>Ressources</span>
                        <strong><?php echo count($medias); ?></strong>
                    </li>
                    <li class="d-flex justify-content-between mb-2">
                        <span>Statut</span>
                        <strong><?php echo ucfirst($cours['statut']); ?></strong>
                    </li>
                    <li class="d-flex justify-content-between mb-2">
                        <span>Date création</span>
                        <strong><?php echo htmlspecialchars($cours['date_creation']); ?></strong>
                    </li>
                </ul>

                <hr>

                <p class="small text-muted mb-1">
                    Ce tableau de bord est réservé à l’équipe GTS pour la gestion interne.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Modal ajout chapitre -->
<div class="modal fade" id="modalChapitre" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-plus-circle me-2"></i>
                        Ajouter un chapitre
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">

                    <input type="hidden" name="action" value="ajouter_chapitre">

                    <div class="mb-3">
                        <label class="form-label">Titre du chapitre <span class="text-danger">*</span></label>
                        <input type="text" name="titre" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description (facultatif)</label>
                        <textarea name="description" class="form-control" rows="4"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Durée (facultatif)</label>
                        <input type="text" name="duree" class="form-control" placeholder="Ex: 20 min">
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i> Ajouter
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Ajouter Objectif -->
<div class="modal fade" id="modalAjouterObjectif" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="action" value="ajouter_objectif">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle me-2"></i>Ajouter un objectif</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label">Objectif</label>
                    <input type="text" name="objectif" required class="form-control"
                           placeholder="Ex : Maîtriser les équations du premier degré">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Ajouter</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Modifier Objectif -->
<div class="modal fade" id="modalModifierObjectif" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="action" value="modifier_objectif">
                <input type="hidden" id="objectif_id_modif" name="objectif_id">

                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-pencil me-2"></i>Modifier l'objectif</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <label class="form-label">Objectif</label>
                    <input type="text" id="objectif_text_modif" name="objectif_modif" required class="form-control">
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- SCRIPT DRAG & DROP CHAPITRES -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const list = document.getElementById('chaptersList');
    if (!list) return;

    let dragSrcEl = null;

    function handleDragStart(e) {
        dragSrcEl = this;
        e.dataTransfer.effectAllowed = 'move';
        e.dataTransfer.setData('text/plain', this.dataset.chapitreId);
        this.classList.add('dragging');
    }

    function handleDragOver(e) {
        e.preventDefault();
        e.dataTransfer.dropEffect = 'move';

        const dragging = document.querySelector('.sortable-chapter.dragging');
        if (!dragging) return;

        const target = e.target.closest('.sortable-chapter');
        if (!target || target === dragging) return;

        const bounding = target.getBoundingClientRect();
        const offset = e.clientY - bounding.top;

        if (offset > bounding.height / 2) {
            target.parentNode.insertBefore(dragging, target.nextSibling);
        } else {
            target.parentNode.insertBefore(dragging, target);
        }
    }

    function handleDragEnd() {
        this.classList.remove('dragging');
        sendNewOrderToServer();
    }

    function sendNewOrderToServer() {
        const items = list.querySelectorAll('.sortable-chapter');
        const ordre = [];
        items.forEach(function (item) {
            ordre.push(item.dataset.chapitreId);
        });

        fetch('ajax-update-ordre.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                cours_id: <?php echo (int)$cours_id; ?>,
                ordre: ordre
            })
        })
        .then(response => response.json())
        .then(data => {
            if (!data.success) {
                console.error('Erreur lors de la mise à jour de l\'ordre :', data.message);
            }
        })
        .catch(err => {
            console.error('Erreur réseau:', err);
        });
    }

    const items = list.querySelectorAll('.sortable-chapter');
    items.forEach(function (item) {
        item.addEventListener('dragstart', handleDragStart);
        item.addEventListener('dragover', handleDragOver);
        item.addEventListener('dragend', handleDragEnd);
    });
});
</script>

<!-- SCRIPT MODAL + DRAG & DROP OBJECTIFS -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    // Pré-remplissage du modal de modification d'objectif
    var modalModif = document.getElementById('modalModifierObjectif');
    if (modalModif) {
        modalModif.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            if (!button) return;
            var id   = button.getAttribute('data-id');
            var text = button.getAttribute('data-text') || '';

            document.getElementById('objectif_id_modif').value = id;
            document.getElementById('objectif_text_modif').value = text;
        });
    }

    // Drag & Drop pour les objectifs
    const listObj = document.getElementById('listeObjectifs');
    if (!listObj) return;

    let current = null;

    listObj.querySelectorAll('.objectif-item').forEach(li => {
        li.addEventListener('dragstart', () => {
            current = li;
        });

        li.addEventListener('dragover', (e) => {
            e.preventDefault();
            const target = e.target.closest('.objectif-item');
            if (target && target !== current) {
                const bounding = target.getBoundingClientRect();
                const offset = e.clientY - bounding.top;
                if (offset > bounding.height / 2) {
                    target.after(current);
                } else {
                    target.before(current);
                }
            }
        });

        li.addEventListener('dragend', () => {
            const ordre = [];
            listObj.querySelectorAll('.objectif-item').forEach(item => {
                ordre.push(item.dataset.id);
            });

            fetch('ajax-update-ordre-objectifs.php', {
                method: 'POST',
                headers: {'Content-Type':'application/json'},
                body: JSON.stringify({
                    cours_id: <?php echo (int)$cours_id; ?>,
                    ordre: ordre
                })
            }).catch(err => console.error(err));
        });
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>
