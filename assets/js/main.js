document.addEventListener('DOMContentLoaded', () => {
    const menuToggle = document.getElementById('menuToggle');
    const primaryNav = document.getElementById('primaryNav');

    // CATALOG SEARCH, FILTER, SORT & PAGINATION

    const searchForm = document.getElementById('catalogSearchForm');
    const keywordInput = document.getElementById('filterKeyword');
    const categorySelect = document.getElementById('filterCategory');
    const methodSelect = document.getElementById('filterMethod');
    const typeSelect = document.getElementById('filterType');
    const locationSelect = document.getElementById('filterLocation');
    const sortSelect = document.getElementById('filterSort');
    const resetBtn = document.getElementById('filterReset');
    const catalogGroups = document.querySelectorAll('[data-catalog-group]');

    if (catalogGroups.length > 0 && keywordInput) {
        const ITEMS_PER_PAGE = 6;
        const pageState = {};

        catalogGroups.forEach((section) => {
            pageState[section.dataset.catalogGroup] = 1;
        });

        const renderPagination = (container, groupName, totalPages, currentPage) => {
            container.innerHTML = '';
            if (totalPages <= 1) return;

            const prevBtn = document.createElement('button');
            prevBtn.type = 'button';
            prevBtn.className = 'page-btn page-btn--arrow';
            prevBtn.innerHTML = '&lsaquo;';
            prevBtn.disabled = currentPage === 1;
            prevBtn.setAttribute('aria-label', 'Halaman sebelumnya');
            prevBtn.addEventListener('click', () => {
                pageState[groupName] = Math.max(1, currentPage - 1);
                applyCatalogFilters(false);
            });
            container.appendChild(prevBtn);

            for (let i = 1; i <= totalPages; i++) {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'page-btn' + (i === currentPage ? ' is-active' : '');
                btn.textContent = String(i);
                btn.addEventListener('click', () => {
                    pageState[groupName] = i;
                    applyCatalogFilters(false);
                });
                container.appendChild(btn);
            }

            const nextBtn = document.createElement('button');
            nextBtn.type = 'button';
            nextBtn.className = 'page-btn page-btn--arrow';
            nextBtn.innerHTML = '&rsaquo;';
            nextBtn.disabled = currentPage === totalPages;
            nextBtn.setAttribute('aria-label', 'Halaman berikutnya');
            nextBtn.addEventListener('click', () => {
                pageState[groupName] = Math.min(totalPages, currentPage + 1);
                applyCatalogFilters(false);
            });
            container.appendChild(nextBtn);
        };

        const applyCatalogFilters = (resetPage = true) => {
            const keyword = keywordInput.value.trim().toLowerCase();
            const category = categorySelect.value;
            const method = methodSelect.value;
            const type = typeSelect.value;
            const location = locationSelect.value;
            const sortBy = sortSelect.value;

            const hasActiveFilter = Boolean(keyword || category || method || type || location);
            if (resetBtn) resetBtn.hidden = !hasActiveFilter;

            catalogGroups.forEach((section) => {
                const groupName = section.dataset.catalogGroup;
                const grid = section.querySelector('[data-grid]');
                const emptyMsg = section.querySelector('[data-empty]');
                const paginationEl = section.querySelector('[data-pagination]');

                // Sembunyikan section jika user memfilter tipe tertentu yang berbeda
                if (type && type !== groupName) {
                    section.hidden = true;
                    return;
                }
                section.hidden = false;

                if (resetPage) pageState[groupName] = 1;

                const cards = Array.from(grid.querySelectorAll('.training-card'));

                // Sort elemen di DOM
                cards.sort((a, b) => {
                    if (sortBy === 'title-asc') return a.dataset.title.localeCompare(b.dataset.title);
                    if (sortBy === 'title-desc') return b.dataset.title.localeCompare(a.dataset.title);
                    return a.dataset.date.localeCompare(b.dataset.date);
                });
                cards.forEach((card) => grid.appendChild(card));

                // Filter elemen
                const matched = cards.filter((card) => {
                    const matchKey = !keyword || card.dataset.title.includes(keyword) || card.dataset.category.toLowerCase().includes(keyword);
                    const matchCat = !category || card.dataset.category === category;
                    const matchMet = !method || card.dataset.method === method;
                    const matchLoc = !location || card.dataset.location === location;
                    return matchKey && matchCat && matchMet && matchLoc;
                });

                const totalPages = Math.max(1, Math.ceil(matched.length / ITEMS_PER_PAGE));
                const currentPage = Math.min(pageState[groupName], totalPages);
                pageState[groupName] = currentPage;

                const start = (currentPage - 1) * ITEMS_PER_PAGE;
                const end = start + ITEMS_PER_PAGE;

                cards.forEach((card) => {
                    card.hidden = true;
                });
                matched.slice(start, end).forEach((card) => {
                    card.hidden = false;
                });

                emptyMsg.hidden = matched.length > 0;
                renderPagination(paginationEl, groupName, totalPages, currentPage);
            });
        };

        if (searchForm) {
            searchForm.addEventListener('submit', (e) => {
                e.preventDefault();
                applyCatalogFilters(true);
            });
        }

        [keywordInput, categorySelect, methodSelect, typeSelect, locationSelect, sortSelect].forEach((el) => {
            if (!el) return;
            el.addEventListener('input', () => applyCatalogFilters(true));
            el.addEventListener('change', () => applyCatalogFilters(true));
        });

        if (resetBtn) {
            resetBtn.addEventListener('click', () => {
                keywordInput.value = '';
                categorySelect.value = '';
                methodSelect.value = '';
                typeSelect.value = '';
                locationSelect.value = '';
                sortSelect.value = 'date-asc';
                applyCatalogFilters(true);
            });
        }

        applyCatalogFilters(true);
    }

    if (menuToggle && primaryNav) {
        menuToggle.addEventListener('click', () => {
            const isOpen = primaryNav.classList.toggle('is-open');
            menuToggle.setAttribute('aria-expanded', String(isOpen));
        });
    }

        // =========================================
    // DETAIL PAGE: ACCORDION & ACTIVE STICKY TABS
    // =========================================
    const accordionTriggers = document.querySelectorAll('.accordion-trigger');
    accordionTriggers.forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const item = trigger.closest('.accordion-item');
            const panelId = trigger.getAttribute('aria-controls');
            const panel = document.getElementById(panelId);
            const isOpen = item.classList.toggle('is-open');

            trigger.setAttribute('aria-expanded', String(isOpen));
            if (panel) panel.hidden = !isOpen;
        });
    });

    const detailTabs = document.querySelectorAll('.detail-tab');
    if (detailTabs.length > 0) {
        detailTabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                detailTabs.forEach((t) => t.classList.remove('is-active'));
                tab.classList.add('is-active');
            });
        });

        const sections = Array.from(detailTabs)
            .map((tab) => document.querySelector(tab.getAttribute('href')))
            .filter(Boolean);

        window.addEventListener('scroll', () => {
            const scrollPos = window.scrollY + 170;
            sections.forEach((sec) => {
                if (scrollPos >= sec.offsetTop && scrollPos < sec.offsetTop + sec.offsetHeight) {
                    const id = '#' + sec.id;
                    detailTabs.forEach((t) => t.classList.toggle('is-active', t.getAttribute('href') === id));
                }
            });
        }, { passive: true });
    }

        // =========================================
    // MULTI-STEP REGISTRATION FORM (3 LANGKAH)
    // =========================================
    const multiStepForm = document.getElementById('multiStepForm');
    if (multiStepForm) {
        const steps = multiStepForm.querySelectorAll('.form-step');
        const bars = document.querySelectorAll('.step-bar');
        const stepCounter = document.getElementById('stepCounter');
        const stepTitle = document.getElementById('stepTitle');
        const summaryText = document.getElementById('summaryText');

        const validateStep = (stepEl) => {
            let valid = true;
            const requiredInputs = stepEl.querySelectorAll('[required]');

            requiredInputs.forEach((input) => {
                const errEl = input.closest('.form-group')?.querySelector('.field-error');
                const val = input.value.trim();
                let msg = '';

                if (!val) {
                    msg = 'Kolom ini wajib diisi.';
                } else if (input.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
                    msg = 'Format email tidak valid.';
                } else if (input.type === 'number' && Number(val) < 1) {
                    msg = 'Jumlah peserta minimal 1 orang.';
                } else if (input.type === 'tel' && val.replace(/\D/g, '').length < 9) {
                    msg = 'Nomor HP minimal 9 digit angka.';
                }

                input.classList.toggle('is-invalid', Boolean(msg));
                if (errEl) errEl.textContent = msg;
                if (msg) valid = false;
            });

            return valid;
        };

         const updateSummary = () => {
            if (!summaryText) return;
            const judul = document.getElementById('ms_judul')?.value.trim() || '-';
            const peserta = document.getElementById('ms_peserta')?.value.trim() || '-';
            const perusahaan = document.getElementById('ms_perusahaan')?.value.trim() || '-';
            const nama = document.getElementById('ms_nama')?.value.trim() || '-';
            const email = document.getElementById('ms_email')?.value.trim() || '-';

            summaryText.textContent = '';

            const strongJudul = document.createElement('strong');
            strongJudul.textContent = judul;

            const strongPerusahaan = document.createElement('strong');
            strongPerusahaan.textContent = perusahaan;

            summaryText.append(
                'Pelatihan: ',
                strongJudul,
                ` (${peserta} peserta) • Perusahaan: `,
                strongPerusahaan,
                ` • PIC: ${nama} (${email})`
            );
        };

        const goToStep = (targetStep) => {
            steps.forEach((stepEl) => {
                const num = Number(stepEl.dataset.step);
                const isActive = num === targetStep;
                stepEl.hidden = !isActive;
                stepEl.classList.toggle('is-active', isActive);

                if (isActive && stepTitle) {
                    stepTitle.textContent = stepEl.dataset.stepLabel || '';
                }
            });

            bars.forEach((bar) => {
                bar.classList.toggle('is-active', Number(bar.dataset.bar) <= targetStep);
            });

            if (stepCounter) {
                stepCounter.textContent = `Langkah ${targetStep} dari ${steps.length}`;
            }

            if (targetStep === 3) {
                updateSummary();
            }
        };

        multiStepForm.querySelectorAll('[data-next-step]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const currentStepEl = btn.closest('.form-step');
                if (validateStep(currentStepEl)) {
                    goToStep(Number(btn.dataset.nextStep));
                }
            });
        });

        multiStepForm.querySelectorAll('[data-prev-step]').forEach((btn) => {
            btn.addEventListener('click', () => {
                goToStep(Number(btn.dataset.prevStep));
            });
        });

        multiStepForm.addEventListener('aw:reset', () => {
            goToStep(1);
        });

        // Hilangkan pesan error saat user mulai mengetik ulang
        multiStepForm.querySelectorAll('.pill-input').forEach((input) => {
            input.addEventListener('input', () => {
                input.classList.remove('is-invalid');
                const errEl = input.closest('.form-group')?.querySelector('.field-error');
                if (errEl) errEl.textContent = '';
            });
        });
    }

        // =========================================
    // STICKY HEADER GLASS EFFECT & SCROLL REVEAL
    // =========================================
    const siteHeader = document.getElementById('siteHeader');
    if (siteHeader && siteHeader.classList.contains('site-header--transparent')) {
        const toggleHeaderScroll = () => {
            siteHeader.classList.toggle('is-scrolled', window.scrollY > 40);
        };
        toggleHeaderScroll();
        window.addEventListener('scroll', toggleHeaderScroll, { passive: true });
    }

    // Tutup mobile drawer otomatis ketika link navigasi diklik
    if (primaryNav && menuToggle) {
        primaryNav.querySelectorAll('a:not(.nav-dropdown-toggle)').forEach((link) => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 992) {
                    primaryNav.classList.remove('is-open');
                    menuToggle.setAttribute('aria-expanded', 'false');
                }
            });
        });
    }

    // Scroll Reveal merata di seluruh 6 halaman (dengan double-rAF & stagger)
    const revealSelectors = [
        '.catalog-hero__content',
        '.catalog-filter',
        '.section-heading',
        '.training-grid',
        '.detail-hero__content',
        '.detail-hero__media',
        '.meta-strip-item',
        '.detail-block',
        '.sidebar-form-card',
        '.registration-card',
        '.subpage-hero .container',
        '.about-text',
        '.stat-card',
        '.info-box-card',
        '.article-card',
        '.activity-card',
        '.footer-grid',
    ].join(', ');

    const revealTargets = document.querySelectorAll(revealSelectors);
    if ('IntersectionObserver' in window && revealTargets.length > 0) {
        const observer = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.08, rootMargin: '0px 0px -20px 0px' }
        );

        revealTargets.forEach((el) => {
            const parent = el.parentElement;
            if (parent && el.matches('.meta-strip-item, .stat-card, .info-box-card, .article-card, .activity-card')) {
                const siblings = Array.from(parent.children);
                const idx = siblings.indexOf(el);
                el.style.setProperty('--reveal-delay', `${Math.min(idx * 80, 400)}ms`);
            }
            el.classList.add('reveal-on-scroll');
        });

        // Double rAF memastikan browser me-render opacity:0 dulu sebelum transisi berjalan
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                revealTargets.forEach((el) => observer.observe(el));
            });
        });
    }

    // Tombol Back-to-Top halus
    const backToTopBtn = document.createElement('button');
    backToTopBtn.type = 'button';
    backToTopBtn.className = 'back-to-top';
    backToTopBtn.setAttribute('aria-label', 'Kembali ke atas');
    backToTopBtn.textContent = '↑';
    backToTopBtn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
    document.body.appendChild(backToTopBtn);

    window.addEventListener('scroll', () => {
        backToTopBtn.classList.toggle('is-visible', window.scrollY > 360);
    }, { passive: true });

        // =========================================
    // AJAX FORM VALIDATION & SUBMISSION + TOAST
    // =========================================
    const showToast = (title, message, type = 'success') => {
        let container = document.querySelector('.aw-toast-container');
        if (!container) {
            container = document.createElement('div');
            container.className = 'aw-toast-container';
            container.setAttribute('aria-live', 'polite');
            document.body.appendChild(container);
        }

        const toast = document.createElement('div');
        toast.className = `aw-toast aw-toast--${type}`;

        const iconEl = document.createElement('span');
        iconEl.className = 'aw-toast__icon';
        iconEl.setAttribute('aria-hidden', 'true');
        iconEl.textContent = type === 'success' ? '✓' : '!';

        const bodyEl = document.createElement('div');
        bodyEl.className = 'aw-toast__body';

        const titleEl = document.createElement('strong');
        titleEl.className = 'aw-toast__title';
        titleEl.textContent = title;

        const msgEl = document.createElement('p');
        msgEl.className = 'aw-toast__msg';
        msgEl.textContent = message;

        bodyEl.append(titleEl, msgEl);

        const closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.className = 'aw-toast__close';
        closeBtn.setAttribute('aria-label', 'Tutup notifikasi');
        closeBtn.textContent = '×';

        const removeToast = () => toast.remove();
        closeBtn.addEventListener('click', removeToast);

        toast.append(iconEl, bodyEl, closeBtn);
        container.appendChild(toast);
        setTimeout(removeToast, 6000);
    };

        // =========================================
    // FILTER KATEGORI HALAMAN AKTIVITAS
    // =========================================
    const activityBtns = document.querySelectorAll('.activity-filter-btn');
    const activityCards = document.querySelectorAll('.activity-card');
    if (activityBtns.length > 0 && activityCards.length > 0) {
        activityBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = btn.dataset.activityFilter;
                activityBtns.forEach((b) => b.classList.remove('is-active'));
                btn.classList.add('is-active');

                activityCards.forEach((card) => {
                    card.hidden = target !== 'all' && card.dataset.activityTag !== target;
                });
            });
        });
    }

    const validateFormFields = (form) => {
        let isValid = true;
        const requiredInputs = form.querySelectorAll('[required]');

        requiredInputs.forEach((input) => {
            const errEl = input.closest('.form-group')?.querySelector('.field-error');
            const val = input.value.trim();
            let msg = '';

            if (!val) {
                msg = 'Kolom ini wajib diisi.';
            } else if (input.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
                msg = 'Format email tidak valid.';
            } else if (input.type === 'number' && Number(val) < 1) {
                msg = 'Jumlah peserta minimal 1 orang.';
            } else if (input.type === 'tel' && val.replace(/\D/g, '').length < 9) {
                msg = 'Nomor HP minimal 9 digit angka.';
            }

            input.classList.toggle('is-invalid', Boolean(msg));
            if (errEl) errEl.textContent = msg;
            if (msg) isValid = false;
        });

        return isValid;
    };

    document.querySelectorAll('.aw-ajax-form').forEach((form) => {
        // Bersihkan error saat user mengetik
        form.querySelectorAll('.pill-input').forEach((input) => {
            input.addEventListener('input', () => {
                input.classList.remove('is-invalid');
                const errEl = input.closest('.form-group')?.querySelector('.field-error');
                if (errEl) errEl.textContent = '';
            });
        });

        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            if (!validateFormFields(form)) {
                showToast('Data Belum Lengkap', 'Silakan lengkapi kolom wajib yang ditandai merah.', 'error');
                return;
            }

            if (typeof arenaWisataAjax === 'undefined') {
                showToast('Konfigurasi AJAX Hilang', 'Pastikan wp_localize_script sudah dimuat di functions.php.', 'error');
                return;
            }

            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn ? submitBtn.textContent : '';
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.classList.add('is-loading');
                submitBtn.textContent = 'Mengirim...';
            }

            // Hapus inline feedback lama jika ada
            const oldBanner = form.querySelector('.form-feedback');
            if (oldBanner) oldBanner.remove();

            const formData = new FormData(form);
            formData.append('action', arenaWisataAjax.action);
            formData.append('form_type', form.dataset.formType || 'quick_registration');

            try {
                const response = await fetch(arenaWisataAjax.ajaxUrl, {
                    method: 'POST',
                    body: formData,
                    credentials: 'same-origin',
                });
                const result = await response.json();

                if (result.success) {
                    const msg = result.data?.message || 'Pendaftaran berhasil dikirim.';
                    showToast('Pendaftaran Berhasil', msg, 'success');

                    const banner = document.createElement('div');
                    banner.className = 'form-feedback form-feedback--success';
                    banner.textContent = msg;
                    form.prepend(banner);

                    form.reset();
                    form.dispatchEvent(new CustomEvent('aw:reset'));
                } else {
                    const errMsg = result.data?.message || 'Gagal mengirim pendaftaran.';
                    showToast('Gagal Mengirim', errMsg, 'error');

                    // Tampilkan error spesifik per field dari server jika ada
                    if (result.data?.fields) {
                        Object.entries(result.data.fields).forEach(([fieldName, message]) => {
                            const input = form.querySelector(`[name="${fieldName}"]`);
                            if (input) {
                                input.classList.add('is-invalid');
                                const errEl = input.closest('.form-group')?.querySelector('.field-error');
                                if (errEl) errEl.textContent = message;
                            }
                        });
                    }
                }
            } catch (err) {
                showToast('Koneksi Bermasalah', 'Tidak dapat menghubungi server. Silakan coba lagi.', 'error');
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('is-loading');
                    submitBtn.textContent = originalText;
                }
            }
        });
    });

    // Dropdown klik support (mobile & keyboard)
    const dropdownParents = document.querySelectorAll('.menu-item-has-children > a');
    dropdownParents.forEach((link) => {
        link.addEventListener('click', (event) => {
            if (window.innerWidth <= 992) {
                event.preventDefault();
                link.parentElement.classList.toggle('is-open');
            }
        });
    });
});
