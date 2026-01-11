<?php
require_once 'config.php';
require_once 'includes/database.php';
require_once 'includes/premium.php';

$page_title = 'Détail du Cours - ' . SITE_NOM;

// Récupération ID cours
$cours_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$cours    = getCoursById($cours_id);

if (!$cours) {
    header('Location: catalogue.php');
    exit;
}

// Récupération chapitres / objectifs / médias
$chapitres = getChapitresByCours($cours_id);
$objectifs = getObjectifsByCours($cours_id);
$medias    = getMediasByCours($cours_id);

// Niveaux front (affichage propre)
$libelles_niveaux_front = [
    'seconde_s'    => 'Seconde S',
    'premiere_s1'  => 'Première S1',
    'premiere_s2'  => 'Première S2',
    'terminale_s1' => 'Terminale S1',
    'terminale_s2' => 'Terminale S2'
];

$niveau_cours   = $cours['niveau'];
$libelle_niveau = $libelles_niveaux_front[$niveau_cours] ?? ucfirst($niveau_cours);

// Gratuit ou Premium
$est_gratuit = ((int)$cours['prix'] === 0);

// Matières (depuis config.php)
global $matieres;

// Vérification user connecté
$utilisateur_id = isset($_SESSION['utilisateur_id']) ? (int)$_SESSION['utilisateur_id'] : 0;

// Vérification accès Premium (utilisateurAPremium défini dans database.php)
$a_premium = false;
if ($utilisateur_id > 0 && !$est_gratuit) {
    $a_premium = utilisateurAPremium($utilisateur_id, $niveau_cours);
}

include 'includes/header.php';
?>

