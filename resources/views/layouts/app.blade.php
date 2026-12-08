<!DOCTYPE html>
<html lang="uk">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Acadoc | LMS')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontSize: {
                        xs: ['0.8125rem', {
                            lineHeight: '1.125rem'
                        }],
                        sm: ['0.9375rem', {
                            lineHeight: '1.375rem'
                        }],
                        base: ['1.0625rem', {
                            lineHeight: '1.625rem'
                        }],
                        lg: ['1.1875rem', {
                            lineHeight: '1.75rem'
                        }],
                    },
                },
            },
        };
    </script>
    <style>
        @media (max-width: 380px) {
            header.acadoc-floating-nav {
                padding-inline: 8px !important;
            }

            .acadoc-floating-nav-inner {
                gap: 8px;
                padding-inline: 8px !important;
            }

            .acadoc-floating-brand-wrap {
                gap: 4px !important;
            }

            .acadoc-floating-brand-wrap>div:first-child {
                width: 24px;
                height: 24px;
            }

            .acadoc-floating-brand {
                font-size: 1rem;
            }

            .acadoc-floating-actions {
                gap: 4px !important;
                font-size: 0.75rem;
            }

            .acadoc-floating-actions>button {
                padding-inline: 6px !important;
            }
        }
    </style>
    <!-- Підключаємо Alpine.js для магії спливаючих вікон -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Капча Cloudflare Turnstile: віджет малюємо, щойно форма стає видимою (у закритому вікні він не відмалюється) -->
    <script>
        window.onloadTurnstile = function() {
            const render = () => document.querySelectorAll('.turnstile-box:not([data-rendered])').forEach((el) => {
                if (el.offsetParent === null) return;
                turnstile.render(el, {
                    sitekey: el.dataset.sitekey,
                    language: 'uk'
                });
                el.dataset.rendered = '1';
            });
            render();
            setInterval(render, 400);
        };
    </script>
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit&onload=onloadTurnstile" async defer></script>
</head>

