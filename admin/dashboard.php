<?php
require_once '../config.php';
require_once '../includes/database.php';
require_once 'includes/header.php';

$page_title = 'Dashboard Admin - GTS';

// Statistiques
$pdo = getDB();

// Nombre total d'utilisateurs
$stmt = $pdo->query("SELECT COUNT(*) as total FROM utilisateurs WHERE role = 'eleve'");
$total_eleves = $stmt->fetch()['total'];

// Nombre total de cours
$stmt = $pdo->query("SELECT COUNT(*) as total FROM cours");
$total_cours = $stmt->fetch()['total'];

// Nombre de cours publiés
$stmt = $pdo->query("SELECT COUNT(*) as total FROM cours WHERE statut = 'publie'");
$cours_publies = $stmt->fetch()['total'];

// Nombre total d'achats
$stmt = $pdo->query("SELECT COUNT(*) as total FROM achats WHERE statut = 'paye'");
$total_achats = $stmt->fetch()['total'];

// Revenus totaux
$stmt = $pdo->query("SELECT SUM(prix_paye) as total FROM achats WHERE statut = 'paye'");
$revenus_total = $stmt->fetch()['total'] ?? 0;

// Derniers utilisateurs inscrits
$stmt = $pdo->query("SELECT * FROM utilisateurs WHERE role = 'eleve' ORDER BY date_inscription DESC LIMIT 5");
$derniers_utilisateurs = $stmt->fetchAll();

// Derniers cours
$stmt = $pdo->query("SELECT * FROM cours ORDER BY date_creation DESC LIMIT 5");
$derniers_cours = $stmt->fetchAll();

