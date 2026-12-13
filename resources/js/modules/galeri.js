const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
const $ = (sel, root = document) => root.querySelector(sel);
const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));

/* Judul hero muncul kata per kata */
function heroWords() {
    $$('[data-tk-words]').forEach((el) => {
        let i = 0;
        const wrap = (node) => {
            const span = document.createElement('span');
            span.className = 'tk-hero-word';
            span.style.animationDelay = (0.15 + i++ * 0.09).toFixed(2) + 's';
            span.appendChild(node);
            return span;
        };
        Array.from(el.childNodes).forEach((node) => {
            if (node.nodeType === Node.TEXT_NODE) {
                const frag = document.createDocumentFragment();
                node.textContent.split(/(\s+)/).forEach((part) => {
                    if (!part) return;
                    if (/^\s+$/.test(part)) frag.appendChild(document.createTextNode(' '));
                    else frag.appendChild(wrap(document.createTextNode(part)));
                });
                el.replaceChild(frag, node);
            } else if (node.nodeType === Node.ELEMENT_NODE && node.tagName !== 'BR') {
                const placeholder = document.createTextNode('');
                el.replaceChild(placeholder, node);
                el.replaceChild(wrap(node), placeholder);
            }
        });
    });
}

/* Tumpukan foto hero mengikuti gerak kursor */
function heroParallax() {
    const stack = $('.tk-gl-stack');
    if (!stack || reduceMotion || !finePointer) return;
    const area = $('.tk-gl-hero__grid') || stack;
    let raf = null;

    area.addEventListener('pointermove', (e) => {
        const r = area.getBoundingClientRect();
        const x = ((e.clientX - r.left) / r.width - 0.5) * 2;
        const y = ((e.clientY - r.top) / r.height - 0.5) * 2;
        cancelAnimationFrame(raf);
        raf = requestAnimationFrame(() => {
            stack.style.setProperty('--mx', x.toFixed(3));
            stack.style.setProperty('--my', y.toFixed(3));
        });
    });
    area.addEventListener('pointerleave', () => {
        stack.style.setProperty('--mx', 0);
        stack.style.setProperty('--my', 0);
    });
}

