<?php
require_once 'config.php';
require_once 'includes/database.php';
require_once 'includes/premium.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$page_title = "Tableau de bord – Élève – " . SITE_NOM;

// Vérification élève connecté
if (!isset($_SESSION['utilisateur_id']) || $_SESSION['role'] !== 'eleve') {
    header("Location: connexion.php");
    exit;
}

$pdo = getDB();
$eleve_id = (int)$_SESSION['utilisateur_id'];

// Infos élève
$stmt = $pdo->prepare("
    SELECT id, nom, prenom, niveau 
    FROM utilisateurs 
    WHERE id = ?
");
$stmt->execute([$eleve_id]);
$eleve = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$eleve) {
    echo "Erreur : élève introuvable.";
    exit;
}

$niveau = $eleve['niveau'];

// Récupération Premium
$premium_info = getAccesPremium($eleve_id, $niveau);
$is_premium = $premium_info !== null;

// Chargement des cours du niveau
$stmtCours = $pdo->prepare("
    SELECT id, titre, matiere, niveau, image, prix
    FROM cours 
    WHERE niveau = ?
    ORDER BY matiere ASC
");
$stmtCours->execute([$niveau]);
$cours = $stmtCours->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>

<style>
.dashboard-hero {
    background: linear-gradient(145deg, #0052CC, #003590);
    padding: 2.8rem 1rem;
    border-radius: 15px;
    color: white;
    box-shadow: 0 8px 25px rgba(0,0,0,0.25);
}
.dashboard-hero h2 {
    font-weight: 700;
}
.badge-premium-active {
    background: linear-gradient(145deg, #FFD700, #ffb300);
    color: #111;
    padding: 0.6rem 1.5rem;
    border-radius: 30px;
    font-weight: 700;
    font-size: .95rem;
    box-shadow: 0px 2px 6px rgba(0,0,0,0.2);
}
.badge-premium-expire {
    background: #555;
    padding: 0.6rem 1.5rem;
    border-radius: 30px;
    color: white;
    font-weight: 600;
}
.cours-card-modern {
    border-radius: 15px;
    overflow: hidden;
    background: white;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    transition: 0.3s;
}
.cours-card-modern:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 35px rgba(0,0,0,0.15);
}
.cours-card-modern img {
    height: 180px;
    object-fit: cover;
}
.premium-lock-overlay {
    background: rgba(255,215,0,0.12);
    border: 2px dashed #ffbf00;
    color: #d89a00;
    padding: 6px 10px;
    border-radius: 8px;
    font-size: .85rem;
    font-weight: 600;
}
</style>
<style>

:root {
    --gts-bleu: #0052CC;
    --gts-bleu-dark: #003590;
    --gts-jaune: #FFD700;
    --gts-bg: #f4f7fb;
    --radius: 18px;
}

/* Conteneur général */
body {
    background: var(--gts-bg);
}

/* SECTION HERO MODERNE */
.dashboard-hero {
    background: linear-gradient(135deg, var(--gts-bleu), var(--gts-bleu-dark));
    padding: 3rem 2rem;
    border-radius: var(--radius);
    color: white;
    text-align: center;
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.25);
}

.dashboard-hero::after {
    content: "";
    position: absolute;
    right: -80px;
    top: -80px;
    width: 200px;
    height: 200px;
    background: rgba(255,255,255,0.09);
    border-radius: 50%;
}

.dashboard-hero h2 {
    font-weight: 700;
}

.dashboard-hero p {
    font-size: 1.05rem;
}

/* PREMIUM BADGES */
.badge-premium-active {
    display: inline-block;
    background: linear-gradient(135deg, #FFE97A, #FFCF00);
    color: #242424;
    padding: 10px 22px;
    border-radius: 40px;
    font-weight: 700;
    font-size: 1rem;
    margin-top: 12px;
    box-shadow: 0 3px 15px rgba(255, 217, 0, 0.4);
}

.premium-action-btn {
    padding: 12px 22px;
    font-size: 1.05rem;
    font-weight: 700;
    border-radius: var(--radius);
    background: var(--gts-jaune);
    color: #222;
    border: none;
    box-shadow: 0 3px 15px rgba(255, 217, 0, 0.4);
}

.badge-premium-expire {
    display: inline-block;
    background: #444;
    padding: 10px 22px;
    border-radius: 40px;
    color: white;
    font-weight: 600;
}

/* CARDS COURS */
.cours-card {
    border-radius: var(--radius);
    background: white;
    overflow: hidden;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    transition: 0.25s;
}

.cours-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.15);
}

