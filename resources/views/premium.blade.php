@extends('layouts.app')

@section('title', 'Преміум | Acadoc')

@php
$maxMb = \App\Http\Controllers\NormControlController::PREMIUM_MAX_UPLOAD_MB;
$baseMb = \App\Http\Controllers\NormControlController::MAX_UPLOAD_MB;
$dailyLimit = \App\Models\User::STUDENT_DAILY_CHECKS;
$admin = '<a href="https://t.me/Barabolikov" target="_blank" rel="noopener" class="font-semibold text-indigo-600 underline">@Barabolikov</a>';
@endphp

@section('content')
<style>
    .premium-page-background {
        min-height: calc(100vh - 56px);
        background:
            linear-gradient(rgba(15, 23, 42, 0.64), rgba(15, 23, 42, 0.72)),
            url('/photo/3.jpg') center / cover no-repeat;
    }
</style>

<div class="premium-page-background">
    <div class="max-w-5xl mx-auto px-4 py-6">

        <div class="mb-5 text-center">
            <p class="text-amber-600 font-bold uppercase tracking-wider text-sm mb-2"> Преміум-акаунт</p>
            @if (\App\Models\Payment::paymentsEnabled())
            <h1 class="text-3xl sm:text-4xl font-extrabold text-white mb-2">Підтримайте розвиток Acadoc</h1>
            <p class="text-indigo-100/80 max-w-2xl mx-auto">
                Символічна пожертва на розвиток проєкту відкриває статус «Преміум»:
                <strong>{{ $price }} грн — на місяць</strong> або <strong>{{ $lifetimePrice }} грн — назавжди</strong>.
                Кошти йдуть на оплату хостингу та домену, розвиток і вдосконалення сервісу.
            </p>
            @else
            <h1 class="text-3xl sm:text-4xl font-extrabold text-white mb-2">Преміум-акаунт Acadoc</h1>
            <p class="text-indigo-100/80 max-w-2xl mx-auto">
                Статус «Преміум» надається особисто адміністратором ресурсу.
                Для отримання напишіть в Telegram і вкажіть пошту реєстрації{{ $user ? ': '.$user->email.'.' : '.' }}
            </p>
            @endif
        </div>

        @if ($errors->has('payment'))
        <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">{{ $errors->first('payment') }}</div>
        @endif

        <section class="mb-6" aria-labelledby="premium-comparison-title">
            <h2 id="premium-comparison-title" class="mb-3 text-xl font-extrabold text-white">Порівняння можливостей</h2>
            <div class="overflow-x-auto rounded-xl border border-white/15 bg-slate-950/25 shadow-xl shadow-slate-950/10 backdrop-blur-sm">
                <table class="w-full min-w-[640px] border-collapse text-left text-sm text-slate-100" aria-label="Порівняння безкоштовного рівня та Premium">
                    <thead>
                        <tr class="border-b border-white/15">
                            <th scope="col" class="w-[48%] px-5 py-4 font-semibold text-slate-300">Можливість</th>
                            <th scope="col" class="px-4 py-4 text-center font-bold text-white">Безкоштовно</th>
                            <th scope="col" class="border-x-2 border-t-2 border-amber-400 bg-amber-400/15 px-4 py-3 text-center">
                                <span class="block font-black uppercase tracking-wide text-amber-200">Premium</span>
                                @if (\App\Models\Payment::paymentsEnabled())
                                <span class="mt-1 block text-xs font-medium text-amber-100/75">{{ $price }} грн/міс · {{ $lifetimePrice }} грн назавжди</span>
                                @else
                                <span class="mt-1 block text-xs font-medium text-amber-100/75">Надається адміністратором</span>
                                @endif
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-white/10">
                            <th scope="row" class="px-5 py-4 font-semibold text-white">Перевірки для студентів</th>
                            <td class="px-4 py-4 text-center text-slate-300">{{ $dailyLimit }} на день</td>
                            <td class="border-x-2 border-amber-400 bg-amber-400/10 px-4 py-4 text-center font-bold text-amber-200">Безлімітно</td>
                        </tr>
                        <tr class="border-b border-white/10">
                            <th scope="row" class="px-5 py-4 font-semibold text-white">Автоматичне виправлення оформлення</th>
                            <td class="px-4 py-4 text-center text-slate-400" aria-label="Недоступно">—</td>
                            <td class="border-x-2 border-amber-400 bg-amber-400/10 px-4 py-4 text-center font-bold text-amber-200">Так</td>
                        </tr>
                        <tr class="border-b border-white/10">
                            <th scope="row" class="px-5 py-4 font-semibold text-white">Розмір файлу .docx</th>
                            <td class="px-4 py-4 text-center text-slate-300">До {{ $baseMb }} МБ</td>
                            <td class="border-x-2 border-amber-400 bg-amber-400/10 px-4 py-4 text-center font-bold text-amber-200">До {{ $maxMb }} МБ</td>
                        </tr>
                        <tr class="border-b border-white/10">
                            <th scope="row" class="px-5 py-4 font-semibold text-white">Звіт із зауваженнями .docx</th>
                            <td class="px-4 py-4 text-center font-semibold text-emerald-300">Так</td>
                            <td class="border-x-2 border-amber-400 bg-amber-400/10 px-4 py-4 text-center font-semibold text-emerald-300">Так</td>
                        </tr>
                        <tr>
                            <th scope="row" class="px-5 py-4 font-semibold text-white">Завантаження виправленої роботи</th>
                            <td class="px-4 py-4 text-center text-slate-400" aria-label="Недоступно">—</td>
                            <td class="border-x-2 border-b-2 border-amber-400 bg-amber-400/10 px-4 py-4 text-center font-bold text-amber-200">Так</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <div id="pay" class="scroll-mt-20 {{ (! $monobank && ! $paypal) ? 'text-center' : 'rounded-2xl border border-gray-200 bg-white p-6 sm:p-8' }}">
            @if ($isPremium)
            <div class="text-center {{ $isAdmin || $isLifetime ? '' : 'mb-6 pb-6 border-b border-gray-100' }}">
                <p class="text-4xl mb-2"></p>
                <h2 class="text-2xl font-bold text-gray-900 mb-2">
                    @if ($premiumStatus) Статус «Преміум» діє {{ $premiumStatus }} @else У вас є статус «Преміум» @endif
                </h2>
                <p class="text-gray-600 mb-4">Дякуємо за підтримку проєкту! Безліміт перевірок і автовиправлення вже доступні.</p>
                <a href="{{ route('norm-control.index') }}" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-xl transition">Перевірити роботу</a>
            </div>
            @endif

            @if ($isAdmin || $isLifetime)
            {{-- «Преміум» без строку — платити нічого не треба --}}
            @elseif (! $user)
            <div class="text-center">
                <h2 class="text-xl font-bold text-gray-500 mb-2">{{ \App\Models\Payment::paymentsEnabled() ? 'Увійдіть, щоб зробити пожертву' : 'Увійдіть, щоб отримати «Преміум»' }}</h2>
                <p class="text-gray-400 mb-4">Статус «Преміум» надається вашому обліковому запису, тож спершу увійдіть або зареєструйтеся.</p>
                <div class="flex flex-col sm:flex-row justify-center gap-3">
                    <button type="button" @click="isLoginOpen = true" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-xl transition">Увійти</button>
                    <button type="button" @click="isRegisterOpen = true" class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-800 font-bold py-3 px-6 rounded-xl transition">Зареєструватися</button>
                </div>
            </div>
            @elseif (! $monobank && ! $paypal)
            {{-- Онлайн-оплату вимкнено (PREMIUM_PAYMENTS_ENABLED=false) — статус видає адміністратор --}}
            <div class="text-center">
                <a href="{{ \App\Models\Payment::TELEGRAM_URL }}" target="_blank" rel="noopener"
                    class="inline-flex min-h-16 items-center justify-center rounded-xl border border-sky-950/70 bg-sky-400/15 px-9 py-4 text-lg font-bold text-slate-200 shadow-xl shadow-sky-950/25 backdrop-blur-xl transition hover:bg-sky-400/25 hover:border-sky-950">
                    Для отримання Преміуму: напишіть {{ \App\Models\Payment::TELEGRAM_HANDLE }} у Telegram
                </a>
            </div>
            @else
            <h2 class="text-xl font-bold text-gray-900 mb-4">{{ $isPremium ? 'Продовжити «Преміум» або оформити назавжди' : 'Оберіть спосіб пожертви' }}</h2>
            <div class="grid {{ $monobank && $paypal ? 'md:grid-cols-2' : '' }} gap-4">

                @if ($monobank)
                <div class="rounded-xl border-2 border-gray-900 p-5">
                    <p class="font-extrabold text-lg text-gray-900 mb-1">monobank</p>
                    <p class="text-sm text-gray-500 mb-3">Банка monobank · будь-яка картка українського банку</p>

                    @if ($pending)
                    <ol class="list-decimal pl-5 space-y-2 text-sm text-gray-700 mb-4">
                        <li>Ваш код: <span class="font-mono text-2xl font-black tracking-widest text-gray-900 bg-amber-100 rounded px-2">{{ $pending->code }}</span></li>
                        <li>Відкрийте банку й переказуйте <strong>{{ $price }} грн</strong> (місяць) або <strong>{{ $lifetimePrice }} грн</strong> (назавжди) — тариф визначається сумою.</li>
                        <li>У полі <strong>«Коментар»</strong> вкажіть код <strong>{{ $pending->code }}</strong> — без нього пожертву не вдасться зарахувати.</li>
                        <li>@if ($monobankAuto) Статус активується автоматично протягом хвилини. @else Після переказу статус активує адміністратор. @endif</li>
                    </ol>
                    <div class="grid grid-cols-2 gap-2 mb-2">
                        <a href="{{ $jarUrl }}" target="_blank" rel="noopener" class="text-center bg-gray-900 hover:bg-black text-white font-bold py-3 px-2 rounded-xl transition">
                            {{ $price }} грн<span class="block text-xs font-normal text-gray-300">на місяць</span>
                        </a>
                        <a href="{{ $jarLifetimeUrl }}" target="_blank" rel="noopener" class="text-center bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 px-2 rounded-xl transition">
                            {{ $lifetimePrice }} грн<span class="block text-xs font-normal text-amber-100">назавжди</span>
                        </a>
                    </div>
                    @if ($monobankAuto)
                    <form action="{{ route('premium.monobank.check') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full bg-white border border-gray-300 hover:bg-gray-50 text-gray-800 font-semibold py-2.5 px-4 rounded-xl transition">
                            Я переказав(-ла) — перевірити
                        </button>
                    </form>
                    @endif
                    @else
                    <p class="text-sm text-gray-700 mb-4">Ми видамо персональний код — вкажіть його в коментарі до переказу, і статус активується автоматично.</p>
                    <form action="{{ route('premium.monobank') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full bg-gray-900 hover:bg-black text-white font-bold py-3 px-4 rounded-xl transition">Отримати код і підтримати</button>
                    </form>
                    @endif
                </div>
                @endif

                @if ($paypal)
                <div class="rounded-xl border-2 border-sky-200 p-5">
                    <p class="font-extrabold text-lg text-sky-800 mb-1">PayPal</p>
                    <p class="text-sm text-gray-500 mb-3">Для оплати з-за кордону (PayPal не працює з гривнею)</p>
                    <p class="text-sm text-gray-700 mb-4">Вас буде перенаправлено на сайт PayPal. Після оплати статус «Преміум» активується одразу.</p>
                    <form action="{{ route('premium.paypal') }}" method="POST" class="grid grid-cols-2 gap-2">
                        @csrf
                        <button type="submit" name="plan" value="month" class="bg-sky-500 hover:bg-sky-600 text-white font-bold py-3 px-2 rounded-xl transition">
                            {{ $paypalPrice }}<span class="block text-xs font-normal text-sky-100">на місяць</span>
                        </button>
                        <button type="submit" name="plan" value="lifetime" class="bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 px-2 rounded-xl transition">
                            {{ $paypalLifetimePrice }}<span class="block text-xs font-normal text-amber-100">назавжди</span>
                        </button>
                    </form>
                </div>
                @endif
            </div>

            <p class="mt-4 text-xs text-gray-500">
                Пожертва добровільна й неповоротна. {{ $price }} грн додають 1 місяць «Преміум», {{ $lifetimePrice }} грн — «Преміум» назавжди для вашого облікового запису.
                Проблеми з оплатою — пишіть {!! $admin !!} у Telegram.
                Детальніше — у <a href="{{ route('rules') }}#statuses" class="font-semibold text-indigo-600 underline">Правилах сервісу</a>.
            </p>
            @endif
        </div>

        @if (\App\Models\Payment::paymentsEnabled())
        <p class="mt-4 text-center text-sm text-gray-500">
            💛 Кошти пожертв використовуються на оплату хостингу та домену, розвиток і вдосконалення сервісу.
        </p>
        @endif
    </div>
</div>
@endsection