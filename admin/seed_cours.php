<?php
require_once '../config.php';
require_once '../includes/database.php';

$pdo = getDB();

// Configuration générale
$levels = [
    'seconde_s'    => 'Seconde S',
    'premiere_s1'  => 'Première S1',
    'premiere_s2'  => 'Première S2',
    'terminale_s1' => 'Terminale S1',
    'terminale_s2' => 'Terminale S2',
];

$subjects = [
    'mathematiques' => [
        'label' => 'Mathématiques',
        'image' => 'uploads/cours/cours_math.png',
    ],
    'physique' => [
        'label' => 'Physique-Chimie',
        'image' => 'uploads/cours/cours_physique.png',
    ],
    'svt' => [
        'label' => 'SVT',
        'image' => 'uploads/cours/cours_svt.png',
    ],
];

// Modèle de cours par matière et niveau
// 3 cours par matière / par niveau
$models = [
    'mathematiques' => [
        [
            'slug' => 'bases-algebre',
            'titre' => 'Bases de l’algèbre',
            'desc'  => 'Consolidation des opérations et des techniques de calcul pour réussir en mathématiques.',
        ],
        [
            'slug' => 'fonctions-graphiques',
            'titre' => 'Fonctions et représentation graphique',
            'desc'  => 'Comprendre la notion de fonction et savoir lire et exploiter un graphique.',
        ],
        [
            'slug' => 'equations-inequations',
            'titre' => 'Équations et inéquations',
            'desc'  => 'Résoudre des équations et des inéquations en lien avec le programme officiel.',
        ],
    ],
    'physique' => [
        [
            'slug' => 'mouvement-cinetique',
            'titre' => 'Mouvement et cinématique',
            'desc'  => 'Décrire le mouvement, utiliser la vitesse et la représentation graphique en physique.',
        ],
        [
            'slug' => 'forces-equilibre',
            'titre' => 'Forces et équilibre',
            'desc'  => 'Identifier les forces, établir un bilan et comprendre la notion d’équilibre.',
        ],
        [
            'slug' => 'energie-travail',
            'titre' => 'Travail et énergie',
            'desc'  => 'Relier travail des forces, énergie et puissance dans des situations concrètes.',
        ],
    ],
    'svt' => [
        [
            'slug' => 'organisation-vivant',
            'titre' => 'Organisation du vivant',
            'desc'  => 'Comprendre la cellule, les tissus et l’organisation générale des êtres vivants.',
        ],
        [
            'slug' => 'genetique-heredite',
            'titre' => 'Génétique et hérédité',
            'desc'  => 'Introduire les lois de l’hérédité et les bases de la génétique moderne.',
        ],
        [
            'slug' => 'ecosystemes-environnement',
            'titre' => 'Écosystèmes et environnement',
            'desc'  => 'Étudier les relations entre les êtres vivants et leur milieu, avec des exemples locaux.',
        ],
    ],
];

function buildLongDescription(string $matiereLabel, string $niveauLabel, string $titreCours): string {
    return "Ce cours de {$matiereLabel} destiné aux élèves de {$niveauLabel} a pour objectif de renforcer les prérequis scolaires tout en respectant le programme officiel. "
        . "À travers des explications structurées, des exemples progressifs et des exercices guidés, l’élève apprend à mieux maîtriser les notions essentielles abordées dans « {$titreCours} ».\n\n"
        . "Le contenu est conçu pour s’adapter au rythme des élèves du secondaire au Sénégal, avec un langage clair, des méthodes efficaces et des rappels réguliers sur les points clés. "
        . "Ce cours peut être utilisé en complément des cours en classe, pour la révision continue ou la préparation aux examens nationaux.";
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("
        INSERT INTO cours
        (titre, description, description_longue, video_url, audio_url, pdf_url, image, duree, objectifs, niveau, matiere, prix, statut)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $count = 0;
    foreach ($levels as $niveauKey => $niveauLabel) {
        foreach ($subjects as $matiereKey => $subjectData) {

            $matiereLabel = $subjectData['label'];
            $imagePath    = $subjectData['image'];

            // 3 modèles par matière
            foreach ($models[$matiereKey] as $model) {
                $titreBase = $model['titre'];
                $descBase  = $model['desc'];

                // Titre final inclut niveau
                $titre = "{$titreBase} - {$niveauLabel}";
                $description = $descBase;
                $description_longue = buildLongDescription($matiereLabel, $niveauLabel, $titreBase);

                $video_url = '';
                $audio_url = '';
                $pdf_url   = '';
                $image     = $imagePath;
                $duree     = '10 heures (estimé)';
                $objectifs = ''; // On utilise la table cours_objectifs pour les vrais objectifs
                $prix      = 0;
                $statut    = 'publie';

                $stmt->execute([
                    $titre,
                    $description,
                    $description_longue,
                    $video_url,
                    $audio_url,
                    $pdf_url,
                    $image,
                    $duree,
                    $objectifs,
                    $niveauKey,
                    $matiereKey,
                    $prix,
                    $statut
                ]);

                $count++;
            }
        }
    }

    $pdo->commit();

    echo "<h2>Seed GTS – Insertion des cours terminée</h2>";
    echo "<p>{$count} cours créés avec succès.</p>";
    echo '<p><a href="cours.php">Voir la gestion des cours</a></p>';

} catch (Exception $e) {
    $pdo->rollBack();
    echo "<h2>Erreur lors du seed</h2>";
    echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
}
