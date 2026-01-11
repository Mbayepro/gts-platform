<?php
require_once 'config.php';
$page_title = 'À Propos - ' . SITE_NOM;
$page_description = 'Découvrez l\'histoire, la mission et l\'équipe de GTS (Groupe Trio Scientifiques).';
include 'includes/header.php';
?>

<!-- HERO PREMIUM 3 WAVES -->
<section class="apropos-hero-premium position-relative overflow-hidden">
    <div class="container position-relative py-5 py-lg-6">
        <div class="row align-items-center">
            <div class="col-lg-7 mb-4 mb-lg-0 anim-fade-up">
                <span class="badge rounded-pill bg-light text-primary mb-3 fw-semibold">
                    À propos de GTS
                </span>
                <h1 class="display-5 fw-bold mb-3 text-white">
                    GTS, le trio de professeurs au service des lycéens scientifiques
                </h1>
                <p class="lead text-white-50 mb-4">
                    Groupe Trio Scientifiques réunit trois enseignants expérimentés en Mathématiques,
                    Physique-Chimie et SVT, qui accompagnent les élèves des séries scientifiques
                    avec des cours clairs, des exercices corrigés et un suivi humain.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="catalogue.php" class="btn btn-light btn-lg fw-semibold">
                        Découvrir les cours
                    </a>
                    <a href="contact.php" class="btn btn-outline-light btn-lg">
                        Parler à un conseiller
                    </a>
                </div>
            </div>

            <div class="col-lg-5 d-none d-lg-block">
                <div class="apropos-hero-panel anim-zoom-in">
                    <div class="d-flex align-items-center mb-3">
                        <div class="apropos-hero-badge me-3">
                            <i class="bi bi-mortarboard"></i>
                        </div>
                        <div>
                            <div class="text-white-50 small">Depuis 2019</div>
                            <div class="fw-semibold text-white">Groupe Trio Scientifiques</div>
                        </div>
                    </div>
                    <ul class="list-unstyled text-white-50 small mb-0">
                        <li class="mb-2">
                            <i class="bi bi-check2-circle me-1"></i>
                            Cours en ligne pour les séries scientifiques (Seconde, Première S, Terminale S)
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-check2-circle me-1"></i>
                            Vidéos, fiches de cours, exercices corrigés et conseils de méthode
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-check2-circle me-1"></i>
                            Suivi direct via WhatsApp pour poser des questions et organiser ses révisions
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Wave 3 couches -->
    <div class="apropos-hero-waves">
        <svg viewBox="0 0 1440 220" preserveAspectRatio="none">
            <path fill="rgba(248,249,250,0.95)" d="M0,160L60,149.3C120,139,240,117,360,117.3C480,117,600,139,720,149.3C840,160,960,160,1080,149.3C1200,139,1320,117,1380,106.7L1440,96L1440,220L1380,220C1320,220,1200,220,1080,220C960,220,840,220,720,220C600,220,480,220,360,220C240,220,120,220,60,220L0,220Z"></path>
            <path fill="rgba(248,249,250,0.85)" d="M0,176L80,176C160,176,320,176,480,165.3C640,155,800,133,960,122.7C1120,112,1280,112,1360,112L1440,112L1440,220L1360,220C1280,220,1120,220,960,220C800,220,640,220,480,220C320,220,160,220,80,220L0,220Z"></path>
            <path fill="rgba(248,249,250,1)" d="M0,192L48,186.7C96,181,192,171,288,170.7C384,171,480,181,576,186.7C672,192,768,192,864,186.7C960,181,1056,171,1152,170.7C1248,171,1344,181,1392,186.7L1440,192L1440,220L1392,220C1344,220,1248,220,1152,220C1056,220,960,220,864,220C768,220,672,220,576,220C480,220,384,220,288,220C192,220,96,220,48,220L0,220Z"></path>
        </svg>
    </div>
</section>

