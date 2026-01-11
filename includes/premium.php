<?php
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/mailer.php';
require_once __DIR__ . '/pdf.php';

/**
 * Vérifie si l'utilisateur possède un Premium Annuel actif
 * - $niveau : ex "seconde_s", "premiere_s1", etc.
 */
function getPremiumAnnuel(int $utilisateur_id, string $niveau)
{
    $pdo = getDB();

    $sql = "
        SELECT * FROM acces_premium
        WHERE utilisateur_id = :id
          AND type_achat     = 'annuel'
          AND niveau         = :niveau
          AND statut         = 'actif'
          AND date_fin       > NOW()
        LIMIT 1
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id'     => $utilisateur_id,
        ':niveau' => $niveau
    ]);

    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

/**
 * Vérifie si l'utilisateur possède un Premium Module actif
 */
function getPremiumModule(int $utilisateur_id, int $module_id)
{
    $pdo = getDB();

    $sql = "
        SELECT * FROM acces_premium
        WHERE utilisateur_id = :id
          AND type_achat     = 'module'
          AND module_id      = :module_id
          AND statut         = 'actif'
          AND date_fin       > NOW()
        LIMIT 1
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id'        => $utilisateur_id,
        ':module_id' => $module_id
    ]);

    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

/**
 * Vérifie si l'utilisateur a un accès premium pour un cours donné
 * - par Premium Annuel (niveau)
 * - ou par Premium Module (module attaché au cours)
 */
function utilisateurAPremiumCours(int $utilisateur_id, string $niveau_cours, ?int $module_id = null): bool
{
    // Premium Annuel sur le niveau
    if (getPremiumAnnuel($utilisateur_id, $niveau_cours)) {
        return true;
    }

    // Premium sur un module précis
    if ($module_id !== null && getPremiumModule($utilisateur_id, $module_id)) {
        return true;
    }

    return false;
}

/**
 * Envoie les emails de confirmation + facture pour un achat
 * (utilisé par Premium Annuel et Premium Module)
 */
function envoyerEmailsAchatEtFacture(
    int $achat_id,
    array $utilisateur,
    string $details,
    int $montant,
    string $sujetConfirmation,
    string $sujetFactureEleve,
    string $sujetFactureCopie
): void {
    $nom_client = trim(($utilisateur['prenom'] ?? '') . ' ' . ($utilisateur['nom'] ?? ''));
    if ($nom_client === '') {
        $nom_client = $utilisateur['email'];
    }
    $date    = date('d/m/Y H:i');
    $emailTo = $utilisateur['email'];

    // 1) Email de confirmation simple (sans facture jointe)
    // Variables utilisées dans le template:
    //  - $nom_client
    //  - $details
    //  - $montant
    //  - $date
    ob_start();
    include __DIR__ . '/email_templates/email_achat_confirmation.php';
    $html_confirmation = ob_get_clean();

    envoyerEmail($emailTo, $sujetConfirmation, $html_confirmation);

    // 2) Email facture (HTML + éventuellement PDF)
    // Variables pour le template facture HTML:
    //  - $nom_client
    //  - $produit
    //  - $montant
    //  - $date
    $produit = $details;

    ob_start();
    include __DIR__ . '/email_templates/email_facture_html.php';
    $facture_html = ob_get_clean();

    // Générer et sauvegarder la facture PDF (si Dompdf dispo)
    $relativePath = creerEtSauvegarderFacturePdf($achat_id);
    $pdfContent   = null;

    if ($relativePath) {
        $absolutePath = realpath(__DIR__ . '/../' . ltrim($relativePath, '/'));
        if ($absolutePath && is_readable($absolutePath)) {
            $pdfContent = @file_get_contents($absolutePath);
        }
    }

    // 2.a – Envoi à l'élève
    if ($pdfContent) {
        envoyerEmailAvecPieces(
            $emailTo,
            $sujetFactureEleve,
            $facture_html,
            [[
                'filename' => basename($relativePath),
                'content'  => $pdfContent,
                'mime'     => 'application/pdf'
            ]]
        );
    } else {
        // Pas de PDF généré → on envoie seulement la facture HTML
        envoyerEmail($emailTo, $sujetFactureEleve, $facture_html);
    }

    // 2.b – Copies Admin + Archive
    $copies = [];

    // Expéditeur lui-même (admin)
    if (defined('MAIL_FROM_ADDRESS') && MAIL_FROM_ADDRESS) {
        $copies[] = MAIL_FROM_ADDRESS;
    }

    // Adresse d’archive si définie
    if (defined('MAIL_ARCHIVE_FACTURE') && MAIL_ARCHIVE_FACTURE && MAIL_ARCHIVE_FACTURE !== MAIL_FROM_ADDRESS) {
        $copies[] = MAIL_ARCHIVE_FACTURE;
    }

    // Unicité des adresses (éviter les doublons)
    $copies = array_unique($copies);

    foreach ($copies as $copyEmail) {
        if (!$copyEmail) continue;

        if ($pdfContent) {
            envoyerEmailAvecPieces(
                $copyEmail,
                $sujetFactureCopie,
                $facture_html,
                [[
                    'filename' => basename($relativePath),
                    'content'  => $pdfContent,
                    'mime'     => 'application/pdf'
                ]]
            );
        } else {
            envoyerEmail(
                $copyEmail,
                $sujetFactureCopie,
                $facture_html
            );
        }
    }
}

