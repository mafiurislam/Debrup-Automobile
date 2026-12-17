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

    // Product detail thumbnail switcher (images + videos) & zoom lightbox
    const mainStageImg = document.getElementById('detailMainImage');
    const mainStageVideo = document.getElementById('detailMainVideo');
    const mainStageZoomBadge = document.getElementById('detailZoomBadge');
    const mainStageWrap = document.getElementById('detailMainStage');
    const thumbButtons = Array.from(document.querySelectorAll('.detail-thumb-btn'));
    let activeProductIdx = 0;

    if (mainStageImg && thumbButtons.length) {
        const imageThumbs = thumbButtons.filter(btn => (btn.dataset.mediaType || 'image') === 'image');
        const productGalleryItems = imageThumbs.map(btn => ({
            src: btn.getAttribute('data-full-src'),
            caption: btn.getAttribute('data-caption') || mainStageImg.alt
        }));

        thumbButtons.forEach((btn) => {
            btn.addEventListener('click', function () {
                const mediaType = btn.dataset.mediaType || 'image';
                const fullSrc = btn.getAttribute('data-full-src');

                thumbButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                if (mediaType === 'video' && mainStageVideo) {
                    mainStageImg.classList.add('d-none');
                    if (mainStageZoomBadge) mainStageZoomBadge.classList.add('d-none');
                    mainStageVideo.src = fullSrc;
                    mainStageVideo.classList.remove('d-none');
                    mainStageVideo.play().catch(() => {});
                } else {
                    if (mainStageVideo) {
                        mainStageVideo.pause();
                        mainStageVideo.classList.add('d-none');
                    }
                    mainStageImg.src = fullSrc;
                    mainStageImg.classList.remove('d-none');
                    if (mainStageZoomBadge) mainStageZoomBadge.classList.remove('d-none');
                    const imgIdx = imageThumbs.indexOf(btn);
                    if (imgIdx >= 0) activeProductIdx = imgIdx;
                }
            });
        });

        if (mainStageWrap) {
            mainStageWrap.addEventListener('click', function (e) {
                if (e.target.closest('video')) return;
                if (!mainStageImg.classList.contains('d-none') && productGalleryItems.length) {
                    window.openDaLightbox(productGalleryItems, activeProductIdx);
                }
            });
        }
    }

    // Slow-motion auto-sliding carousel + manual buttons inside each product card
    document.querySelectorAll('[data-product-slider]').forEach((mediaBox, cardIdx) => {
        const track = mediaBox.querySelector('.product-card-slider-track');
        const slides = mediaBox.querySelectorAll('.product-card-slide');
        const prevBtn = mediaBox.querySelector('[data-slide-prev]');
        const nextBtn = mediaBox.querySelector('[data-slide-next]');
        const dots = Array.from(mediaBox.querySelectorAll('.product-slide-dot'));
        const counter = mediaBox.querySelector('[data-slide-counter]');
        const total = slides.length;
        if (!track || total <= 1) return;

        let current = 0;
        let timer = null;
        let pausedByVideo = false;

        function goTo(idx) {
            current = (idx + total) % total;
            track.style.transform = `translateX(-${current * 100}%)`;
            dots.forEach((dot, dIdx) => dot.classList.toggle('active', dIdx === current));
            if (counter) {
                const videoSpan = counter.querySelector('span');
                const videoHtml = videoSpan ? ' ' + videoSpan.outerHTML : '';
                counter.innerHTML = `<i class="fa-regular fa-images me-1"></i>${current + 1}/${total}${videoHtml}`;
            }
        }

        function startAutoSlide() {
            if (timer || pausedByVideo) return;
            timer = setInterval(() => goTo(current + 1), 4200 + ((cardIdx % 3) * 450));
        }

        function stopAutoSlide() {
            if (timer) {
                clearInterval(timer);
                timer = null;
            }
        }

        prevBtn?.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            stopAutoSlide();
            goTo(current - 1);
            startAutoSlide();
        });

        nextBtn?.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            stopAutoSlide();
            goTo(current + 1);
            startAutoSlide();
        });

        dots.forEach((dot) => {
            dot.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                stopAutoSlide();
                goTo(parseInt(dot.dataset.slideTo || '0', 10));
                startAutoSlide();
            });
        });

        mediaBox.addEventListener('mouseenter', stopAutoSlide);
        mediaBox.addEventListener('mouseleave', startAutoSlide);
        mediaBox._pauseSliderForVideo = (isPaused) => {
            pausedByVideo = isPaused;
            if (isPaused) stopAutoSlide();
            else startAutoSlide();
        };

        startAutoSlide();
    });

    // Hero right-side single-image fade slider (auto-fading + buttons + touch/mouse swipe)
    document.querySelectorAll('[data-hero-parts-slider]').forEach((box) => {
        const slides = Array.from(box.querySelectorAll('.hero-part-fade-slide'));
        const prevBtn = box.querySelector('[data-hero-parts-prev]');
        const nextBtn = box.querySelector('[data-hero-parts-next]');
        if (slides.length <= 1) return;

        let idx = 0;
        let timer = null;
        let startX = null;
        let didSwipe = false;

        function showSlide(nextIdx) {
            slides[idx]?.classList.remove('active');
            idx = (nextIdx + slides.length) % slides.length;
            slides[idx]?.classList.add('active');
        }

        function start() {
            if (!timer) {
                const intervalMs = window.innerWidth < 768 ? 2800 : 3500;
                timer = setInterval(() => showSlide(idx + 1), intervalMs);
            }
        }

        function stop() {
            if (timer) {
                clearInterval(timer);
                timer = null;
            }
        }

        prevBtn?.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            stop();
            showSlide(idx - 1);
            start();
        });

        nextBtn?.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            stop();
            showSlide(idx + 1);
            start();
        });

        // Touch & pointer swipe support ("হাত দিয়ে সরাতে পারব")
        box.addEventListener('touchstart', (e) => {
            e.stopPropagation();
            stop();
            startX = e.touches[0]?.clientX ?? null;
            didSwipe = false;
        }, { passive: true });

        box.addEventListener('touchend', (e) => {
            e.stopPropagation();
            if (startX !== null) {
                const endX = e.changedTouches[0]?.clientX ?? startX;
                const diff = endX - startX;
                if (Math.abs(diff) > 30) {
                    didSwipe = true;
                    showSlide(diff < 0 ? idx + 1 : idx - 1);
                }
            }
            startX = null;
            start();
        }, { passive: true });

        box.addEventListener('pointerdown', (e) => {
            if (e.pointerType === 'touch' || e.target.closest('button')) return;
            startX = e.clientX;
            didSwipe = false;
        });

        box.addEventListener('pointerup', (e) => {
            if (e.pointerType === 'touch' || startX === null) return;
            const diff = e.clientX - startX;
            if (Math.abs(diff) > 35) {
                didSwipe = true;
                stop();
                showSlide(diff < 0 ? idx + 1 : idx - 1);
                start();
            }
            startX = null;
        });

        slides.forEach((link) => {
            link.addEventListener('click', (e) => {
                if (didSwipe) {
                    e.preventDefault();
                    didSwipe = false;
                }
            });
        });

        box.addEventListener('mouseenter', stop);
        box.addEventListener('mouseleave', start);
        start();
    });

    // Inline video playback toggle on product cards
    document.querySelectorAll('.product-video-toggle-btn').forEach((btn) => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            const mediaBox = btn.closest('.product-card-media');
            if (!mediaBox) return;

            const sliderViewport = mediaBox.querySelector('.product-card-slider-viewport');
            const slideControls = mediaBox.querySelectorAll('.product-slide-nav, .product-slide-dots');
            const video = mediaBox.querySelector('.product-card-video');
            if (!video) return;

            const showingVideo = !video.classList.contains('d-none');
            if (showingVideo) {
                video.pause();
                video.classList.add('d-none');
                sliderViewport?.classList.remove('d-none');
                slideControls.forEach(el => el.classList.remove('d-none'));
                if (mediaBox._pauseSliderForVideo) mediaBox._pauseSliderForVideo(false);
                btn.innerHTML = '<i class="fa-solid fa-play"></i><span>Video</span>';
            } else {
                sliderViewport?.classList.add('d-none');
                slideControls.forEach(el => el.classList.add('d-none'));
                if (mediaBox._pauseSliderForVideo) mediaBox._pauseSliderForVideo(true);
                video.classList.remove('d-none');
                video.play().catch(() => {});
                btn.innerHTML = '<i class="fa-solid fa-image"></i><span>Photo</span>';
            }
        });
    });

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
