{{--
  Season (year) switcher for the Kadra page. Expects: $activeTermId (int|null).
--}}
@php
    $seasons = mikroloty_seasons();
@endphp

@if (count($seasons) > 1)
    <nav class="flex flex-wrap gap-2 mb-10" aria-label="{{ __('Sezon', 'mikroloty') }}">
        @foreach ($seasons as $season)
            @php $active = $season->term_id === $activeTermId; @endphp
            <a href="{{ get_term_link($season) }}" @if ($active) aria-current="page" @endif
               class="font-medium transition-colors {{ $active ? 'bg-primary text-white' : 'text-ink hover:text-primary' }}"
               style="font-size:18px;line-height:22px;padding:7px 18px;">{{ $season->name }}</a>
        @endforeach
    </nav>
@endif
