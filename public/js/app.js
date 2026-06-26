(function () {
    const overlay = document.getElementById('loadingOverlay');

    function showLoading() {
        if (!overlay) {
            return;
        }

        overlay.classList.add('is-visible');
        overlay.setAttribute('aria-hidden', 'false');
    }

    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const target = document.getElementById(button.dataset.passwordToggle || '');
            if (!target) {
                return;
            }

            const isPassword = target.type === 'password';
            target.type = isPassword ? 'text' : 'password';
            button.setAttribute('aria-label', isPassword ? 'Masquer le mot de passe' : 'Afficher le mot de passe');

            const icon = button.querySelector('i');
            if (icon) {
                icon.className = isPassword ? 'fa fa-eye-slash' : 'fa fa-eye';
            }
        });
    });

    document.querySelectorAll('[data-loading-form]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!form.checkValidity()) {
                return;
            }

            if (form.hasAttribute('data-work-import-form')) {
                const campaign = form.querySelector('[name="campaign"]');
                const agent = form.querySelector('[name="assigned_user_id"]');
                if (!campaign || !agent || campaign.value.trim() === '' || agent.value.trim() === '') {
                    event.preventDefault();
                    if (window.Swal) {
                        Swal.fire({
                            icon: 'error',
                            text: 'Choisis une campagne et un agent assigne avant importer.',
                            confirmButtonColor: '#006d77'
                        });
                    }
                    return;
                }
            }

            showLoading();
        });
    });
})();