// Derniers achats
$stmt = $pdo->query("SELECT a.*, u.prenom, u.nom, u.email, c.titre as cours_titre 
                     FROM achats a 
                     JOIN utilisateurs u ON a.utilisateur_id = u.id 
                     JOIN cours c ON a.cours_id = c.id 
                     ORDER BY a.date_achat DESC LIMIT 5");
$derniers_achats = $stmt->fetchAll();

// Styles supplémentaires pour le dashboard
?>
<style>
        :root {
            --couleur-bleu: #0066FF;
            --couleur-bleu-fonce: #0052CC;
            --couleur-jaune: #FFD700;
            --couleur-jaune-fonce: #FFC107;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f7fa;
        }
        
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 260px;
            background: linear-gradient(180deg, var(--couleur-bleu) 0%, var(--couleur-bleu-fonce) 100%);
            color: white;
            padding: 0;
            z-index: 1000;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            overflow-y: auto;
        }
        
        .sidebar-header {
            padding: 1.5rem;
            background: rgba(0,0,0,0.2);
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-header h4 {
            margin: 0;
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        .sidebar-menu {
            list-style: none;
            padding: 1rem 0;
        }
        
        .sidebar-menu li {
            margin: 0.2rem 0;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 0.9rem 1.5rem;
            color: rgba(255,255,255,0.9);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }
        
        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left-color: var(--couleur-jaune);
        }
        
        .sidebar-menu a i {
            margin-right: 1rem;
            font-size: 1.2rem;
            width: 24px;
        }
        
        .main-content {
            margin-left: 260px;
            padding: 2rem;
        }
        
        .top-bar {
            background: white;
            padding: 1rem 2rem;
            margin: -2rem -2rem 2rem -2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            border-left: 4px solid;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        }
        
        .stat-card.bleu {
            border-left-color: var(--couleur-bleu);
        }
        
        .stat-card.jaune {
            border-left-color: var(--couleur-jaune);
        }
        
        .stat-card.vert {
            border-left-color: #10b981;
        }
        
        .stat-card.rouge {
            border-left-color: #ef4444;
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-bottom: 1rem;
        }
        
        .stat-card.bleu .stat-icon {
            background: rgba(0, 102, 255, 0.1);
            color: var(--couleur-bleu);
        }
        
        .stat-card.jaune .stat-icon {
            background: rgba(255, 215, 0, 0.1);
            color: var(--couleur-jaune-fonce);
        }
        
        .stat-card.vert .stat-icon {
            background: rgba(16, 185, 129, 0.1);
            color: #10b981;
        }
        
        .stat-card.rouge .stat-icon {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
        }
        
        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            margin: 0.5rem 0;
        }
        
        .stat-label {
            color: #6b7280;
            font-size: 0.9rem;
        }
        
        .table-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
        }
        
        .table-card h5 {
            margin-bottom: 1.5rem;
            font-weight: 700;
            color: var(--couleur-bleu-fonce);
        }
        
        .table {
            margin: 0;
        }
        
        .table thead th {
            border-bottom: 2px solid #e9ecef;
            font-weight: 600;
            color: var(--couleur-bleu-fonce);
        }
        
        .badge-statut {
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .badge-actif {
            background: #d1fae5;
            color: #065f46;
        }
        
        .badge-publie {
            background: #dbeafe;
            color: #1e40af;
        }
        
        .badge-paye {
            background: #d1fae5;
            color: #065f46;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
        }
    </style>
        
        <!-- Statistiques -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="stat-card bleu">
                    <div class="stat-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div class="stat-value"><?php echo number_format($total_eleves); ?></div>
                    <div class="stat-label">Élèves Inscrits</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card jaune">
                    <div class="stat-icon">
                        <i class="bi bi-book-fill"></i>
                    </div>
                    <div class="stat-value"><?php echo number_format($total_cours); ?></div>
                    <div class="stat-label">Total Cours</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card vert">
                    <div class="stat-icon">
                        <i class="bi bi-cart-check-fill"></i>
                    </div>
                    <div class="stat-value"><?php echo number_format($total_achats); ?></div>
                    <div class="stat-label">Achats Réalisés</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card rouge">
                    <div class="stat-icon">
                        <i class="bi bi-currency-exchange"></i>
                    </div>
                    <div class="stat-value"><?php echo number_format($revenus_total, 0, ',', ' '); ?></div>
                    <div class="stat-label">Revenus (FCFA)</div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <!-- Derniers Utilisateurs -->
            <div class="col-lg-6">
                <div class="table-card">
                    <h5><i class="bi bi-people me-2"></i>Derniers Utilisateurs</h5>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Email</th>
                                    <th>Date</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($derniers_utilisateurs as $user): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($user['prenom'] . ' ' . $user['nom']); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($user['date_inscription'])); ?></td>
                                    <td><span class="badge-statut badge-actif"><?php echo ucfirst($user['statut']); ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Derniers Cours -->
            <div class="col-lg-6">
                <div class="table-card">
                    <h5><i class="bi bi-book me-2"></i>Derniers Cours</h5>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Titre</th>
                                    <th>Niveau</th>
                                    <th>Prix</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($derniers_cours as $cours): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($cours['titre']); ?></td>
                                    <td><?php echo ucfirst($cours['niveau']); ?></td>
                                    <td><?php echo number_format($cours['prix'], 0, ',', ' '); ?> FCFA</td>
                                    <td><span class="badge-statut badge-publie"><?php echo ucfirst($cours['statut']); ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Derniers Achats -->
        <div class="table-card">
            <h5><i class="bi bi-cart-check me-2"></i>Derniers Achats</h5>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Élève</th>
                            <th>Cours</th>
                            <th>Prix</th>
                            <th>Date</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($derniers_achats)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted">Aucun achat pour le moment</td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($derniers_achats as $achat): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($achat['prenom'] . ' ' . $achat['nom']); ?></td>
                            <td><?php echo htmlspecialchars($achat['cours_titre']); ?></td>
                            <td><?php echo number_format($achat['prix_paye'], 0, ',', ' '); ?> FCFA</td>
                            <td><?php echo date('d/m/Y H:i', strtotime($achat['date_achat'])); ?></td>
                            <td><span class="badge-statut badge-paye"><?php echo ucfirst($achat['statut']); ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<?php require_once 'includes/footer.php'; ?>