/* Angka statistik naik saat terlihat */
function countUp() {
    const els = $$('[data-count]');
    if (!els.length) return;

    const run = (el) => {
        const target = parseInt(el.dataset.count, 10) || 0;
        if (reduceMotion || target < 2) {
            el.textContent = target;
            return;
        }
        const start = performance.now();
        const dur = 1100;
        const tick = (now) => {
            const t = Math.min((now - start) / dur, 1);
            const eased = 1 - Math.pow(1 - t, 3);
            el.textContent = Math.round(target * eased);
            if (t < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    };

    const io = new IntersectionObserver((entries) => {
        entries.forEach((en) => {
            if (en.isIntersecting) {
                run(en.target);
                io.unobserve(en.target);
            }
        });
    }, { threshold: 0.6 });
    els.forEach((el) => io.observe(el));
}

/* Kartu: skeleton saat foto dimuat + efek miring mengikuti kursor */
function cardFx(items) {
    items.forEach((item) => {
        const photo = $('.tk-gallery__photo', item);
        if (photo) {
            const ok = () => item.classList.add('is-loaded');
            const fail = () => item.classList.add('is-loaded', 'is-error');
            if (photo.complete) (photo.naturalWidth ? ok : fail)();
            else {
                photo.addEventListener('load', ok, { once: true });
                photo.addEventListener('error', fail, { once: true });
            }
        } else {
            item.classList.add('is-loaded');
        }

        if (reduceMotion || !finePointer) return;

        item.addEventListener('pointermove', (e) => {
            const r = item.getBoundingClientRect();
            const px = (e.clientX - r.left) / r.width;
            const py = (e.clientY - r.top) / r.height;
            item.style.setProperty('--rx', ((0.5 - py) * 6).toFixed(2) + 'deg');
            item.style.setProperty('--ry', ((px - 0.5) * 8).toFixed(2) + 'deg');
            item.style.setProperty('--gx', (px * 100).toFixed(1) + '%');
            item.style.setProperty('--gy', (py * 100).toFixed(1) + '%');
        });
        item.addEventListener('pointerleave', () => {
            item.style.setProperty('--rx', '0deg');
            item.style.setProperty('--ry', '0deg');
        });
    });
}

function lightbox(items) {
    const box = $('.tk-lightbox');
    if (!box) return;

    const img = $('.tk-lightbox__img', box);
    const imageLink = $('.tk-lightbox__image-link', box);
    const driveBtn = $('.tk-lightbox__drive', box);
    const bg = $('.tk-lightbox__bg', box);
    const thumbs = $('.tk-lightbox__thumbs', box);
    const title = $('.tk-lightbox__cap h3', box);
    const cat = $('.tk-lightbox__cap span', box);
    const desc = $('.tk-lightbox__desc', box);
    const count = $('.tk-lightbox__count', box);
    const prevBtn = $('.tk-lightbox__prev', box);
    const nextBtn = $('.tk-lightbox__next', box);
    const closeBtn = $('.tk-lightbox__close', box);

    let list = [];
    let index = 0;
    let lastFocus = null;
    let swapTimer = null;

    const urlOf = (item) => item.dataset.full || $('img', item)?.src || '';

    function setDrive(url) {
        [imageLink, driveBtn].forEach((a) => {
            if (!a) return;
            if (url) {
                a.href = url;
                a.removeAttribute('aria-disabled');
                a.classList.remove('is-disabled');
            } else {
                a.removeAttribute('href');
                a.setAttribute('aria-disabled', 'true');
                a.classList.add('is-disabled');
            }
        });
    }

    function buildThumbs() {
        if (!thumbs) return;
        thumbs.innerHTML = '';
        list.forEach((item, i) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'tk-lightbox__thumb';
            b.setAttribute('aria-label', `Foto ${i + 1}: ${item.dataset.title || ''}`);
            const t = document.createElement('img');
            t.src = urlOf(item);
            t.alt = '';
            t.loading = 'lazy';
            b.appendChild(t);
            b.addEventListener('click', () => show(i));
            thumbs.appendChild(b);
        });
        thumbs.hidden = list.length < 2;
    }

    function preload(i) {
        const item = list[(i + list.length) % list.length];
        if (!item) return;
        const im = new Image();
        im.src = urlOf(item);
    }

    function show(i) {
        if (!list.length) return;
        index = (i + list.length) % list.length;

        const item = list[index];
        const source = $('img', item);
        const imageUrl = urlOf(item);

        img.classList.add('is-swapping');
        clearTimeout(swapTimer);

        swapTimer = setTimeout(() => {
            const reveal = () => img.classList.remove('is-swapping');
            img.onload = reveal;
            img.onerror = reveal;
            img.src = imageUrl;
            img.alt = source ? source.alt : (item.dataset.title || '');
            if (img.complete) reveal();

            if (bg) bg.style.backgroundImage = `url("${imageUrl}")`;
            setDrive(item.dataset.drive || '');

            title.textContent = item.dataset.title || (source ? source.alt : '');
            cat.textContent = $('.tk-gallery__chip', item)?.textContent.trim() || '';
            if (desc) desc.textContent = $('.tk-gallery__center p', item)?.textContent.trim() || '';
            count.textContent = `${index + 1} / ${list.length}`;

            if (thumbs) {
                $$('.tk-lightbox__thumb', thumbs).forEach((t, n) => {
                    const on = n === index;
                    t.classList.toggle('is-active', on);
                    if (on) t.setAttribute('aria-current', 'true');
                    else t.removeAttribute('aria-current');
                    if (on) {
                        // Gulung hanya strip thumbnail, bukan seluruh halaman/lightbox
                        const left = t.offsetLeft - (thumbs.clientWidth - t.offsetWidth) / 2;
                        thumbs.scrollTo({ left: Math.max(0, left), behavior: reduceMotion ? 'auto' : 'smooth' });
                    }
                });
            }

            const single = list.length < 2;
            if (prevBtn) prevBtn.hidden = single;
            if (nextBtn) nextBtn.hidden = single;

            preload(index + 1);
            preload(index - 1);
        }, reduceMotion ? 0 : 180);
    }

    function open(item) {
        list = items.filter((i) => !i.classList.contains('is-hidden'));
        const selected = list.indexOf(item);
        if (selected < 0) return;

        lastFocus = document.activeElement;
        buildThumbs();
        show(selected);

        box.classList.add('is-open');
        box.setAttribute('aria-hidden', 'false');
        // Cegah halaman melompat saat scrollbar hilang
        const sbw = window.innerWidth - document.documentElement.clientWidth;
        document.body.style.paddingRight = sbw > 0 ? sbw + 'px' : '';
        document.body.classList.add('tk-no-scroll');
        closeBtn?.focus({ preventScroll: true });
    }

    function close() {
        box.classList.remove('is-open');
        box.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('tk-no-scroll');
        document.body.style.paddingRight = '';
        clearTimeout(swapTimer);
        if (lastFocus) lastFocus.focus({ preventScroll: true });
    }

    items.forEach((item) => {
        item.addEventListener('click', () => open(item));
        item.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                open(item);
            }
        });
    });

    closeBtn?.addEventListener('click', close);
    prevBtn?.addEventListener('click', () => show(index - 1));
    nextBtn?.addEventListener('click', () => show(index + 1));

    // Klik area gelap di luar foto untuk menutup
    box.addEventListener('click', (e) => {
        if (e.target === box || e.target.classList.contains('tk-lightbox__box')) close();
    });

    // Link Drive yang tidak punya URL tidak boleh berpindah halaman
    box.addEventListener('click', (e) => {
        const a = e.target.closest('a.is-disabled');
        if (a) e.preventDefault();
    });

    document.addEventListener('keydown', (e) => {
        if (!box.classList.contains('is-open')) return;

        if (e.key === 'Escape') close();
        if (e.key === 'ArrowLeft') show(index - 1);
        if (e.key === 'ArrowRight') show(index + 1);

        // Fokus tetap di dalam lightbox
        if (e.key === 'Tab') {
            const focusable = $$('button:not([hidden]), a[href]', box).filter((el) => el.offsetParent !== null);
            if (!focusable.length) return;
            const first = focusable[0];
            const last = focusable[focusable.length - 1];
            if (e.shiftKey && document.activeElement === first) {
                e.preventDefault();
                last.focus();
            } else if (!e.shiftKey && document.activeElement === last) {
                e.preventDefault();
                first.focus();
            }
        }
    });

    // Geser jari di perangkat sentuh
    let startX = null;
    box.addEventListener('touchstart', (e) => {
        startX = e.touches[0].clientX;
    }, { passive: true });
    box.addEventListener('touchend', (e) => {
        if (startX === null) return;
        const dx = e.changedTouches[0].clientX - startX;
        if (Math.abs(dx) > 50) show(index + (dx < 0 ? 1 : -1));
        startX = null;
    }, { passive: true });
}

