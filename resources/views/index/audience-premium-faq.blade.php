@php
$faq = [
['q' => 'Хто може користуватися сервісом?', 'a' => 'Студенти й викладачі навчального закладу. Зареєструйтеся, обравши «Студент» або «Викладач». Нові облікові записи отримують права студента, а роль викладача підтверджує адміністратор.'],
['q' => 'Скільки робіт можна перевірити?', 'a' => 'Студенти можуть перевіряти 1 документ на день; ліміт оновлюється о 00:00 за київським часом. Тож завантажуйте остаточну версію роботи, виправивши все, що можна. Для викладачів і користувачів зі статусом «Преміум» обмежень немає.'],
['q' => 'Що дає статус «Преміум» і як його отримати?', 'a' => 'Безліміт перевірок, автоматичне виправлення помилок оформлення та файли до ' . \App\Http\Controllers\NormControlController::PREMIUM_MAX_UPLOAD_MB . ' МБ. ' . (\App\Models\Payment::paymentsEnabled() ? 'Символічна пожертва ' . \App\Models\Payment::priceUah() . ' грн дає «Преміум» на місяць (повторна продовжує його), ' . \App\Models\Payment::priceUah('lifetime') . ' грн — назавжди. Оплата через monobank або PayPal на сторінці «Преміум». Пожертви йдуть на оплату хостингу, домену та розвиток сервісу.' : \App\Models\Payment::howToGet())],
['q' => 'Які файли можна перевірити?', 'a' => 'Документи Microsoft Word у форматі .docx розміром до ' . \App\Http\Controllers\NormControlController::MAX_UPLOAD_MB . ' МБ. Якщо робота в .doc або .pdf, відкрийте її у Word і збережіть як .docx.'],
['q' => 'Чи зберігається моя робота на сервері?', 'a' => 'Ні. Файл аналізується одразу після завантаження й не зберігається: у журналі лишаються тільки назва файлу, його контрольна сума й кількість зауважень. Результат бачите лише ви, а за бажанням можете завантажити звіт у форматі Word (.docx).'],
['q' => 'Чи замінює перевірка нормоконтролера?', 'a' => 'Ні, вона допомагає підготуватися до нормоконтролю. Сервіс знаходить типові помилки оформлення до того, як ви здасте роботу. Остаточне рішення ухвалює нормоконтролер або керівник.'],
['q' => 'Чому сервіс показує помилку, якої в мене немає?', 'a' => 'Перевірка спирається на внутрішню розмітку Word. Якщо форматування задано вручну, а не через стилі, програма може його не розпізнати. Використовуйте стилі «Звичайний» та «Заголовок 1–3», і результат буде точнішим.'],
];
@endphp

