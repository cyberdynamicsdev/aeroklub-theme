{{--
  Wiersz zawodów: strona główna i /zawody/. Cały wiersz jest linkiem (after:inset-0),
  przycisk leży nad nim. `actions` - pokaż „Zapisz się” / „Śledź na żywo” / „Wyniki”.
--}}
@props(['id', 'actions' => false])

@php
    $startRaw = (string) get_post_meta($id, 'start_date', true);
    $start = \DateTime::createFromFormat('!Ymd', $startRaw);
    $meta = array_filter([mikroloty_date_range($startRaw, get_post_meta($id, 'end_date', true)), get_field('location', $id)]);
    $badge = mikroloty_competition_badge($id);
    $state = mikroloty_competition_state($id);
    $liveUrl = $actions && $state === 'ongoing' ? get_field('live_url', $id) : '';
    $signupUrl = $actions ? mikroloty_competition_signup_url($id) : '';
    $hasResults = $actions && $state === 'finished' && get_field('results', $id);
@endphp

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
