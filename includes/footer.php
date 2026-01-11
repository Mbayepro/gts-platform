    <!-- Wave SVG au-dessus du footer (VERSION COMPACTE) -->
    <div class="footer-wave">
        <svg class="footer-wave-svg" xmlns="http://www.w3.org/2000/svg"
             viewBox="0 0 1440 60" preserveAspectRatio="none">
            <path fill="#0d6efd" fill-opacity="1"
                  d="M0,20 C180,60 360,0 540,20 C720,40 900,0 1080,20 C1260,40 1440,0 1440,0 L1440,60 L0,60 Z"></path>
        </svg>
    </div>

    <footer class="footer-main text-light pt-5 pb-4 mt-0">
        <div class="container">
            <div class="row">

                <!-- Logo + Description -->
                <div class="col-md-4 mb-4">
                    <h4 class="fw-bold text-white">GTS</h4>
                    <p class="text-footer-muted small mb-2">
                        Groupe Trio Scientifiques – trois professeurs passionnés de Mathématiques,
                        Physique-Chimie et SVT, dédiés aux lycéens scientifiques.
                    </p>
                    <p class="text-footer-muted small mb-0">
                        Cours en ligne, fiches, exercices corrigés et accompagnement pour préparer
                        les devoirs, compositions et examens.
                    </p>
                </div>

                <!-- Liens rapides -->
                <div class="col-md-4 mb-4">
                    <h5 class="text-white mb-3">Liens rapides</h5>
                    <ul class="list-unstyled footer-links">
                        <li><a href="index.php" class="text-decoration-none">Accueil</a></li>
                        <li><a href="catalogue.php" class="text-decoration-none">Catalogue des cours</a></li>
                        <li><a href="apropos.php" class="text-decoration-none">À propos de GTS</a></li>
                        <li><a href="contact.php" class="text-decoration-none">Contact</a></li>
                    </ul>
                </div>

                <!-- Contact + WhatsApp -->
                <div class="col-md-4 mb-4">
                    <h5 class="text-white mb-3">Contact & WhatsApp</h5>

                    <p class="text-footer-muted small mb-1">
                        <i class="bi bi-telephone"></i> +221 78 824 46 92
                    </p>
                    <p class="text-footer-muted small mb-1">
                        <i class="bi bi-envelope"></i> support@gts.sn
                    </p>
                    <p class="text-footer-muted small mb-3">
                        <i class="bi bi-geo-alt"></i> Sénégal
                    </p>

                    <a href="https://wa.me/221788244692" target="_blank" rel="noopener"
                       class="btn btn-sm btn-light d-inline-flex align-items-center gap-2 mb-3">
                        <i class="bi bi-whatsapp"></i>
                        <span>Nous écrire sur WhatsApp</span>
                    </a>

                    <div class="d-flex gap-3 mt-2">
                        <a href="#" class="text-light fs-5" aria-label="Facebook GTS">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="#" class="text-light fs-5" aria-label="Instagram GTS">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a href="#" class="text-light fs-5" aria-label="YouTube GTS">
                            <i class="bi bi-youtube"></i>
                        </a>
                        <a href="https://wa.me/221788244692" target="_blank" rel="noopener"
                           class="text-light fs-5" aria-label="WhatsApp GTS">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                    </div>
                </div>

            </div>

            <hr class="footer-separator mt-4">

            <div class="text-center text-footer-muted small">
                © <?php echo date('Y'); ?> GTS – Tous droits réservés.
            </div>
        </div>
    </footer>

    <!-- Styles Footer -->
    <style>
        .footer-wave {
            width: 100%;
            overflow: hidden;
            line-height: 0;
        }

        .footer-wave-svg {
            display: block;
            width: 100%;
            height: 40px; /* wave maintenant PETITE et propre */
            margin-bottom: -1px;
        }

        .footer-main {
            background: linear-gradient(135deg, #0d6efd, #0a3f9c); /* même couleur qu'avant */
        }

        .text-footer-muted {
            color: rgba(255,255,255,0.8);
        }

        .footer-links li {
            margin-bottom: 0.3rem;
        }

        .footer-links a {
            color: rgba(255,255,255,0.85);
        }

        .footer-links a:hover {
            color: #ffffff;
        }

        .footer-separator {
            border-color: rgba(255,255,255,0.25);
        }

        .footer-main .btn-light {
            color: #0d6efd;
            font-weight: 500;
        }

        .footer-main .btn-light:hover {
            background-color: #f8f9fa;
        }
    </style>

    <!-- Scripts Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Confirmation suppression -->
    <script>
    document.querySelectorAll('.btn-supprimer').forEach(btn => {
        btn.addEventListener('click', function(e) {
            if (!confirm('Êtes-vous sûr de vouloir supprimer cet élément ?')) {
                e.preventDefault();
            }
        });
    });
    </script>

    <!-- Mise à jour auto du prix (Admin) -->
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const prixField = document.getElementById('prix');
        const radioGratuit = document.getElementById('type_gratuit');
        const radioPremium = document.getElementById('type_premium');

        if (prixField && radioGratuit && radioPremium) {
            function updatePrix() {
                if (radioGratuit.checked) {
                    prixField.value = 0;
                } else if (radioPremium.checked) {
                    prixField.value = 10000;
                }
            }
            radioGratuit.addEventListener('change', updatePrix);
            radioPremium.addEventListener('change', updatePrix);
            updatePrix();
        }
    });
    </script>

    <!-- Bouton WhatsApp flottant -->
    <a href="https://wa.me/221788244692" class="whatsapp-float" target="_blank">
        <i class="bi bi-whatsapp"></i>
    </a>

</body>
</html>