<!-- MISSION & VISION AVEC ILLUSTRATIONS -->
<section class="py-5 bg-light">
    <div class="container apropos-section">
        <div class="row mb-4 text-center anim-fade-up">
            <div class="col-lg-8 mx-auto">
                <p class="section-kicker">Pourquoi GTS existe</p>
                <h2 class="section-title">Mission & vision</h2>
                <p class="text-muted mb-0">
                    Mettre à disposition des lycéens sénégalais des ressources scientifiques de qualité,
                    accessibles en ligne et proches de la réalité des examens.
                </p>
            </div>
        </div>

        <div class="row g-4 align-items-stretch">
            <div class="col-md-6 anim-slide-left">
                <div class="apropos-card h-100 d-flex flex-column">
                    <div class="d-flex align-items-center mb-3">
                        <div class="apropos-icon-hex me-3">
                            <i class="bi bi-bullseye"></i>
                        </div>
                        <h3 class="h5 mb-0">Notre mission</h3>
                    </div>
                    <p class="text-muted mb-3">
                        GTS a été créé par trois professeurs passionnés qui veulent aider les élèves à mieux
                        comprendre les Mathématiques, la Physique-Chimie et la SVT. Notre mission est de
                        transformer les difficultés en confiance, grâce à des cours structurés, des exemples
                        concrets et des exercices proches des devoirs et des examens.
                    </p>
                    <div class="mt-auto">
<img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTQwIiBoZWlnaHQ9IjE0MCIgdmlld0JveD0iMCAwIDE0MCAxNDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+
PGNpcmNsZSBjeD0iNzAiIGN5PSI3MCIgcj0iNjUiIHN0cm9rZT0iIzFFM0E4QSIgc3Ryb2tlLXdpZHRoPSI2Ii8+
PHBhdGggZD0iTTQ1IDc1IEw3MCA0MCBMOTUgNzUiIHN0cm9rZT0iIzFFM0E4QSIgc3Ryb2tlLXdpZHRoPSI2IiBzdHJva2UtbGluZWNhcD0icm91bmQiIHN0cm9rZS1saW5lam9pbj0icm91bmQiLz4KPHBhdGggZD0iTTU1IDgwIEg4NSIgc3Ryb2tlPSIjMUUzQThBIiBzdHJva2Utd2lkdGg9IjYiIHN0cm9rZS1saW5lY2FwPSJyb3VuZCIvPgo8cGF0aCBkPSJNNjAgOTUgSDgwIiBzdHJva2U9IiMxRTNBOEEiIHN0cm9rZS13aWR0aD0iNiIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIi8+Cjwvc3ZnPg==" alt="Mission">

                    </div>
                </div>
            </div>

            <div class="col-md-6 anim-slide-right">
                <div class="apropos-card h-100 d-flex flex-column">
                    <div class="d-flex align-items-center mb-3">
                        <div class="apropos-icon-hex me-3">
                            <i class="bi bi-eye"></i>
                        </div>
                        <h3 class="h5 mb-0">Notre vision</h3>                        
                    </div>
                    <p class="text-muted mb-3">
                        Notre vision est de devenir une référence pour les séries scientifiques au Sénégal
                        et en Afrique francophone : une plateforme où les élèves trouvent des cours clairs,
                        des méthodes efficaces et un encadrement sérieux pour préparer leurs compositions,
                        leurs devoirs et surtout le Bac S.
                    </p>
                    <div class="mt-auto">
                     <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTQwIiBoZWlnaHQ9IjE0MCIgdmlld0JveD0iMCAwIDE0MCAxNDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+
