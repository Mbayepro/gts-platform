<?php
require_once 'config.php';
$page_title = 'Accueil - ' . SITE_NOM;
$page_description = 'Plateforme éducative pour les élèves scientifiques du Sénégal. Cours en ligne de qualité pour Seconde, Première et Terminale.';
include 'includes/header.php';
?>

<style>
    /* ============================
       Animations légères
       ============================ */
    @keyframes floatSoft {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-8px); }
    }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .anim-fade-up {
        animation: fadeUp 0.7s ease-out both;
    }

    /* ============================
       HERO GTS
       ============================ */
    .hero-gts {
        padding: 6rem 0 5rem;
        background: radial-gradient(circle at top left, rgba(255,255,255,0.1), transparent 55%),
                    linear-gradient(135deg, var(--couleur-bleu) 0%, var(--couleur-bleu-fonce) 100%);
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .hero-gts::before {
        content: '';
        position: absolute;
        width: 340px;
        height: 340px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255,255,255,0.22), transparent 70%);
        top: -120px;
        right: -80px;
        opacity: 0.7;
    }

    .hero-gts .hero-title {
        font-size: 3rem;
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 1rem;
    }

    .hero-gts .hero-title span {
        color: var(--couleur-jaune);
    }

    .hero-gts .hero-subtitle {
        font-size: 1.1rem;
        color: rgba(255,255,255,0.9);
        max-width: 540px;
    }

    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        background: rgba(255,255,255,0.1);
        padding: 0.5rem 1.4rem;
        border-radius: 999px;
        border: 1px solid rgba(255,255,255,0.4);
        font-size: .9rem;
        margin-bottom: 1.5rem;
        backdrop-filter: blur(6px);
    }

    .hero-badge i {
        color: var(--couleur-jaune);
    }

    .btn-gts-primary {
        background: var(--couleur-jaune);
        color: var(--couleur-bleu-fonce);
        padding: 0.9rem 2rem;
        border-radius: 999px;
        font-weight: 700;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 10px 25px rgba(255,215,0,0.4);
        transition: all 0.25s ease;
        text-decoration: none;
    }

    .btn-gts-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 14px 32px rgba(255,215,0,0.55);
        color: var(--couleur-bleu-fonce);
    }

    .btn-gts-outline {
        border-radius: 999px;
        padding: 0.9rem 2rem;
        border: 2px solid rgba(255,255,255,0.6);
        color: #fff;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
        transition: all 0.25s ease;
    }

    .btn-gts-outline:hover {
        background: #fff;
        color: var(--couleur-bleu-fonce);
        transform: translateY(-3px);
    }

    .hero-stats {
        margin-top: 2.5rem;
        display: flex;
        flex-wrap: wrap;
        gap: 2rem;
    }

    .hero-stat-item h3 {
        font-size: 2rem;
        font-weight: 800;
        margin-bottom: 0.1rem;
    }

    .hero-stat-item p {
        margin: 0;
        font-size: .95rem;
        color: rgba(255,255,255,0.8);
    }

    .hero-illustration-card {
        background: #fff;
        border-radius: 24px;
        padding: 2rem;
        box-shadow: 0 20px 60px rgba(0,0,0,0.25);
        max-width: 380px;
        margin-left: auto;
        animation: floatSoft 5s ease-in-out infinite;
        position: relative;
        overflow: hidden;
    }

    .hero-illustration-card::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at top, rgba(14,165,233,0.12), transparent 55%);
    }

    .hero-icon-circle {
        width: 96px;
        height: 96px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--couleur-bleu), var(--couleur-jaune));
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 3rem;
        margin-bottom: 1.5rem;
    }

    .hero-illustration-card h3 {
        font-weight: 700;
        margin-bottom: .5rem;
        color: var(--couleur-bleu-fonce);
    }

    .hero-illustration-card p {
        color: var(--couleur-texte-clair);
        font-size: .95rem;
    }

    /* ============================
       SECTIONS GÉNÉRIQUES
       ============================ */
    .section-padding {
        padding: 4.5rem 0;
    }

    .section-title-modern {
        font-size: 2.2rem;
        font-weight: 800;
        text-align: center;
        margin-bottom: .5rem;
        color: var(--couleur-bleu-fonce);
    }

    .section-subtitle {
        text-align: center;
        color: var(--couleur-texte-clair);
        margin-bottom: 3rem;
        font-size: 1.05rem;
    }

    /* ============================
       NIVEAUX
       ============================ */
    .card-niveau {
        background: #fff;
        border-radius: 18px;
        padding: 2.2rem 1.7rem;
        box-shadow: 0 10px 30px rgba(15,23,42,0.08);
        transition: all 0.25s ease;
        height: 100%;
        border-top: 4px solid transparent;
    }

    .card-niveau:hover {
        transform: translateY(-6px);
        box-shadow: 0 16px 40px rgba(15,23,42,0.12);
    }

    .card-niveau.seconde { border-top-color: var(--couleur-bleu); }
    .card-niveau.premiere { border-top-color: var(--couleur-jaune); }
    .card-niveau.terminale { border-top-color: var(--couleur-bleu-fonce); }

    .icon-niveau {
        width: 70px;
        height: 70px;
        border-radius: 999px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.5rem;
        font-size: 2rem;
        color: #fff;
    }

    .icon-niveau.seconde {
        background: linear-gradient(135deg, var(--couleur-bleu), var(--couleur-bleu-clair));
    }

    .icon-niveau.premiere {
        background: linear-gradient(135deg, var(--couleur-jaune), var(--couleur-jaune-clair));
        color: var(--couleur-bleu-fonce);
    }

    .icon-niveau.terminale {
        background: linear-gradient(135deg, var(--couleur-bleu-fonce), var(--couleur-bleu));
    }

    .card-niveau h3 {
        font-size: 1.4rem;
        font-weight: 700;
        margin-bottom: .7rem;
    }

    .btn-niveau {
        margin-top: 1.3rem;
        background: linear-gradient(135deg, var(--couleur-bleu), var(--couleur-bleu-fonce));
        color: #fff;
        border-radius: 999px;
        padding: 0.7rem 1.8rem;
        border: none;
        font-weight: 600;
        font-size: .95rem;
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .btn-niveau i {
        font-size: 1rem;
    }

    .btn-niveau:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 22px rgba(15,23,42,0.18);
        color: #fff;
    }

    /* ============================
       MATIÈRES
       ============================ */
    .section-matieres {
        background: linear-gradient(135deg, var(--couleur-bleu), var(--couleur-bleu-fonce));
        color: #fff;
    }

    .section-matieres .section-title-modern {
        color: #fff;
    }

    .section-matieres .section-subtitle {
        color: rgba(255,255,255,0.85);
    }

    .card-matiere {
        background: #fff;
        border-radius: 18px;
        padding: 2rem 1.7rem;
        text-align: center;
        height: 100%;
        box-shadow: 0 10px 30px rgba(15,23,42,0.15);
        transition: all 0.25s ease;
    }

    .card-matiere:hover {
        transform: translateY(-6px);
        box-shadow: 0 16px 42px rgba(15,23,42,0.25);
    }

    .matiere-icon-img {
        width: 72px;
        height: 72px;
        object-fit: contain;
        margin-bottom: 1rem;
    }.matiere-icon {
    width: 80px;
    height: 80px;
    object-fit: contain;
    transition: 0.3s;
}

