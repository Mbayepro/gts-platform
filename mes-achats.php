<?php
require_once 'config.php';
require_once 'includes/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['utilisateur_id']) || $_SESSION['role'] !== 'eleve') {
    header("Location: connexion.php");
    exit;
}

$utilisateur_id = (int)$_SESSION['utilisateur_id'];
$achats = getAchatsByUtilisateur($utilisateur_id);

$page_title = "Mes achats - " . SITE_NOM;
include 'includes/header.php';
?>

<section class="container py-4">
    <h2 class="fw-bold mb-4">Historique de vos achats</h2>

    <?php if (empty($achats)): ?>
        <div class="alert alert-info py-4">
            Aucun achat Premium ou cours enregistré pour le moment.
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Montant</th>
                        <th>Méthode</th>
                        <th>Statut</th>
                        <th>Facture</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($achats as $achat): ?>
                    <?php
                        $type_label = ($achat['type_achat'] === 'annuel')
                            ? ("Premium Annuel – " . htmlspecialchars($achat['niveau'] ?? ''))
                            : (($achat['type_achat'] === 'module')
                                ? ('Premium Module – ' . htmlspecialchars($achat['module_nom'] ?? ('#' . ($achat['module_id'] ?? ''))))
                                : ('Achat Cours – ' . htmlspecialchars($achat['titre'] ?? '-')));
                    ?>
                    <tr>
                        <td><?php echo date('d/m/Y H:i', strtotime($achat['date_achat'])); ?></td>
                        <td><?php echo $type_label; ?></td>
                        <td><?php echo number_format($achat['prix_paye'], 0, ',', ' '); ?> FCFA</td>
                        <td><?php echo htmlspecialchars($achat['methode_paiement']); ?></td>
                        <td>
                            <span class="badge bg-success">
                                <?php echo htmlspecialchars($achat['statut']); ?>
                            </span>
                        </td>
                        <td>
                            <?php if (!empty($achat['facture_pdf'])): ?>
                                <a href="<?php echo htmlspecialchars($achat['facture_pdf']); ?>" class="btn btn-sm btn-primary" target="_blank">
                                    Télécharger facture PDF
                                </a>
                            <?php else: ?>
                                <a href="facture.php?id=<?php echo $achat['id']; ?>" 
                                   class="btn btn-sm btn-outline-primary" target="_blank">
                                    Voir reçu HTML
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>
