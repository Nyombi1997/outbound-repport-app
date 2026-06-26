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

    const reasonGroupsNode = document.getElementById('reasonGroupsData');
    const reasonCategory = document.getElementById('reason_category');
    const reasonType = document.getElementById('reason_type');

    if (reasonGroupsNode && reasonCategory && reasonType) {
        let reasonGroups = {};
        try {
            reasonGroups = JSON.parse(reasonGroupsNode.textContent || '{}');
        } catch (error) {
            reasonGroups = {};
        }

        const selectedReasonType = reasonType.dataset.selectedReasonType || '';
        const renderReasonTypes = () => {
            const options = reasonGroups[reasonCategory.value] || [];
            reasonType.innerHTML = '';

            options.forEach((item) => {
                const option = document.createElement('option');
                option.value = item.value;
                option.textContent = item.value;
                option.selected = item.value === selectedReasonType;
                reasonType.appendChild(option);
            });
        };

        reasonCategory.addEventListener('change', renderReasonTypes);
        renderReasonTypes();
    }

    document.querySelectorAll('.copy-btn[data-copy]').forEach((button) => {
        button.addEventListener('click', () => {
            const value = button.dataset.copy || '';
            const originalText = button.textContent;
            const done = () => {
                button.textContent = 'Copie';
                window.setTimeout(() => {
                    button.textContent = originalText;
                }, 1200);
            };
            const fallbackCopy = () => {
                const textarea = document.createElement('textarea');
                textarea.value = value;
                textarea.style.position = 'fixed';
                textarea.style.opacity = '0';
                document.body.appendChild(textarea);
                textarea.focus();
                textarea.select();
                document.execCommand('copy');
                textarea.remove();
                done();
            };

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(value).then(done).catch(fallbackCopy);
                return;
            }

            fallbackCopy();
        });
    });
})();