.card:hover .matiere-icon {
    transform: scale(1.1);
}

.matiere-card {
    border-radius: 20px;
    transition: 0.3s;
    padding: 35px !important;  /* agrandit la carte */
}

.matiere-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 28px rgba(0,0,0,0.12);
}

.matiere-icon {
    width: 100px;   /* agrandi */
    height: 100px;
    object-fit: contain;
    transition: 0.3s;
}

.matiere-card:hover .matiere-icon {
    transform: scale(1.15);
}

    /* ============================
       COURS POPULAIRES
       ============================ */
    .section-cours {
        background: #f8fafc;
    }

    .card-cours {
        background: #fff;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(15,23,42,0.08);
        transition: all 0.25s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .card-cours:hover {
        transform: translateY(-8px);
        box-shadow: 0 18px 50px rgba(15,23,42,0.16);
    }

    .card-cours-image {
        width: 100%;
        height: 210px;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .card-cours:hover .card-cours-image {
        transform: scale(1.06);
    }

    .card-cours-body {
        padding: 1.7rem 1.6rem 1.6rem;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .card-cours-badges {
        margin-bottom: 0.8rem;
    }

    .badge-cours {
        display: inline-block;
        padding: 0.25rem 0.8rem;
        border-radius: 999px;
        font-size: .8rem;
        font-weight: 600;
        margin-right: 0.4rem;
    }

    .badge-cours-niveau {
        background: linear-gradient(135deg, var(--couleur-bleu), var(--couleur-bleu-fonce));
        color: #fff;
    }

    .badge-cours-matiere {
        background: linear-gradient(135deg, var(--couleur-jaune), var(--couleur-jaune-fonce));
        color: var(--couleur-bleu-fonce);
    }

    .card-cours-title {
        font-size: 1.2rem;
        font-weight: 700;
        margin-bottom: 0.6rem;
        color: var(--couleur-texte);
    }

    .card-cours-description {
        font-size: .95rem;
        color: var(--couleur-texte-clair);
        flex: 1;
        margin-bottom: 1rem;
    }

    .card-cours-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #e5e7eb;
        padding-top: 1rem;
    }

    .card-cours-prix {
        font-size: 1.3rem;
        font-weight: 800;
        color: var(--couleur-bleu);
    }

    .card-cours-duree {
        font-size: .85rem;
        color: var(--couleur-texte-clair);
    }

    .btn-cours {
        margin-top: 1rem;
        background: linear-gradient(135deg, var(--couleur-bleu), var(--couleur-bleu-fonce));
        color: #fff;
        border-radius: 999px;
        padding: 0.7rem 1.5rem;
        border: none;
        font-weight: 600;
        font-size: .95rem;
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        text-decoration: none;
        justify-content: center;
        width: 100%;
        transition: all 0.2s ease;
    }

    .btn-cours:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(15,23,42,0.22);
        color: #fff;
    }

    /* ============================
       AVANTAGES
       ============================ */
    .section-avantages {
        background: #ffffff;
    }

    .avantage-item {
        text-align: center;
        padding: 2rem 1.5rem;
        border-radius: 18px;
        background: #f9fafb;
        height: 100%;
        transition: all 0.25s ease;
    }

    .avantage-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 32px rgba(15,23,42,0.12);
        background: #ffffff;
    }

    .avantage-icon {
        width: 70px;
        height: 70px;
        border-radius: 18px;
        background: linear-gradient(135deg, var(--couleur-bleu), var(--couleur-jaune));
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 2rem;
        margin: 0 auto 1rem;
    }

    /* ============================
       CTA FINAL
       ============================ */
    .section-cta {
        background: linear-gradient(135deg, var(--couleur-jaune), var(--couleur-jaune-fonce));
        color: var(--couleur-bleu-fonce);
        padding: 4rem 0;
        text-align: center;
    }

    .cta-title {
        font-size: 2.2rem;
        font-weight: 800;
        margin-bottom: 1rem;
    }

    .btn-cta {
        background: var(--couleur-bleu);
        color: #fff;
        padding: 0.9rem 2.4rem;
        border-radius: 999px;
        border: none;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        text-decoration: none;
        transition: all 0.25s ease;
    }

    .btn-cta:hover {
        background: var(--couleur-bleu-fonce);
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(15,23,42,0.25);
        color: #fff;
    }

    /* ============================
       RESPONSIVE
       ============================ */
    @media (max-width: 992px) {
        .hero-gts {
            padding-top: 4.5rem;
        }
        .hero-illustration-card {
            margin: 2.5rem auto 0;
        }
    }

    @media (max-width: 768px) {
        .hero-gts .hero-title {
            font-size: 2.1rem;
        }
        .hero-stats {
            gap: 1.5rem;
        }
        .section-title-modern {
            font-size: 1.8rem;
        }
    }