/**
 * Activation Premium Annuel
 * - Durée : 9 mois (année scolaire Sénégal)
 * - Prix par défaut : 10 000 CFA
 */
function activerPremiumAnnuel(
    int $utilisateur_id,
    string $niveau,
    string $methode = 'wave',
    int $prix = 10000
): bool {
    $pdo = getDB();

    // déjà premium sur ce niveau ?
    $premium_existant = getPremiumAnnuel($utilisateur_id, $niveau);
    if ($premium_existant) {
        ensureAchatsNiveauNullable();
        ensureAchatsCoursIdNullable();
        $stmtChk = $pdo->prepare("SELECT id FROM achats WHERE utilisateur_id = ? AND type_achat = 'annuel' AND niveau = ? ORDER BY id DESC LIMIT 1");
        $stmtChk->execute([$utilisateur_id, $niveau]);
        $achatRow = $stmtChk->fetch(PDO::FETCH_ASSOC);
        if (!$achatRow) {
            $stmt2 = $pdo->prepare("\n                INSERT INTO achats \n                (utilisateur_id, prix_paye, methode_paiement, type_achat, niveau, statut, date_achat)\n                VALUES (:user_id, :prix, :methode, 'annuel', :niveau, 'paye', NOW())\n            ");
            $stmt2->execute([
                ':user_id' => $utilisateur_id,
                ':prix'    => $prix,
                ':methode' => $methode,
                ':niveau'  => $niveau
            ]);
            $achat_id = (int)$pdo->lastInsertId();
        } else {
            $achat_id = (int)$achatRow['id'];
        }

        $u = getUtilisateurById($utilisateur_id);
        if ($u) {
            $details = 'Premium annuel niveau ' . $niveau;
            $montant = $prix;
            $sujetConfirmation  = "Confirmation achat Premium – $details – {$montant} CFA";
            $sujetFactureEleve  = "Facture – " . ($u['prenom'] ?? '') . ' ' . ($u['nom'] ?? '') . " – Premium annuel – {$montant} CFA";
            $sujetFactureCopie  = "[COPIE] Facture Premium – " . ($u['email'] ?? '') . " – {$montant} CFA";
            envoyerEmailsAchatEtFacture(
                $achat_id,
                $u,
                $details,
                $montant,
                $sujetConfirmation,
                $sujetFactureEleve,
                $sujetFactureCopie
            );
        }

        return true;
    }

    // Dates : 9 mois
    $date_debut = date('Y-m-d H:i:s');
    $date_fin   = date('Y-m-d H:i:s', strtotime('+9 months'));

    // 1) Enregistrement dans acces_premium
    $sql = "
        INSERT INTO acces_premium 
            (utilisateur_id, type_achat, niveau, module_id, date_achat, date_debut, date_fin, statut)
        VALUES 
            (:user_id, 'annuel', :niveau, NULL, NOW(), :date_debut, :date_fin, 'actif')
    ";

    $stmt = $pdo->prepare($sql);
    $ok = $stmt->execute([
        ':user_id'    => $utilisateur_id,
        ':niveau'     => $niveau,
        ':date_debut' => $date_debut,
        ':date_fin'   => $date_fin
    ]);

    if (!$ok) {
        return false;
    }

    // 2) Historique dans achats
    ensureAchatsNiveauNullable();
    ensureAchatsCoursIdNullable();
    $sql2 = "
        INSERT INTO achats 
            (utilisateur_id, cours_id, type_achat, niveau, module_id, prix_paye, 
             methode_paiement, statut, date_achat)
        VALUES 
            (:user_id, NULL, 'annuel', :niveau, NULL, :prix, :methode, 'paye', NOW())
    ";

    $stmt2 = $pdo->prepare($sql2);
    $stmt2->execute([
        ':user_id' => $utilisateur_id,
        ':niveau'  => $niveau,
        ':prix'    => $prix,
        ':methode' => $methode
    ]);

    $achat_id = (int) $pdo->lastInsertId();

    // 3) Emails + facture PDF
    $u = getUtilisateurById($utilisateur_id);
    if ($u) {
        $details = 'Premium annuel niveau ' . $niveau;
        $montant = $prix;

        // Sujets dynamiques
        $sujetConfirmation  = "Confirmation achat Premium – $details – {$montant} CFA";
        $sujetFactureEleve  = "Facture – " . ($u['prenom'] ?? '') . ' ' . ($u['nom'] ?? '') . " – Premium annuel – {$montant} CFA";
        $sujetFactureCopie  = "[COPIE] Facture Premium – " . ($u['email'] ?? '') . " – {$montant} CFA";

        envoyerEmailsAchatEtFacture(
            $achat_id,
            $u,
            $details,
            $montant,
            $sujetConfirmation,
            $sujetFactureEleve,
            $sujetFactureCopie
        );
    }

    return true;
}

