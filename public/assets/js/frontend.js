document.addEventListener('DOMContentLoaded', function () {
    // Sticky navbar shadow on scroll
    const navbar = document.querySelector('.main-navbar');
    if (navbar) {
        const toggleScrollClass = () => {
            if (window.scrollY > 30) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        };
        window.addEventListener('scroll', toggleScrollClass, { passive: true });
        toggleScrollClass();
    }

    // Universal Lightbox for Gallery & Product Images
    const lightbox = document.getElementById('daLightbox');
    const lbImg = document.getElementById('daLightboxImg');
    const lbCaption = document.getElementById('daLightboxCaption');
    const lbCounter = document.getElementById('daLightboxCounter');
    const lbPrev = document.getElementById('daLightboxPrev');
    const lbNext = document.getElementById('daLightboxNext');
    const lbClose = document.getElementById('daLightboxClose');

    let lbItems = [];
    let lbIndex = 0;

    function renderLightbox() {
        if (!lbItems.length) return;
        const item = lbItems[lbIndex];
        lbImg.src = item.src;
        lbImg.alt = item.caption || 'Automobile Image';
        lbCaption.textContent = item.caption || '';
        lbCounter.textContent = lbItems.length > 1 ? `${lbIndex + 1} / ${lbItems.length}` : '';
        lbPrev.style.display = lbItems.length > 1 ? 'flex' : 'none';
        lbNext.style.display = lbItems.length > 1 ? 'flex' : 'none';
    }

    window.openDaLightbox = function (items, startIndex = 0) {
        if (!lightbox || !items.length) return;
        lbItems = items;
        lbIndex = startIndex;
        renderLightbox();
        lightbox.classList.add('open');
        document.body.style.overflow = 'hidden';
    };

    function closeLightbox() {
        if (!lightbox) return;
        lightbox.classList.remove('open');
        document.body.style.overflow = '';
    }

    if (lightbox) {
        lbClose?.addEventListener('click', closeLightbox);
        lbPrev?.addEventListener('click', (e) => {
            e.stopPropagation();
            lbIndex = (lbIndex - 1 + lbItems.length) % lbItems.length;
            renderLightbox();
        });
        lbNext?.addEventListener('click', (e) => {
            e.stopPropagation();
            lbIndex = (lbIndex + 1) % lbItems.length;
            renderLightbox();
        });
        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) closeLightbox();
        });
        document.addEventListener('keydown', (e) => {
            if (!lightbox.classList.contains('open')) return;
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowLeft') {
                lbIndex = (lbIndex - 1 + lbItems.length) % lbItems.length;
                renderLightbox();
            }
            if (e.key === 'ArrowRight') {
                lbIndex = (lbIndex + 1) % lbItems.length;
                renderLightbox();
            }
        });
    }

    // Bind gallery lightbox tiles automatically
    const galleryTriggers = Array.from(document.querySelectorAll('[data-lightbox-group]'));
    if (galleryTriggers.length) {
        galleryTriggers.forEach((el) => {
            el.addEventListener('click', function () {
                const group = el.getAttribute('data-lightbox-group');
                const groupEls = galleryTriggers.filter(x => x.getAttribute('data-lightbox-group') === group);
                const items = groupEls.map(x => ({
                    src: x.getAttribute('data-lightbox-src'),
                    caption: x.getAttribute('data-lightbox-caption') || ''
                }));
                const idx = groupEls.indexOf(el);
                window.openDaLightbox(items, idx);
            });
        });
    }

    // Product detail thumbnail switcher & zoom lightbox
    const mainStageImg = document.getElementById('detailMainImage');
    const mainStageWrap = document.getElementById('detailMainStage');
    const thumbButtons = Array.from(document.querySelectorAll('.detail-thumb-btn'));
    let activeProductIdx = 0;

    if (mainStageImg && thumbButtons.length) {
        const productGalleryItems = thumbButtons.map(btn => ({
            src: btn.getAttribute('data-full-src'),
            caption: btn.getAttribute('data-caption') || mainStageImg.alt
        }));

        thumbButtons.forEach((btn, idx) => {
            btn.addEventListener('click', function () {
                activeProductIdx = idx;
                mainStageImg.src = btn.getAttribute('data-full-src');
                thumbButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
            });
        });

        if (mainStageWrap) {
            mainStageWrap.addEventListener('click', function () {
                window.openDaLightbox(productGalleryItems, activeProductIdx);
            });
        }
    }

    // Quick WhatsApp Order builder in Hero Search Dock
    const quickWaBtn = document.getElementById('quickWaOrderBtn');
    const quickWaInput = document.getElementById('quickWaPartInput');
    if (quickWaBtn) {
        quickWaBtn.addEventListener('click', function () {
            const waNumber = quickWaBtn.getAttribute('data-wa-number') || '919433053668';
            const partText = quickWaInput && quickWaInput.value.trim()
                ? quickWaInput.value.trim()
                : 'Car / Bus / Truck Spare Parts Enquiry';
            const msg = `Hello DEBRUP AUTOMOBILE SOLUTION (debrupautomobile.com), I want to enquire/order: ${partText}`;
            window.open(`https://wa.me/${waNumber}?text=${encodeURIComponent(msg)}`, '_blank', 'noopener');
        });
    }
});