PGNpcmNsZSBjeD0iNzAiIGN5PSI3MCIgcj0iNjUiIHN0cm9rZT0iIzBFQTVFOSIgc3Ryb2tlLXdpZHRoPSI2Ii8+
PHBhdGggZD0iTTQwIDcwIEM1NSA0NSwgODUgNDUsIDEwMCA3MCBDODUgOTUsIDU1IDk1LCA0MCA3MCBaIiBzdHJva2U9IiMwRUE1RTkiIHN0cm9rZS13aWR0aD0iNiIgZmlsbD0ibm9uZSIvPgo8Y2lyY2xlIGN4PSI3MCIgY3k9IjcwIiByPSIxMiIgZmlsbD0iIzBFQTVFOSIvPgo8L3N2Zz4=" alt="Vision">

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- VALEURS -->
<section class="py-5">
    <div class="container apropos-section">
        <div class="row mb-4 text-center anim-fade-up">
            <div class="col-lg-8 mx-auto">
                <p class="section-kicker">Ce qui nous guide</p>
                <h2 class="section-title">Nos valeurs</h2>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-4 anim-fade-up" style="animation-delay:0.05s">
                <div class="apropos-card text-center h-100">
                    <div class="apropos-icon-stack mb-3">
                        <span class="layer layer-primary"></span>
                        <span class="layer layer-outline"></span>
                        <i class="bi bi-award"></i>
                    </div>
                    <h5 class="mb-2">Excellence</h5>
                    <p class="text-muted small mb-0">
                        Des contenus alignés sur les programmes officiels, avec des exercices inspirés
                        des sujets de classe et d’examens utilisés dans les lycées.
                    </p>
                </div>
            </div>
            <div class="col-md-4 anim-fade-up" style="animation-delay:0.1s">
                <div class="apropos-card text-center h-100">
                    <div class="apropos-icon-stack mb-3">
                        <span class="layer layer-primary"></span>
                        <span class="layer layer-outline"></span>
                        <i class="bi bi-heart"></i>
                    </div>
                    <h5 class="mb-2">Accessibilité</h5>
                    <p class="text-muted small mb-0">
                        Des cours disponibles en ligne, accessibles depuis un téléphone, avec des
                        formules gratuites et premium pour s’adapter aux réalités des familles.
                    </p>
                </div>
            </div>
            <div class="col-md-4 anim-fade-up" style="animation-delay:0.15s">
                <div class="apropos-card text-center h-100">
                    <div class="apropos-icon-stack mb-3">
                        <span class="layer layer-primary"></span>
                        <span class="layer layer-outline"></span>
                        <i class="bi bi-people"></i>
                    </div>
                    <h5 class="mb-2">Proximité</h5>
                    <p class="text-muted small mb-0">
                        Un accompagnement réel, avec des échanges sur WhatsApp pour poser des questions,
                        demander des explications et être guidé dans les révisions.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CHIFFRES CLÉS -->
<section class="py-5 bg-primary text-white">
    <div class="container apropos-section">
        <div class="row mb-4 text-center anim-fade-up">
            <div class="col-lg-8 mx-auto">
                <h2 class="section-title text-white">Chiffres clés</h2>
                <p class="text-white-50 mb-0">
                    Quelques repères pour comprendre l’impact de GTS sur les élèves scientifiques.
                </p>
            </div>
        </div>
        <div class="row g-4 text-center">
            <div class="col-6 col-md-3 anim-fade-up" style="animation-delay:0.05s">
                <div class="apropos-stat-chip">
                    <i class="bi bi-people"></i>
                </div>
                <h3 class="mb-1">10K+</h3>
                <div class="text-white-50 small">Élèves accompagnés</div>
            </div>
            <div class="col-6 col-md-3 anim-fade-up" style="animation-delay:0.1s">
                <div class="apropos-stat-chip">
                    <i class="bi bi-journal-bookmark"></i>
                </div>
                <h3 class="mb-1">500+</h3>
                <div class="text-white-50 small">Cours et ressources</div>
            </div>
            <div class="col-6 col-md-3 anim-fade-up" style="animation-delay:0.15s">
                <div class="apropos-stat-chip">
                    <i class="bi bi-trophy"></i>
                </div>
                <h3 class="mb-1">98%</h3>
                <div class="text-white-50 small">Élèves satisfaits*</div>
            </div>
            <div class="col-6 col-md-3 anim-fade-up" style="animation-delay:0.2s">
                <div class="apropos-stat-chip">
                    <i class="bi bi-graph-up"></i>
                </div>
                <h3 class="mb-1">+5 pts</h3>
                <div class="text-white-50 small">Moyenne en sciences (en moyenne)</div>
            </div>
        </div>
        <p class="text-white-50 small text-center mt-3 mb-0">
            *Sur la base des retours d’élèves accompagnés en ligne.
        </p>
    </div>
