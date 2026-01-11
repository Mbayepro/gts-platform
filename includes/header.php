<?php
require_once __DIR__ . '/flash.php';
if (!isset($page_title)) {
    $page_title = SITE_NOM;
}
?>
<?php
require_once __DIR__ . '/flash.php';
$flash = getFlash();
?>

<?php if ($flash): ?>
<div id="flashMessageFront"
     class="flash-slide <?php echo $flash['type'] === 'success' ? 'flash-success' : 'flash-error'; ?>">
     <?php echo htmlspecialchars($flash['message']); ?>
</div>
<script>
setTimeout(() => {
    const f = document.getElementById('flashMessageFront');
    f.style.top = "20px";
    setTimeout(() => { f.style.top = "-120px"; }, 3500);
}, 200);
</script>
<?php endif; ?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <meta name="description" content="<?php echo isset($page_description) ? $page_description : SITE_DESCRIPTION; ?>">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Police GTS -->
<link href="https://fonts.googleapis.com/css2?family=Urbanist:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<!-- Styles GTS -->
<link rel="stylesheet" href="assets/css/gts-ui.css">

    <style>
        :root {
            --couleur-bleu: #0066FF;
            --couleur-bleu-fonce: #0052CC;
            --couleur-bleu-clair: #3399FF;
            --couleur-jaune: #FFD700;
            --couleur-jaune-fonce: #FFC107;
            --couleur-jaune-clair: #FFEB3B;
            --couleur-principale: #0066FF;
            --couleur-secondaire: #0052CC;
            --couleur-accent: #FFD700;
            --couleur-texte: #1f2937;
            --couleur-texte-clair: #6b7280;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            color: var(--couleur-texte);
            line-height: 1.6;
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--couleur-principale) 0%, var(--couleur-secondaire) 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 1rem 0;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: white !important;
        }
        
        .navbar-nav .nav-link {
            color: rgba(255,255,255,0.9) !important;
            font-weight: 500;
            margin: 0 0.5rem;
            transition: all 0.3s ease;
        }
        
        .navbar-nav .nav-link:hover {
            color: white !important;
            transform: translateY(-2px);
        }
        
        .btn-primary {
            background: var(--couleur-principale);
            border: none;
            padding: 0.6rem 1.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background: var(--couleur-secondaire);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.4);
        }
        
        .btn-outline-light {
            border: 2px solid white;
            padding: 0.6rem 1.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-outline-light:hover {
            background: white;
            color: var(--couleur-principale);
            transform: translateY(-2px);
        }
        
        .hero-section {
            background: linear-gradient(135deg, var(--couleur-principale) 0%, var(--couleur-secondaire) 100%);
            color: white;
            padding: 5rem 0;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>');
            opacity: 0.3;
        }
        
        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: var(--couleur-texte);
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            overflow: hidden;
        }
        
        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.15);
        }
        
        .card-img-top {
            height: 200px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        .card:hover .card-img-top {
            transform: scale(1.1);
        }
        
        .badge-niveau {
            display: inline-block;
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
        }
        
        .badge-seconde {
            background: #10b981;
            color: white;
        }
        
        .badge-premiere {
            background: #3b82f6;
            color: white;
        }
        
        .badge-terminale {
            background: #f59e0b;
            color: white;
        }
        
        footer {
            background: linear-gradient(135deg, #1f2937 0%, #111827 100%);
            color: white;
            padding: 3rem 0 1rem;
            margin-top: 4rem;
        }
        
        footer a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        footer a:hover {
            color: white;
        }
        
        .social-icons a {
            display: inline-block;
            width: 40px;
            height: 40px;
            line-height: 40px;
            text-align: center;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            margin-right: 0.5rem;
            transition: all 0.3s ease;
        }
        
        .social-icons a:hover {
            background: var(--couleur-principale);
            transform: translateY(-3px);
        }
        
        @media (max-width: 768px) {
            .section-title {
                font-size: 2rem;
            }
            
            .hero-section {
                padding: 3rem 0;
            }
        }
        
    </style>
    <style>
.flash-slide {
    position: fixed;
    top: -100px;
    left: 50%;
    transform: translateX(-50%);
    background: #0d6efd;
    color: white;
    padding: 14px 22px;
    border-radius: 6px;
    font-weight: 600;
    box-shadow: 0 4px 20px rgba(0,0,0,.2);
    transition: top .6s ease;
    z-index: 99999;
}
.flash-success { background: #198754; }
.flash-error { background: #dc3545; }
</style>
<style>
.flash-slide {
    position: fixed;
    top: -100px;
    left: 50%;
    transform: translateX(-50%);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    padding: 14px 24px;
    border-radius: 14px;
    font-weight: 600;
    font-size: 15px;
    color: white;
    box-shadow: 0 6px 30px rgba(0,0,0,.25);
    transition: top .55s cubic-bezier(.4,0,.2,1);
    z-index: 99999;
    border: 1px solid rgba(255,255,255,.25);
}

.flash-success {
    background: rgba(25, 135, 84, 0.65);
}

.flash-error {
    background: rgba(220, 53, 69, 0.70);
}
</style>

</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-mortarboard-fill"></i> <strong>GTS</strong>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php"><i class="bi bi-house"></i> Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="catalogue.php"><i class="bi bi-grid"></i> Catalogue</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="apropos.php"><i class="bi bi-info-circle"></i> À propos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php"><i class="bi bi-envelope"></i> Contact</a>
                    </li>
                    <?php if (isset($_SESSION['utilisateur_id'])): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php"><i class="bi bi-person-circle"></i> Tableau de bord</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="deconnexion.php"><i class="bi bi-box-arrow-right"></i> Déconnexion</a>
                    </li>
                    <?php endif; ?>
                </ul>
                <div class="d-flex gap-2">
                    <?php if (isset($_SESSION['utilisateur_id'])): ?>
                        <a href="dashboard.php" class="btn btn-outline-light">
                              <i class="bi bi-person-circle"></i> Tableau de bord
                          </a>
                        <a href="deconnexion.php" class="btn btn-light">
                            <i class="bi bi-box-arrow-right"></i> Déconnexion
                        </a>
                    <?php else: ?>
                        <a href="connexion.php" class="btn btn-outline-light">
                            <i class="bi bi-box-arrow-in-right"></i> Connexion
                        </a>
                        <a href="inscription.php" class="btn btn-light">
                            <i class="bi bi-person-plus"></i> Inscription
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
    
    <main style="margin-top: 76px;">

