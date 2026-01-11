<?php
/**
 * Configuration de la base de données
 */
define('DB_HOST', 'localhost');
define('DB_NAME', 'gts_platforme');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

/**
 * Connexion PDO (singleton)
 *
 * @return PDO
 */
function getDB() {
    static $pdo = null;

    if ($pdo === null) {
        try {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            error_log('Erreur de connexion DB: ' . $e->getMessage());
            die('Erreur de connexion à la base de données. Veuillez contacter l’administrateur.');
        }
    }

    return $pdo;
}

/* ============================================================
   UTILISATEURS
   Table : utilisateurs
============================================================ */

/**
 * Vérifie si un email existe déjà (dans `utilisateurs`)
 */
function emailExiste(string $email, ?int $exclude_id = null): bool {
    $pdo = getDB();
    $sql = 'SELECT id FROM utilisateurs WHERE email = ?';
    $params = [$email];

    if ($exclude_id !== null) {
        $sql .= ' AND id != ?';
        $params[] = $exclude_id;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetch() !== false;
}

/**
 * Récupère un utilisateur par email
 */
function getUtilisateurByEmail(string $email): ?array {
    $pdo = getDB();
    $stmt = $pdo->prepare('SELECT * FROM utilisateurs WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    return $user ?: null;
}

/**
 * Récupère un utilisateur par ID
 */
function getUtilisateurById(int $id): ?array {
    $pdo = getDB();
    $stmt = $pdo->prepare('SELECT * FROM utilisateurs WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $user = $stmt->fetch();

    return $user ?: null;
}

/* ============================================================
   COURS
   Table : cours
============================================================ */

/**
 * Récupère tous les cours publiés, avec filtres optionnels
 */
function getAllCours(array $filters = []): array {
    $pdo = getDB();
    $sql = "SELECT * FROM cours WHERE statut = 'publie'";
    $params = [];

    if (!empty($filters['niveau'])) {
        $sql .= ' AND niveau = ?';
        $params[] = $filters['niveau'];
    }

    if (!empty($filters['matiere'])) {
        $sql .= ' AND matiere = ?';
        $params[] = $filters['matiere'];
    }

    $sql .= ' ORDER BY date_creation DESC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll();
}

/**
 * Récupère un cours par ID
 */
function getCoursById(int $id): ?array {
    $pdo = getDB();
    $stmt = $pdo->prepare('SELECT * FROM cours WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $cours = $stmt->fetch();

    return $cours ?: null;
}

/* ============================================================
   CHAPITRES / OBJECTIFS
   Tables : chapitres, objectifs_cours
============================================================ */

/**
 * Récupère les chapitres d’un cours
 */
function getChapitresByCours(int $cours_id): array {
    $pdo = getDB();
    $stmt = $pdo->prepare('SELECT * FROM chapitres WHERE cours_id = ? ORDER BY ordre ASC');
    $stmt->execute([$cours_id]);

    return $stmt->fetchAll();
}

/**
 * Récupère les objectifs d’un cours
 */
function getObjectifsByCours(int $cours_id): array {
    $pdo = getDB();
    $stmt = $pdo->prepare('SELECT * FROM objectifs_cours WHERE cours_id = ? ORDER BY ordre ASC');
    $stmt->execute([$cours_id]);

    return $stmt->fetchAll();
}

/* ============================================================
   MÉDIAS DU COURS
   Table : cours_medias
============================================================ */

/**
 * Récupère les médias (PDF, audios, images) d’un cours
 */
function getMediasByCours(int $cours_id): array {
    $pdo = getDB();

    // Si la table n’existe pas, on renvoie un tableau vide
    $exists = $pdo->query("SHOW TABLES LIKE 'cours_medias'")->rowCount();
    if ($exists === 0) {
        return [];
    }

    $stmt = $pdo->prepare('SELECT * FROM cours_medias WHERE cours_id = ? ORDER BY date_creation ASC, id ASC');
    $stmt->execute([$cours_id]);

    return $stmt->fetchAll();
}

/* ============================================================
   ACHATS / COURS ACHETÉS
   Table : achats
============================================================ */

/**
 * Récupère les achats d’un utilisateur (liste des cours achetés)
 */
function getAchatsByUtilisateur(int $utilisateur_id): array {
    $pdo = getDB();

    $sql = "SELECT a.*, 
                   c.titre, c.prix, c.image, c.niveau, c.matiere,
                   m.nom AS module_nom
            FROM achats a
            LEFT JOIN cours c ON c.id = a.cours_id
            LEFT JOIN modules m ON m.id = a.module_id
            WHERE a.utilisateur_id = ?
            ORDER BY a.date_achat DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$utilisateur_id]);

    return $stmt->fetchAll();
}

/**
 * Alias plus parlant
 */
function getCoursAchetesByUtilisateur(int $utilisateur_id): array {
    return getAchatsByUtilisateur($utilisateur_id);
}

/* ============================================================
   ACCÈS PREMIUM PAR NIVEAU
   Table : acces_premium
============================================================ */

/**
 * Vérifie si la table acces_premium existe
 */
function premiumTableExists(): bool {
    $pdo = getDB();
    return $pdo->query("SHOW TABLES LIKE 'acces_premium'")->rowCount() > 0;
}

/**
 * Récupère un accès premium valide pour un utilisateur et un niveau
 *
 * Retourne null si :
 * - la table n’existe pas
 * - aucun premium actif trouvé
 * - premium expiré (date_fin <= NOW())
 */
function getAccesPremium(int $utilisateur_id, string $niveau): ?array {
    if (!premiumTableExists()) {
        return null;
    }

    $pdo = getDB();

    $stmt = $pdo->prepare("
        SELECT * FROM acces_premium
        WHERE utilisateur_id = :user_id
          AND niveau = :niveau
          AND statut = 'actif'
          AND (date_fin IS NULL OR date_fin > NOW())
        ORDER BY date_achat DESC
        LIMIT 1
    ");

    $stmt->execute([
        ':user_id' => $utilisateur_id,
        ':niveau'  => $niveau
    ]);

    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ?: null;
}

/**
 * Indique si l’utilisateur a un accès Premium actif pour un niveau donné
 */
function utilisateurAPremium(int $utilisateur_id, string $niveau): bool {
    return getAccesPremium($utilisateur_id, $niveau) !== null;
}

/* ============================================================
   MODULES (packs de cours)
   Tables : modules, module_items, achats_modules
============================================================ */

/**
 * Récupère tous les modules (avec filtres facultatifs)
 * $filters peut contenir :
 *  - 'niveau'
 *  - 'matiere'
 *  - 'statut'  (actif, inactif, archive)
 */
function getModules(array $filters = []): array {
    $pdo = getDB();

    $sql = "SELECT * FROM modules WHERE 1";
    $params = [];

    // Filtre niveau
    if (!empty($filters['niveau'])) {
        $sql .= " AND niveau = ?";
        $params[] = $filters['niveau'];
    }

    // Filtre matière
    if (!empty($filters['matiere'])) {
        $sql .= " AND matiere = ?";
        $params[] = $filters['matiere'];
    }

    // Filtre statut (ENUM: actif, inactif, archive)
    if (!empty($filters['statut'])) {
        $sql .= " AND statut = ?";
        $params[] = $filters['statut'];
    }

    // Tri simple par date de création (plus récent en premier)
    $sql .= " ORDER BY date_creation DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Récupère tous les modules actifs = visibles dans le catalogue
 */
function getModulesActifs(array $filters = []): array {
    $filters['statut'] = 'actif';
    return getModules($filters);
}

/**
 * Récupère un module par ID
 */
function getModuleById(int $id): ?array {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT * FROM modules WHERE id = ? LIMIT 1");
    $stmt->execute([$id]);
    $module = $stmt->fetch();
    return $module ?: null;
}

/**
 * Ajouter un module
 * ATTENTION : nécessite que la table `modules` ait bien les colonnes :
 * id, nom, slug, description, matiere, niveau, prix, image, actif, statut, date_creation
 */
function addModule(
    string $nom,
    string $slug,
    string $matiere,
    string $niveau,
    string $description,
    float $prix,
    ?string $image,
    string $statut = 'actif'
): bool {
    $pdo = getDB();

    $stmt = $pdo->prepare("
        INSERT INTO modules (nom, slug, matiere, niveau, description, prix, image, actif, statut, date_creation)
        VALUES (?, ?, ?, ?, ?, ?, ?, 1, ?, NOW())
    ");

    return $stmt->execute([$nom, $slug, $matiere, $niveau, $description, $prix, $image, $statut]);
}

/**
 * Mettre à jour un module
 */
function updateModule(
    int $id,
    string $nom,
    string $slug,
    string $matiere,
    string $niveau,
    string $description,
    float $prix,
    ?string $image,
    string $statut
): bool {
    $pdo = getDB();

    if ($image) {
        $stmt = $pdo->prepare("
            UPDATE modules 
            SET nom = ?, slug = ?, matiere = ?, niveau = ?, description = ?, prix = ?, image = ?, statut = ?
            WHERE id = ?
        ");
        return $stmt->execute([$nom, $slug, $matiere, $niveau, $description, $prix, $image, $statut, $id]);
    } else {
        $stmt = $pdo->prepare("
            UPDATE modules 
            SET nom = ?, slug = ?, matiere = ?, niveau = ?, description = ?, prix = ?, statut = ?
            WHERE id = ?
        ");
        return $stmt->execute([$nom, $slug, $matiere, $niveau, $description, $prix, $statut, $id]);
    }
}

/**
 * Supprimer un module + ses items
 */
function deleteModule(int $id): bool {
    $pdo = getDB();

    // Supprimer les liens module / cours
    $pdo->prepare("DELETE FROM module_items WHERE module_id = ?")->execute([$id]);

    // Supprimer le module
    $stmt = $pdo->prepare("DELETE FROM modules WHERE id = ?");
    return $stmt->execute([$id]);
}

/**
 * Récupère les cours d’un module
 */
function getCoursByModule(int $module_id): array {
    $pdo = getDB();

    $sql = "SELECT c.*
            FROM module_items mi
            JOIN cours c ON c.id = mi.cours_id
            WHERE mi.module_id = ?
            ORDER BY c.matiere ASC, c.titre ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$module_id]);

    return $stmt->fetchAll();
}

/**
 * Ajoute un cours dans module_items
 */
function addCoursToModule(int $module_id, int $cours_id): bool {
    $pdo = getDB();
    $stmt = $pdo->prepare("INSERT INTO module_items (module_id, cours_id) VALUES (?, ?)");
    return $stmt->execute([$module_id, $cours_id]);
}

/**
 * Supprime un cours d’un module
 */
function removeCoursFromModule(int $module_id, int $cours_id): bool {
    $pdo = getDB();
    $stmt = $pdo->prepare("DELETE FROM module_items WHERE module_id = ? AND cours_id = ?");
    return $stmt->execute([$module_id, $cours_id]);
}

/**
 * Vérifie si utilisateur a acheté un module
 */
function utilisateurPossedeModule(int $utilisateur_id, int $module_id): bool {
    $pdo = getDB();

    // Source de vérité principale: table achats
    $stmt = $pdo->prepare("SELECT id FROM achats
        WHERE utilisateur_id = ?
          AND type_achat = 'module'
          AND module_id = ?
          AND statut = 'paye'
        LIMIT 1");
    $stmt->execute([$utilisateur_id, $module_id]);
    if ($stmt->fetch()) {
        return true;
    }

    // Fallback si la table achats_modules existe encore
    $exists = $pdo->query("SHOW TABLES LIKE 'achats_modules'")->rowCount();
    if ($exists === 0) {
        return false;
    }
    $stmt = $pdo->prepare("SELECT id FROM achats_modules
        WHERE utilisateur_id = ?
          AND module_id = ?
          AND statut = 'paye'
        LIMIT 1");
    $stmt->execute([$utilisateur_id, $module_id]);
    return $stmt->fetch() !== false;
}

/**
 * Vérifie/ajoute la colonne facture_pdf dans achats
 */
function ensureFacturePdfColumn(): void {
    $pdo = getDB();
    try {
        $exists = $pdo->query("SHOW COLUMNS FROM achats LIKE 'facture_pdf'")->rowCount();
        if ($exists === 0) {
            $pdo->exec("ALTER TABLE achats ADD COLUMN facture_pdf VARCHAR(255) NULL AFTER date_paiement");
        }
    } catch (Throwable $e) {
        error_log('ensureFacturePdfColumn error: ' . $e->getMessage());
    }
}

/**
 * Met à jour le chemin du PDF de facture
 */
function setFacturePdfPath(int $achat_id, string $path): bool {
    $pdo = getDB();
    ensureFacturePdfColumn();
    $stmt = $pdo->prepare("UPDATE achats SET facture_pdf = ? WHERE id = ?");
    return $stmt->execute([$path, $achat_id]);
}

/**
 * Migration sûre: rendre achats.niveau NULLABLE
 */
function ensureAchatsNiveauNullable(): void {
    $pdo = getDB();
    try {
        $col = $pdo->query("SHOW COLUMNS FROM achats LIKE 'niveau'");
        if ($col && $col->rowCount() > 0) {
            $pdo->exec("ALTER TABLE achats MODIFY niveau VARCHAR(50) NULL");
        }
    } catch (Throwable $e) {
        error_log('ensureAchatsNiveauNullable error: ' . $e->getMessage());
    }
}

function ensureAchatsCoursIdNullable(): void {
    $pdo = getDB();
    try {
        $col = $pdo->query("SHOW COLUMNS FROM achats LIKE 'cours_id'");
        if ($col && $col->rowCount() > 0) {
            $pdo->exec("ALTER TABLE achats MODIFY cours_id INT NULL");
        }
    } catch (Throwable $e) {
        error_log('ensureAchatsCoursIdNullable error: ' . $e->getMessage());
    }
}

function ensureAccesPremiumNiveauNullable(): void {
    $pdo = getDB();
    try {
        $exists = $pdo->query("SHOW TABLES LIKE 'acces_premium'")->rowCount();
        if ($exists > 0) {
            $col = $pdo->query("SHOW COLUMNS FROM acces_premium LIKE 'niveau'");
            if ($col && $col->rowCount() > 0) {
                $pdo->exec("ALTER TABLE acces_premium MODIFY niveau VARCHAR(50) NULL");
            }
        }
    } catch (Throwable $e) {
        error_log('ensureAccesPremiumNiveauNullable error: ' . $e->getMessage());
    }
}

/**
 * Image auto pour module selon la matière
 */
function getModuleImageAuto(string $matiere): string {
    $basePath = "/assets/images/modules/";

    $allowed = ['mathematiques', 'physique', 'svt', 'informatique'];

    if (in_array($matiere, $allowed)) {
        // Adaptation au chemin réel sur ton serveur
        $root = rtrim($_SERVER['DOCUMENT_ROOT'], '/');
        $filePath = $root . "/gts" . $basePath . $matiere . ".png";

        if (file_exists($filePath)) {
            return $basePath . $matiere . ".png";
        }
    }

    return $basePath . "default.png";
}

?>