</section>

<!-- APPROCHE PÉDAGOGIQUE -->
<section class="py-5">
    <div class="container apropos-section">
        <div class="row mb-4 text-center anim-fade-up">
            <div class="col-lg-8 mx-auto">
                <p class="section-kicker">Comment nous travaillons</p>
                <h2 class="section-title">Une pédagogie pensée pour le Bac</h2>
                <p class="text-muted mb-0">
                    GTS structure les notions chapitre par chapitre pour préparer les devoirs, les compositions
                    et, étape par étape, les épreuves du Bac scientifique.
                </p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-4 anim-fade-up" style="animation-delay:0.05s">
                <div class="apropos-card h-100 text-center">
                    <div class="apropos-step-circle mb-3">
                        <span>1</span>
                    </div>
                    <h5>Diagnostiquer</h5>
                    <p class="text-muted small mb-0">
                        Identifier les chapitres non maîtrisés et les difficultés récurrentes (fonctions, oscillations,
                        génétique, etc.) pour cibler les efforts.
                    </p>
                </div>
            </div>
            <div class="col-md-4 anim-fade-up" style="animation-delay:0.1s">
                <div class="apropos-card h-100 text-center">
                    <div class="apropos-step-circle mb-3">
                        <span>2</span>
                    </div>
                    <h5>Apprendre</h5>
                    <p class="text-muted small mb-0">
                        Suivre des explications claires, avec des exemples proches des exercices donnés
                        en classe et dans les sujets officiels.
                    </p>
                </div>
            </div>
            <div class="col-md-4 anim-fade-up" style="animation-delay:0.15s">
                <div class="apropos-card h-100 text-center">
                    <div class="apropos-step-circle mb-3">
                        <span>3</span>
                    </div>
                    <h5>S’entraîner & progresser</h5>
                    <p class="text-muted small mb-0">
                        Faire des exercices corrigés, des sujets de devoirs et d’anciens examens,
                        puis ajuster la révision avec l’aide des professeurs.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ÉQUIPE (3 PROFESSEURS GTS) -->
<section class="py-5 bg-light">
    <div class="container apropos-section">
        <div class="row mb-4 text-center anim-fade-up">
            <div class="col-lg-8 mx-auto">
                <p class="section-kicker">Derrière GTS</p>
                <h2 class="section-title">Le trio de professeurs</h2>
                <p class="text-muted mb-0">
                    Trois enseignants qualifiés, chacun spécialiste de sa matière, réunis pour aider les élèves
                    à réussir en sciences.
                </p>
            </div>
        </div>

        <div class="row g-4">

            <!-- Prof 1 -->
            <div class="col-12 col-md-6 col-lg-4 anim-fade-up" style="animation-delay:0.05s">
                <div class="apropos-card h-100">
                    <div class="team-photo-wrapper mb-3">
                        <img src="assets/img/profs/prof1.jpg" alt="Professeur de Mathématiques" class="team-photo">
                    </div>
                    <h5>M. Mbaye (Alou)</h5>
                    <span class="badge badge-gradient px-3 py-1 mb-2">Mathématiques</span>
                    <p class="text-muted small">
                        Professeur de Mathématiques spécialisé en séries scientifiques, il simplifie les fonctions,
                        les suites, les probabilités et tout ce qui demande rigueur et méthode.
                    </p>
                </div>
            </div>

            <!-- Prof 2 -->
            <div class="col-12 col-md-6 col-lg-4 anim-fade-up" style="animation-delay:0.1s">
                <div class="apropos-card h-100">
                    <div class="team-photo-wrapper mb-3">
                        <img src="assets/img/profs/prof2.jpg" alt="Professeur de Physique-Chimie" class="team-photo">
                    </div>
                    <h5>M. Ndoye (Chimère)</h5>
                    <span class="badge badge-gradient px-3 py-1 mb-2">Physique-Chimie</span>
                    <p class="text-muted small">
                        Professeur de Physique-Chimie, il explique pas à pas les exercices de mécanique, électricité
                        et chimie tout en préparant efficacement aux sujets types Bac.
                    </p>
                </div>
            </div>

            <!-- Prof 3 -->
            <div class="col-12 col-md-6 col-lg-4 anim-fade-up" style="animation-delay:0.15s">
                <div class="apropos-card h-100">
                    <div class="team-photo-wrapper mb-3">
                        <img src="assets/img/profs/prof3.jpg" alt="Professeur de SVT" class="team-photo">
                    </div>
                    <h5>M. Dioum (Méthodes)</h5>
                    <span class="badge badge-gradient px-3 py-1 mb-2">SVT</span>
                    <p class="text-muted small">
                        Professeur de SVT orienté méthode : schémas, définitions-clés, rédaction et préparation
                        aux questions de synthèse des examens.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>