{{-- ДЛЯ КОГО --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">
        <div class="rounded-xl border border-white/15 bg-white/5 p-6 backdrop-blur-xl sm:p-8">
            <p class="text-sky-300 font-bold uppercase tracking-wider text-sm mb-3">Для студентів</p>
            <h3 class="text-2xl sm:text-3xl font-extrabold text-white mb-4">Здавайте роботу з першого разу</h3>
            <p class="text-slate-300 mb-6">Знайдіть помилки оформлення самостійно, до походу на нормоконтроль, і заощадьте час на повторних перевірках.</p>
            <ul class="space-y-3 text-slate-200">
                @foreach (['Конкретні зауваження з місцем у тексті', 'Одна перевірка щодня', 'Звіт у Word для керівника роботи'] as $item)
                <li class="flex gap-3"><svg class="w-6 h-6 shrink-0 text-sky-300" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>{{ $item }}</li>
                @endforeach
            </ul>
        </div>
        <div class="rounded-xl border border-white/10 bg-slate-950/30 p-6 backdrop-blur-xl sm:p-8">
            <p class="text-slate-400 font-bold uppercase tracking-wider text-sm mb-3">Для викладачів і нормоконтролерів</p>
            <h3 class="text-2xl sm:text-3xl font-extrabold text-white mb-4">Менше рутини, більше змісту</h3>
            <p class="text-slate-300 mb-6">Технічні вимоги перевіряє система, а ви зосереджуєтеся на змісті роботи та науковій складовій.</p>
            <ul class="space-y-3 text-slate-200">
                @foreach (['Однакові критерії для всіх студентів', 'Керування відділеннями, групами й користувачами', 'Масовий імпорт студентів із CSV'] as $item)
                <li class="flex gap-3"><svg class="w-6 h-6 shrink-0 text-sky-300" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>{{ $item }}</li>
                @endforeach
            </ul>
        </div>
    </div>
</section>

{{-- ПРЕМІУМ --}}
<section id="premium" class="scroll-mt-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-10 lg:pb-14">
    <div class="relative overflow-hidden rounded-xl border border-white/15 bg-white/5 p-6 shadow-xl shadow-black/15 backdrop-blur-xl sm:p-8">
        <div class="grid lg:grid-cols-[1.4fr_1fr] gap-7 items-center">
            <div>
                <p class="text-sky-250 font-bold uppercase tracking-wider text-sm mb-3">Преміум-акаунт</p>
                @if (\App\Models\Payment::paymentsEnabled())
                <h2 class="text-2xl sm:text-3xl font-extrabold text-white mb-3">Символічна пожертва на розвиток проєкту</h2>
                <p class="text-slate-300 mb-4">
                    Acadoc — некомерційний проєкт студентського гуртка «WEB DEVELOPER». Підтримайте його символічною пожертвою
                    <strong>{{ \App\Models\Payment::priceUah() }} грн на місяць</strong> або <strong>{{ \App\Models\Payment::priceUah('lifetime') }} грн назавжди</strong> — і отримайте статус «Преміум» автоматично, одразу після переказу.
                </p>
                @else
                <h2 class="text-2xl sm:text-3xl font-extrabold text-white mb-3">Більше можливостей зі статусом «Преміум»</h2>
                <p class="text-slate-300 mb-4">
                    Acadoc — некомерційний проєкт студентського гуртка «WEB DEVELOPER». <strong>Статус «Преміум» надається особисто адміністратором ресурсу.</strong>
                    Напишіть адміністратору <a href="{{ \App\Models\Payment::TELEGRAM_URL }}" target="_blank" rel="noopener" class="font-bold underline">{{ \App\Models\Payment::TELEGRAM_HANDLE }}</a> у Telegram і вкажіть пошту, з якою ви зареєструвалися.
                </p>
                @endif
                <ul class="grid min-w-0 sm:grid-cols-2 gap-2 text-slate-200 mb-4">
                    @foreach (['Безліміт перевірок щодня', 'Автоматичне виправлення помилок', 'Файли до '.\App\Http\Controllers\NormControlController::PREMIUM_MAX_UPLOAD_MB.' МБ замість '.\App\Http\Controllers\NormControlController::MAX_UPLOAD_MB.' МБ', 'Виправлена робота — одним файлом'] as $item)
                    <li class="flex min-w-0 gap-2"><svg class="w-6 h-6 shrink-0 text-sky-300" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>{{ $item }}</li>
                    @endforeach
                </ul>
                @if (\App\Models\Payment::paymentsEnabled())
                <p class="text-sm text-slate-300 bg-white/5 border border-white/10 rounded-xl p-3">
                    💛 Усі пожертви йдуть на <strong>оплату хостингу та домену</strong>, а також на <strong>розвиток і вдосконалення сервісу</strong> — нові перевірки, точніші виправлення й підтримку роботи для студентів коледжу.
                </p>
                @endif
            </div>
            <div class="min-w-0 rounded-xl border border-white/10 bg-slate-950/35 p-5 text-center sm:p-6">
                @if (\App\Models\Payment::paymentsEnabled())
                <div class="grid grid-cols-2 gap-3 mb-4">
                    <div class="min-w-0 rounded-lg border border-white/15 bg-white/5 p-2 sm:p-3">
                        <p class="text-sm text-slate-400">На місяць</p>
                        <p class="text-3xl font-black text-white sm:text-4xl">{{ \App\Models\Payment::priceUah() }} <span class="text-xl">грн</span></p>
                    </div>
                    <div class="min-w-0 rounded-lg border border-sky-300/50 bg-blue-400/15 p-2 sm:p-3">
                        <p class="text-sm text-sky-200 font-semibold">Назавжди</p>
                        <p class="text-3xl font-black text-white sm:text-4xl">{{ \App\Models\Payment::priceUah('lifetime') }} <span class="text-xl">грн</span></p>
                    </div>
                </div>
                <p class="text-sm text-slate-400 mb-4">monobank або PayPal · статус вмикається автоматично</p>
                <a href="{{ route('premium') }}" class="block w-full rounded-lg border border-sky-200/30 bg-sky-400/20 px-4 py-3 font-bold text-white transition hover:bg-sky-400/30">
                    Отримати «Преміум»
                </a>
                @else
                <p class="text-slate-200 mb-4">Статус «Преміум» надається особисто адміністратором ресурсу. Напишіть у Telegram і вкажіть пошту свого облікового запису.</p>
                <a href="{{ \App\Models\Payment::TELEGRAM_URL }}" target="_blank" rel="noopener" class="block w-full rounded-lg border border-sky-200/30 bg-sky-400/20 px-4 py-3 font-bold text-white transition hover:bg-sky-400/30">
                    Написати {{ \App\Models\Payment::TELEGRAM_HANDLE }}
                </a>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- FAQ --}}
<section id="faq" class="scroll-mt-20 border-t border-white/10 bg-slate-950/45">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
        <div class="text-left mb-6">
            <p class="text-sky-300 font-bold uppercase tracking-wider text-sm mb-3">FAQ</p>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-white">Часті запитання</h2>
        </div>

        <div class="space-y-3" x-data="{ open: 0 }">
            @foreach ($faq as $i => $item)
            <div class="overflow-hidden rounded-xl border border-white/10 bg-white/5 backdrop-blur-md">
                <button type="button" @click="open = open === {{ $i }} ? null : {{ $i }}" class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left font-bold text-slate-100 transition hover:text-sky-200 sm:px-6 sm:py-5">
                    {{ $item['q'] }}
                    <svg class="w-5 h-5 shrink-0 text-sky-300 transition-transform duration-200" :class="{ 'rotate-45': open === {{ $i }} }" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                    </svg>
                </button>
                <div x-show="open === {{ $i }}" x-transition.opacity class="px-5 pb-4 leading-relaxed text-slate-300 sm:px-6 sm:pb-5" @if($i !==0) style="display: none;" @endif>
                    {{ $item['a'] }}
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

</div>