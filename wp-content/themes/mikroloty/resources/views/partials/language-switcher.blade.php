{{--
  Language switcher. Shown only when Polylang has at least two languages.
--}}
@php
    $languages = function_exists('pll_the_languages')
        ? (pll_the_languages(['raw' => 1, 'hide_if_empty' => 0]) ?: [])
        : [];
@endphp

@if (count($languages) > 1)
    <div class="inline-flex border border-line-2 text-xs font-bold md:ml-1.5">
        @foreach ($languages as $lang)
            <a href="{{ $lang['url'] }}"
               class="px-[13px] py-[6px] {{ $lang['current_lang'] ? 'bg-primary text-white' : 'text-ink-3' }}">
                {{ strtoupper($lang['slug']) }}
            </a>
        @endforeach
    </div>
@endif