<!-- TÉMOIGNAGES -->
<section class="py-5">
    <div class="container apropos-section">
        <div class="row mb-4 text-center anim-fade-up">
            <div class="col-lg-8 mx-auto">
                <p class="section-kicker">Ils témoignent</p>
                <h2 class="section-title">Avis d’élèves</h2>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-12 col-md-6 col-lg-4 anim-fade-up" style="animation-delay:0.05s">
                <div class="apropos-card h-100">
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-chat-quote text-primary me-2"></i>
                        <div class="text-warning small">
                            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                        </div>
                    </div>
                    <p class="mb-3">
                        « Avec les vidéos et les exercices de GTS, j’ai enfin compris les fonctions et les dérivées.
                        Mes notes en maths ont vraiment augmenté. »
                    </p>
                    <div class="d-flex align-items-center">
                        <img src="https://via.placeholder.com/48x48?text=F" class="rounded-circle me-3" alt="Fatou">
                        <div>
                            <strong>Fatou, Seconde</strong>
                            <div class="text-muted small">Mathématiques</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4 anim-fade-up" style="animation-delay:0.1s">
                <div class="apropos-card h-100">
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-chat-quote text-primary me-2"></i>
                        <div class="text-warning small">
                            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                            <i class="bi bi-star"></i>
                        </div>
                    </div>
                    <p class="mb-3">
                        « Les exercices de Physique-Chimie sont vraiment proches de ce qu’on voit en classe.
                        J’ai mieux préparé mes compositions. »
                    </p>
                    <div class="d-flex align-items-center">
                        <img src="https://via.placeholder.com/48x48?text=M" class="rounded-circle me-3" alt="Moussa">
                        <div>
                            <strong>Moussa, Première</strong>
                            <div class="text-muted small">Physique-Chimie</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4 anim-fade-up" style="animation-delay:0.15s">
                <div class="apropos-card h-100">
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-chat-quote text-primary me-2"></i>
                        <div class="text-warning small">
                            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                            <i class="bi bi-star"></i>
                        </div>
                    </div>
                    <p class="mb-3">
                        « Les fiches de SVT et les schémas de GTS m’ont aidée à mieux mémoriser et à mieux rédiger.
                        Je me sens plus prête pour le Bac. »
                    </p>
                    <div class="d-flex align-items-center">
                        <img src="https://via.r.com/48x48?text=A" class="rounded-circle me-3" alt="Awa">
                        <div>
                            <strong>Awa, Terminale</strong>
                            <div class="text-muted small">SVT</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TIMELINE / HISTOIRE -->
