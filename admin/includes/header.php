<?php
// Démarrage session si non actif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérification de l'authentification et du rôle admin
if (!isset($_SESSION['utilisateur_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../connexion.php');
    exit;
}

// Charger flash messages
require_once __DIR__ . '/../../includes/flash.php';

if (!isset($page_title)) {
    $page_title = 'Admin - GTS';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>

   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link rel="stylesheet" href="assets/css/admin.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
/* ------------------ FLASH MESSAGE ADMIN ------------------ */
.flash-slide {
    position: fixed;
    top: -100px;
    left: 50%;
    transform: translateX(-50%);
    padding: 14px 24px;
    border-radius: 10px;
    font-weight: 600;
    font-size: 15px;
    color: white;
    background: rgba(0, 102, 255, 0.85);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    box-shadow: 0px 6px 26px rgba(0,0,0,0.2);
    transition: top .55s cubic-bezier(.4,0,.2,1);
    z-index: 99999;
    border: 1px solid rgba(255,255,255,0.2);
}
.flash-success { background: rgba(25, 135, 84, 0.85); }
.flash-error { background: rgba(220, 53, 69, 0.85); }

/* -------------------- DESIGN GÉNÉRAL --------------------- */
:root {
    --couleur-bleu: #0066FF;
    --couleur-bleu-fonce: #0052CC;
    --couleur-jaune: #FFD700;
}

/* Texte global lisible */
body, .main-content, .table, .table td, .table th {
    font-family: 'Poppins', sans-serif;
    color: #1f2937;
    background: #f5f7fa;
}

/* ---------------------- SIDEBAR -------------------------- */
.sidebar {
    position: fixed;
    top: 0; left: 0;
    height: 100vh;
    width: 260px;
    background: linear-gradient(180deg, var(--couleur-bleu), var(--couleur-bleu-fonce));
    color: white;
    z-index: 1000;
    padding-top: 20px;
    box-shadow: 2px 0 10px rgba(0,0,0,0.1);
}
.sidebar a { color: rgba(255,255,255,.9); display: block; padding: 10px 18px; }
.sidebar a:hover { background: rgba(255,255,255,.15); color: white; }

/* ---------------------- MAIN CONTENT -------------------- */

html, body {
    height: 100%;
}

.main-content {
    margin-left: 260px;
    min-height: calc(100vh - 0px);
    max-height: 100vh;
    overflow-y: auto !important;
    overflow-x: hidden;
    padding: 20px;
    background: #f5f7fa;
    display: flex;
    flex-direction: column;
}


/* ---------------------- TOP BAR ------------------------- */
.top-bar {
    height: 68px;
    background: white;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 25px;
    border-radius: 12px;
    margin-bottom: 35px;
    box-shadow: 0 2px 10px rgba(0,0,0,.05);
}

/* ---------------------- TABLE --------------------------- */
.table {
    background: white;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,.08);
}
.table th {
    background: #0066FF;
    color: white;
    font-weight: 600;
}
.table td { vertical-align: middle; }

.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    height: 100vh;
    width: 260px;
    overflow-y: auto;
}

.main-content::-webkit-scrollbar {
    width: 6px;
}
.main-content::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 10px;
}
.main-content::-webkit-scrollbar-thumb:hover {
    background: #555;
}


</style>
<style>
/* Forcer le scroll à l'intérieur du modal */
.modal-dialog-scrollable .modal-body {
    max-height: calc(100vh - 200px);
    overflow-y: auto !important;
}

/* Correction supplémentaire pour PC petits écrans */
.modal-xl {
    max-width: 95% !important;
}
</style>

</head>

<body>

<?php $flash = getFlash(); ?>
<?php if ($flash): ?>
<div id="flashMessage"
     class="flash-slide <?php echo $flash['type'] === 'success' ? 'flash-success' : 'flash-error'; ?>">
     <?php echo htmlspecialchars($flash['message']); ?>
</div>

<script>
setTimeout(() => {
    const f = document.getElementById('flashMessage');
    f.style.top = "20px";
    setTimeout(() => { f.style.top = "-120px"; }, 3500);
}, 200);
</script>
<?php endif; ?> 

<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-header text-center mb-4">
        <h4><i class="bi bi-mortarboard-fill"></i> GTS Admin</h4>
    </div>

    <ul class="sidebar-menu">
        <li><a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
        <li><a href="cours.php"><i class="bi bi-book"></i> Gestion Cours</a></li>
        <li><a href="chapitres.php"><i class="bi bi-list-ul"></i> Chapitres</a></li>
        <li><a href="modules.php"><i class="bi bi-collection"></i> Modules</a></li>
        <li><a href="utilisateurs.php"><i class="bi bi-people"></i> Utilisateurs</a></li>
        <li><a href="achats.php"><i class="bi bi-cart-check"></i> Achats</a></li>
        <li><a href="messages.php"><i class="bi bi-envelope"></i> Messages</a></li>
        <li><a href="statistiques.php"><i class="bi bi-graph-up"></i> Statistiques</a></li>
        <li><a href="../deconnexion.php"><i class="bi bi-box-arrow-right"></i> Déconnexion</a></li>
    </ul>
</div>

<!-- Main Container -->
<div class="main-content">
    <div class="top-bar">
        <div>
            <h3><?php echo $page_title; ?></h3>
            <small class="text-muted">Bienvenue, <?php echo htmlspecialchars($_SESSION['utilisateur_nom'] ?? 'Admin'); ?></small>
        </div>
        <span class="badge bg-primary">Admin</span>
    </div>
