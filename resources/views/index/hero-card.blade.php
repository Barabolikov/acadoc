<style>
    .acadoc-hero-card {
        transform: rotateY(0deg) rotateX(0deg) rotateZ(0deg);
        transform-style: preserve-3d;
    }

    @media (prefers-reduced-motion: reduce) {
        .acadoc-hero-card {
            transform: none !important;
            will-change: auto !important;
        }
    }
</style>

<template x-if="previewAvailable">
    <div class="relative flex justify-center py-2" style="perspective: 950px;">
        <div id="acadocHeroCard" class="acadoc-hero-card relative overflow-hidden w-full max-w-sm min-h-[450px] sm:min-h-[480px] flex flex-col justify-between bg-gradient-to-b from-sky-400/20 via-blue-500/15 to-slate-900/45 rounded-2xl border border-sky-200/40 shadow-xl shadow-blue-950/25 p-5 text-white">
            <div class="pointer-events-none absolute inset-0 rounded-2xl ring-1 ring-inset ring-white/20"></div>

            <!-- Верхня частина картки -->
            <div class="relative z-10">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <span class="text-[10px] font-extrabold uppercase tracking-widest text-sky-100 bg-blue-400/15 border border-sky-200/35 px-2.5 py-0.5 rounded-lg">
                        Картка перевірки · ДСТУ
                    </span>
                    <span id="acadocHeroRemarksBadge" class="text-[11px] font-bold px-2.5 py-0.5 rounded-lg bg-amber-400/20 text-amber-200 border border-amber-300/35">
                        5 зауважень
                    </span>
                </div>

                <div class="flex items-center gap-3 pb-3 border-b border-sky-100/20">
                    <div class="w-10 h-10 shrink-0 rounded-xl bg-blue-400/15 text-sky-100 flex items-center justify-center border border-sky-200/35">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.6a1 1 0 01.7.3l5.4 5.4a1 1 0 01.3.7V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p id="acadocHeroFilename" class="font-bold text-sm text-white truncate">Курсова_робота_Іваненко.docx</p>
                        <p class="text-xs text-sky-100/75">Звіт нормоконтролю · .docx</p>
                    </div>
                </div>
            </div>

            <!-- Нижня частина: спершу зауваження, нижче — метрики та статус -->
            <div class="relative z-10 mt-auto pt-10 space-y-3">
                <div class="space-y-1.5 text-xs">
                    <div class="flex items-center justify-between gap-2 px-3 py-2 rounded-xl bg-white/10 hover:bg-white/15 transition border border-sky-200/25">
                        <span class="font-semibold text-white truncate">Ліве поле: 25 мм (треба 30 мм)</span>
                        <span class="shrink-0 text-[10px] uppercase font-bold text-rose-300">Поле</span>
                    </div>
                    <div class="flex items-center justify-between gap-2 px-3 py-2 rounded-xl bg-white/10 hover:bg-white/15 transition border border-sky-200/25">
                        <span class="font-semibold text-white truncate">Інтервал не 1,5 · РОЗДІЛ 1</span>
                        <span class="shrink-0 text-[10px] uppercase font-bold text-amber-200">Текст</span>
                    </div>
                    <div class="flex items-center justify-between gap-2 px-3 py-2 rounded-xl bg-white/10 hover:bg-white/15 transition border border-sky-200/25">
                        <span class="font-semibold text-white truncate">«Рис. 3» → пишіть «Рисунок»</span>
                        <span class="shrink-0 text-[10px] uppercase font-bold text-sky-200">Підпис</span>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-2 text-center">
                    <div class="bg-white/10 border border-sky-200/25 rounded-xl px-2 py-2">
                        <p class="text-[10px] uppercase tracking-wider text-sky-100/75 font-semibold">Абзаців</p>
                        <p id="acadocHeroParagraphs" class="text-base font-black text-white mt-0.5">318</p>
                    </div>
                    <div class="bg-white/10 border border-sky-200/25 rounded-xl px-2 py-2">
                        <p class="text-[10px] uppercase tracking-wider text-sky-100/75 font-semibold">Таблиць</p>
                        <p id="acadocHeroTables" class="text-base font-black text-sky-200 mt-0.5">6</p>
                    </div>
                    <div class="bg-white/10 border border-sky-200/25 rounded-xl px-2 py-2">
                        <p class="text-[10px] uppercase tracking-wider text-sky-100/75 font-semibold">Рисунків</p>
                        <p id="acadocHeroFigures" class="text-base font-black text-amber-200 mt-0.5">11</p>
                    </div>
                </div>

                <div class="pt-2.5 border-t border-sky-100/20 flex items-center justify-between text-xs">
                    <span class="inline-flex items-center gap-1.5 text-emerald-300 font-bold">
                        <span class="w-2 h-2 rounded-full bg-emerald-300"></span>
                        Структура правильна
                    </span>
                    <span class="text-sky-200 font-bold">Звіт .docx ↓</span>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    (() => {
        const initializeCard = () => {
            const card = document.getElementById('acadocHeroCard');
            if (!card) return;

            if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                return;
            }

            if (window.matchMedia && window.matchMedia('(pointer: coarse)').matches) {
                return;
            }

            const maxTiltY = 14.0;
            const maxTiltX = 11.0;
            const maxTiltZ = 1.2;

            let controlPoints = [];

            let pointerX = null;
            let pointerY = null;
            let hasPointerInViewport = false;
            let isCardVisible = true;
            let isHiddenTab = document.hidden;

            let vw = window.innerWidth || document.documentElement.clientWidth;
            let vh = window.innerHeight || document.documentElement.clientHeight;
            let zoneLeft = 0;
            let zoneRight = vw;
            let zoneTop = 0;
            let zoneBottom = vh;
            let centerX = vw * 0.5;
            let centerY = vh * 0.5;
            let denomX = 1;
            let denomY = 1;

            let curX = 0;
            let curY = 0;
            let curZ = 0;
            let lastAppliedX = 0;
            let lastAppliedY = 0;
            let lastAppliedZ = 0;
            let targetX = 0;
            let targetY = 0;
            let targetZ = 0;

            let isCompositorPromoted = false;
            let rafId = null;
            let lastNow = performance.now();
            let lastRender = 0;
            let slowFrames = 0;
            let guardDisabled = false;

            const syncGeometry = () => {
                vw = window.innerWidth || document.documentElement.clientWidth;
                vh = window.innerHeight || document.documentElement.clientHeight;
                const rect = card.getBoundingClientRect();

                centerX = rect.left + rect.width * 0.5;
                centerY = rect.top + rect.height * 0.5;

                zoneLeft = Math.max(0, rect.left - 250);
                zoneRight = vw - 50;
                zoneTop = Math.max(0, rect.top - 250);
                zoneBottom = Math.min(vh, rect.bottom + 250);

                controlPoints = [];
                const directions = [
                    [-1, 0],
                    [1, 0],
                    [0, -1],
                    [0, 1],
                    [-1, -1],
                    [1, -1],
                    [1, 1],
                    [-1, 1],
                    [0, 0]
                ];

                for (const distance of [0.35, 0.70, 1.10]) {
                    for (const [dx, dy] of directions) {
                        const magnitude = Math.hypot(dx, dy) || 1;
                        const nx = dx / magnitude;
                        const ny = dy / magnitude;
                        const px = centerX + nx * rect.width * 0.5 * distance;
                        const py = centerY + ny * rect.height * 0.5 * distance;
                        controlPoints.push({
                            x: px,
                            y: py,
                            tiltY: nx * maxTiltY * distance,
                            tiltX: -ny * maxTiltX * distance,
                            tiltZ: nx * ny * maxTiltZ * distance,
                        });
                    }
                }
            };

            const setCompositorActive = (active) => {
                if (active === isCompositorPromoted) return;
                isCompositorPromoted = active;
                card.style.willChange = active ? 'transform' : 'auto';
            };

            const applyTransformIfChanged = (force = false) => {
                if (
                    !force &&
                    Math.abs(curX - lastAppliedX) < 0.05 &&
                    Math.abs(curY - lastAppliedY) < 0.05 &&
                    Math.abs(curZ - lastAppliedZ) < 0.05
                ) {
                    return;
                }
                lastAppliedX = curX;
                lastAppliedY = curY;
                lastAppliedZ = curZ;
                card.style.transform =
                    `rotateY(${curY.toFixed(2)}deg) rotateX(${curX.toFixed(2)}deg) rotateZ(${curZ.toFixed(2)}deg)`;
            };

            const isInVisibleZone = () => {
                if (!isCardVisible || !hasPointerInViewport || pointerX === null || pointerY === null) {
                    return false;
                }
                return (
                    pointerX >= zoneLeft &&
                    pointerX <= zoneRight &&
                    pointerY >= zoneTop &&
                    pointerY <= zoneBottom
                );
            };

            const updateTargets = () => {
                if (!isInVisibleZone()) {
                    targetX = 0;
                    targetY = 0;
                    targetZ = 0;
                    return;
                }

                let weightedY = 0;
                let weightedX = 0;
                let weightedZ = 0;
                let weightSum = 0;

                for (const point of controlPoints) {
                    const distance = Math.hypot(pointerX - point.x, pointerY - point.y);
                    const weight = 1 / Math.pow(Math.max(distance, 12), 1.65);
                    weightedY += point.tiltY * weight;
                    weightedX += point.tiltX * weight;
                    weightedZ += point.tiltZ * weight;
                    weightSum += weight;
                }

                targetY = weightedY / weightSum;
                targetX = weightedX / weightSum;
                targetZ = weightedZ / weightSum;
            };

            const tick = (now) => {
                rafId = null;
                if (guardDisabled || isHiddenTab) {
                    setCompositorActive(false);
                    return;
                }

                const rawDt = now - lastNow;
                lastNow = now;

                if (rawDt > 130) {
                    slowFrames++;
                    if (slowFrames >= 3) {
                        guardDisabled = true;
                        curX = 0;
                        curY = 0;
                        curZ = 0;
                        applyTransformIfChanged(true);
                        setCompositorActive(false);
                        return;
                    }
                } else {
                    slowFrames = 0;
                }

                if (now - lastRender < 42) {
                    rafId = requestAnimationFrame(tick);
                    return;
                }

                const dtSec = Math.min(rawDt, 60) / 1000;
                lastRender = now;

                updateTargets();

                const factor = 1 - Math.exp(-14.0 * dtSec);
                curX += (targetX - curX) * factor;
                curY += (targetY - curY) * factor;
                curZ += (targetZ - curZ) * factor;

                if (Math.abs(targetX - curX) < 0.02) curX = targetX;
                if (Math.abs(targetY - curY) < 0.02) curY = targetY;
                if (Math.abs(targetZ - curZ) < 0.02) curZ = targetZ;

                applyTransformIfChanged(false);

                const stillMoving =
                    Math.abs(targetX - curX) > 0.02 ||
                    Math.abs(targetY - curY) > 0.02 ||
                    Math.abs(targetZ - curZ) > 0.02;

                if (stillMoving || isInVisibleZone()) {
                    setCompositorActive(true);
                    rafId = requestAnimationFrame(tick);
                } else {
                    setCompositorActive(false);
                }
            };

            const ensureRunning = () => {
                if (!guardDisabled && !isHiddenTab && isCardVisible && rafId === null) {
                    syncGeometry();
                    updateTargets();
                    const needsMove =
                        isInVisibleZone() ||
                        Math.abs(targetX - curX) > 0.02 ||
                        Math.abs(targetY - curY) > 0.02 ||
                        Math.abs(targetZ - curZ) > 0.02;
                    if (needsMove) {
                        lastNow = performance.now();
                        setCompositorActive(true);
                        rafId = requestAnimationFrame(tick);
                    }
                }
            };

            window.addEventListener('pointermove', (e) => {
                if (e.clientX < 0 || e.clientY < 0 || e.clientX > vw || e.clientY > vh) {
                    hasPointerInViewport = false;
                } else {
                    pointerX = e.clientX;
                    pointerY = e.clientY;
                    hasPointerInViewport = true;
                }
                ensureRunning();
            }, {
                passive: true
            });

            document.addEventListener('mouseleave', () => {
                hasPointerInViewport = false;
                ensureRunning();
            });

            window.addEventListener('scroll', () => {
                syncGeometry();
                ensureRunning();
            }, {
                passive: true
            });

            window.addEventListener('resize', () => {
                syncGeometry();
                ensureRunning();
            }, {
                passive: true
            });

            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries) => {
                    isCardVisible = entries.some((entry) => entry.isIntersecting);
                    if (!isCardVisible) {
                        targetX = 0;
                        targetY = 0;
                        targetZ = 0;
                        curX = 0;
                        curY = 0;
                        curZ = 0;
                        applyTransformIfChanged(true);
                        setCompositorActive(false);
                        if (rafId !== null) {
                            cancelAnimationFrame(rafId);
                            rafId = null;
                        }
                    } else {
                        syncGeometry();
                        ensureRunning();
                    }
                }, {
                    threshold: 0.01
                });
                observer.observe(card);
            }

            document.addEventListener('visibilitychange', () => {
                isHiddenTab = document.hidden;
                if (isHiddenTab) {
                    setCompositorActive(false);
                    if (rafId !== null) {
                        cancelAnimationFrame(rafId);
                        rafId = null;
                    }
                } else {
                    syncGeometry();
                    ensureRunning();
                }
            });

            const randomFrom = (items) => items[Math.floor(Math.random() * items.length)];
            const randomInt = (min, max) => Math.floor(Math.random() * (max - min + 1)) + min;

            const heroNames = [
                'Іваненко', 'Петренко', 'Коваленко', 'Бондаренко', 'Шевченко',
                'Мельник', 'Ткаченко', 'Кравченко', 'Олійник', 'Поліщук'
            ];

            const heroFilename = document.getElementById('acadocHeroFilename');
            const heroRemarks = document.getElementById('acadocHeroRemarksBadge');
            const heroParagraphs = document.getElementById('acadocHeroParagraphs');
            const heroTables = document.getElementById('acadocHeroTables');
            const heroFigures = document.getElementById('acadocHeroFigures');

            if (heroFilename) heroFilename.textContent = `Курсова_робота_${randomFrom(heroNames)}.docx`;
            if (heroRemarks) heroRemarks.textContent = `${randomInt(3, 9)} зауважень`;
            if (heroParagraphs) heroParagraphs.textContent = randomInt(180, 420);
            if (heroTables) heroTables.textContent = randomInt(2, 10);
            if (heroFigures) heroFigures.textContent = randomInt(5, 18);

            syncGeometry();
        };

        const grid = document.querySelector('.acadoc-hero-grid');
        if (!grid) return;

        const initializedCards = new WeakSet();
        const initializeMountedCard = () => {
            const card = document.getElementById('acadocHeroCard');
            if (!card || initializedCards.has(card)) return;
            initializedCards.add(card);
            initializeCard();
        };

        const observer = new MutationObserver(initializeMountedCard);
        observer.observe(grid, {
            childList: true,
            subtree: true
        });
        initializeMountedCard();
    })();
</script>