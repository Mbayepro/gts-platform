<?php
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Confirmation d'achat</title>
</head>
<body style="margin:0; padding:0; background:#eef2f9; font-family:Arial, Helvetica, sans-serif;">
<table cellpadding="0" cellspacing="0" width="100%" style="background:#eef2f9; padding:20px 0;">
    <tr>
        <td align="center">
            <table cellpadding="0" cellspacing="0" width="560" style="background:white; border-radius:12px; overflow:hidden; box-shadow:0 4px 20px rgba(0,0,0,0.12);">
                <tr>
                    <td style="background:#0052ce; padding:20px 30px; text-align:center; color:white; font-size:20px; font-weight:bold;">GTS – Confirmation d'achat</td>
                </tr>
                <tr>
                    <td style="padding:30px; color:#333; font-size:15px; line-height:1.6;">
                        <p>Bonjour <strong><?php echo htmlspecialchars($nom_client); ?></strong>,</p>
                        <p>Nous confirmons votre achat: <strong><?php echo htmlspecialchars($details); ?></strong>.</p>
                        <p>Montant: <strong><?php echo number_format((int)$montant, 0, ',', ' '); ?> FCFA</strong></p>
                        <p>Date: <strong><?php echo htmlspecialchars($date); ?></strong></p>
                        <p>Merci pour votre confiance.</p>
                    </td>
                </tr>
                <tr>
                    <td style="background:#f8f8f8; padding:16px; text-align:center; font-size:13px; color:#666;">© <?php echo date('Y'); ?> GTS</td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
