        </div> <!-- FIN .main-content -->

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            // Confirmation de suppression
            document.querySelectorAll('.btn-supprimer').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    if (!confirm('Êtes-vous sûr de vouloir supprimer cet élément ?')) {
                        e.preventDefault();
                    }
                });
            });
        </script>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const prixField = document.getElementById('prix');
                const radioGratuit = document.getElementById('type_gratuit');
                const radioPremium = document.getElementById('type_premium');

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
            });
        </script>

</body>
</html>