/**
 * Activation Premium Module
 * - Durée : 12 mois (promo)
 * - Prix par défaut : 4 000 CFA
 */
function activer_premium_module(
    int $utilisateur_id,
    int $module_id,
    string $methode_paiement = 'wave',
    int $prix = 4000
): bool {
    $pdo = getDB();

    // déjà Premium sur ce module ?
    if (getPremiumModule($utilisateur_id, $module_id)) {
        return true;
    }

    // Dates : 12 mois
    $date_debut = date('Y-m-d H:i:s');
    $date_fin   = date('Y-m-d H:i:s', strtotime('+12 months'));

    // 1) acces_premium
    ensureAccesPremiumNiveauNullable();
    $sql = "
        INSERT INTO acces_premium 
            (utilisateur_id, type_achat, niveau, module_id, date_achat, date_debut, date_fin, statut)
        VALUES 
            (:user_id, 'module', NULL, :module_id, NOW(), :date_debut, :date_fin, 'actif')
    ";

    $stmt = $pdo->prepare($sql);
    $ok = $stmt->execute([
        ':user_id'    => $utilisateur_id,
        ':module_id'  => $module_id,
        ':date_debut' => $date_debut,
        ':date_fin'   => $date_fin
    ]);

    if (!$ok) {
        return false;
    }

    // 2) achats
    ensureAchatsNiveauNullable();
    ensureAchatsCoursIdNullable();
    // Module: pas de niveau
    $sql2 = "
        INSERT INTO achats 
            (utilisateur_id, cours_id, type_achat, niveau, module_id, prix_paye, 
             methode_paiement, statut, date_achat)
        VALUES 
            (:user_id, NULL, 'module', NULL, :module_id, :prix, :methode, 'paye', NOW())
    ";

    $stmt2 = $pdo->prepare($sql2);
    $stmt2->execute([
        ':user_id'   => $utilisateur_id,
        ':module_id' => $module_id,
        ':prix'      => $prix,
        ':methode'   => $methode_paiement
    ]);

    $achat_id = (int) $pdo->lastInsertId();

    // 3) Emails + facture PDF
    $u = getUtilisateurById($utilisateur_id);
    $m = getModuleById($module_id);

    if ($u && $m) {
        $details = 'Module : ' . $m['nom'];
        $montant = $prix;

        $sujetConfirmation = "Confirmation achat Module – {$m['nom']} – {$montant} CFA";
        $sujetFactureEleve = "Facture – " . ($u['prenom'] ?? '') . ' ' . ($u['nom'] ?? '') . " – Module {$m['nom']} – {$montant} CFA";
        $sujetFactureCopie = "[COPIE] Facture Module – " . ($u['email'] ?? '') . " – {$montant} CFA";

        envoyerEmailsAchatEtFacture(
            $achat_id,
            $u,
            $details,
            $montant,
            $sujetConfirmation,
            $sujetFactureEleve,
            $sujetFactureCopie
        );
    }

    return true;
}
