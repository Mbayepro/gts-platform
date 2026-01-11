<?php
require_once 'config.php';
$page_title = 'Contact - ' . SITE_NOM;
$page_description = 'Contactez l\'équipe GTS';
$message_succes = '';
$message_erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $sujet = trim($_POST['sujet'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!$nom || !$email || !$sujet || !$message) {
        $message_erreur = 'Veuillez remplir tous les champs';
    } else {
        $message_succes = 'Votre message a été envoyé avec succès ! Nous vous répondrons dans les plus brefs délais.';
        $_POST = [];
    }
}

include 'includes/header.php';
?>

<!-- HERO CONTACT -->
<section class="contact-hero text-white text-center">
    <div class="container">
        <h1 class="fw-bold mb-3">Contactez l'Équipe GTS</h1>
        <p class="lead text-white-50">
            Une question ? Un conseil ? Nous sommes à votre écoute.
        </p>
    </div>
</section>

<section class="py-5">
    <div class="container">

        <div class="row g-4">
            
            <!-- FORMULAIRE -->
            <div class="col-lg-8">

                <div class="card shadow-soft border-0">
                    <div class="card-body p-4">

                        <?php if ($message_succes): ?>
                            <div class="alert alert-success mb-4">
                                <i class="bi bi-check-circle"></i> <?= htmlspecialchars($message_succes) ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($message_erreur): ?>
                            <div class="alert alert-danger mb-4">
                                <i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($message_erreur) ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nom <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control gts-input"
                                           name="nom" required
                                           value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control gts-input"
                                           name="email" required
                                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Sujet <span class="text-danger">*</span></label>
                                <input type="text" class="form-control gts-input"
                                       name="sujet" required
                                       value="<?= htmlspecialchars($_POST['sujet'] ?? '') ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Message <span class="text-danger">*</span></label>
                                <textarea name="message" rows="6" required
                                          class="form-control gts-input"><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                            </div>

                            <button class="btn btn-primary btn-lg px-4">
                                <i class="bi bi-send"></i> Envoyer le message
                            </button>
                            <a href="https://wa.me/221788244692" target="_blank"
   class="btn btn-gts-whatsapp btn-lg mt-3">
    <i class="bi bi-whatsapp"></i> Contacter sur WhatsApp (78 824 46 92)
</a>

                        </form>

                    </div>
                </div>
            </div>

            <!-- INFOS -->
            <div class="col-lg-4">

                <div class="card shadow-soft border-0 mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Informations de contact</h5>

                        <div class="contact-info-item mb-3">
                            <i class="bi bi-geo-alt-fill"></i>
                            <div>
                                <strong>Adresse</strong>
                                <p class="text-muted small mb-0">
                                    Dakar, Sénégal<br>BP 12345
                                </p>
                            </div>
                        </div>

                        <div class="contact-info-item mb-3">
                            <i class="bi bi-telephone-fill"></i>
                            <div>
                                <strong>Téléphone</strong>
                                <p class="text-muted small mb-0">
                                    +221 78 824 46 92<br>
                                    Lun – Ven : 8h – 18h
                                </p>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <i class="bi bi-envelope-fill"></i>
                            <div>
                                <strong>Email</strong>
                                <p class="text-muted small mb-0">
                                    contact@gts.sn<br>support@gts.sn
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-soft border-0">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">Réseaux sociaux</h5>
                        <div class="d-flex gap-2">
                            <a class="btn btn-outline-primary" href="#"><i class="bi bi-facebook"></i></a>
                            <a class="btn btn-outline-primary" href="#"><i class="bi bi-instagram"></i></a>
                            <a class="btn btn-outline-primary" href="#"><i class="bi bi-youtube"></i></a>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>
</section>

<?php include 'includes/footer.php'; ?>
