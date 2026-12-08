@php
$checkGroups = [
[
'title' => 'Параметри сторінки',
'standard' => 'ДСТУ 3008:2015, ГОСТ 2.105',
'color' => 'indigo',
'icon' => 'M4 5a1 1 0 011-1h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm4 3h8M8 12h8M8 16h5',
'items' => ['Формат аркуша А4 у кожному розділі', 'Ліве поле 30 мм, праве — від 10 мм', 'Верхнє й нижнє поля — від 20 мм', 'Нумерація в правому верхньому куті, без номера на титулці'],
],
[
'title' => 'Рамка та основний напис',
'standard' => 'ГОСТ 2.104, ГОСТ 2.105',
'color' => 'amber',
'icon' => 'M4 4h16v16H4zM4 15h16M11 15v5',
'items' => ['Основний напис (форма 2) на аркуші ЗМІСТ', 'Заповнено «Розроб.», «Перевір.», «Н. контр.», «Аркушів»', 'Є позначення (шифр) документа', 'ПІБ і назва збігаються з титульним аркушем'],
],
[
'title' => 'Основний текст',
'standard' => 'ДСТУ 3008:2015',
'color' => 'emerald',
'icon' => 'M4 6h16M4 10h16M4 14h16M4 18h10',
'items' => ['Шрифт Times New Roman', 'Розмір шрифту 14 пт', 'Міжрядковий інтервал 1,5', 'Абзацний відступ 1,25 см', 'Вирівнювання по ширині'],
],
[
'title' => 'Заголовки',
'standard' => 'ДСТУ 3008:2015, ГОСТ 2.105',
'color' => 'amber',
'icon' => 'M6 4v16M18 4v16M6 12h12',
'items' => ['ЗМІСТ, ВСТУП, ВИСНОВКИ, РОЗДІЛ — великими літерами', 'Структурні заголовки по центру', 'Без крапки в кінці заголовка'],
],
[
'title' => 'Структура роботи',
'standard' => 'ДСТУ 3008:2015',
'color' => 'sky',
'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4',
'items' => ['Титульний аркуш і завдання', 'Зміст, вступ, висновки', 'Список використаних джерел, додатки', 'Правильний порядок розділів', 'Кожен розділ — з нової сторінки', 'Автоматично сформований зміст'],
],
[
'title' => 'Рисунки й таблиці',
'standard' => 'ДСТУ 3008:2015, ГОСТ 2.105',
'color' => 'rose',
'icon' => 'M4 16l4.6-4.6a2 2 0 012.8 0L16 16m-2-2l1.6-1.6a2 2 0 012.8 0L20 14M14 8h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z',
'items' => ['«Рисунок 1.2 – Назва» під рисунком', '«Таблиця 1.2 – Назва» над таблицею', 'Нумерація в межах розділу без пропусків і повторів', 'Посилання в тексті на кожен рисунок і таблицю'],
],
[
'title' => 'Формули й додатки',
'standard' => 'ДСТУ 3008:2015',
'color' => 'sky',
'icon' => 'M7 4h10M7 4l5 8-5 8h10M4 20h0',
'items' => ['Номер формули «(2.1)» у межах розділу', 'Посилання в тексті на кожну формулу', '«ДОДАТОК А», «Б»… без заборонених літер', 'Назва й посилання на кожен додаток'],
],
[
'title' => 'Список і посилання на джерела',
'standard' => 'ДСТУ 3008:2015, ДСТУ 8302:2015',
'color' => 'indigo',
'icon' => 'M12 6.25v13m0-13C10.8 5.5 9.2 5 7.5 5S4.2 5.5 3 6.25v13C4.2 18.5 5.8 18 7.5 18s3.3.5 4.5 1.25m0-13C13.2 5.5 14.8 5 16.5 5s3.3.5 4.5 1.25v13C19.8 18.5 18.2 18 16.5 18s-3.3.5-4.5 1.25',
'items' => ['Посилання у форматі [1], [1, с. 25], [2–4]', 'На кожне джерело зі списку є посилання', 'Опис за ДСТУ 8302:2015: рік, сторінки, крапка в кінці', '«URL:» і «(дата звернення: …)» для електронних ресурсів'],
],
[
'title' => 'Стиль викладу',
'standard' => 'Вимоги до наукового тексту',
'color' => 'violet',
'icon' => 'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z',
'items' => ['Виклад від першої особи множини («ми»)', 'Пошук займенника «я» з точним місцем у тексті'],
],
];

$palette = [
'indigo' => 'bg-sky-400/15 text-sky-200',
'emerald' => 'bg-white/10 text-slate-200',
'amber' => 'bg-blue-400/20 text-blue-100',
'sky' => 'bg-sky-300/15 text-sky-100',
'rose' => 'bg-white/10 text-slate-200',
'violet' => 'bg-blue-400/15 text-blue-100',
];
@endphp