</style>

<!-- ============================
     HERO GTS
     ============================ -->
<section class="hero-gts">
    <div class="container">
        <div class="row align-items-center">
            <!-- Texte -->
            <div class="col-lg-6 anim-fade-up">
                <div class="hero-badge">
                    <i class="bi bi-star-fill"></i>
                    <span>Accompagnement dédié pour les séries scientifiques</span>
                </div>
                <h1 class="hero-title">
                    Réussir en <span>Maths, Physique & SVT</span><br>avec un suivi sérieux.
                </h1>
                <p class="hero-subtitle mb-4">
                    GTS accompagne les lycéens des séries scientifiques avec des cours structurés,
                    des explications claires et des méthodes orientées réussite au Bac.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="catalogue.php" class="btn-gts-primary">
                        <i class="bi bi-search"></i> Explorer les cours
                    </a>
                    <a href="inscription.php" class="btn-gts-outline">
                        <i class="bi bi-person-plus"></i> Créer un compte
                    </a>
                </div>
                <div class="hero-stats">
                    <div class="hero-stat-item">
                        <h3>10K+</h3>
                        <p>Élèves accompagnés</p>
                    </div>
                    <div class="hero-stat-item">
                        <h3>500+</h3>
                        <p>Cours et ressources</p>
                    </div>
                    <div class="hero-stat-item">
                        <h3>98%</h3>
                        <p>Taux de satisfaction</p>
                    </div>
                </div>
            </div>

            <!-- Illustration -->
            <div class="col-lg-5 offset-lg-1 mt-5 mt-lg-0">
                <div class="hero-illustration-card">
                    <div class="hero-icon-circle">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>
                    <h3>Plateforme pensée pour les lycéens sénégalais</h3>
                    <p class="mb-0">
                        Accédez à vos cours, fiches, vidéos et exercices de révision directement en ligne.
                        Le trio de professeurs GTS vous accompagne étape par étape, de la Seconde à la Terminale.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================
     NIVEAUX
     ============================ -->
