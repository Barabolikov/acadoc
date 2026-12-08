<div class="mx-auto grid max-w-7xl grid-cols-2 items-center gap-x-5 gap-y-2 px-4 py-2 sm:px-6 lg:grid-cols-4 lg:px-8">
    @foreach ([
    ['Кілька секунд', 'M13 10V3L4 14h7v7l9-11h-7z'],
    ['Конфіденційно', 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z'],
    ['ДСТУ та ЄСКД', 'M9 12l2 2 4-4m5.6-4A12 12 0 0112 2.9 12 12 0 013.4 6 12 12 0 003 9c0 5.6 3.8 10.3 9 11.6 5.2-1.3 9-6 9-11.6 0-1-.1-2-.4-3z'],
    ] as [$title, $icon])
    <div class="flex min-w-0 items-center gap-2 sm:gap-2.5">
        <div class="flex h-6 w-6 shrink-0 items-center justify-center text-sky-100 sm:h-7 sm:w-7">
            <svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}" />
            </svg>
        </div>
        <p class="min-w-0 break-words font-extrabold text-white text-xs sm:text-base">{{ $title }}</p>
    </div>
    @endforeach

    <a href="{{ route('premium') }}" class="flex min-w-0 items-center gap-2.5">
        <div class="flex h-6 w-6 shrink-0 items-center justify-center text-sky-100 sm:h-7 sm:w-7">
            <svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.3 6.3a4.5 4.5 0 016.4 0L12 7.6l1.3-1.3a4.5 4.5 0 116.4 6.4L12 20.4l-7.7-7.7a4.5 4.5 0 010-6.4z" />
            </svg>
        </div>
        <p class="acadoc-free-shimmer min-w-0 break-words text-xs font-extrabold uppercase transition sm:text-base">{{ \App\Models\Payment::paymentsEnabled() ? 'Підтримайте Acadoc' : 'Преміум-акаунт' }}</p>
    </a>
</div>