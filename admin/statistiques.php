<?php
require_once '../config.php';
require_once '../includes/database.php';
require_once 'includes/header.php';

$page_title = 'Statistiques - GTS';

$pdo = getDB();

// Période de filtrage
$periode = $_GET['periode'] ?? '30'; // jours
$date_debut = date('Y-m-d', strtotime("-$periode days"));
$date_fin = date('Y-m-d');

// Statistiques générales
$stats = [];

// Total utilisateurs
$stmt = $pdo->query("SELECT COUNT(*) as total FROM utilisateurs WHERE role = 'eleve'");
$stats['total_eleves'] = $stmt->fetch()['total'];

// Nouveaux utilisateurs (période)
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM utilisateurs WHERE role = 'eleve' AND date_inscription >= ?");
$stmt->execute([$date_debut]);
$stats['nouveaux_eleves'] = $stmt->fetch()['total'];

// Total cours
$stmt = $pdo->query("SELECT COUNT(*) as total FROM cours");
$stats['total_cours'] = $stmt->fetch()['total'];

// Cours publiés
$stmt = $pdo->query("SELECT COUNT(*) as total FROM cours WHERE statut = 'publie'");
$stats['cours_publies'] = $stmt->fetch()['total'];

// Total achats
$stmt = $pdo->query("SELECT COUNT(*) as total FROM achats WHERE statut = 'paye'");
$stats['total_achats'] = $stmt->fetch()['total'];

// Achats période
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM achats WHERE statut = 'paye' AND date_achat >= ?");
$stmt->execute([$date_debut]);
$stats['achats_periode'] = $stmt->fetch()['total'];

// Revenus totaux
$stmt = $pdo->query("SELECT SUM(prix_paye) as total FROM achats WHERE statut = 'paye'");
$stats['revenus_total'] = $stmt->fetch()['total'] ?? 0;

// Revenus période
$stmt = $pdo->prepare("SELECT SUM(prix_paye) as total FROM achats WHERE statut = 'paye' AND date_achat >= ?");
$stmt->execute([$date_debut]);
$stats['revenus_periode'] = $stmt->fetch()['total'] ?? 0;

