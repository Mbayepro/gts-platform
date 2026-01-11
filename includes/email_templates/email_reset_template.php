<?php
// Variables disponibles : $reset_link, $prenom, $nom
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Réinitialisation de votre mot de passe</title>
</head>

<body style="margin:0; padding:0; background:#eef2f9; font-family:Arial, Helvetica, sans-serif;">

<table cellpadding="0" cellspacing="0" width="100%" style="background:#eef2f9; padding:20px 0;">
    <tr>
        <td align="center">

            <table cellpadding="0" cellspacing="0" width="560" style="background:white; border-radius:12px; overflow:hidden; box-shadow:0 4px 20px rgba(0,0,0,0.12);">
                
                <!-- HEADER -->
                <tr>
                    <td style="background:#0052ce; padding:20px 30px; text-align:center;">
                        <span style="color:white; font-size:22px; font-weight:bold;">Groupe Trio Scientifiques (GTS)</span>
                        <p style="color:#dce7ff; font-size:14px; margin-top:6px;">
                            Plateforme de cours en ligne – Sénégal
                        </p>
                    </td>
                </tr>

                <!-- CONTENT -->
                <tr>
                    <td style="padding:30px; color:#333; font-size:15px; line-height:1.6;">

                        <p style="margin-top:0;">
                            Bonjour <strong><?php echo htmlspecialchars($prenom); ?></strong>,
                        </p>

                        <p style="margin-bottom:18px;">
                            Vous avez demandé la réinitialisation de votre mot de passe pour accéder à votre compte sur la plateforme 
                            <strong>GTS – Groupe Trio Scientifiques</strong>.
                        </p>

                        <p style="margin-bottom:18px;">
                            Si vous êtes bien à l’origine de cette demande, cliquez sur le bouton ci-dessous pour définir un nouveau mot de passe :
                        </p>

                        <p style="text-align:center; margin:30px 0;">
                            <a href="<?php echo $reset_link; ?>"
                               style="background:#0052ce; color:white; padding:12px 24px; text-decoration:none;
                                      border-radius:6px; font-weight:bold; display:inline-block;">
                                Réinitialiser mon mot de passe
                            </a>
                        </p>

                        <p style="margin-bottom:15px;">
                            Si vous n’êtes pas à l’origine de cette demande, vous pouvez ignorer cet email — votre compte reste protégé.
                        </p>

                        <p style="font-size:14px; color:#555;">
                            Ce lien restera valide pendant <strong>1 heure</strong>.
                        </p>

                    </td>
                </tr>

                <!-- FOOTER -->
                <tr>
                    <td style="background:#f8f8f8; padding:20px 15px; text-align:center; font-size:13px; color:#666;">
                        Groupe Trio Scientifiques – Guédiawaye, Sénégal<br>
                        Téléphone : +221 78 824 46 92 — Email : groupetrioscientifique@gmail.com<br><br>
                        © <?php echo date("Y"); ?> GTS – Tous droits réservés.
                    </td>
                </tr>

            </table>

        </td>
    </tr>
</table>

</body>
</html>
