{{-- Zachęta do kontaktu na końcu strony: FAQ i „Jak zacząć”. --}}
@props(['title' => '', 'url' => ''])

<div class="bg-surface flex flex-wrap gap-5 items-center justify-between" style="padding:clamp(24px,3vw,32px);">
    <div>
        <h2 class="font-heading font-bold text-primary m-0 mb-1.5" style="font-size:22px;">{{ $title }}</h2>
        <p class="m-0 text-ink-3" style="font-size:15px;">{{ __('Napisz do nas - chętnie pomożemy postawić pierwsze kroki w sporcie mikrolotowym.', 'mikroloty') }}</p>
    </div>
    <a href="{{ $url }}" class="btn btn-primary whitespace-nowrap">{{ __('Skontaktuj się', 'mikroloty') }}</a>
</div>
