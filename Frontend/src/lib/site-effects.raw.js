        // Reveal on scroll with stagger
        const io = new IntersectionObserver(entries => {
            entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
        }, { threshold: .12, rootMargin: '0px 0px -40px 0px' });
        document.querySelectorAll('.reveal').forEach(el => io.observe(el));

        // Counter — Spring physics (overshoot then settle)
        const counterIO = new IntersectionObserver(entries => {
            entries.forEach(e => {
                if (!e.isIntersecting) return;
                const el = e.target;
                const target = parseInt(el.dataset.counter || '0', 10);
                const dur = 2200; const t0 = performance.now();
                // Spring-like easing: elastic out with small overshoot
                const spring = (p) => {
                    if (p >= 1) return 1;
                    const c = (2 * Math.PI) / 0.85;
                    return Math.pow(2, -10 * p) * Math.sin((p * 10 - 0.75) * c) + 1;
                };
                const step = (t) => {
                    const p = Math.min((t - t0) / dur, 1);
                    const v = spring(p);
                    el.textContent = Math.floor(target * v).toLocaleString('vi-VN');
                    if (p < 1) requestAnimationFrame(step);
                    else el.textContent = target.toLocaleString('vi-VN');
                };
                requestAnimationFrame(step);
                counterIO.unobserve(el);
            });
        }, { threshold: .4 });
        document.querySelectorAll('[data-counter]').forEach(el => counterIO.observe(el));

        // Header shadow
        const header = document.getElementById('site-header');
        if (header) window.addEventListener('scroll', () => header.classList.toggle('scrolled', window.scrollY > 20));

        // Mobile menu now handled by Bootstrap Offcanvas (data-bs-toggle="offcanvas")

        // User dropdown
        const userBtn = document.getElementById('userMenuBtn');
        const userMenu = document.getElementById('userMenu');
        if (userBtn && userMenu) {
            userBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                userMenu.classList.toggle('hidden');
            });
            document.addEventListener('click', (e) => {
                if (!userMenu.contains(e.target) && !userBtn.contains(e.target)) {
                    userMenu.classList.add('hidden');
                }
            });
        }

        // ============= ACCESSIBILITY TOOLBAR =============
        (() => {
            const tb = document.getElementById('a11yToolbar');
            const toggle = document.getElementById('a11yToggle');
            const html = document.documentElement;
            const body = document.body;

            // Restore preferences from localStorage
            const savedFont = parseFloat(localStorage.getItem('a11y-font') || '1');
            html.style.fontSize = (16 * savedFont) + 'px';
            if (localStorage.getItem('a11y-contrast') === '1') body.classList.add('a11y-contrast');

            toggle?.addEventListener('click', () => {
                tb.classList.toggle('open');
                toggle.setAttribute('aria-expanded', tb.classList.contains('open'));
            });

            const setFont = (mult) => {
                const cur = parseFloat(localStorage.getItem('a11y-font') || '1');
                const next = Math.max(0.85, Math.min(1.5, mult === 'reset' ? 1 : cur + mult));
                localStorage.setItem('a11y-font', next);
                html.style.fontSize = (16 * next) + 'px';
            };
            document.getElementById('a11yIncrease')?.addEventListener('click', () => setFont(0.1));
            document.getElementById('a11yDecrease')?.addEventListener('click', () => setFont(-0.1));
            document.getElementById('a11yReset')?.addEventListener('click', () => setFont('reset'));

            document.getElementById('a11yContrast')?.addEventListener('click', (e) => {
                body.classList.toggle('a11y-contrast');
                e.currentTarget.classList.toggle('active');
                localStorage.setItem('a11y-contrast', body.classList.contains('a11y-contrast') ? '1' : '0');
            });

            // Text-to-speech (Web Speech API)
            let speech = null;
            const readBtn = document.getElementById('a11yRead');
            readBtn?.addEventListener('click', () => {
                if (!('speechSynthesis' in window)) {
                    alert('Trình duyệt của bạn không hỗ trợ chức năng đọc văn bản.');
                    return;
                }
                if (speechSynthesis.speaking) {
                    speechSynthesis.cancel();
                    readBtn.classList.remove('active');
                    return;
                }
                const main = document.querySelector('main, article, .prose-vn, [role="main"]') || document.body;
                const text = (main.innerText || '').trim().substring(0, 4000);
                if (!text) return;
                speech = new SpeechSynthesisUtterance(text);
                speech.lang = 'vi-VN';
                speech.rate = 0.95;
                speech.onend = () => readBtn.classList.remove('active');
                speech.onerror = () => readBtn.classList.remove('active');
                readBtn.classList.add('active');
                speechSynthesis.speak(speech);
            });

            document.getElementById('a11yPrint')?.addEventListener('click', () => window.print());
        })();

        // Scroll handler — parallax + progress bar + back-to-top + header
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const progressEl = document.getElementById('scrollProgress');
        const backTopEl  = document.getElementById('backToTop');
        let ticking = false;
        function onScroll() {
            if (ticking) return;
            requestAnimationFrame(() => {
                const y = window.scrollY;
                const max = (document.documentElement.scrollHeight - window.innerHeight) || 1;
                if (progressEl) progressEl.style.width = (y / max * 100).toFixed(1) + '%';
                if (backTopEl)  backTopEl.classList.toggle('show', y > 480);

                if (!reduceMotion) {
                    document.querySelectorAll('.bg-orb').forEach((o, i) => {
                        o.style.transform = `translateY(${y * (0.05 + i * 0.03)}px)`;
                    });
                    document.querySelectorAll('[data-parallax]').forEach(el => {
                        const speed = parseFloat(el.dataset.parallax || '0.15');
                        const rect = el.getBoundingClientRect();
                        const offset = (rect.top + rect.height / 2 - window.innerHeight / 2) * -speed;
                        el.style.setProperty('--parallax-y', offset.toFixed(1) + 'px');
                        el.style.transform = `translate3d(0, ${offset.toFixed(1)}px, 0)`;
                    });
                }
                ticking = false;
            });
            ticking = true;
        }
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();

        // Back to top
        backTopEl?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' }));

        // 3D tilt cards (legacy .tilt-card class)
        if (!reduceMotion && window.matchMedia('(hover: hover)').matches) {
            const tiltCards = document.querySelectorAll('.tilt-card');
            tiltCards.forEach(card => {
                let rafId = null;
                card.addEventListener('mousemove', (e) => {
                    const r = card.getBoundingClientRect();
                    const x = (e.clientX - r.left) / r.width  - 0.5;
                    const y = (e.clientY - r.top)  / r.height - 0.5;
                    if (rafId) cancelAnimationFrame(rafId);
                    rafId = requestAnimationFrame(() => {
                        card.classList.add('is-tilting');
                        card.style.transform = `perspective(900px) rotateX(${(-y * 6).toFixed(2)}deg) rotateY(${(x * 8).toFixed(2)}deg) translateY(-4px)`;
                    });
                });
                card.addEventListener('mouseleave', () => {
                    card.classList.remove('is-tilting');
                    card.style.transform = '';
                });
            });
        }

        // (Card spotlight + 3D tilt JS removed — hover effect is now pure CSS shine sweep + animated border)

        // Magnetic buttons
        if (!reduceMotion && window.matchMedia('(hover: hover)').matches) {
            document.querySelectorAll('.magnetic').forEach(btn => {
                const inner = btn.querySelector('.magnetic-inner') || btn;
                btn.addEventListener('mousemove', (e) => {
                    const r = btn.getBoundingClientRect();
                    const x = e.clientX - r.left - r.width / 2;
                    const y = e.clientY - r.top  - r.height / 2;
                    btn.style.transform = `translate(${(x * 0.18).toFixed(1)}px, ${(y * 0.18).toFixed(1)}px)`;
                    inner.style.transform = `translate(${(x * 0.1).toFixed(1)}px, ${(y * 0.1).toFixed(1)}px)`;
                });
                btn.addEventListener('mouseleave', () => {
                    btn.style.transform = '';
                    inner.style.transform = '';
                });
            });
        }

        // Page transition on internal-link navigation
        const pt = document.getElementById('pageTransition');
        if (pt && !reduceMotion) {
            // Fade out on page show (for back/forward)
            window.addEventListener('pageshow', () => { pt.classList.remove('in'); pt.classList.remove('out'); });

            document.addEventListener('click', (e) => {
                const a = e.target.closest('a');
                if (!a) return;
                const href = a.getAttribute('href');
                if (!href || href.startsWith('#') || a.target === '_blank' || a.hasAttribute('download')) return;
                if (e.metaKey || e.ctrlKey || e.shiftKey || e.button !== 0) return;
                try {
                    const url = new URL(href, location.href);
                    if (url.origin !== location.origin) return;
                    if (url.pathname === location.pathname && url.search === location.search) return;
                } catch { return; }
                e.preventDefault();
                pt.classList.add('in');
                setTimeout(() => { window.location.href = href; }, 580);
            });
        }

        // Stagger reveals — auto-assign delay to siblings in grids marked stagger
        document.querySelectorAll('[data-stagger]').forEach(parent => {
            const step = parseFloat(parent.dataset.stagger || '80'); // ms
            Array.from(parent.children).forEach((child, i) => {
                child.classList.add('reveal');
                child.style.transitionDelay = (i * step) + 'ms';
                io.observe(child);
            });
        });

        // Observe additional reveal variants
        document.querySelectorAll('.reveal-left, .reveal-right, .reveal-scale').forEach(el => io.observe(el));

        // ============================
        // LENIS SMOOTH SCROLL (Awwwards SOTY-grade momentum)
        // ============================
        (() => {
            if (reduceMotion) return;
            if (typeof Lenis === 'undefined') return;
            const lenis = new Lenis({
                duration: 1.2,
                easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
                smoothWheel: true,
                wheelMultiplier: 1,
                touchMultiplier: 1.5,
            });
            function raf(time) { lenis.raf(time); requestAnimationFrame(raf); }
            requestAnimationFrame(raf);
            // Expose so other code (back-to-top) can use it
            window.__lenis = lenis;
            // Override back-to-top to use Lenis
            const btt = document.getElementById('backToTop');
            if (btt) {
                btt.replaceWith(btt.cloneNode(true));
                document.getElementById('backToTop').addEventListener('click', () => lenis.scrollTo(0, { duration: 1.5 }));
            }
        })();

        // ============================
        // CURSOR TRAIL — 8 gold dots fading behind cursor (comet effect)
        // ============================
        (() => {
            if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;

            const dots = document.querySelectorAll('.trail-dot');
            if (dots.length === 0) return;

            document.documentElement.classList.add('has-trail-cursor');

            // Start offscreen so dots don't flash at center before first mousemove
            let mx = -200, my = -200;
            let hasMoved = false;
            const positions = Array.from(dots).map(() => ({ x: -200, y: -200 }));

            window.addEventListener('mousemove', (e) => {
                mx = e.clientX; my = e.clientY;
                if (!hasMoved) {
                    hasMoved = true;
                    // Snap all dots to cursor on first move to avoid trail from offscreen
                    positions.forEach(p => { p.x = mx; p.y = my; });
                }
            }, { passive: true });

            // Click pulse — briefly scale up dots
            window.addEventListener('mousedown', () => {
                dots.forEach((d, i) => {
                    d.style.transition = 'transform .25s cubic-bezier(.2,.8,.2,1)';
                    d.style.transform = `translate(${positions[i].x}px, ${positions[i].y}px) translate(-50%, -50%) scale(2)`;
                });
            });
            window.addEventListener('mouseup', () => {
                dots.forEach((d) => { d.style.transition = ''; });
            });

            // Hide trail when cursor leaves window
            document.addEventListener('mouseleave', () => dots.forEach(d => d.style.opacity = '0'));
            document.addEventListener('mouseenter', () => {
                dots.forEach(d => d.style.removeProperty('opacity'));
            });

            // Animation loop — first dot follows cursor fast, each subsequent dot follows the previous with lerp
            function trailLoop() {
                if (!hasMoved) { requestAnimationFrame(trailLoop); return; }
                let prevX = mx, prevY = my;
                for (let i = 0; i < dots.length; i++) {
                    const speed = 0.48 - i * 0.04;
                    positions[i].x += (prevX - positions[i].x) * speed;
                    positions[i].y += (prevY - positions[i].y) * speed;
                    dots[i].style.transform = `translate(${positions[i].x.toFixed(1)}px, ${positions[i].y.toFixed(1)}px) translate(-50%, -50%)`;
                    prevX = positions[i].x;
                    prevY = positions[i].y;
                }
                requestAnimationFrame(trailLoop);
            }
            requestAnimationFrame(trailLoop);
        })();

        // ============================
        // TEXT SCRAMBLE — decode effect on section titles
        // ============================
        (() => {
            if (reduceMotion) return;
            const chars = '!<>-_\\/[]{}—=+*^?#________';
            class Scramble {
                constructor(el) { this.el = el; this.original = el.textContent; this.queue = []; this.frame = 0; this.raf = null; }
                run() {
                    const txt = this.original;
                    this.queue = [];
                    for (let i = 0; i < txt.length; i++) {
                        const from = ' ';
                        const to = txt[i];
                        const start = Math.floor(Math.random() * 20);
                        const end = start + Math.floor(Math.random() * 25) + 10;
                        this.queue.push({ from, to, start, end, char: '' });
                    }
                    cancelAnimationFrame(this.raf);
                    this.frame = 0;
                    this.tick();
                    return new Promise(res => this._done = res);
                }
                tick() {
                    let out = '', done = 0;
                    for (let i = 0; i < this.queue.length; i++) {
                        let { from, to, start, end, char } = this.queue[i];
                        if (this.frame >= end) { done++; out += to; }
                        else if (this.frame >= start) {
                            if (!char || Math.random() < 0.28) { char = chars[Math.floor(Math.random() * chars.length)]; this.queue[i].char = char; }
                            out += `<span style="opacity:.55;color:var(--d-gold);">${char}</span>`;
                        } else out += from;
                    }
                    this.el.innerHTML = out;
                    if (done < this.queue.length) {
                        this.raf = requestAnimationFrame(() => { this.frame++; this.tick(); });
                    } else if (this._done) { this.el.textContent = this.original; this._done(); }
                }
            }
            // Apply to text within .dx-title that doesn't have child elements (skip ones with .grad span)
            const scramIO = new IntersectionObserver(entries => {
                entries.forEach(e => {
                    if (!e.isIntersecting) return;
                    const el = e.target;
                    // Find text nodes / simple spans to scramble
                    // Only run on first text node before .grad to keep gradient intact
                    const firstText = Array.from(el.childNodes).find(n => n.nodeType === 3 && n.textContent.trim());
                    const gradSpan = el.querySelector('.grad');
                    if (firstText && gradSpan && firstText.textContent.trim().length > 0) {
                        const wrap = document.createElement('span');
                        wrap.textContent = firstText.textContent;
                        wrap.className = 'text-scramble';
                        firstText.replaceWith(wrap);
                        new Scramble(wrap).run();
                        if (gradSpan && gradSpan.textContent.trim().length > 0 && !gradSpan.dataset.scrambled) {
                            gradSpan.dataset.scrambled = '1';
                            setTimeout(() => new Scramble(gradSpan).run(), 250);
                        }
                    }
                    scramIO.unobserve(el);
                });
            }, { threshold: .5 });
            document.querySelectorAll('.dx-title').forEach(el => scramIO.observe(el));
        })();

        // (img-reveal observer removed — was hiding leader images when not fired reliably)

        // ============================
        // SITE LOADER — hide when ready
        // ============================
        (() => {
            const loader = document.getElementById('siteLoader');
            if (!loader) return;
            const minDuration = reduceMotion ? 0 : 1400; // show min 1.4s for cinematic feel
            const startTime = performance.now();
            const hideLoader = () => {
                const elapsed = performance.now() - startTime;
                const wait = Math.max(0, minDuration - elapsed);
                setTimeout(() => {
                    loader.classList.add('hidden');
                    setTimeout(() => loader.remove(), 800);
                }, wait);
            };
            if (document.readyState === 'complete') hideLoader();
            else window.addEventListener('load', hideLoader);
            // Failsafe: hide after 5s even if load fires late
            setTimeout(() => loader.classList.add('hidden'), 5000);
        })();

        // ============================
        // TEXT REVEAL — wrap words and observe
        // ============================
        (() => {
            const targets = document.querySelectorAll('.section-title, .hero-headline, .text-reveal-auto');
            const wordWrapper = (el) => {
                if (el.dataset.revealed) return;
                el.dataset.revealed = '1';
                el.classList.add('text-reveal');
                // Walk only direct text nodes + preserve children (links, spans)
                const frag = document.createDocumentFragment();
                el.childNodes.forEach(node => {
                    if (node.nodeType === 3) {
                        const words = node.textContent.split(/(\s+)/);
                        words.forEach(w => {
                            if (/^\s+$/.test(w)) {
                                frag.appendChild(document.createTextNode(w));
                            } else if (w.length > 0) {
                                const span = document.createElement('span');
                                span.textContent = w;
                                frag.appendChild(span);
                            }
                        });
                    } else {
                        const wrap = document.createElement('span');
                        wrap.appendChild(node.cloneNode(true));
                        frag.appendChild(wrap);
                    }
                });
                el.innerHTML = '';
                el.appendChild(frag);
            };
            const revealIO = new IntersectionObserver(entries => {
                entries.forEach(e => {
                    if (e.isIntersecting) {
                        e.target.classList.add('in');
                        revealIO.unobserve(e.target);
                    }
                });
            }, { threshold: .25, rootMargin: '0px 0px -8% 0px' });
            targets.forEach(el => {
                if (el.children.length === 0 || el.textContent.length < 80) {
                    try { wordWrapper(el); revealIO.observe(el); } catch (err) {}
                }
            });
        })();


        // ============================
        // FLOATING PARTICLES (gold dust)
        // ============================
        (() => {
            if (reduceMotion) return;
            const wrap = document.getElementById('bgParticles');
            if (!wrap) return;
            const count = window.innerWidth < 768 ? 14 : 28;
            for (let i = 0; i < count; i++) {
                const p = document.createElement('span');
                p.className = 'bg-particle';
                const size = (Math.random() * 2 + 1).toFixed(1);
                p.style.width = size + 'px';
                p.style.height = size + 'px';
                p.style.left = (Math.random() * 100) + '%';
                p.style.animationDuration = (Math.random() * 20 + 18) + 's';
                p.style.animationDelay = (-Math.random() * 30) + 's';
                p.style.opacity = (Math.random() * 0.6 + 0.3).toFixed(2);
                wrap.appendChild(p);
            }
        })();