// Top cours vendus
$stmt = $pdo->query("SELECT c.titre, c.niveau, c.matiere, COUNT(a.id) as ventes, SUM(a.prix_paye) as revenus
                     FROM cours c
                     LEFT JOIN achats a ON c.id = a.cours_id AND a.statut = 'paye'
                     GROUP BY c.id
                     ORDER BY ventes DESC, revenus DESC
                     LIMIT 10");
$top_cours = $stmt->fetchAll();

// Évolution des inscriptions (7 derniers jours)
$stmt = $pdo->query("SELECT DATE(date_inscription) as date, COUNT(*) as total
                     FROM utilisateurs
                     WHERE date_inscription >= DATE_SUB(NOW(), INTERVAL 7 DAY)
                     GROUP BY DATE(date_inscription)
                     ORDER BY date ASC");
$evolution_inscriptions = $stmt->fetchAll();

// Évolution des achats (7 derniers jours)
$stmt = $pdo->query("SELECT DATE(date_achat) as date, COUNT(*) as total, SUM(prix_paye) as revenus
                     FROM achats
                     WHERE statut = 'paye' AND date_achat >= DATE_SUB(NOW(), INTERVAL 7 DAY)
                     GROUP BY DATE(date_achat)
                     ORDER BY date ASC");
$evolution_achats = $stmt->fetchAll();
?>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card-admin">
            <h6 class="text-muted">Total Élèves</h6>
            <h3 class="mb-0"><?php echo number_format($stats['total_eleves']); ?></h3>
            <small class="text-success">+<?php echo number_format($stats['nouveaux_eleves']); ?> cette période</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-admin">
            <h6 class="text-muted">Total Cours</h6>
            <h3 class="mb-0"><?php echo number_format($stats['total_cours']); ?></h3>
            <small class="text-info"><?php echo number_format($stats['cours_publies']); ?> publiés</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-admin">
            <h6 class="text-muted">Total Achats</h6>
            <h3 class="mb-0"><?php echo number_format($stats['total_achats']); ?></h3>
            <small class="text-success">+<?php echo number_format($stats['achats_periode']); ?> cette période</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-admin">
            <h6 class="text-muted">Revenus Totaux</h6>
            <h3 class="mb-0 text-primary"><?php echo number_format($stats['revenus_total'], 0, ',', ' '); ?> FCFA</h3>
            <small class="text-success">+<?php echo number_format($stats['revenus_periode'], 0, ',', ' '); ?> FCFA cette période</small>
        </div>
    </div>
</div>

<!-- Filtre période -->
<div class="card-admin mb-4">
    <form method="GET" class="d-flex gap-3 align-items-end">
        <div class="flex-grow-1">
            <label class="form-label">Période</label>
            <select class="form-select" name="periode" onchange="this.form.submit()">
                <option value="7" <?php echo $periode == '7' ? 'selected' : ''; ?>>7 derniers jours</option>
                <option value="30" <?php echo $periode == '30' ? 'selected' : ''; ?>>30 derniers jours</option>
                <option value="90" <?php echo $periode == '90' ? 'selected' : ''; ?>>90 derniers jours</option>
                <option value="365" <?php echo $periode == '365' ? 'selected' : ''; ?>>1 an</option>
            </select>
        </div>
    </form>
</div>

<div class="row">
    <!-- Top Cours -->
    <div class="col-lg-6">
        <div class="card-admin">
            <h5 class="mb-4"><i class="bi bi-trophy me-2"></i>Top 10 Cours les Plus Vendus</h5>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Cours</th>
                            <th>Ventes</th>
                            <th>Revenus</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($top_cours)): ?>
                            <tr>
                                <td colspan="3" class="text-center text-muted">Aucune donnée</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($top_cours as $index => $cours): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($cours['titre']); ?></strong><br>
                                        <small class="text-muted"><?php echo ucfirst($cours['niveau']); ?> - <?php echo ucfirst($cours['matiere']); ?></small>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary"><?php echo $cours['ventes'] ?? 0; ?></span>
                                    </td>
                                    <td><?php echo number_format($cours['revenus'] ?? 0, 0, ',', ' '); ?> FCFA</td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Évolution -->
    <div class="col-lg-6">
        <div class="card-admin">
            <h5 class="mb-4"><i class="bi bi-graph-up me-2"></i>Évolution (7 derniers jours)</h5>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Inscriptions</th>
                            <th>Achats</th>
                            <th>Revenus</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Créer un tableau combiné
                        $evolution = [];
                        foreach ($evolution_inscriptions as $item) {
                            $evolution[$item['date']]['inscriptions'] = $item['total'];
                        }
                        foreach ($evolution_achats as $item) {
                            $evolution[$item['date']]['achats'] = $item['total'];
                            $evolution[$item['date']]['revenus'] = $item['revenus'] ?? 0;
                        }
                        
                        if (empty($evolution)):
                        ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted">Aucune donnée</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($evolution as $date => $data): ?>
                                <tr>
                                    <td><?php echo date('d/m/Y', strtotime($date)); ?></td>
                                    <td><?php echo $data['inscriptions'] ?? 0; ?></td>
                                    <td><?php echo $data['achats'] ?? 0; ?></td>
                                    <td><?php echo number_format($data['revenus'] ?? 0, 0, ',', ' '); ?> FCFA</td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Statistiques par niveau -->
<div class="card-admin mt-4">
    <h5 class="mb-4"><i class="bi bi-bar-chart me-2"></i>Statistiques par Niveau</h5>
    <div class="row">
        <?php
        $niveaux = ['seconde', 'premiere', 'terminale'];
        foreach ($niveaux as $niveau):
            $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM cours WHERE niveau = ? AND statut = 'publie'");
            $stmt->execute([$niveau]);
            $total = $stmt->fetch()['total'];
            
            $stmt = $pdo->prepare("SELECT COUNT(a.id) as ventes FROM cours c
                                   LEFT JOIN achats a ON c.id = a.cours_id AND a.statut = 'paye'
                                   WHERE c.niveau = ?");
            $stmt->execute([$niveau]);
            $ventes = $stmt->fetch()['ventes'];
        ?>
            <div class="col-md-4">
                <div class="card-admin">
                    <h6 class="text-muted"><?php echo ucfirst($niveau); ?></h6>
                    <h4 class="mb-0"><?php echo number_format($total); ?> cours</h4>
                    <small><?php echo number_format($ventes); ?> ventes</small>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

