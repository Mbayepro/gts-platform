<?php
require_once 'config.php';
require_once 'includes/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$internal = defined('FACTURE_RENDER_CONTEXT') && FACTURE_RENDER_CONTEXT === 'internal';
if (!$internal) {
    if (!isset($_SESSION['utilisateur_id'])) {
        die("Accès refusé. Veuillez vous connecter.");
    }
}

$utilisateur_id = isset($_SESSION['utilisateur_id']) ? (int)$_SESSION['utilisateur_id'] : 0;

// Vérifier paramètre achat
if (!isset($_GET['id'])) {
    die("Facture introuvable (ID manquant).");
}

$achat_id = (int)$_GET['id'];

$pdo = getDB();

// Récupérer achat + utilisateur + cours (si applicable)
$sql = "
    SELECT a.*, 
           u.nom, u.prenom, u.email, u.telephone, u.niveau,
           c.titre AS cours_titre, c.matiere AS cours_matiere
    FROM achats a
    JOIN utilisateurs u ON u.id = a.utilisateur_id
    LEFT JOIN cours c ON c.id = a.cours_id
    WHERE a.id = :achat_id" . ($internal ? "" : " AND a.utilisateur_id = :user_id") . "
    LIMIT 1
";

$stmt = $pdo->prepare($sql);
if ($internal) {
    $stmt->execute([
        ':achat_id' => $achat_id
    ]);
} else {
    $stmt->execute([
        ':achat_id' => $achat_id,
        ':user_id'  => $utilisateur_id
    ]);
}

$achat = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$achat) {
    die("Facture introuvable ou accès non autorisé.");
}

// Numéro de facture (format GTS-YYYY-00001)
$numero_facture = 'GTS-' . date('Y', strtotime($achat['date_achat'])) . '-' . str_pad($achat_id, 5, '0', STR_PAD_LEFT);

// Type de produit
$is_premium = is_null($achat['cours_id']);

if ($is_premium) {
    // Premium par niveau
    $produit = "Accès Premium – Niveau " . strtoupper($achat['niveau'] ?? '');
    $details_produit = "Accès illimité pendant 1 an à tous les cours Premium du niveau " . strtoupper($achat['niveau'] ?? '');
} else {
    $produit = "Achat de cours – " . ($achat['cours_titre'] ?? 'Cours');
    $details_produit = "Accès au cours : " . ($achat['cours_titre'] ?? 'Cours');
}

$montant = (int)$achat['prix_paye'];
$date_facture = date('d/m/Y H:i', strtotime($achat['date_achat']));
$mode_paiement = $achat['methode_paiement'];
$statut = $achat['statut'];