<section class="py-5 bg-light">
    <div class="container apropos-section">
        <div class="row mb-4 text-center anim-fade-up">
            <div class="col-lg-8 mx-auto">
                <p class="section-kicker">Notre histoire</p>
                <h2 class="section-title">Les étapes de GTS</h2>
            </div>
        </div>
        <div class="apropos-timeline">
            <div class="apropos-timeline-item anim-slide-left">
                <div class="apropos-timeline-dot"></div>
                <div>
                    <h5 class="mb-1">2019 • Naissance de GTS</h5>
                    <p class="text-muted small mb-0">
                        Les trois professeurs décident de former un groupe pour aider davantage d’élèves
                        en donnant des cours en ligne et en présentiel.
                    </p>
                </div>
            </div>
            <div class="apropos-timeline-item anim-slide-left" style="animation-delay:0.05s">
                <div class="apropos-timeline-dot"></div>
                <div>
                    <h5 class="mb-1">2020 • Cours en ligne</h5>
                    <p class="text-muted small mb-0">
                        Mise en place de classes sur WhatsApp avec des cours, des notes vocales,
                        des exercices et des corrections envoyées aux élèves.
                    </p>
                </div>
            </div>
            <div class="apropos-timeline-item anim-slide-left" style="animation-delay:0.1s">
                <div class="apropos-timeline-dot"></div>
                <div>
                    <h5 class="mb-1">2022 • Plus de 10K élèves</h5>
                    <p class="text-muted small mb-0">
                        De plus en plus d’élèves des séries scientifiques rejoignent GTS pour préparer
                        leurs compositions et leurs examens.
                    </p>
                </div>
            </div>
            <div class="apropos-timeline-item anim-slide-left" style="animation-delay:0.15s">
                <div class="apropos-timeline-dot"></div>
                <div>
                    <h5 class="mb-1">2024 • Lancement de la plateforme</h5>
                    <p class="text-muted small mb-0">
                        Création de la plateforme GTS pour proposer des cours organisés, des parcours
                        complets et un accès 24h/24 aux ressources.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="py-5">
    <div class="container apropos-section">
        <div class="row mb-4 text-center anim-fade-up">
            <div class="col-lg-8 mx-auto">
                <p class="section-kicker">FAQ</p>
                <h2 class="section-title">Questions fréquentes</h2>
            </div>
        </div>
        <div class="accordion" id="faqApropos">
            <div class="accordion-item">
                <h2 class="accordion-header" id="faq1">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse1" aria-expanded="true" aria-controls="faqCollapse1">
                        Comment s’inscrire à un cours GTS ?
                    </button>
                </h2>
                <div id="faqCollapse1" class="accordion-collapse collapse show" aria-labelledby="faq1" data-bs-parent="#faqApropos">
                    <div class="accordion-body">
                        Créez un compte sur la plateforme, allez dans le catalogue, choisissez votre cours
                        puis suivez les étapes de paiement. Une fois validé, vous avez accès à tout le contenu du cours.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header" id="faq2">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse2" aria-expanded="false" aria-controls="faqCollapse2">
                        Est-ce que les cours sont accessibles à vie ?
                    </button>
                </h2>
                <div id="faqCollapse2" class="accordion-collapse collapse" aria-labelledby="faq2" data-bs-parent="#faqApropos">
                    <div class="accordion-body">
                        Oui. Une fois que vous avez acheté un cours, vous gardez l’accès au contenu même après
                        la fin de l’année scolaire, pour pouvoir revenir réviser à tout moment.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header" id="faq3">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse3" aria-expanded="false" aria-controls="faqCollapse3">
                        Est-ce qu’il y a un suivi sur WhatsApp ?
                    </button>
                </h2>
                <div id="faqCollapse3" class="accordion-collapse collapse" aria-labelledby="faq3" data-bs-parent="#faqApropos">
                    <div class="accordion-body">
                        Oui. GTS continue d’accompagner les élèves via WhatsApp pour répondre aux questions,
                        clarifier certaines notions et donner des conseils de méthode et d’organisation.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA FINAL -->
