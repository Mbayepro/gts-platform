<?php
require_once 'config.php';
require_once 'includes/database.php';
require_once 'includes/phpmailer/PHPMailer.php';
require_once 'includes/phpmailer/SMTP.php';
require_once 'includes/phpmailer/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$page_title = "Mot de passe oublié - " . SITE_NOM;
$erreur = "";
$succes = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    
    if ($email == "") {
        $erreur = "Veuillez entrer votre email.";
    } else {
        $pdo = getDB();
        $stmt = $pdo->prepare("SELECT id, prenom, nom FROM utilisateurs WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            $erreur = "Cet email n'existe pas.";
        } else {
            
            // TOKEN
            $token = bin2hex(random_bytes(50));
            $expire = date("Y-m-d H:i:s", time() + 3600);

            $pdo->prepare("
                UPDATE utilisateurs 
                SET reset_token=?, reset_expiration=? 
                WHERE email=?
            ")->execute([$token, $expire, $email]);

            // Lien
            $reset_link = SITE_URL . "reset.php?token=" . $token;

            // Variables template
            $prenom = $user["prenom"];
            $nom = $user["nom"];

            // Charger template HTML
            ob_start();
            include 'includes/email_templates/email_reset_template.php';
            $message_html = ob_get_clean();

            // CONFIG PHPMailer
            $mail = new PHPMailer(true);

            try {
                $mail->isSMTP();
                $mail->Host       = MAIL_HOST;
                $mail->SMTPAuth   = true;
                $mail->Username   = MAIL_USERNAME;
                $mail->Password   = MAIL_PASSWORD;
                $mail->CharSet    = 'UTF-8';
                $mail->SMTPSecure = (defined('MAIL_SECURE') && MAIL_SECURE) ? MAIL_SECURE : 'tls';
                $mail->Port       = MAIL_PORT;

                // Expéditeur
                $mail->setFrom('groupetrioscientifique@gmail.com', 'Support GTS');
                $mail->addAddress($email, $prenom . ' ' . $nom);

                // Format
                $mail->isHTML(true);
                $mail->Subject = "Réinitialisation de votre mot de passe - GTS";
                $mail->Body    = $message_html;

                $mail->send();

                $succes = "Un email de réinitialisation vous a été envoyé. Vérifiez votre boîte de réception.";
            
            } catch (Exception $e) {
                $erreur = "Erreur lors de l'envoi : " . $mail->ErrorInfo;
            }
        }
    }
}

include 'includes/header.php';
?>

<section class="py-5">
    <div class="container" style="max-width:460px;">

        <h2 class="text-center mb-4">Mot de passe oublié</h2>

        <?php if ($erreur): ?>
            <div class="alert alert-danger"><?php echo $erreur; ?></div>
        <?php endif; ?>

        <?php if ($succes): ?>
            <div class="alert alert-success"><?php echo $succes; ?></div>
        <?php else: ?>

        <form method="POST" class="card p-4 shadow-sm border-0">
            <label class="form-label">Votre email</label>
            <input type="email" name="email" class="form-control mb-3" required>

            <button class="btn btn-primary w-100">Envoyer le lien</button>
        </form>

        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