<section class="section-padding py-5">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="fw-bold display-6">Choisissez votre niveau</h2>
            <p class="text-muted fs-5">
                Accédez aux cours et modules adaptés à votre classe du lycée.
            </p>
        </div>

        <div class="row g-4">

            <!-- SECONDE -->
            <div class="col-md-4">
                <div class="niveau-card">
                    <div class="niveau-icon bg-gradient-seconde">
                        <i class="bi bi-1-circle-fill"></i>
                    </div>

                    <h3 class="niveau-title">Seconde</h3>
                    <p class="niveau-desc">
                        Bases solides, méthodes claires et exercices progressifs
                        pour bien aborder le cycle secondaire.
                    </p>

                    <a href="catalogue.php?niveau=seconde" class="niveau-btn">
                        Explorer les cours
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- PREMIÈRE -->
            <div class="col-md-4">
                <div class="niveau-card">
                    <div class="niveau-icon bg-gradient-premiere">
                        <i class="bi bi-2-circle-fill"></i>
                    </div>

                    <h3 class="niveau-title">Première</h3>
                    <p class="niveau-desc">
                        Approfondissement des notions essentielles et préparation
                        efficace pour la Terminale.
                    </p>

                    <a href="catalogue.php?niveau=premiere" class="niveau-btn">
                        Explorer les cours
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- TERMINALE -->
            <div class="col-md-4">
                <div class="niveau-card">
                    <div class="niveau-icon bg-gradient-terminale">
                        <i class="bi bi-3-circle-fill"></i>
                    </div>

                    <h3 class="niveau-title">Terminale</h3>
                    <p class="niveau-desc">
                        Révisions intensives, sujets types Bac et stratégies pour réussir
                        avec mention.
                    </p>

                    <a href="catalogue.php?niveau=terminale" class="niveau-btn">
                        Explorer les cours
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<style>
.niveau-card {
    background: #ffffff;
    border-radius: 18px;
    padding: 2rem;
    text-align: center;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    transition: .3s;
    height: 100%;
}
.niveau-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 35px rgba(0,0,0,0.12);
}

.niveau-icon {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 42px;
    color: white;
    margin: 0 auto 1rem auto;
    box-shadow: 0 6px 15px rgba(0,0,0,0.2);
}

