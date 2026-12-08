(function () {
    const overlay = document.getElementById('loadingOverlay');

    function showLoading() {
        if (!overlay) {
            return;
        }

        overlay.classList.add('is-visible');
        overlay.setAttribute('aria-hidden', 'false');
    }

    window.addEventListener('pageshow', () => {
        overlay?.classList.remove('is-visible');
        overlay?.setAttribute('aria-hidden', 'true');
    });

    const mobileMenu = document.querySelector('.mobile-menu');
    mobileMenu?.addEventListener('click', () => {
        const open = mobileMenu.closest('.sidebar').classList.toggle('is-open');
        mobileMenu.setAttribute('aria-expanded', String(open));
    });

    const timelineFilters = document.querySelector('.timeline-filters');
    timelineFilters?.querySelectorAll('input[type="date"]').forEach((field) => {
        field.addEventListener('change', () => {
            timelineFilters.elements.period.value = 'custom';
        });
    });

    const timeline = document.querySelector('.timeline-scroll');
    if (timeline) {
        document.querySelectorAll('[data-timeline-scroll]').forEach((button) => {
            button.addEventListener('click', () => {
                const step = timeline.clientWidth * .85;
                const positions = {
                    start: (timeline.querySelector('[data-timeline-start]')?.offsetLeft || 0) - 12, end: timeline.scrollWidth,
                    left: timeline.scrollLeft - step, right: timeline.scrollLeft + step,
                };
                const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                timeline.scrollTo({left: positions[button.dataset.timelineScroll], behavior: reducedMotion ? 'auto' : 'smooth'});
            });
        });
        const dialog = document.querySelector('.timeline-dialog');
        timeline.addEventListener('click', (event) => {
            const button = event.target.closest('[data-event-dialog]');
            if (button) {
                dialog.querySelector('[data-event-detail]').replaceChildren(button.nextElementSibling.content.cloneNode(true));
                dialog.showModal();
            }
        });
    }

    const chart = document.querySelector('[data-satisfaction]');
    if (chart) {
        const points = JSON.parse(chart.dataset.satisfaction).map((point) => ({
            ...point, time: Date.parse(point.date),
        }));
        const colors = ['#a51d42', '#b75212', '#8b7007', '#267971', '#166534'];
        new ResizeObserver(() => {
            const {width, height} = chart.getBoundingClientRect();
            if (width === 0) return;
            const ratio = window.devicePixelRatio || 1;
            chart.width = Math.round(width * ratio);
            chart.height = Math.round(height * ratio);
            const ctx = chart.getContext('2d');
            ctx.scale(ratio, ratio);
            const first = points[0].time;
            const last = points.at(-1).time;
            const x = (time) => first === last ? width / 2 : 40 + (time - first) / (last - first) * (width - 80);
            const y = (level) => 15 + (5 - level) * (height - 50) / 4;
            ctx.font = '12px system-ui';
            ctx.textAlign = 'center';
            for (let level = 1; level <= 5; level++) {
                ctx.strokeStyle = '#dce5e7';
                ctx.beginPath();
                ctx.moveTo(28, y(level));
                ctx.lineTo(width - 14, y(level));
                ctx.stroke();
                ctx.fillStyle = colors[level - 1];
                ctx.fillText(level, 13, y(level) + 4);
            }
            ctx.beginPath();
            points.forEach((point, index) => {
                if (index === 0) ctx.moveTo(x(point.time), y(point.level));
                else ctx.lineTo(x(point.time), y(point.level));
            });
            ctx.lineWidth = 2;
            ctx.strokeStyle = '#006d77';
            ctx.stroke();
            for (const point of points) {
                ctx.beginPath();
                ctx.arc(x(point.time), y(point.level), 4, 0, Math.PI * 2);
                ctx.fillStyle = colors[point.level - 1];
                ctx.fill();
            }
            ctx.fillStyle = '#49616a';
            ctx.fillText(points[0].date, x(first), height - 8);
            if (last !== first && width >= 180) ctx.fillText(points.at(-1).date, x(last), height - 8);
        }).observe(chart);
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

    async function confirmAssignment(message) {
        if (!window.Swal) return window.confirm(message);
        return (await Swal.fire({
            icon: 'question', text: message, showCancelButton: true,
            confirmButtonText: 'Confirmer', cancelButtonText: 'Annuler',
        })).isConfirmed;
    }

    document.querySelectorAll('[data-assignment-form]').forEach((form) => {
        const boxes = Array.from(document.querySelectorAll(`[form="${form.id}"][data-assignment-item]`));
        const page = document.querySelector(`[form="${form.id}"][data-select-page]`);
        const all = form.elements.all_results;
        const total = Number(form.dataset.resultCount || 0);
        const count = () => all?.value === '1' ? total : boxes.filter((box) => box.checked).length;
        const update = () => {
            if (page) {
                page.checked = boxes.length > 0 && boxes.every((box) => box.checked);
                page.indeterminate = !page.checked && boxes.some((box) => box.checked);
            }
            form.querySelector('[data-selected-count]').textContent = `${count()} sélectionné(s)`;
            form.querySelector('[type="submit"]').disabled = count() === 0;
        };
        page?.addEventListener('change', () => {
            all.value = '0';
            boxes.forEach((box) => { box.checked = page.checked; });
            update();
        });
        boxes.forEach((box) => box.addEventListener('change', () => {
            if (all) all.value = '0';
            update();
        }));
        const selectResults = form.querySelector('[data-select-results]');
        if (selectResults) {
            selectResults.disabled = total === 0;
            selectResults.addEventListener('click', async () => {
                if (!await confirmAssignment(`Sélectionner les ${total} clients correspondant aux filtres actifs ?`)) return;
                all.value = '1';
                boxes.forEach((box) => { box.checked = true; });
                update();
            });
        }
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            if (!count()) return;
            const agent = form.elements.assigned_user_id.selectedOptions[0].textContent.trim();
            const campaign = form.elements.target_campaign?.value;
            const scope = campaign ? ` pour la campagne « ${campaign} »` : '';
            const transfer = form.elements.transfer?.checked ? ' Les tâches en conflit seront réaffectées.' : '';
            if (!await confirmAssignment(`Confirmer l’affectation de ${count()} élément(s) à ${agent}${scope} ?${transfer}`)) return;
            showLoading();
            form.submit();
        });
        update();
    });

    document.querySelectorAll('[data-loading-form]').forEach((form) => {
        form.addEventListener('submit', async (event) => {
            if (!form.checkValidity()) {
                return;
            }

            if (form.hasAttribute('data-work-import-form')) {
                event.preventDefault();
                const transfer = form.elements.transfer?.checked ? ' Les tâches en conflit seront réaffectées.' : '';
                if (!await confirmAssignment('Importer le fichier et affecter les clients à cet agent pour la campagne sélectionnée ?' + transfer)) return;
                showLoading();
                form.submit();
                return;
            }

            showLoading();
        });
    });

    const callAttempts = document.getElementById('call_attempts');
    if (callAttempts) {
        const counter = callAttempts.parentElement;
        const decrease = counter.querySelector('[data-step="-1"]');
        const increase = counter.querySelector('[data-step="1"]');
        const min = Number(callAttempts.min);
        const max = Number(callAttempts.max);

        counter.addEventListener('click', (event) => {
            const button = event.target.closest('button[data-step]');
            if (!button || button.disabled) {
                return;
            }

            const value = Math.min(max, Math.max(min, callAttempts.valueAsNumber + Number(button.dataset.step)));
            callAttempts.valueAsNumber = value;
            decrease.disabled = value <= min;
            increase.disabled = value >= max;
        });
    }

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
                button.textContent = 'Copié';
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
