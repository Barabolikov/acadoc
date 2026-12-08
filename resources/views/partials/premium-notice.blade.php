<style>
    html {
        scrollbar-width: none;
        -ms-overflow-style: none;
    }

    html::-webkit-scrollbar {
        display: none;
    }

    #premium-session-notice {
        --notice-edge: clamp(1.75rem, 2.4vw, 2.8rem);
        position: fixed;
        top: 4.75rem;
        right: var(--notice-edge);
        left: auto;
        z-index: 80;
        width: min(22rem, calc(100vw - 2 * var(--notice-edge)));
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transform: translate3d(0, -0.75rem, 0);
        transition: transform 1600ms ease, visibility 0s linear 1600ms;
    }

    #premium-session-notice::before {
        content: '';
        position: absolute;
        inset: 0;
        z-index: -1;
        opacity: 0;
        border-radius: 0.75rem;
        border: 1px solid rgba(252, 211, 77, 0.40);
        background: linear-gradient(135deg, rgba(12, 10, 9, 0.80), rgba(69, 26, 3, 0.75), rgba(67, 20, 7, 0.80));
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.50), inset 0 0 0 1px rgba(255, 255, 255, 0.10);
        backdrop-filter: blur(24px);
        transition: opacity 1000ms ease;
    }

    #premium-session-notice .premium-notice-content {
        position: relative;
        z-index: 1;
        opacity: 0;
        background: transparent;
        transition: opacity 900ms ease 700ms;
    }

    #premium-session-notice.is-visible {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
        transform: translate3d(0, 0, 0);
        transition: transform 1600ms ease, visibility 0s;
    }

    #premium-session-notice.is-visible::before {
        opacity: 1;
    }

    #premium-session-notice.is-visible .premium-notice-content {
        opacity: 1;
    }

    @media (prefers-reduced-motion: reduce) {

        #premium-session-notice,
        #premium-session-notice.is-visible {
            transition: none;
        }
    }
</style>

<aside id="premium-session-notice" aria-label="Переваги Premium" aria-hidden="true">
    <div class="premium-notice-content overflow-hidden rounded-xl p-4 text-amber-50 ring-1 ring-inset ring-white/10">
        <div class="-mx-4 -mt-4 mb-4 flex items-center gap-2 border-b border-amber-200/15 bg-amber-200/10 px-4 py-3">
            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br from-yellow-300 to-orange-500 text-orange-950 shadow-md shadow-orange-950/30" aria-hidden="true">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l2.2 5.2 5.6.5-4.3 3.6 1.3 5.5L12 15l-4.8 2.8 1.3-5.5-4.3-3.6 5.6-.5L12 3z" />
                </svg>
            </span>
            <span class="mr-auto text-sm font-black uppercase tracking-normal text-yellow-100 drop-shadow-sm">Premium-акаунт</span>
            <button id="premium-session-notice-close" type="button" aria-label="Закрити повідомлення" class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-amber-100/70 transition hover:bg-white/10 hover:text-white focus:outline-none focus:ring-2 focus:ring-yellow-300">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>
        </div>

        <h2 class="mt-4 text-base font-black leading-tight text-white">Знайдіть помилки до здачі</h2>
        <div class="mt-3 rounded-lg border border-amber-300/20 bg-amber-200/10 px-3 py-2 text-sm leading-tight">
            <div class="flex items-center justify-between gap-3">
                <span class="text-amber-100/75">Перевірка</span>
                <span class="font-extrabold text-yellow-200">Безлімітно</span>
            </div>
            <div class="mt-1 flex items-center justify-between gap-3">
                <span class="text-amber-100/75">Оформлення</span>
                <span class="font-extrabold text-yellow-200">Автоматично</span>
            </div>
        </div>

        @unless (\App\Models\Payment::paymentsEnabled())
        <p class="mt-2 text-xs leading-relaxed text-amber-100/70">Доступ до Premium надає адміністратор.</p>
        @endunless

        <a href="{{ route('premium') }}" class="mt-3 flex min-h-10 items-center justify-center gap-2 rounded-lg bg-gradient-to-r from-yellow-300 to-amber-400 px-3 py-2 text-sm font-black text-orange-950 shadow-md shadow-orange-950/30 transition hover:from-yellow-200 hover:to-amber-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
            Перейти
            <span aria-hidden="true">&rarr;</span>
        </a>
    </div>
</aside>

<script>
    (() => {
        const notice = document.getElementById('premium-session-notice');
        const closeButton = document.getElementById('premium-session-notice-close');

        if (!notice || !closeButton) return;

        closeButton.addEventListener('click', () => {
            notice.classList.remove('is-visible');
            notice.setAttribute('aria-hidden', 'true');
        });

        window.setTimeout(() => {
            notice.classList.add('is-visible');
            notice.setAttribute('aria-hidden', 'false');
        }, 5000);
    })();
</script>