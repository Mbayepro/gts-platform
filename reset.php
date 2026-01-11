<?php
require_once 'config.php';
require_once 'includes/database.php';

$page_title = 'Réinitialiser le mot de passe - ' . SITE_NOM;
$erreur = '';
$succes = '';

$token = isset($_GET['token']) ? trim($_GET['token']) : '';

if ($token === '') {
    header('Location: connexion.php');
    exit;
}

$pdo = getDB();

$stmt = $pdo->prepare('SELECT id, prenom, nom FROM utilisateurs WHERE reset_token = ? AND reset_expiration > NOW() LIMIT 1');
$stmt->execute([$token]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    $erreur = 'Lien de réinitialisation invalide ou expiré.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user) {
    $password = isset($_POST['mot_de_passe']) ? $_POST['mot_de_passe'] : '';
    $confirm  = isset($_POST['confirmation']) ? $_POST['confirmation'] : '';
    if (strlen($password) < 6) {
        $erreur = 'Le mot de passe doit contenir au moins 6 caractères.';
    } elseif ($password !== $confirm) {
        $erreur = 'Les mots de passe ne correspondent pas.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $pdo->prepare('UPDATE utilisateurs SET mot_de_passe = ?, reset_token = NULL, reset_expiration = NULL WHERE id = ?')->execute([$hash, $user['id']]);
        $succes = 'Votre mot de passe a été réinitialisé. Vous pouvez vous connecter.';
    }
}

include 'includes/header.php';
?>
<section class="py-5">
    <div class="container" style="max-width:460px;">
        <h2 class="text-center mb-4">Réinitialiser le mot de passe</h2>
        <?php if ($erreur): ?>
            <div class="alert alert-danger"><?php echo $erreur; ?></div>
        <?php endif; ?>
        <?php if ($succes): ?>
            <div class="alert alert-success"><?php echo $succes; ?></div>
            <div class="text-center mt-3">
                <a href="connexion.php" class="btn btn-primary">Se connecter</a>
            </div>
        <?php else: ?>
            <?php if ($user): ?>
            <form method="POST" class="card p-4 shadow-sm border-0">
                <div class="mb-3">
                    <label class="form-label">Nouveau mot de passe</label>
                    <input type="password" name="mot_de_passe" class="form-control" required minlength="6">
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirmation</label>
                    <input type="password" name="confirmation" class="form-control" required minlength="6">
                </div>
                <button class="btn btn-primary w-100">Réinitialiser</button>
            </form>
            <?php endif; ?>
        <?php endif; ?>
    </div>
        </section>
<?php include 'includes/footer.php'; ?>