.cours-card img {
    height: 170px;
    object-fit: cover;
}

.cours-card .title {
    font-weight: 700;
}

.lock-badge {
    background: rgba(255, 215, 0, 0.15);
    border: 1px dashed #f4c400;
    padding: 5px 10px;
    color: #caa000;
    border-radius: 8px;
    font-weight: 600;
}

.btn-cours {
    margin-top: 8px;
    font-weight: 600;
    border-radius: var(--radius);
    padding: 10px;
}

</style>

<section class="container py-4">

    <!-- HERO -->
    <div class="dashboard-hero mb-5">
        
        <h2>Bienvenue, <?php echo htmlspecialchars($eleve['prenom']); ?> 👋</h2>

        <p class="mt-2">Niveau d'étude :</p>
        <div class="fs-3 fw-bold">
            <?php echo strtoupper(htmlspecialchars($niveau)); ?>
        </div>

        <div class="mt-3">
            <a href="mes-achats.php" class="btn btn-light fw-bold px-4">
                <i class="bi bi-receipt"></i> Historique d'achats
            </a>
        </div>

        <?php if ($is_premium): ?>
            <div class="badge-premium-active mt-4">
                <i class="bi bi-patch-check-fill"></i>
                Premium actif – Expire le 
                <?php echo date('d/m/Y', strtotime($premium_info['date_fin'])); ?>
            </div>
        <?php else: ?>
            <div class="badge-premium-expire mt-4">
                <i class="bi bi-exclamation-triangle-fill"></i>
                Accès Standard — Premium non activé
            </div>

            <form action="premium-acheter.php" method="POST" class="mt-3">
                <input type="hidden" name="niveau" value="<?php echo htmlspecialchars($niveau); ?>">
                <button class="premium-action-btn">
                    <i class="bi bi-stars"></i> Activer Premium – 10 000 FCFA / 1 an
                </button>
            </form>
        <?php endif; ?>

    </div>


    <!-- Liste des cours -->
    <h3 class="fw-bold mb-4 text-primary">Cours disponibles</h3>

    <div class="row g-4">

        <?php foreach ($cours as $c): ?>
            <?php $est_premium = ($c['prix'] > 0); ?>

            <div class="col-md-6 col-lg-4">

                <div class="cours-card p-0">

                    <img src="<?php echo htmlspecialchars($c['image']); ?>" class="w-100">

                    <div class="p-3">

                        <div class="title mb-1"><?php echo htmlspecialchars($c['titre']); ?></div>
                        <div class="text-muted small mb-2">
                            <i class="bi bi-book"></i> 
                            <?php echo ucfirst($c['matiere']); ?>
                        </div>

                        <?php if ($est_premium && !$is_premium): ?>
                            <div class="lock-badge mb-2">
                                <i class="bi bi-lock-fill"></i>
                                Contenu Premium
                            </div>
                        <?php endif; ?>

                        <a 
                            href="<?php echo ($est_premium && !$is_premium) ? '#' : 'cours-detail.php?id=' . $c['id']; ?>"
                            class="btn btn-<?php echo ($est_premium && !$is_premium) ? 'secondary disabled' : 'primary'; ?> btn-cours w-100"
                        >
                            <?php echo ($est_premium && !$is_premium) ? 'Premium requis' : 'Accéder au cours'; ?>
                        </a>

                    </div>
                </div>

            </div>

        <?php endforeach; ?>

    </div>

</section>



        <?php if ($is_premium): ?>
            <span class="badge-premium-active">
                Premium actif — Expire le <?php echo date('d/m/Y', strtotime($premium_info['date_fin'])); ?>
            </span>
        <?php else: ?>
            <span class="badge-premium-expire">
                Accès Standard — Premium non activé
            </span>
            <form action="premium-acheter.php" method="POST" class="mt-3">
                <input type="hidden" name="niveau" value="<?php echo htmlspecialchars($niveau); ?>">
                <button class="btn btn-warning fw-bold">
                    Activer Premium – 10 000 FCFA / 1 an
                </button>
            </form>
        <?php endif; ?>
    </div>


<?php include 'includes/footer.php'; ?>