.bg-gradient-seconde {
    background: linear-gradient(135deg, #0066ff, #0042a6);
}
.bg-gradient-premiere {
    background: linear-gradient(135deg, #ff9800, #c56d00);
}
.bg-gradient-terminale {
    background: linear-gradient(135deg, #d50000, #9b0000);
}

.niveau-title {
    font-weight: 700;
    margin-bottom: .5rem;
}

.niveau-desc {
    color: #666;
    font-size: 0.95rem;
    margin-bottom: 1.2rem;
    min-height: 65px;
}

.niveau-btn {
    display: inline-block;
    padding: .7rem 1.3rem;
    border-radius: 30px;
    background: #0052cc;
    color: #fff;
    text-decoration: none;
    font-weight: 600;
    transition: .3s;
}
.niveau-btn:hover {
    background: #003da6;
    color: white;
}
</style>


<!-- ============================
     MATIÈRES
     ============================ -->
<section class="py-5 section-premium-bg">

    <div class="container">
        <h2 class="section-title text-center mb-5">Nos Matières</h2>

        <div class="row g-4 justify-content-center">

            <!-- Mathématiques -->
            <div class="col-md-4 col-lg-3">
                <div class="matiere-card matiere-math">
                    <img src="https://cdn-icons-png.flaticon.com/512/2985/2985150.png" alt="">
                    <h4 class="fw-bold">Mathématiques</h4>
                    <a href="catalogue.php?matiere=mathematiques" class="btn btn-matiere mt-3 w-100">Voir les cours</a>
                </div>
            </div>

            <!-- Physique -->
            <div class="col-md-4 col-lg-3">
                <div class="matiere-card matiere-physique">
                    <img src="https://cdn-icons-png.flaticon.com/512/4362/4362473.png" alt="">
                    <h4 class="fw-bold">Physique-Chimie</h4>
                    <a href="catalogue.php?matiere=physique" class="btn btn-matiere mt-3 w-100">Voir les cours</a>
                </div>
            </div>

            <!-- SVT -->
            <div class="col-md-4 col-lg-3">
                <div class="matiere-card matiere-svt">
                    <img src="https://cdn-icons-png.flaticon.com/512/4144/4144079.png" alt="">
                    <h4 class="fw-bold">SVT</h4>
                    <a href="catalogue.php?matiere=svt" class="btn btn-matiere mt-3 w-100">Voir les cours</a>
                </div>
            </div>

        </div>
    </div>
</section>






<!-- ============================
     COURS POPULAIRES
     ============================ -->
<section class="section-cours section-padding">
    <div class="container">
        <h2 class="section-title-modern">Cours populaires</h2>
        <p class="section-subtitle">Les ressources les plus suivies par les élèves GTS</p>

        <div class="row g-4">
            <?php
            require_once 'includes/database.php';
            $pdo = getDB();
            $stmt = $pdo->prepare("SELECT * FROM cours WHERE statut = 'publie' ORDER BY nombre_inscrits DESC, note_moyenne DESC LIMIT 3");
            $stmt->execute();
            $cours_populaires = $stmt->fetchAll();

            if (empty($cours_populaires)) {
                $cours_populaires = [
                    [
                        'id' => 1,
                        'titre' => 'Algèbre et Fonctions - Seconde',
                        'niveau' => 'seconde',
                        'matiere' => 'mathematiques',
                        'prix' => 15000,
                        'description' => 'Cours complet sur les bases de l\'algèbre et des fonctions pour maîtriser les fondamentaux',
                        'duree' => '20 heures',
                        'image' => 'https://images.unsplash.com/photo-1635070041078-e363dbe005cb?w=800&h=400&fit=crop',
                        'note_moyenne' => 4.8
                    ],
                    [
                        'id' => 2,
                        'titre' => 'Mécanique - Première',
                        'niveau' => 'premiere',
                        'matiere' => 'physique',
                        'prix' => 18000,
                        'description' => 'Approfondissement de la mécanique classique avec exercices pratiques et corrigés',
                        'duree' => '25 heures',
                        'image' => 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?w=800&h=400&fit=crop',
                        'note_moyenne' => 4.9
                    ],
                    [
                        'id' => 3,
                        'titre' => 'Révision Terminale - Mathématiques',
                        'niveau' => 'terminale',
                        'matiere' => 'mathematiques',
                        'prix' => 25000,
                        'description' => 'Révision intensive pour le baccalauréat avec sujets corrigés et méthodes efficaces',
                        'duree' => '40 heures',
                        'image' => 'https://images.unsplash.com/photo-1509228468518-180dd4864904?w=800&h=400&fit=crop',
                        'note_moyenne' => 4.9
                    ]
                ];
            }

            $niveaux_map = ['seconde' => 'Seconde', 'premiere' => 'Première', 'terminale' => 'Terminale'];
            $matieres_map = ['mathematiques' => 'Mathématiques', 'physique' => 'Physique-Chimie', 'svt' => 'SVT'];

            foreach ($cours_populaires as $cours):
                $note = isset($cours['note_moyenne']) ? $cours['note_moyenne'] : (isset($cours['note']) ? $cours['note'] : 0);
            ?>
            <div class="col-lg-4 col-md-6">
                <div class="card-cours">
                    <img src="<?php echo htmlspecialchars($cours['image']); ?>"
                         alt="<?php echo htmlspecialchars($cours['titre']); ?>"
                         class="card-cours-image">
                    <div class="card-cours-body">
                        <div class="card-cours-badges">
                            <span class="badge-cours badge-cours-niveau">
                                <?php echo htmlspecialchars($niveaux_map[$cours['niveau']] ?? ucfirst($cours['niveau'])); ?>
                            </span>
                            <span class="badge-cours badge-cours-matiere">
                                <?php echo htmlspecialchars($matieres_map[$cours['matiere']] ?? ucfirst($cours['matiere'])); ?>
                            </span>
                        </div>
                        <h4 class="card-cours-title"><?php echo htmlspecialchars($cours['titre']); ?></h4>
                        <p class="card-cours-description">
                            <?php echo htmlspecialchars($cours['description']); ?>
                        </p>
                        <div class="card-cours-footer">
                            <div>
                                <div class="card-cours-prix">
                                    <?php echo number_format($cours['prix'], 0, ',', ' '); ?> FCFA
                                </div>
                                <div class="card-cours-duree">
                                    <i class="bi bi-clock"></i>
                                    <?php echo htmlspecialchars($cours['duree']); ?>
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="mb-1">
                                    <?php for ($i = 0; $i < 5; $i++): ?>
                                        <i class="bi bi-star-fill <?php echo $i < floor($note) ? 'text-warning' : 'text-muted'; ?>" style="font-size: 0.9rem;"></i>
                                    <?php endfor; ?>
                                </div>
                                <small class="text-muted"><?php echo number_format($note, 1); ?>/5</small>
                            </div>
                        </div>
                        <a href="cours-detail.php?id=<?php echo $cours['id']; ?>" class="btn-cours">
                            <i class="bi bi-eye"></i> Voir les détails
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-5">
            <a href="catalogue.php" class="btn-niveau" style="padding-inline:2.4rem;font-size:1rem;">
                <i class="bi bi-grid me-1"></i> Voir tous les cours
            </a>
        </div>
    </div>
</section>

<!-- ============================
     AVANTAGES
     ============================ -->
<section class="section-avantages section-padding">
    <div class="container">
        <h2 class="section-title-modern">Pourquoi choisir GTS ?</h2>
        <p class="section-subtitle">Un accompagnement pensé pour les besoins des lycéens scientifiques</p>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="avantage-item h-100">
                    <div class="avantage-icon">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Cours structurés</h5>
                    <p class="text-muted small mb-0">
                        Des chapitres organisés de façon claire, avec des explications pas à pas et des exemples ciblés.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="avantage-item h-100">
                    <div class="avantage-icon">
                        <i class="bi bi-clock-fill"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Flexibilité totale</h5>
                    <p class="text-muted small mb-0">
                        Accédez à vos cours quand vous voulez, depuis votre smartphone ou votre ordinateur.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="avantage-item h-100">
                    <div class="avantage-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Professeurs disponibles</h5>
                    <p class="text-muted small mb-0">
                        Un trio de professeurs à l’écoute, pour répondre aux questions et corriger les blocages.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="avantage-item h-100">
                    <div class="avantage-icon">
                        <i class="bi bi-trophy-fill"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Objectif Bac</h5>
                    <p class="text-muted small mb-0">
                        Un seul objectif : vous aider à obtenir le Bac avec le meilleur niveau possible en sciences.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================
     CTA FINAL
     ============================ -->
<section class="section-cta">
    <div class="container">
        <h2 class="cta-title">Prêt à rejoindre GTS ?</h2>
        <p class="lead mb-4" style="font-size:1.1rem;">
            Créez votre compte, choisissez votre niveau et commencez à réviser avec le trio de professeurs GTS.
        </p>
        <a href="inscription.php" class="btn-cta">
            <i class="bi bi-person-plus"></i> Créer un compte gratuit
        </a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
