<?php
require_once 'config.php';
require_once 'includes/database.php';

if (isset($_SESSION['utilisateur_id'])) {
   header('Location: connexion.php');
exit;

}

$page_title = 'Inscription - ' . SITE_NOM;
$page_description = 'GTS — rejoignez GTS';
$erreur = '';
$succes = '';

$pdo = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom        = trim($_POST['nom'] ?? '');
    $prenom     = trim($_POST['prenom'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $telephone  = trim($_POST['telephone'] ?? '');
    $niveau     = $_POST['niveau'] ?? '';
    $mot_de_passe  = $_POST['mot_de_passe'] ?? '';
    $confirmation  = $_POST['confirmation_mot_de_passe'] ?? '';

    // VALIDATION
    if ($nom === '' || $prenom === '' || $email === '' || $telephone === '' || $mot_de_passe === '' || $confirmation === '') {
        $erreur = 'Veuillez remplir tous les champs obligatoires.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = 'Adresse email invalide.';
    } elseif (!isset($niveaux[$niveau])) {
        $erreur = 'Niveau choisi invalide.';
    } elseif ($mot_de_passe !== $confirmation) {
        $erreur = 'Les mots de passe ne correspondent pas.';
    } elseif (strlen($mot_de_passe) < 6) {
        $erreur = 'Le mot de passe doit contenir au moins 6 caractères.';
    } else {
        // Vérifier si l'email existe déjà
        $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $erreur = 'Un compte existe déjà avec cet email.';
        } else {
            // Création du compte élève
            $hash = password_hash($mot_de_passe, PASSWORD_BCRYPT);

            $stmt = $pdo->prepare("
                INSERT INTO utilisateurs (nom, prenom, email, telephone, niveau, mot_de_passe, role, statut, date_inscription)
                VALUES (?, ?, ?, ?, ?, ?, 'eleve', 'actif', NOW())
            ");

            if ($stmt->execute([$nom, $prenom, $email, $telephone, $niveau, $hash])) {
                $id = (int)$pdo->lastInsertId();

                // Connexion automatique
                $_SESSION['utilisateur_id']    = $id;
                $_SESSION['utilisateur_nom']   = $prenom . ' ' . $nom;
                $_SESSION['utilisateur_email'] = $email;
                $_SESSION['role']              = 'eleve';

                header('Location: dashboard.php');
                exit;
            } else {
                $erreur = 'Erreur lors de la création du compte. Réessayez plus tard.';
            }
        }
    }
}

include 'includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-7">
                <div class="card shadow-lg">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <i class="bi bi-person-plus" style="font-size: 3rem; color: var(--couleur-principale);"></i>
                            <h2 class="mt-3 mb-2">Créer un Compte</h2>
                            <p class="text-muted">Rejoignez GTS dès aujourd'hui</p>
                        </div>

                        <?php if ($erreur): ?>
                            <div class="alert alert-danger">
                                <i class="bi bi-exclamation-triangle"></i>
                                <?php echo htmlspecialchars($erreur); ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nom" class="form-label">Nom <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                                        <input type="text"
                                               class="form-control"
                                               id="nom"
                                               name="nom"
                                               required
                                               value="<?php echo htmlspecialchars($_POST['nom'] ?? ''); ?>">
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="prenom" class="form-label">Prénom <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                                        <input type="text"
                                               class="form-control"
                                               id="prenom"
                                               name="prenom"
                                               required
                                               value="<?php echo htmlspecialchars($_POST['prenom'] ?? ''); ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input type="email"
                                           class="form-control"
                                           id="email"
                                           name="email"
                                           required
                                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="telephone" class="form-label">Téléphone (WhatsApp) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                    <input type="tel"
                                           class="form-control"
                                           id="telephone"
                                           name="telephone"
                                           required
                                           placeholder="+221 XX XXX XX XX"
                                           value="<?php echo htmlspecialchars($_POST['telephone'] ?? ''); ?>">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="niveau" class="form-label">Niveau scolaire <span class="text-danger">*</span></label>
                                <select class="form-select" id="niveau" name="niveau" required>
                                    <option value="">Choisissez votre niveau</option>
                                    <?php foreach ($niveaux as $key => $label): ?>
                                        <option value="<?php echo $key; ?>"
                                            <?php echo (($_POST['niveau'] ?? '') === $key) ? 'selected' : ''; ?>>
                                            <?php echo $label; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="mot_de_passe" class="form-label">Mot de passe <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                        <input type="password"
                                               class="form-control"
                                               id="mot_de_passe"
                                               name="mot_de_passe"
                                               required
                                               minlength="6"
                                               placeholder="Minimum 6 caractères">
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="confirmation_mot_de_passe" class="form-label">Confirmation <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                        <input type="password"
                                               class="form-control"
                                               id="confirmation_mot_de_passe"
                                               name="confirmation_mot_de_passe"
                                               required
                                               minlength="6"
                                               placeholder="Répétez le mot de passe">
                                    </div>
                                </div>
                            </div>

                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" id="conditions" required>
                                <label class="form-check-label" for="conditions">
                                    J'accepte les <a href="#" class="text-decoration-none">conditions d'utilisation</a>
                                    et la <a href="#" class="text-decoration-none">politique de confidentialité</a>.
                                </label>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 btn-lg mb-3">
                                <i class="bi bi-person-plus"></i> Créer mon Compte
                            </button>
                        </form>

                        <hr>

                        <div class="text-center">
                            <p class="mb-0 text-muted">
                                Déjà un compte ?
                                <a href="connexion.php" class="text-decoration-none fw-bold">
                                    Connectez-vous ici
                                </a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