<section class="py-5 bg-primary text-white">
    <div class="container apropos-section">
        <div class="row justify-content-center anim-fade-up">
            <div class="col-lg-8 text-center">
                <h2 class="mb-3">Prêt à progresser en sciences avec GTS ?</h2>
                <p class="lead text-white-50 mb-4">
                    Rejoignez des milliers d’élèves qui utilisent nos cours pour préparer leurs devoirs,
                    compositions et examens en Mathématiques, Physique-Chimie et SVT.
                </p>
                <a href="inscription.php" class="btn btn-light btn-lg">
                    <i class="bi bi-person-plus"></i> Commencer maintenant
                </a>
            </div>
        </div>
    </div>
</section>

<!-- STYLES SPÉCIFIQUES À PROPOS (peut être déplacé dans gts-ui.css) -->
<style>
.apropos-hero-premium{
    background:linear-gradient(135deg,var(--gts-primary,#0d6efd),#0a3f9c);
    color:#fff;
}
.apropos-hero-panel{
    border-radius:1.5rem;
    border:1px solid rgba(255,255,255,0.3);
    background:linear-gradient(135deg,rgba(255,255,255,0.08),rgba(255,255,255,0.02));
    padding:1.5rem 1.8rem;
    box-shadow:0 20px 45px rgba(0,0,0,0.25);
    backdrop-filter:blur(14px);
}
.apropos-hero-badge{
    width:42px;
    height:42px;
    border-radius:999px;
    background:linear-gradient(135deg,#ffca2c,#ff9800);
    display:flex;
    align-items:center;
    justify-content:center;
    color:#212529;
    font-size:1.3rem;
}
.apropos-hero-waves{
    position:absolute;
    left:0;
    right:0;
    bottom:-40px; /* descendre la wave pour ne plus masquer les boutons */
    pointer-events:none; /* pas de clic sur la wave */
}
.apropos-hero-premium{
    padding-bottom:80px; /* espace sous le contenu pour la wave */
}
.apropos-hero-waves svg{
    width:100%;
    height:auto;
    display:block;
}

/* Wrapper sections */
.apropos-section{
    max-width:1100px;
    margin:0 auto;
}
.section-kicker{
    text-transform:uppercase;
    letter-spacing:.12em;
    font-size:.78rem;
    color:#6c757d;
    font-weight:600;
}
.section-title{
    font-weight:700;
}

/* Cartes */
.apropos-card{
    background:#ffffff;
    border-radius:1.1rem;
    padding:1.5rem 1.6rem;
    box-shadow:0 12px 30px rgba(15,23,42,0.06);
    border:1px solid rgba(15,23,42,0.04);
}

/* Illustrations */
.apropos-illus{
    max-height:180px;
    object-fit:contain;
}

/* Icônes hexagonales */
.apropos-icon-hex{
    width:44px;
    height:44px;
    background:linear-gradient(135deg,rgba(13,110,253,0.08),rgba(13,110,253,0.18));
    color:var(--gts-primary,#0d6efd);
    clip-path:polygon(25% 0,75% 0,100% 50%,75% 100%,25% 100%,0 50%);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:1.3rem;
}

/* Icônes stack valeurs */
.apropos-icon-stack{
    position:relative;
    width:60px;
    height:60px;
    margin:0 auto;
}
.apropos-icon-stack .layer{
    position:absolute;
    inset:0;
    border-radius:18px;
}
.apropos-icon-stack .layer-primary{
    background:linear-gradient(135deg,var(--gts-primary,#0d6efd),#0a3f9c);
}
.apropos-icon-stack .layer-outline{
    inset:4px;
    border:1px solid rgba(255,255,255,0.7);
    background:rgba(255,255,255,0.12);
}
.apropos-icon-stack i{
    position:absolute;
    inset:0;
    display:flex;
    align-items:center;
    justify-content:center;
    color:#fff;
    font-size:1.4rem;
}

/* Stats */
.apropos-stat-chip{
    width:42px;
    height:42px;
    border-radius:999px;
    border:1px solid rgba(255,255,255,0.65);
    display:flex;
    align-items:center;
    justify-content:center;
    margin:0 auto .5rem;
}

/* Étapes pédagogie */
.apropos-step-circle{
    width:46px;
    height:46px;
    border-radius:999px;
    border:2px solid var(--gts-primary,#0d6efd);
    display:flex;
    align-items:center;
    justify-content:center;
    margin:0 auto;
    font-weight:700;
    color:var(--gts-primary,#0d6efd);
}

/* Équipe */
.team-photo-wrapper{
    border-radius:1.1rem;
    overflow:hidden;
    box-shadow:0 14px 30px rgba(15,23,42,0.16);
}
.team-photo{
    width:100%;
    height:230px;
    object-fit:cover;
}
.badge-gradient{
    background:linear-gradient(135deg,var(--gts-primary,#0d6efd),#0a3f9c);
    color:#fff;
    border:none;
}
/* --- SECTION PROFESSEURS GTS --- */
.apropos-card {
    background: #ffffff;
    border-radius: 14px;
    padding: 20px;
    box-shadow: 0 8px 22px rgba(0,0,0,0.06);
    transition: transform .25s ease, box-shadow .25s ease;
}

.apropos-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 26px rgba(0,0,0,0.10);
}

/* Photo */
.team-photo-wrapper {
    width: 100%;
    height: 260px; /* hauteur stable */
    overflow: hidden;
    border-radius: 12px;
    background: #f4f4f4;
}

.team-photo {
    width: 100%;
    height: 100%;
    object-fit: cover;      /* recadre proprement sans couper le visage */
    object-position: center top; /* important pour montrer le visage */
    display: block;
}

/* Badge coloré */
.badge-gradient {
    background: linear-gradient(90deg, #0ea5e9, #2563eb);
    color: #fff;
    font-size: 0.85rem;
    border-radius: 8px;
}

/* Titre et texte */
.apropos-card h5 {
    font-weight: 600;
    margin-bottom: 6px;
}

/* Timeline */
.apropos-timeline{
    position:relative;
    padding-left:26px;
}
.apropos-timeline::before{
    content:"";
    position:absolute;
    left:4px; /* ligne légèrement décalée */
    top:0;
    bottom:0;
    width:2px;
    background:linear-gradient(180deg,var(--gts-primary,#0d6efd),#0a3f9c);
}
.apropos-timeline-item{
    position:relative;
    margin-bottom:1.5rem;
    padding-left:20px; /* espace entre point et texte */
}
.apropos-timeline-dot{
    position:absolute;
    left:0;
    top:10px; /* centré sans masquer le titre */
    width:12px;
    height:12px;
    border-radius:999px;
    background:#ffca2c;
    box-shadow:0 0 0 4px rgba(255,202,44,0.35);
}

/* Animations */
@keyframes fadeUp{
    from{opacity:0;transform:translateY(16px);}
    to{opacity:1;transform:translateY(0);}
}
@keyframes zoomInSoft{
    from{opacity:0;transform:scale(0.96);}
    to{opacity:1;transform:scale(1);}
}
@keyframes slideInLeftSoft{
    from{opacity:0;transform:translateX(-20px);}
    to{opacity:1;transform:translateX(0);}
}
@keyframes slideInRightSoft{
    from{opacity:0;transform:translateX(20px);}
    to{opacity:1;transform:translateX(0);}
}
.anim-fade-up{
    opacity:0;
    animation:fadeUp .7s ease forwards;
}
.anim-zoom-in{
    opacity:0;
    animation:zoomInSoft .7s ease forwards;
}
.anim-slide-left{
    opacity:0;
    animation:slideInLeftSoft .7s ease forwards;
}
.anim-slide-right{
    opacity:0;
    animation:slideInRightSoft .7s ease forwards;
}

/* Responsive */
@media (max-width: 767.98px){
    .apropos-hero-premium .display-5{
        font-size:1.9rem;
    }
    .apropos-hero-panel{
        margin-top:1.5rem;
    }
}
</style>

<?php include 'includes/footer.php'; ?>
