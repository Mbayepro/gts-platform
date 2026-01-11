<?php
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Votre facture</title>
</head>
<body style="margin:0; padding:20px; background:#ffffff; font-family:Arial, Helvetica, sans-serif; color:#333;">
    <h2 style="margin-top:0;">Facture</h2>
    <p><strong>Client:</strong> <?php echo htmlspecialchars($nom_client); ?></p>
    <p><strong>Produit:</strong> <?php echo htmlspecialchars($produit); ?></p>
    <p><strong>Montant:</strong> <?php echo number_format((int)$montant, 0, ',', ' '); ?> FCFA</p>
    <p><strong>Date:</strong> <?php echo htmlspecialchars($date); ?></p>
    <hr>
    <p>Conservez ce message comme justificatif d'achat. Merci.</p>
</body>
</html>
