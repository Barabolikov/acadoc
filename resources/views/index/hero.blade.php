<style>
    .acadoc-landing {
        background: linear-gradient(180deg, #091625 0%, #0d1d32 48%, #081321 100%);
    }

    .acadoc-free-shimmer,
    .acadoc-free-subtitle {
        color: transparent;
        -webkit-background-clip: text;
        background-clip: text;
        background-image:
            linear-gradient(110deg, #e3f2ff 0%, #88c4ff 48%, #edf6ff 100%);
        background-size: 100% 100%;
        -webkit-text-fill-color: transparent;
        text-shadow: none;
    }

    .acadoc-free-subtitle {
        background-image: linear-gradient(110deg, #dbeafe 0%, #7db8f2 50%, #eff6ff 100%);
    }

    .acadoc-index-hero {
        background:
            linear-gradient(rgba(8, 24, 48, 0.56), rgba(8, 24, 48, 0.72)),
            radial-gradient(ellipse 68% 48% at 24% 38%, rgba(96, 165, 250, 0.20), transparent 66%),
            radial-gradient(ellipse 62% 46% at 78% 78%, rgba(59, 130, 246, 0.14), transparent 68%),
            url('/photo/1.jpg') center / cover no-repeat;
        height: calc(100vh - 3.5rem);
        height: calc(100svh - 3.5rem);
        height: calc(100dvh - 3.5rem);
        min-height: 0;
        display: flex;
        align-items: center;
    }

    .acadoc-hero-inner {
        width: 100%;
        padding-block: clamp(1rem, 4vh, 2.5rem);
    }

    .acadoc-hero-grid {
        grid-template-columns: minmax(0, 1fr);
    }

    .acadoc-hero-grid--solo #acadocHeroLeft {
        margin-inline: auto;
    }

    @media (min-width: 1100px) and (min-height: 680px) {
        .acadoc-hero-grid {
            grid-template-columns: minmax(0, 1.12fr) minmax(0, 0.88fr);
        }
    }

    @media (max-height: 680px) {
        .acadoc-hero-inner {
            padding-block: 0.75rem;
        }

        #acadocHeroLeft h1 {
            margin-bottom: 0.75rem;
        }

        #acadocHeroLeft [data-stage="body"]>p {
            margin-bottom: 0.75rem;
        }

        #acadocHeroLeft [data-stage="body"] button,
        #acadocHeroLeft [data-stage="body"]>div>a:first-of-type {
            height: 4.5rem;
        }
    }

    @media (max-height: 560px) {
        #acadocHeroLeft>.w-full.flex.flex-col {
            display: none;
        }

        #acadocHeroLeft [data-stage="body"] button,
        #acadocHeroLeft [data-stage="body"]>div>a:first-of-type {
            height: 3.75rem;
        }
    }

    @media (max-height: 430px) {
        .acadoc-hero-inner {
            padding-block: 0;
        }

        #acadocHeroLeft h1 {
            margin-bottom: 0.5rem;
            font-size: 1.25rem;
            line-height: 1.15;
        }

        #acadocHeroLeft [data-stage="body"]>p {
            margin-bottom: 0.5rem;
            font-size: 0.75rem;
            line-height: 1.25;
        }

        #acadocHeroLeft [data-stage="body"]>div {
            gap: 0.375rem;
            margin-bottom: 0.5rem;
        }

        #acadocHeroLeft [data-stage="body"] button,
        #acadocHeroLeft [data-stage="body"]>div>a:first-of-type {
            height: 3rem;
        }

        #acadocHeroLeft [data-stage="body"] button svg,
        #acadocHeroLeft [data-stage="body"]>div>a:first-of-type svg {
            width: 1.5rem;
            height: 1.5rem;
        }
    }

    .acadoc-reveal-title,
    .acadoc-reveal-text,
    .acadoc-reveal-chips {
        will-change: transform, opacity;
    }

    @media (prefers-reduced-motion: reduce) {

        .acadoc-reveal-title,
        .acadoc-reveal-text,
        .acadoc-reveal-chips {
            opacity: 1 !important;
            transform: none !important;
            transition: none !important;
        }
    }
</style>

