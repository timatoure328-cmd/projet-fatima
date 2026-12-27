    </main>
</div>
<script>
// Les formulaires sont des boîtes de dialogue natives : focus géré et arrière-plan bloqué.
document.querySelectorAll('[data-form-dialog]').forEach((dialog) => {
    const openButton = document.querySelector('[data-open-form]');
    openButton?.addEventListener('click', () => dialog.showModal());
    dialog.querySelector('.dialog-close')?.addEventListener('click', () => dialog.close());

    // Ferme aussi la fenêtre sur Échap et lors d'un clic sur le voile extérieur.
    dialog.addEventListener('cancel', (event) => {
        event.preventDefault();
        dialog.close();
    });
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) dialog.close();
    });

    // En modification ou après une erreur, la page rouvre le formulaire automatiquement.
    if (dialog.dataset.open === 'true') dialog.showModal();
});
</script>
</body>
</html>