export function initGaleri() {
    heroWords();
    heroParallax();
    countUp();

    const grid = $('.tk-gallery');
    if (!grid) return;

    const items = $$('.tk-gallery__item', grid);
    const filterWrap = $('.tk-filter');
    const pill = $('.tk-filter__pill', filterWrap);
    const buttons = $$('.tk-filter__btn', filterWrap);
    const moreBtn = $('[data-tk-more]');
    const empty = $('.tk-gallery__empty');
    const PAGE = parseInt(grid.dataset.page || '8', 10);
    let limit = PAGE;
    let current = 'semua';

    // Jumlah foto di tiap tab
    buttons.forEach((btn) => {
        const f = btn.dataset.filter;
        const n = f === 'semua' ? items.length : items.filter((i) => i.dataset.category === f).length;
        const badge = $('.tk-filter__count', btn);
        if (badge) badge.textContent = n;
    });

    const activeBtn = () => buttons.find((b) => b.classList.contains('is-active')) || buttons[0];

    function movePill(btn) {
        if (!pill || !btn) return;
        pill.style.width = btn.offsetWidth + 'px';
        pill.style.transform = `translateX(${btn.offsetLeft}px)`;
    }

    // Geser tab aktif ke tengah (hanya strip filter, bukan halaman)
    function revealBtn(btn, smooth = true) {
        if (!btn || !filterWrap) return;
        const left = btn.offsetLeft - (filterWrap.clientWidth - btn.offsetWidth) / 2;
        filterWrap.scrollTo({
            left: Math.max(0, left),
            behavior: smooth && !reduceMotion ? 'smooth' : 'auto',
        });
    }

    // Tampilkan bayangan tepi bila masih ada tab tersembunyi
    function updateFade() {
        if (!filterWrap) return;
        const max = filterWrap.scrollWidth - filterWrap.clientWidth;
        filterWrap.classList.toggle('has-left', filterWrap.scrollLeft > 4);
        filterWrap.classList.toggle('has-right', filterWrap.scrollLeft < max - 4);
    }

    const matches = (item) => current === 'semua' || item.dataset.category === current;

    function render(animate) {
        const visible = items.filter(matches);
        items.forEach((item) => {
            const idx = visible.indexOf(item);
            const shouldShow = idx > -1 && idx < limit;
            const isShown = !item.classList.contains('is-hidden');
            if (shouldShow && !isShown) {
                item.classList.remove('is-hidden', 'is-hiding');
                if (animate && !reduceMotion) {
                    item.style.animationDelay = (idx % PAGE) * 0.06 + 's';
                    item.classList.remove('is-entering');
                    void item.offsetWidth;
                    item.classList.add('is-entering');
                }
            } else if (!shouldShow && isShown) {
                item.classList.add('is-hidden');
            }
        });
        if (moreBtn) moreBtn.style.display = visible.length > limit ? '' : 'none';
        if (empty) empty.classList.toggle('is-show', visible.length === 0);
    }

    buttons.forEach((btn) => {
        btn.addEventListener('click', () => {
            if (btn.dataset.filter === current) return;
            buttons.forEach((b) => {
                b.classList.toggle('is-active', b === btn);
                b.setAttribute('aria-pressed', b === btn ? 'true' : 'false');
            });
            movePill(btn);
            revealBtn(btn);
            current = btn.dataset.filter;
            limit = PAGE;

            const shown = items.filter((i) => !i.classList.contains('is-hidden'));
            shown.forEach((i) => i.classList.add('is-hiding'));
            setTimeout(() => {
                shown.forEach((i) => {
                    i.classList.add('is-hidden');
                    i.classList.remove('is-hiding');
                });
                render(true);
            }, reduceMotion ? 0 : 350);
        });
    });

    if (moreBtn) {
        moreBtn.addEventListener('click', () => {
            limit += PAGE;
            render(true);
        });
    }

    const syncFilter = () => {
        movePill(activeBtn());
        updateFade();
    };
    syncFilter();
    revealBtn(activeBtn(), false);
    updateFade();
    filterWrap.addEventListener('scroll', updateFade, { passive: true });
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(syncFilter);
    window.addEventListener('resize', syncFilter);

    items.forEach((i) => i.classList.add('is-hidden'));
    render(true);

    cardFx(items);
    lightbox(items);
}
