{{--
  Wiersz zawodów: strona główna i /zawody/. Cały wiersz jest linkiem (after:inset-0),
  przycisk leży nad nim. `actions` - pokaż „Zapisz się” / „Śledź na żywo” / „Wyniki”.
--}}
@props(['id', 'actions' => false])

@php
    $competition = mikroloty_competition((int) $id);
    $start = \DateTime::createFromFormat('!Y-m-d', (string) ($competition['start_date'] ?? ''));
    $meta = $competition ? array_filter([mikroloty_date_range($competition['start_date'], $competition['end_date']), $competition['location']]) : [];
    $badge = $competition ? mikroloty_competition_badge($competition) : null;
    $status = $competition['status'] ?? '';
    $liveUrl = $actions && $status === 'ongoing' ? $competition['external_url'] : '';
    $signupUrl = $actions && $competition ? mikroloty_competition_signup_url($competition) : '';
    $hasResults = $actions && $status === 'finished' && $competition['has_results'];
@endphp

@if ($competition)
<article class="group relative flex items-center gap-4 py-4 border-t border-line first:border-t-0 first:pt-0">
    <div class="flex-none self-start sm:self-center bg-primary text-white text-center font-heading font-bold" style="width:60px;padding:9px 0 8px;">
        <span class="block" style="font-size:24px;line-height:1;">{{ $start ? $start->format('j') : '-' }}</span>
        <span class="block uppercase mt-1" style="font-size:12.8px;line-height:1.2;">{{ $start ? mikroloty_month_abbr((int) $start->format('n')) : '' }}</span>
    </div>
    <div class="flex-1 min-w-0 sm:flex sm:items-center sm:gap-6">
        <div class="flex-1 min-w-0">
            <h3 class="font-heading font-semibold text-ink group-hover:text-primary m-0" style="font-size:17px;line-height:1.2;">
                <a href="{{ get_permalink($id) }}" class="after:absolute after:inset-0">{{ get_the_title($id) }}</a>
                @if ($badge)
                    <span class="title-badge {{ $badge['classes'] }}">{{ $badge['label'] }}</span>
                @endif
            </h3>
            @if ($meta)
                <div class="text-ink-3 mt-1" style="font-size:14.4px;line-height:1.4;">{{ implode(', ', $meta) }}</div>
            @endif
        </div>
        @if ($liveUrl)
            <a href="{{ esc_url($liveUrl) }}" target="_blank" rel="noopener" class="btn btn-primary relative z-[1] mt-3 sm:mt-0">{{ __('Śledź na żywo', 'mikroloty') }}</a>
        @elseif ($signupUrl)
            <a href="{{ esc_url($signupUrl) }}" target="_blank" rel="noopener" class="btn btn-primary relative z-[1] mt-3 sm:mt-0">{{ __('Zapisz się', 'mikroloty') }}</a>
        @elseif ($hasResults)
            <a href="{{ get_permalink($id) }}#wyniki" class="btn btn-quiet relative z-[1] mt-3 sm:mt-0">{{ __('Wyniki', 'mikroloty') }}</a>
        @endif
    </div>
</article>
@endif