{{-- ГОЛОВНИЙ БЛОК --}}
<section class="relative overflow-hidden acadoc-index-hero">
    <div class="acadoc-hero-inner relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="acadoc-hero-grid grid gap-7 items-center" :class="{ 'acadoc-hero-grid--solo': !previewAvailable }" x-data="{
            previewAvailable: false,
            init() {
                const breakpoint = window.matchMedia('(min-width: 1100px) and (min-height: 680px)');
                this.previewAvailable = breakpoint.matches;
                breakpoint.addEventListener('change', (event) => this.previewAvailable = event.matches);
            }
        }">
            <div id="acadocHeroLeft" class="w-full max-w-lg flex flex-col items-start justify-center">
                <h1 data-stage="title" class="w-full mb-5 text-left text-2xl sm:text-3xl lg:text-4xl font-extrabold uppercase tracking-wide leading-snug">
                    <span class="acadoc-free-shimmer block">Нормоконтроль робіт</span>
                    <span class="acadoc-free-subtitle block mt-1">- безкоштовно</span>
                </h1>

                <div data-stage="body" class="w-full">
                    <p class="w-full text-sm sm:text-base text-slate-300 text-left leading-relaxed mb-4">
                        Автоматична перевірка курсових, дипломних і звітів з практики на відповідність
                        <u class="font-semibold text-white/90 decoration-sky-200/70 underline-offset-4">ДСТУ 3008:2015</u>
                        та стандартам
                        <u class="font-semibold text-white/90 decoration-sky-200/70 underline-offset-4">ЄСКД</u>.
                        Завантажте .docx і за кілька секунд отримайте список помилок із точним місцем у тексті.
                    </p>

                    <div class="w-full grid grid-cols-1 gap-2.5 mb-4">
                        @guest
                        <button @click="isRegisterOpen = true" class="w-full h-[96px] justify-self-start inline-flex flex-col items-center justify-center gap-2 bg-sky-400/15 backdrop-blur-md text-white px-4 rounded-xl font-bold hover:bg-sky-400/25 border border-sky-300/40 shadow-lg shadow-sky-950/20 transition transform hover:-translate-y-0.5 whitespace-nowrap">
                            <svg class="w-9 h-9 shrink-0 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M16 8l-4-4-4 4M12 4v12" />
                            </svg>
                            <span class="text-sm leading-tight font-semibold text-white/90">Зареєструватися й перевірити</span>
                        </button>
                        @else
                        <a href="{{ route('norm-control.index') }}" class="w-full h-[96px] justify-self-start inline-flex flex-col items-center justify-center gap-2 bg-sky-400/15 backdrop-blur-md text-white px-4 rounded-xl font-bold hover:bg-sky-400/25 border border-sky-300/40 shadow-lg shadow-sky-950/20 transition transform hover:-translate-y-0.5 whitespace-nowrap">
                            <svg class="w-9 h-9 shrink-0 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M16 8l-4-4-4 4M12 4v12" />
                            </svg>
                            <span class="text-sm leading-tight font-semibold text-white/90">Завантажити роботу</span>
                        </a>
                        @endguest

                        <a href="#checks" class="w-full h-9 justify-self-start inline-flex items-center justify-center px-4 rounded-xl text-sm font-bold text-white bg-white/15 backdrop-blur-md border border-white/25 hover:bg-white/25 transition whitespace-nowrap">
                            Що перевіряється
                        </a>
                    </div>
                </div>

                <div class="w-full flex flex-col gap-2">
                    @foreach (array_chunk(['Поля та формат', 'Шрифт і інтервали', 'Заголовки', 'Структура', 'Підписи', 'Звіт .docx'], 3) as $badges)
                    <div class="w-full grid grid-cols-3 gap-2">
                        @foreach ($badges as $badge)
                        <span class="w-full inline-flex items-center justify-center gap-1 bg-white/15 backdrop-blur-md border border-white/25 text-white text-[11px] leading-[11px] font-medium px-2 py-[7px] rounded-full whitespace-nowrap truncate">
                            <svg class="w-3 h-3 text-sky-300 shrink-0" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span class="truncate">{{ $badge }}</span>
                        </span>
                        @endforeach
                    </div>
                    @endforeach
                </div>
            </div>

            @include('index.hero-card')
        </div>

    </div>
</section>

{{-- ПЕРЕВАГИ --}}
<section class="border-y border-white/10 bg-slate-950/25 backdrop-blur-md">
    @include('index.benefits')
</section>