// Infos ÉLÈVE
$nom_complet_eleve = trim(($achat['prenom'] ?? '') . ' ' . ($achat['nom'] ?? ''));
$email_eleve = $achat['email'] ?? '';
$tel_eleve = $achat['telephone'] ?? '';

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Facture <?php echo htmlspecialchars($numero_facture); ?> - <?php echo SITE_NOM; ?></title>
    <style>
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: #f4f6fb;
            margin: 0;
            padding: 20px;
        }
        .facture-container {
            max-width: 800px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
            padding: 30px;
        }
        .facture-header {
            border-bottom: 3px solid #0066FF;
            padding-bottom: 20px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        .facture-logo {
            font-size: 1.3rem;
            font-weight: 800;
            color: #0066FF;
        }
        .facture-logo span {
            color: #003590;
        }
        .facture-info-droite {
            text-align: right;
            font-size: 0.9rem;
            color: #555;
        }
        .facture-titre {
            font-size: 1.6rem;
            font-weight: 700;
            margin: 0;
            color: #1f2933;
        }
        .badge-statut {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
            color: #0f5132;
            background: #d1e7dd;
            margin-top: 5px;
        }
        .facture-section {
            margin-bottom: 20px;
        }
        .section-titre {
            font-weight: 600;
            font-size: 0.95rem;
            color: #555;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 8px;
        }
        .bloc {
            background: #f9fafc;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 0.9rem;
        }
        .bloc strong {
            display: block;
            font-size: 1rem;
            margin-bottom: 2px;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 0.9rem;
        }
        .details-table th {
            background: #0066FF;
            color: #fff;
            padding: 10px;
            text-align: left;
        }
        .details-table td {
            border-bottom: 1px solid #e5e7eb;
            padding: 8px 10px;
        }
        .details-table tr:last-child td {
            border-bottom: none;
        }
        .ligne-total {
            font-weight: 700;
            font-size: 1rem;
        }
        .footer-facture {
            margin-top: 30px;
            font-size: 0.8rem;
            color: #6b7280;
            text-align: center;
        }
        .footer-facture strong {
            color: #111827;
        }
        .print-btn {
            margin: 15px auto 0 auto;
            display: block;
            padding: 8px 16px;
            border-radius: 20px;
            border: none;
            background: #0066FF;
            color: #fff;
            font-weight: 600;
            cursor: pointer;
        }
        @media print {
            .print-btn { display: none; }
            body {
                background: #ffffff;
                padding: 0;
            }
            .facture-container {
                box-shadow: none;
                border-radius: 0;
            }
        }
    </style>
</head>
<body>

<div class="facture-container">

    <div class="facture-header">
        <div>
            <div class="facture-logo">
                Groupe Trio <span>Scientifiques</span> (GTS)
            </div>
            <div style="font-size:0.9rem; margin-top:6px; color:#4b5563;">
                Plateforme de cours en ligne<br>
                Guédiawaye – Sénégal
            </div>
        </div>
        <div class="facture-info-droite">
            <div class="facture-titre">FACTURE</div>
            <div>N° : <strong><?php echo htmlspecialchars($numero_facture); ?></strong></div>
            <div>Date : <strong><?php echo htmlspecialchars($date_facture); ?></strong></div>
            <div class="badge-statut">
                <?php echo strtoupper(htmlspecialchars($statut)); ?>
            </div>
        </div>
    </div>

    <div class="facture-section">
        <div class="section-titre">Émis par</div>
        <div class="bloc">
            <strong>Groupe Trio Scientifiques (GTS)</strong>
            Plateforme de cours en ligne<br>
            Guédiawaye – Sénégal<br>
            Tél : +221 78 824 46 92<br>
            Email : groupetrioscientifique@gmail.com
        </div>
    </div>

    <div class="facture-section">
        <div class="section-titre">Facturé à</div>
        <div class="bloc">
            <strong><?php echo htmlspecialchars($nom_complet_eleve); ?></strong>
            <?php if ($email_eleve): ?>
                Email : <?php echo htmlspecialchars($email_eleve); ?><br>
            <?php endif; ?>
            <?php if ($tel_eleve): ?>
                Tél : <?php echo htmlspecialchars($tel_eleve); ?><br>
            <?php endif; ?>
            Niveau : <?php echo htmlspecialchars($achat['niveau'] ?? ''); ?>
        </div>
    </div>

    <div class="facture-section">
        <div class="section-titre">Détails de l'achat</div>
        <table class="details-table">
            <thead>
                <tr>
                    <th>Produit / Service</th>
                    <th>Description</th>
                    <th style="width:120px;">Montant</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?php echo htmlspecialchars($produit); ?></td>
                    <td><?php echo htmlspecialchars($details_produit); ?></td>
                    <td><?php echo number_format($montant, 0, ',', ' '); ?> FCFA</td>
                </tr>
                <tr>
                    <td colspan="2" class="ligne-total">Total TTC</td>
                    <td class="ligne-total"><?php echo number_format($montant, 0, ',', ' '); ?> FCFA</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="facture-section">
        <div class="section-titre">Informations de paiement</div>
        <div class="bloc">
            Mode de paiement : <strong><?php echo htmlspecialchars($mode_paiement); ?></strong><br>
            Statut : <strong><?php echo strtoupper(htmlspecialchars($statut)); ?></strong>
        </div>
    </div>

    <div class="footer-facture">
        <p>
            Cette facture a été générée automatiquement par la plateforme
            <strong>Groupe Trio Scientifiques (GTS)</strong>.<br>
            Conservez ce document comme preuve de paiement.
        </p>
        <button class="print-btn" onclick="window.print();">
            Imprimer / Enregistrer en PDF
        </button>
        <p style="margin-top:10px;">
            <a href="facture/facture-pdf.php?id=<?php echo (int)$achat_id; ?>" class="print-btn" style="text-decoration:none; display:inline-block; text-align:center;">
                Télécharger la Facture PDF
            </a>
        </p>
    </div>

</div>

</body>
</html>