<body class="bg-gradient-to-b from-blue-950 via-blue-900 to-sky-700 text-black/80 text-base font-sans antialiased selection:bg-indigo-600 selection:text-white">
    <!-- Змінна isLoginOpen зберігає стан вікна: відкрите/закрите -->
    <!-- Якщо є помилки вводу, вікно автоматично залишиться відкритим після перезавантаження -->
    <div
        class="min-h-screen flex flex-col"
        x-data="{
        isLoginOpen: {{ $errors->login->any() ? 'true' : 'false' }},
        isRegisterOpen: {{ $errors->register->any() ? 'true' : 'false' }},
        targetSplit: 0,
        split: 0,
        topLift: 0,
        targetTopLift: 0,
        lastY: 0,
        rafId: null,
        computeTargets() {
            const y = Math.max(0, window.scrollY || window.pageYOffset || 0);
            const vh = Math.max(400, window.innerHeight || 800);
            const delta = y - this.lastY;

            // Плавний перехід верхньої панелі вгору за перші 120px скролу
            this.targetTopLift = Math.min(1, y / 120);

            if (y <= 12) {
                this.targetSplit = 0;
            } else if (delta < 0) {
                this.targetSplit = Math.min(1, this.targetSplit + Math.abs(delta) / (vh * 0.75));
            } else if (delta > 0) {
                this.targetSplit = Math.max(0, this.targetSplit - delta / (vh * 0.75));
            }

            this.lastY = y;
        },
        tick() {
            this.split += (this.targetSplit - this.split) * 0.24;
            if (Math.abs(this.targetSplit - this.split) < 0.0005) {
                this.split = this.targetSplit;
            }

            this.topLift += (this.targetTopLift - this.topLift) * 0.32;
            if (Math.abs(this.targetTopLift - this.topLift) < 0.0005) {
                this.topLift = this.targetTopLift;
            }

            const stillMoving =
                Math.abs(this.targetSplit - this.split) >= 0.0005 ||
                Math.abs(this.targetTopLift - this.topLift) >= 0.0005;

            if (stillMoving) {
                this.rafId = requestAnimationFrame(() => this.tick());
            } else {
                this.rafId = null;
            }
        },
        ensureHeaderAnimation() {
            if (this.rafId === null) {
                this.rafId = requestAnimationFrame(() => this.tick());
            }
        },
        initHeader() {
            this.lastY = Math.max(0, window.scrollY || window.pageYOffset || 0);
            this.targetTopLift = Math.min(1, this.lastY / 120);
            this.topLift = this.targetTopLift;
            window.addEventListener('scroll', () => {
                this.computeTargets();
                this.ensureHeaderAnimation();
            }, { passive: true });
            window.addEventListener('resize', () => {
                this.computeTargets();
                this.ensureHeaderAnimation();
            }, { passive: true });
        }
    }"
        x-init="initHeader()">

        <div
            class="fixed top-0 inset-x-0 z-[60] bg-blue-950/75 backdrop-blur-md border-b border-white/10"
            :style="`
            transform: translateY(${Math.round(-topLift * 110)}%);
            opacity: ${Math.max(0, Math.min(1, 1 - (topLift - 0.2) / 0.75)).toFixed(3)};
            pointer-events: ${topLift > 0.85 ? 'none' : 'auto'};
        `">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2.5 flex items-center justify-between">
                <div class="flex items-center gap-6 shrink-0">
                    <div class="flex items-center gap-2 shrink-0">
                        <div class="w-7 h-7 bg-indigo-600 rounded-md flex items-center justify-center text-white font-bold text-base shadow-sm">A</div>
                        <a href="/" class="text-xl font-black tracking-tight text-white hover:text-indigo-300 transition">Acadoc</a>
                    </div>

                    <nav class="hidden md:flex items-center gap-4 text-sm font-semibold text-neutral-200"
                        :style="`pointer-events: ${topLift > 0.3 ? 'none' : 'auto'};`">
                        <a href="/#checks" class="hover:text-indigo-300 transition whitespace-nowrap">Що перевіряємо</a>
                        <a href="/#how" class="hover:text-indigo-300 transition whitespace-nowrap">Як це працює</a>
                        <a href="/#faq" class="hover:text-indigo-300 transition whitespace-nowrap">FAQ</a>
                        <a href="{{ route('premium') }}" onclick="window.location.assign('/premium'); return false;" class="text-amber-200 font-semibold hover:text-amber-800 transition whitespace-nowrap">Преміум</a>
                        <a href="{{ route('rules') }}" class="hover:text-indigo-300 transition whitespace-nowrap">Правила</a>
                    </nav>
                </div>

                <div class="flex items-center gap-2.5 sm:gap-4 text-sm font-medium shrink-0">
                    @auth
                    <div class="relative" x-data="{ dropdownOpen: false }">
                        <button @click="dropdownOpen = !dropdownOpen" class="text-neutral-200 hover:text-indigo-300 transition flex items-center gap-1 font-semibold outline-none">
                            Функції
                            <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': dropdownOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <div x-show="dropdownOpen"
                            @click.away="dropdownOpen = false"
                            x-transition.opacity.duration.200ms
                            class="absolute right-0 mt-2 w-56 bg-slate-900 rounded-xl shadow-lg border border-white/15 py-2 z-50"
                            style="display: none;">
                            <a href="{{ route('norm-control.index') }}" class="flex items-center gap-3 px-4 py-2 text-neutral-200 hover:bg-indigo-950/70 hover:text-indigo-300 transition">
                                <span class="text-lg">🔍</span> Нормоконтроль
                            </a>
                        </div>
                    </div>

                    <form action="{{ route('frontend.logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-neutral-300 hover:text-rose-400 font-bold transition">Вийти</button>
                    </form>
                    @else
                    <button @click="isRegisterOpen = true" class="text-neutral-200 px-3 py-1 rounded-lg font-bold hover:text-indigo-300 transition">Реєстрація</button>
                    <button @click="isLoginOpen = true" class="bg-indigo-600 text-white px-4 py-1 rounded-lg font-bold hover:bg-indigo-700 transition shadow-sm">Вхід</button>
                    @endauth
                </div>
            </div>
        </div>

        <header
            class="acadoc-floating-nav fixed top-3 inset-x-0 z-50 bg-transparent"
            :style="`
            opacity: ${Math.max(0, Math.min(1, (topLift - 0.3) / 0.7)).toFixed(3)};
            transform: translateY(${Math.round((1 - Math.max(0, Math.min(1, (topLift - 0.3) / 0.7))) * -10)}px);
            padding-left: ${Math.round(16 + split * 34)}px;
            padding-right: ${Math.round(16 + split * 34)}px;
            pointer-events: ${topLift > 0.5 ? 'auto' : 'none'};
        `">
            <div
                class="acadoc-floating-nav-inner mx-auto flex items-center justify-between bg-white/25 backdrop-blur-md rounded-2xl border border-white/20 shadow-lg px-4 sm:px-6 py-2"
                :style="`
                max-width: ${Math.round(1152 + split * (window.innerWidth - 1152))}px;
            `">
                <!-- Лівий блок: логотип -->
                <div class="acadoc-floating-brand-wrap flex items-center gap-2 shrink-0">
                    <div class="w-7 h-7 bg-indigo-600 rounded-md flex items-center justify-center text-white font-bold text-base shadow-sm">A</div>
                    <a href="/" class="acadoc-floating-brand text-xl font-black tracking-tight text-black/80 hover:text-black transition">Acadoc</a>
                </div>

                <!-- Центральна навігація: без фону/блюру; на split >= 0.5 прозора, а на split >= 0.98 стає невидимою -->
                <nav
                    class="hidden md:flex items-center text-sm font-semibold overflow-hidden bg-transparent"
                    :style="`
                    max-width: ${Math.round((1 - split) * 580)}px;
                    opacity: ${split >= 0.5 ? '0' : Math.max(0, 1 - split * 2).toFixed(3)};
                    visibility: ${split >= 0.98 ? 'hidden' : 'visible'};
                    gap: ${Math.round((1 - split) * 16)}px;
                    margin-left: ${Math.round((1 - split) * 20)}px;
                    margin-right: ${Math.round((1 - split) * 20)}px;
                    pointer-events: ${split >= 0.5 ? 'none' : 'auto'};
                `">
                    <a href="/#checks" class="text-black/80 hover:text-black transition whitespace-nowrap">Що перевіряємо</a>
                    <a href="/#how" class="text-black/80 hover:text-black transition whitespace-nowrap">Як це працює</a>
                    <a href="/#faq" class="text-black/80 hover:text-black transition whitespace-nowrap">FAQ</a>
                    <a href="{{ route('premium') }}" class="text-amber-100 font-semibold hover:text-amber-500 transition whitespace-nowrap">Преміум</a>
                    <a href="{{ route('rules') }}" class="text-black/80 hover:text-black transition whitespace-nowrap">Правила</a>
                </nav>

                <!-- Правий блок: дії користувача -->
                <div class="acadoc-floating-actions flex items-center gap-2.5 sm:gap-4 text-sm font-medium shrink-0">
                    @auth
                    <div class="relative" x-data="{ dropdownOpen: false }">
                        <button @click="dropdownOpen = !dropdownOpen" class="text-black/80 hover:text-black transition flex items-center gap-1 font-semibold outline-none">
                            Функції
                            <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': dropdownOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <div x-show="dropdownOpen"
                            @click.away="dropdownOpen = false"
                            x-transition.opacity.duration.200ms
                            class="absolute right-0 mt-2 w-56 bg-slate-900 rounded-xl shadow-lg border border-white/15 py-2 z-50"
                            style="display: none;">
                            <a href="{{ route('norm-control.index') }}" class="flex items-center gap-3 px-4 py-2 text-neutral-200 hover:bg-indigo-950/70 hover:text-indigo-300 transition">
                                <span class="text-lg">🔍</span> Нормоконтроль
                            </a>
                        </div>
                    </div>

                    <form action="{{ route('frontend.logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-black/75 hover:text-rose-700 font-bold transition">Вийти</button>
                    </form>
                    @else
                    <button @click="isRegisterOpen = true" class="text-neutral-200 px-3 py-1 rounded-lg font-bold hover:text-indigo-300 transition">Реєстрація</button>
                    <button @click="isLoginOpen = true" class="bg-indigo-600 text-white px-4 py-1 rounded-lg font-bold hover:bg-indigo-700 transition shadow-sm">Вхід</button>
                    @endauth

                    @auth
                    @if (auth()->user()->canAccessPanel(\Filament\Facades\Filament::getPanel('admin')))
                    <a href="/admin" class="bg-black/10 text-black/85 px-4 py-1 rounded-lg font-bold hover:bg-black/15 border border-black/10 transition flex items-center gap-2">
                        Адмін панель
                    </a>
                    @endif
                    @endauth
                </div>
            </div>
        </header>

        <!-- СПЛИВАЮЧЕ ВІКНО АВТОРИЗАЦІЇ -->
        <div x-show="isLoginOpen"
            x-transition.opacity
            class="fixed inset-0 z-[100] flex items-center justify-center bg-black bg-opacity-50 backdrop-blur-sm"
            style="display: none;">

            <div @click.away="isLoginOpen = false"
                x-transition.scale.origin.bottom
                class="bg-white text-gray-800 w-full max-w-md p-8 rounded-2xl shadow-2xl relative mx-4">

                <!-- Кнопка закрити -->
                <button @click="isLoginOpen = false" class="absolute top-4 right-4 text-gray-400 hover:text-gray-800 text-2xl font-bold">&times;</button>

                <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">Вхід у систему</h2>

                <form action="{{ route('frontend.login') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Електронна пошта</label>
                        <input type="email" name="email" id="email" required value="{{ $errors->login->any() ? old('email') : '' }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                        @error('email', 'login')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Пароль</label>
                        <input type="password" name="password" id="password" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="flex items-center gap-2 text-sm text-gray-600 cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded text-indigo-600 focus:ring-indigo-500">
                            Запам'ятати мене
                        </label>
                    </div>

                    <x-turnstile bag="login" />

                    <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-indigo-700 transition">
                        Увійти
                    </button>
                </form>
            </div>
        </div>

        <!-- ВІКНО РЕЄСТРАЦІЇ -->
        <div x-show="isRegisterOpen"
            x-transition.opacity
            class="fixed inset-0 z-[100] flex items-center justify-center bg-black bg-opacity-50 backdrop-blur-sm overflow-y-auto py-4"
            style="display: none;">
            <div @click.away="isRegisterOpen = false"
                x-transition.scale.origin.bottom
                class="bg-white text-gray-800 w-full max-w-md p-8 rounded-2xl shadow-2xl relative mx-4"
                x-data="{ role: '{{ old('requested_role') === 'teacher' ? 'teacher' : 'student' }}' }">

                <button @click="isRegisterOpen = false" class="absolute top-4 right-4 text-gray-400 hover:text-gray-800 text-2xl font-bold">&times;</button>

                <h2 class="text-2xl font-bold text-gray-900 mb-2 text-center">Реєстрація</h2>
                <p class="text-sm text-gray-500 text-center mb-6">Створіть обліковий запис, щоб перевіряти роботи на нормоконтроль</p>

                @if ($errors->register->any())
                <div class="mb-4 p-3 bg-red-50 text-red-600 rounded-lg text-sm">
                    <ul class="list-disc pl-5 space-y-0.5">
                        @foreach ($errors->register->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('frontend.register') }}" method="POST" class="space-y-4">
                    @csrf

                    <div class="p-3 rounded-lg bg-indigo-50 border border-indigo-100 text-xs text-indigo-900">
                        Студент може виконати {{ \App\Models\User::STUDENT_DAILY_CHECKS }} перевірку на день,
                        <span class="font-bold">викладач і користувач зі статусом «Преміум» — необмежену кількість перевірок</span>. @if (\App\Models\Payment::paymentsEnabled())«Преміум» можна отримати після реєстрації за символічну пожертву: {{ \App\Models\Payment::priceUah() }} грн на місяць або {{ \App\Models\Payment::priceUah('lifetime') }} грн назавжди.@else«Преміум»-акаунт надається особисто адміністратором ресурсу.@endif
                        Щоб отримати роль викладача@unless (\App\Models\Payment::paymentsEnabled()) або «Преміум»@endunless, після реєстрації повідомте адміністратору
                        <a href="https://t.me/Barabolikov" target="_blank" rel="noopener" class="font-bold text-indigo-700 underline">@Barabolikov</a> у Telegram.
                    </div>

                    <fieldset>
                        <legend class="block text-sm font-medium text-gray-700 mb-2">Я —</legend>
                        <div class="grid grid-cols-2 gap-3">
                            @foreach (['student' => ['Студент', \App\Models\User::STUDENT_DAILY_CHECKS.' перевірка на день'], 'teacher' => ['Викладач', 'Необмежений ліміт перевірок']] as $value => [$title, $hint])
                            <label class="cursor-pointer rounded-xl border-2 p-3 transition"
                                :class="role === '{{ $value }}' ? 'border-indigo-600 bg-indigo-50' : 'border-gray-200 hover:border-gray-300'">
                                <input type="radio" name="requested_role" value="{{ $value }}" class="sr-only" x-model="role">
                                <span class="block font-bold text-gray-900">{{ $title }}</span>
                                <span class="block text-xs text-gray-500">{{ $hint }}</span>
                            </label>
                            @endforeach
                        </div>
                        <p x-show="role === 'teacher'" x-transition.opacity class="mt-2 text-xs text-amber-700 bg-amber-50 rounded-lg p-2" style="display: none;">
                            Роль викладача підтверджує адміністратор — напишіть
                            <a href="https://t.me/Barabolikov" target="_blank" rel="noopener" class="font-bold underline">@Barabolikov</a> у Telegram.
                            До підтвердження ви користуватиметеся сервісом як студент.
                        </p>
                    </fieldset>

                    <div>
                        <label for="reg-name" class="block text-sm font-medium text-gray-700 mb-1">Прізвище та ім'я</label>
                        <input type="text" name="name" id="reg-name" required maxlength="255" value="{{ old('name') }}" autocomplete="name"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>
                    <div>
                        <label for="reg-email" class="block text-sm font-medium text-gray-700 mb-1">Електронна пошта</label>
                        <input type="email" name="email" id="reg-email" required value="{{ $errors->register->any() ? old('email') : '' }}" autocomplete="email"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>
                    <div>
                        <label for="reg-password" class="block text-sm font-medium text-gray-700 mb-1">Пароль <span class="text-gray-400 font-normal">(щонайменше 5 символів)</span></label>
                        <input type="password" name="password" id="reg-password" required minlength="5" autocomplete="new-password"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>

                    <x-turnstile bag="register" />

                    <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-indigo-700 transition">
                        Зареєструватися
                    </button>
                    <p class="text-center text-xs text-gray-500">
                        Реєструючись, ви погоджуєтеся з <a href="{{ route('rules') }}" target="_blank" class="font-semibold text-indigo-600 hover:underline">Правилами сервісу</a>.
                    </p>
                    <p class="text-center text-sm text-gray-500">
                        Вже маєте обліковий запис?
                        <button type="button" @click="isRegisterOpen = false; isLoginOpen = true" class="font-semibold text-indigo-600 hover:underline">Увійти</button>
                    </p>
                </form>
            </div>
        </div>

        {{-- Повідомлення після реєстрації тощо --}}
        @if (session('status'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 8000)" x-transition.opacity
            class="fixed top-20 inset-x-0 z-[90] flex justify-center px-4">
            <div class="max-w-xl w-full bg-emerald-600 text-white rounded-xl shadow-lg px-5 py-4 flex items-start gap-3">
                <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <p class="text-sm font-medium flex-1">{{ session('status') }}</p>
                <button @click="show = false" class="text-white/80 hover:text-white text-xl leading-none">&times;</button>
            </div>
        </div>
        @endif

        <!-- Контент сторінки -->
        <main class="flex-grow pt-14">
            @yield('content')
        </main>

        <!-- Підвал -->
        <footer class="bg-slate-950/90 text-neutral-300 mt-auto border-t border-white/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-7 h-7 bg-indigo-600 rounded-md flex items-center justify-center text-white font-bold text-base">A</div>
                        <span class="text-2xl font-black text-white tracking-tight">Acadoc</span>
                    </div>
                    <p class="text-sm leading-relaxed font-bold text-white">ВСП "Конотопський індустріально-педагогічний фаховий коледж СумДУ"</p>
                    <p class="text-sm leading-relaxed text-neutral-300">Корпоративний сервіс автоматизованого нормоконтролю студентських робіт за ДСТУ 3008:2015 та стандартами ЄСКД.</p>
                </div>
                <div>
                    <p class="text-white font-bold mb-4">Сервіс</p>
                    <ul class="space-y-2 text-sm">
                        <li><a href="/#checks" class="hover:text-indigo-300 transition">Що перевіряється</a></li>
                        <li><a href="/#how" class="hover:text-indigo-300 transition">Як це працює</a></li>
                        <li><a href="/#faq" class="hover:text-indigo-300 transition">Часті запитання</a></li>
                        <li><a href="{{ route('premium') }}" class="hover:text-indigo-300 transition">Преміум-акаунт</a></li>
                        <li><a href="{{ route('rules') }}" class="hover:text-indigo-300 transition">Правила сервісу</a></li>
                        @auth
                        <li><a href="{{ route('norm-control.index') }}" class="hover:text-indigo-300 transition">Нормоконтроль</a></li>
                        @endauth
                    </ul>
                </div>
                <div>
                    <p class="text-white font-bold mb-4">Розроблено в рамках гуртка "WEB DEVELOPER"</p>
                    <p class="text-sm text-neutral-200 font-semibold">Учасники:</p>
                    <p class="text-sm text-neutral-200 font-semibold">Богдан Пугач</p>
                    <p class="text-sm text-neutral-200 font-semibold">Дарина Юрченко</p>
                    <p class="text-sm text-neutral-200 font-semibold">Вікторія Озол</p>
                    <span>Керівник: <span class="text-white">Vitaliy Barabolikov</span></span>
                </div>
            </div>
            <div class="border-t border-white/10">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 text-sm flex flex-col sm:flex-row justify-between gap-2">
                    <span>&copy; {{ date('Y') }} Acadoc. Усі права захищено.</span>

                    <a href="https://github.com/Barabolikov" target="_blank" rel="noopener" class="inline-flex items-center gap-2 text-sm mt-2 hover:text-white transition">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 .5a12 12 0 00-3.8 23.4c.6.1.8-.3.8-.6v-2c-3.3.7-4-1.6-4-1.6-.6-1.4-1.4-1.8-1.4-1.8-1-.7.1-.7.1-.7 1.2.1 1.8 1.2 1.8 1.2 1 1.8 2.8 1.3 3.5 1 .1-.8.4-1.3.7-1.6-2.7-.3-5.5-1.3-5.5-6 0-1.2.5-2.3 1.2-3.1-.1-.4-.5-1.6.1-3.2 0 0 1-.3 3.3 1.2a11.5 11.5 0 016 0C17.3 4.7 18.3 5 18.3 5c.7 1.6.2 2.8.1 3.2.8.8 1.2 1.9 1.2 3.1 0 4.7-2.8 5.7-5.5 6 .4.4.8 1.1.8 2.2v3.3c0 .3.2.7.8.6A12 12 0 0012 .5z" />
                        </svg>
                        github.com/Barabolikov
                    </a>
                </div>
            </div>
        </footer>

    </div>

    @if(auth()->check() && request()->routeIs('norm-control.index') && !auth()->user()->isPremium())
    @include('partials.premium-notice')
    @endif

</body>

</html>