<!-- Breadcrumb -->
<section class="py-4 bg-light">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
                <li class="breadcrumb-item"><a href="catalogue.php">Catalogue</a></li>
                <li class="breadcrumb-item active"><?php echo htmlspecialchars($cours['titre']); ?></li>
            </ol>
        </nav>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">

            <!-- Contenu principal -->
            <div class="col-lg-8">

                <div class="card mb-4">
                    <?php
                    // Image du cours : si relative, on peut éventuellement la préfixer par SITE_URL
                    $image_cours = $cours['image'];
                    ?>
                    <img src="<?php echo htmlspecialchars($image_cours); ?>"
                         class="card-img-top"
                         alt="<?php echo htmlspecialchars($cours['titre']); ?>">

                    <div class="card-body">

                        <!-- BADGES -->
                        <div class="mb-3 d-flex flex-wrap align-items-center gap-2">
                            <span class="badge-niveau badge-<?php echo htmlspecialchars($niveau_cours); ?>">
                                <?php echo $libelle_niveau; ?>
                            </span>

                            <?php if (isset($matieres[$cours['matiere']])): ?>
                                <span class="badge bg-secondary">
                                    <?php echo $matieres[$cours['matiere']]; ?>
                                </span>
                            <?php endif; ?>

                            <?php if ($est_gratuit): ?>
                                <span class="badge bg-success">Gratuit</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark">Premium niveau</span>
                            <?php endif; ?>
                        </div>

                        <!-- Titre -->
                        <h1 class="mb-3"><?php echo htmlspecialchars($cours['titre']); ?></h1>

                        <!-- Mini rating -->
                        <div class="d-flex align-items-center mb-3">
                            <div class="me-2">
                                <?php
                                $note = (float)$cours['note_moyenne'];
                                for ($i = 0; $i < 5; $i++):
                                    $active = $i < floor($note);
                                    ?>
                                    <i class="bi bi-star-fill <?php echo $active ? 'text-warning' : 'text-muted'; ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <span class="text-muted">
                                <?php echo number_format($note, 1, ',', ' '); ?>
                                (<?php echo (int)$cours['nombre_avis']; ?> avis)
                            </span>
                        </div>

                        <p class="lead mb-3">
                            <?php echo htmlspecialchars($cours['description']); ?>
                        </p>

                        <!-- Bloc "Ce que tu vas apprendre" (Objectifs) -->
                        <?php if (!empty($objectifs)): ?>
                            <div class="mb-4 p-3 rounded-3" style="background:#f5f8ff;">
                                <h4 class="mb-3"><i class="bi bi-check2-circle text-primary me-2"></i>Ce que tu vas apprendre</h4>
                                <ul class="list-unstyled mb-0">
                                    <?php foreach ($objectifs as $objectif): ?>
                                        <li class="mb-2">
                                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                                            <?php echo htmlspecialchars($objectif['objectif']); ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <!-- Description complète -->
                        <h4 class="mt-4">Description du cours</h4>
                        <p class="text-muted">
                            <?php echo nl2br(htmlspecialchars($cours['description_longue'])); ?>
                        </p>

                        <!-- Contenu principal : vidéo / PDF du cours (si définis dans la table cours) -->
                        <?php
                        $has_main_video = !empty($cours['video_url']);
                        $has_main_pdf   = !empty($cours['pdf_url']);
                        ?>

                        <?php if ($has_main_video || $has_main_pdf): ?>
                            <div class="mt-4 mb-4 p-3 rounded-3 border">
                                <h4 class="mb-3">
                                    <i class="bi bi-collection-play text-primary me-2"></i>Contenu principal
                                </h4>

                                <?php if ($has_main_video): ?>
                                    <div class="mb-3">
                                        <h6 class="mb-2"><i class="bi bi-camera-video me-2"></i>Vidéo principale</h6>
                                        <!-- Si c'est un lien YouTube ou autre plateforme -->
                                        <?php if (strpos($cours['video_url'], 'youtube.com') !== false || strpos($cours['video_url'], 'youtu.be') !== false): ?>
                                            <div class="ratio ratio-16x9">
                                                <iframe src="<?php echo htmlspecialchars($cours['video_url']); ?>"
                                                        title="Vidéo du cours"
                                                        allowfullscreen></iframe>
                                            </div>
                                        <?php else: ?>
                                            <!-- Fichier vidéo direct -->
                                            <video controls class="w-100 rounded shadow-sm" style="max-height: 400px;">
                                                <source src="<?php echo htmlspecialchars($cours['video_url']); ?>">
                                            </video>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>

                                <?php if ($has_main_pdf): ?>
                                    <div class="mt-3">
                                        <h6 class="mb-2"><i class="bi bi-file-earmark-pdf me-2"></i>Document principal (PDF)</h6>
                                        <a href="<?php echo htmlspecialchars($cours['pdf_url']); ?>"
                                           target="_blank"
                                           class="btn btn-outline-danger btn-sm">
                                            Ouvrir le document PDF
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <!-- RESSOURCES SUPPLÉMENTAIRES (cours_medias) -->
                        <?php if (!empty($medias)): ?>
                            <div class="card mt-4 mb-4">
                                <div class="card-header bg-white">
                                    <h4 class="mb-0">
                                        <i class="bi bi-folder2-open text-primary me-2"></i>
                                        Ressources du cours
                                    </h4>
                                </div>
                                <div class="card-body">

                                    <?php foreach ($medias as $media): ?>
                                        <?php
                                            $mime       = $media['type_mime'];
                                            $fichierUrl = SITE_URL . $media['chemin']; // ex: http://localhost/gts/uploads/cours/...
                                        ?>

                                        <!-- VIDEO -->
                                        <?php if (strpos($mime, 'video') !== false): ?>
                                            <div class="mb-4">
                                                <h6 class="text-primary">
                                                    <i class="bi bi-camera-video me-2"></i>Vidéo
                                                    <small class="text-muted">(<?php echo htmlspecialchars($media['nom_original']); ?>)</small>
                                                </h6>
                                                <video controls class="w-100 rounded shadow-sm" style="max-height: 350px;">
                                                    <source src="<?php echo $fichierUrl; ?>" type="<?php echo htmlspecialchars($mime); ?>">
                                                </video>
                                            </div>
                                        <?php endif; ?>

                                        <!-- AUDIO -->
                                        <?php if (strpos($mime, 'audio') !== false): ?>
                                            <div class="mb-4">
                                                <h6 class="text-success">
                                                    <i class="bi bi-music-note-beamed me-2"></i>Audio
                                                    <small class="text-muted">(<?php echo htmlspecialchars($media['nom_original']); ?>)</small>
                                                </h6>
                                                <audio controls class="w-100">
                                                    <source src="<?php echo $fichierUrl; ?>" type="<?php echo htmlspecialchars($mime); ?>">
                                                </audio>
                                            </div>
                                        <?php endif; ?>

                                        <!-- IMAGE -->
                                        <?php if (strpos($mime, 'image') !== false): ?>
                                            <div class="mb-4">
                                                <h6 class="text-info">
                                                    <i class="bi bi-image me-2"></i>Image
                                                    <small class="text-muted">(<?php echo htmlspecialchars($media['nom_original']); ?>)</small>
                                                </h6>
                                                <img src="<?php echo $fichierUrl; ?>" class="img-fluid rounded shadow-sm">
                                            </div>
                                        <?php endif; ?>

                                        <!-- PDF -->
                                        <?php if ($mime === 'application/pdf' || stripos($mime, 'pdf') !== false): ?>
                                            <div class="mb-4">
                                                <h6 class="text-danger">
                                                    <i class="bi bi-file-earmark-pdf me-2"></i>Document PDF
                                                    <small class="text-muted">(<?php echo htmlspecialchars($media['nom_original']); ?>)</small>
                                                </h6>
                                                <a href="<?php echo $fichierUrl; ?>" target="_blank" class="btn btn-outline-danger btn-sm">
                                                    Ouvrir le PDF
                                                </a>
                                            </div>
                                        <?php endif; ?>

                                    <?php endforeach; ?>

                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- CHAPITRES -->
              <h4 class="mt-5" id="contenu">
    <i class="bi bi-journal-text text-primary me-2"></i> Contenu du cours
</h4>