{{-- ВИМОГИ ТА ЯК ЦЕ ПРАЦЮЄ --}}
<section class="relative">
    <div id="checks" class="scroll-mt-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
        <div class="mx-auto mb-7 max-w-5xl text-left">
            <p class="text-sky-300 font-bold uppercase tracking-wider text-sm mb-3">Що перевіряється</p>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-white mb-4">Вимоги стандартів, які найчастіше порушують</h2>
            <p class="text-slate-300 text-lg">
                Перевірка спирається на ДСТУ 3008:2015 «Звіти у сфері науки і техніки. Структура та правила оформлювання»
                і на стандарти ЄСКД до текстових документів (ГОСТ 2.105).
            </p>
        </div>

        <div id="check-explorer" class="mx-auto max-w-5xl">
            <div class="check-icon-list flex gap-2 overflow-x-auto px-1 py-3 sm:overflow-visible" role="group" aria-label="Категорії перевірки">
                @foreach ($checkGroups as $index => $group)
                <button type="button" data-check-trigger="{{ $index }}" aria-label="{{ $group['title'] }}" aria-controls="check-detail-{{ $index }}" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" title="{{ $group['title'] }}" class="check-icon-button group flex w-16 shrink-0 flex-col items-center gap-2 rounded-xl border border-white/15 bg-white/5 px-1.5 py-2.5 text-center shadow-sm backdrop-blur-md transition duration-200 hover:-translate-y-1 hover:border-sky-200/50 hover:bg-white/10 hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-300 sm:w-auto sm:flex-1 sm:shrink {{ $index === 0 ? 'is-active' : '' }}">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl {{ $palette[$group['color']] }} transition-transform duration-200 group-hover:scale-105">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $group['icon'] }}" />
                        </svg>
                    </span>
                    <span class="line-clamp-2 text-[10px] font-bold leading-tight text-slate-200">{{ $group['title'] }}</span>
                </button>
                @endforeach
            </div>

            <div class="check-detail-stage relative mt-2 h-[350px] sm:h-[260px]" aria-live="polite">
                @foreach ($checkGroups as $index => $group)
                <article id="check-detail-{{ $index }}" data-check-panel="{{ $index }}" aria-hidden="{{ $index === 0 ? 'false' : 'true' }}" @if ($index !==0) inert @endif class="check-detail-panel absolute inset-0 overflow-y-auto rounded-xl border border-white/15 bg-gradient-to-br from-blue-900/70 to-slate-950/85 p-5 shadow-xl shadow-black/20 backdrop-blur-xl sm:p-6 {{ $index === 0 ? 'is-active' : '' }}">
                    <div class="mb-4 flex flex-wrap items-start justify-between gap-2">
                        <div>
                            <h3 class="text-lg font-extrabold text-white">{{ $group['title'] }}</h3>
                            <p class="mt-1 text-xs font-semibold uppercase tracking-wide text-slate-400">{{ $group['standard'] }}</p>
                        </div>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl {{ $palette[$group['color']] }}" aria-hidden="true">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $group['icon'] }}" />
                            </svg>
                        </span>
                    </div>
                    <ul class="grid gap-x-8 gap-y-2 sm:grid-cols-2">
                        @foreach ($group['items'] as $item)
                        <li class="flex gap-2.5 text-sm leading-relaxed text-slate-300">
                            <svg class="h-5 w-5 shrink-0 text-sky-300" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>{{ $item }}</span>
                        </li>
                        @endforeach
                    </ul>
                </article>
                @endforeach
            </div>
        </div>
    </div>

    <section id="how" class="scroll-mt-20 bg-slate-950/55 text-white border-y border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
            <div class="mb-7 text-left">
                <p class="text-blue-300 font-bold uppercase tracking-wider text-sm mb-3">Як це працює</p>
                <h2 class="text-3xl sm:text-4xl font-extrabold mb-4">Чотири кроки до роботи без зауважень</h2>
                <p class="text-gray-400 text-lg">Без встановлення програм: потрібні лише браузер і ваш файл Word.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">
                @foreach ([
                ['Зареєструйтеся або увійдіть', 'Створіть обліковий запис студента чи викладача за кілька секунд.'],
                ['Завантажте .docx', 'Відкрийте «Функції → Нормоконтроль» і оберіть файл роботи (до ' . \App\Http\Controllers\NormControlController::MAX_UPLOAD_MB . ' МБ).'],
                ['Отримайте звіт', 'Система розбере документ і покаже кожне зауваження: що не так, у якому розділі та в якому фрагменті тексту.'],
                ['Виправте й перевірте знову', 'Внесіть правки у Word, повторіть перевірку й завантажте звіт у Word для керівника.'],
                ] as $i => [$title, $text])
                <div class="relative bg-white/5 border border-white/10 rounded-2xl p-7 hover:bg-white/10 transition">
                    <span class="block text-5xl font-black text-transparent bg-clip-text bg-gradient-to-br from-blue-300 to-slate-100 mb-4">{{ $i + 1 }}</span>
                    <h3 class="text-lg font-bold mb-2">{{ $title }}</h3>
                    <p class="text-gray-400 text-sm leading-relaxed">{{ $text }}</p>
                </div>
                @endforeach
            </div>

        </div>
    </section>
