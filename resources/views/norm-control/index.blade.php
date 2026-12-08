@extends('layouts.app')

@section('title', 'Завантаження роботи | Acadoc')

@section('content')
<style>
    .norm-control-upload-page {
        min-height: calc(100vh - 56px);
        background:
            linear-gradient(rgba(15, 23, 42, 0.58), rgba(15, 23, 42, 0.72)),
            url('/photo/2.jpg') center / cover no-repeat;
    }
</style>

<div class="norm-control-upload-page">
    <div class="w-full mx-0 px-4 sm:px-6 lg:px-8 py-10">
        <div class="mb-8 text-left lg:pl-[150px]">
            <p class="text-sm font-bold uppercase tracking-wider text-sky-200">Нормоконтроль</p>
            <h1 class="mt-2 text-3xl sm:text-4xl font-black text-white">Завантаження курсової чи дипломної роботи</h1>
            <p class="mt-3 max-w-2xl text-sky-100/75">Ваші дані залишаються конфіденційними й не зберігаються після обробки.</p>
        </div>

        <div class="grid gap-6 lg:grid-cols-[620px_280px] lg:justify-center lg:gap-[75px]">
            <div class="rounded-2xl border border-white/20 bg-white/10 p-7 sm:p-9 shadow-2xl backdrop-blur-xl">
                @if ($errors->any())
                <div class="mb-5 rounded-xl border border-rose-300/30 bg-rose-950/30 px-4 py-3 text-sm text-rose-100">
                    <ul class="space-y-1">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('norm-control.process') }}" method="POST" enctype="multipart/form-data" class="space-y-7">
                    @csrf

                    <label for="document" class="flex min-h-60 cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-sky-300/45 bg-sky-400/10 px-8 py-10 text-center transition hover:border-sky-200 hover:bg-sky-400/15">
                        <svg class="mb-4 h-12 w-12 text-sky-200" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M16 8l-4-4-4 4M12 4v12" />
                        </svg>
                        <span class="text-lg font-bold text-white">Оберіть документ .docx</span>
                        <span class="mt-2 text-sm text-sky-100/70">Максимум {{ $maxUploadMb }} МБ</span>
                        <input id="document" name="document" type="file" accept=".docx,application/vnd.openxmlformats-officedocument.wordprocessingml.document" required class="sr-only">
                    </label>

                    <x-turnstile bag="default" />

                    <button type="submit" class="w-full rounded-xl bg-sky-400/20 px-5 py-4 font-bold text-white border border-sky-300/40 shadow-lg transition hover:bg-sky-400/30 disabled:cursor-not-allowed disabled:opacity-60">
                        Перевірити документ
                    </button>
                </form>
            </div>

            <aside class="space-y-6">
                <div class="rounded-2xl border border-white/20 bg-slate-950/15 p-7 backdrop-blur-xl">
                    <p class="text-xs font-bold uppercase tracking-wider text-sky-200">Ліміт перевірок</p>
                    @if ($isPremium)
                    <p class="mt-2 text-xl font-black text-amber-200">Безлімітно</p>
                    <p class="mt-1 text-sm text-sky-100/70">Статус Premium активний.</p>
                    @else
                    <p class="mt-2 text-xl font-black text-white">{{ $remainingChecks }} з {{ $dailyLimit }}</p>
                    <p class="mt-1 text-sm text-sky-100/70">перевірок доступно сьогодні.</p>
                    @endif
                </div>

                <div class="rounded-2xl border border-white/20 bg-slate-950/15 p-7 backdrop-blur-xl">
                    <p class="text-xs font-bold uppercase tracking-wider text-sky-200">Що перевіряється</p>
                    <ul class="mt-5 space-y-3 text-sm text-white/85">
                        <li>• Поля та формат сторінки</li>
                        <li>• Шрифти та інтервали</li>
                        <li>• Заголовки й структуру</li>
                        <li>• Таблиці, рисунки та підписи</li>
                    </ul>
                </div>
            </aside>
        </div>
    </div>
</div>
@endsection