<?php if (!empty($chapitres)): ?>

    <div class="accordion mt-3" id="accordionChapitres">

        <?php foreach ($chapitres as $index => $chapitre): ?>

            <div class="accordion-item">
                <h2 class="accordion-header" id="heading<?php echo $chapitre['id']; ?>">

                    <button class="accordion-button collapsed" type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapse<?php echo $chapitre['id']; ?>">
                        
                        <strong class="me-2"><?php echo ($index + 1) . '.'; ?></strong>
                        <?php echo htmlspecialchars($chapitre['titre']); ?>
                    </button>
                </h2>

                <div id="collapse<?php echo $chapitre['id']; ?>"
                     class="accordion-collapse collapse"
                     data-bs-parent="#accordionChapitres">

                    <div class="accordion-body">

                        <p class="text-muted">
                            <?php echo nl2br(htmlspecialchars($chapitre['description'])); ?>
                        </p>

                        <?php if (!empty($chapitre['duree'])): ?>
                            <div class="badge bg-secondary">
                                Durée estimée : <?php echo htmlspecialchars($chapitre['duree']); ?>
                            </div>
                        <?php endif; ?>

                        <hr>

                        <?php if ($est_gratuit || $a_premium): ?>
                            <button class="btn btn-success btn-sm">
                                Accéder au chapitre
                            </button>
                        <?php else: ?>
                            <div class="alert alert-warning p-2">
                                <i class="bi bi-lock-fill"></i>
                                Contenu Premium — Activez l’accès pour consulter ce chapitre.
                            </div>
                        <?php endif; ?>

                    </div>
                </div>

            </div>

        <?php endforeach; ?>

    </div>

<?php else: ?>
    <p class="text-muted">Aucun chapitre ajouté pour le moment.</p>
<?php endif; ?>


                <!-- Avis -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-chat-left-text me-2"></i> Avis des élèves</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info mb-0">
                            Le module d'avis n'est pas encore activé.
                        </div>
                    </div>
                </div>

            </div>

            <!-- SIDEBAR -->
            <div class="col-lg-4">
                <div class="card sticky-top" style="top: 100px;">
                    <div class="card-body">

                        <div class="text-center mb-4">
                            <?php if ($est_gratuit): ?>
                                <h3 class="text-success mb-0">Gratuit</h3>
                                <small class="text-muted">Accès libre à ce cours</small>
                            <?php else: ?>
                                <h3 class="text-primary mb-0">Premium <?php echo $libelle_niveau; ?></h3>
                                <small class="text-muted">10 000 FCFA / niveau</small>
                            <?php endif; ?>
                        </div>

                        <!-- Infos rapides -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between mb-2">
                                <span><i class="bi bi-clock me-1"></i>Durée</span>
                                <strong><?php echo htmlspecialchars($cours['duree'] ?: 'Non précisé'); ?></strong>
                            </div>

                            <div class="d-flex justify-content-between mb-2">
                                <span><i class="bi bi-person-badge me-1"></i>Formateur</span>
                                <strong>
                                    <?php
                                    echo $cours['formateur_id']
                                        ? 'Prof. ' . htmlspecialchars($cours['formateur_id'])
                                        : 'Non précisé';
                                    ?>
                                </strong>
                            </div>

                            <div class="d-flex justify-content-between mb-2">
                                <span><i class="bi bi-bar-chart-line me-1"></i>Inscrits</span>
                                <strong><?php echo (int)$cours['nombre_inscrits']; ?></strong>
                            </div>

                            <div class="d-flex justify-content-between">
                                <span><i class="bi bi-star-fill me-1"></i>Note</span>
                                <strong><?php echo number_format((float)$cours['note_moyenne'], 1, ',', ' '); ?>/5</strong>
                            </div>
                        </div>

                        <!-- Boutons d'action -->
                        <?php if ($est_gratuit): ?>
                            <a href="#contenu" class="btn btn-outline-success w-100 btn-lg mb-2">
                                Accéder au contenu
                            </a>
                        <?php else: ?>
                            <?php if ($a_premium): ?>
                                <a href="#contenu" class="btn btn-success w-100 btn-lg mb-2">
                                    Vous avez déjà Premium
                                </a>
                            <?php elseif ($utilisateur_id): ?>
                                <form method="POST" action="premium-acheter.php">
                                    <input type="hidden" name="niveau" value="<?php echo htmlspecialchars($niveau_cours); ?>">
                                    <button class="btn btn-primary w-100 btn-lg mb-2">
                                        Activer Premium – 10 000 FCFA
                                    </button>
                                </form>
                            <?php else: ?>
                                <a href="connexion.php?redirect=cours-detail.php?id=<?php echo $cours['id']; ?>"
                                   class="btn btn-primary w-100 btn-lg mb-2">
                                    Se connecter pour débloquer
                                </a>
                            <?php endif; ?>
                        <?php endif; ?>

                        <a href="inscription.php" class="btn btn-outline-primary w-100">
                            Créer un compte
                        </a>

                        <hr>
                        <div class="text-center">
                            <small class="text-muted">
                                <i class="bi bi-shield-check text-success"></i> Paiement sécurisé et accès garanti
                            </small>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