</section>

<style>
    .check-icon-list {
        scrollbar-width: none;
        -ms-overflow-style: none;
    }

    .check-icon-list::-webkit-scrollbar {
        display: none;
    }

    .check-icon-button.is-active {
        border-color: rgb(125 211 252 / 0.7);
        background: rgb(148 163 184 / 0.18);
        box-shadow: 0 8px 20px rgb(0 0 0 / 0.22);
        transform: translateY(-3px);
    }

    .check-detail-panel {
        opacity: 0;
        transform: translateY(8px);
        will-change: opacity, transform;
        visibility: hidden;
        pointer-events: none;
        transition: opacity 320ms cubic-bezier(0.22, 1, 0.36, 1), transform 320ms cubic-bezier(0.22, 1, 0.36, 1), visibility 0s linear 320ms;
    }

    .check-detail-panel.is-active {
        z-index: 1;
        opacity: 1;
        transform: translateY(0);
        visibility: visible;
        pointer-events: auto;
        transition-delay: 0s;
    }

    .check-detail-panel.is-exiting {
        opacity: 0;
        transform: translateY(5px);
        visibility: visible;
        pointer-events: none;
        transition-delay: 0s;
        transition-duration: 220ms;
    }

    .check-icon-button.is-nudging {
        animation: check-icon-nudge 700ms ease-in-out;
    }

    @keyframes check-icon-nudge {

        0%,
        100% {
            transform: translateY(0);
        }

        35% {
            transform: translateY(-7px);
        }

        65% {
            transform: translateY(1px);
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .check-icon-button,
        .check-detail-panel,
        .check-icon-button.is-nudging {
            animation: none;
            transition: none;
        }
    }
</style>

<script>
    (() => {
        const explorer = document.getElementById('check-explorer');
        if (!explorer) return;

        const triggers = [...explorer.querySelectorAll('[data-check-trigger]')];
        const panels = [...explorer.querySelectorAll('[data-check-panel]')];
        let activeIndex = 0;
        let activePanel = panels[0] ?? null;
        let isDragging = false;
        const transitionTimers = new WeakMap();

        const clearPanelTimer = (panel) => {
            const timer = transitionTimers.get(panel);
            if (timer) window.clearTimeout(timer);
            transitionTimers.delete(panel);
        };

        const hidePanel = (panel) => {
            clearPanelTimer(panel);
            panel.classList.remove('is-active', 'is-exiting');
            panel.classList.add('is-exiting');
            panel.inert = true;
            panel.setAttribute('aria-hidden', 'true');
            transitionTimers.set(panel, window.setTimeout(() => {
                panel.classList.remove('is-exiting');
                transitionTimers.delete(panel);
            }, 340));
        };

        const setActive = (index) => {
            index = Number(index);
            if (activeIndex === index) return;

            if (activePanel) hidePanel(activePanel);

            activeIndex = index;
            triggers.forEach((trigger) => {
                const active = Number(trigger.dataset.checkTrigger) === index;
                trigger.classList.toggle('is-active', active);
                trigger.setAttribute('aria-expanded', String(active));
            });

            activePanel = panels.find((panel) => Number(panel.dataset.checkPanel) === index);
            if (!activePanel) return;
            clearPanelTimer(activePanel);
            activePanel.classList.remove('is-exiting', 'is-active');
            activePanel.inert = false;
            activePanel.setAttribute('aria-hidden', 'false');
            void activePanel.offsetWidth;
            activePanel.classList.add('is-active');
        };

        triggers.forEach((trigger) => {
            const index = trigger.dataset.checkTrigger;
            trigger.addEventListener('pointerenter', () => setActive(index));
            trigger.addEventListener('focus', () => setActive(index));
            trigger.addEventListener('click', () => setActive(index));
            trigger.addEventListener('pointerdown', (event) => {
                isDragging = event.pointerType === 'mouse';
            });
        });

        explorer.addEventListener('pointermove', (event) => {
            if (!isDragging) return;
            const trigger = document.elementFromPoint(event.clientX, event.clientY)?.closest('[data-check-trigger]');
            if (trigger && explorer.contains(trigger)) setActive(trigger.dataset.checkTrigger);
        });

        window.addEventListener('pointerup', () => {
            isDragging = false;
        });
        window.addEventListener('pointercancel', () => {
            isDragging = false;
        });

        window.setInterval(() => {
            if (document.hidden || explorer.matches(':hover') || explorer.contains(document.activeElement)) return;

            const selected = triggers[(activeIndex + 1) % triggers.length];
            if (!selected) return;

            setActive(selected.dataset.checkTrigger);

            selected.classList.remove('is-nudging');
            void selected.offsetWidth;
            selected.classList.add('is-nudging');
            selected.addEventListener('animationend', () => selected.classList.remove('is-nudging'), {
                once: true
            });
        }, 5000);
    })();
</script>