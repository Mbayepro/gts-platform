# EduSenegal - Plateforme Éducative en Ligne

Site éducatif pour les élèves scientifiques du Sénégal (Seconde, Première, Terminale).

## Technologies

- **PHP** (simple, sans framework)
- **Bootstrap 5** pour le frontend
- Design moderne, responsive et fluide

## Structure du Projet

```
gts/
├── config.php              # Configuration de base
├── index.php               # Page d'accueil
├── catalogue.php           # Catalogue des cours
├── cours-detail.php        # Détail d'un cours
├── connexion.php           # Page de connexion
├── inscription.php         # Page d'inscription
├── apropos.php             # Page À propos
├── contact.php             # Page de contact
├── deconnexion.php         # Script de déconnexion
├── includes/
│   ├── header.php          # En-tête commun
│   └── footer.php          # Pied de page commun
└── sauvegarde-projet.txt   # Documentation du projet
```

## Installation

1. Placez les fichiers dans votre serveur web (XAMPP, WAMP, etc.)
2. Accédez à `http://localhost/gts/` dans votre navigateur
3. Le site est prêt à être utilisé !

## Fonctionnalités

### Pages Visiteurs

- **Accueil** : Présentation du site, niveaux, matières
- **Catalogue** : Liste des cours avec filtres par niveau et matière
- **Détail Cours** : Informations complètes sur un cours
- **Connexion/Inscription** : Authentification utilisateur
- **À Propos** : Mission, vision, valeurs
- **Contact** : Formulaire de contact

## Notes

- Les données sont actuellement simulées (à remplacer par une base de données)
- L'authentification est simulée pour la démonstration
- Le système de paiement n'est pas encore implémenté

## Prochaines Étapes

- Création de la base de données MySQL
- Implémentation du système d'authentification réel
- Intégration du système de paiement
- Panel d'administration
- Dashboard utilisateur

