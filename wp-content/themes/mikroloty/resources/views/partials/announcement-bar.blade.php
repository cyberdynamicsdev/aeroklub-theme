{{-- Ogłoszenie na górze każdej strony: jedna linijka z linkiem. Gradient z identyfikacji WMC 2027, jak na banerze. --}}
@if ($announcement = mikroloty_announcement())
    <a href="{{ esc_url($announcement['url']) }}" target="_blank" rel="noopener" class="group block text-white" style="background:linear-gradient(150deg,#040f2e 0%,#1a408c 54%,#e52e2e 100%);">
        <span class="container-site flex flex-wrap items-baseline justify-center gap-x-4 py-2.5 text-center uppercase" style="font-size:15px;line-height:1.4;letter-spacing:0.02em;">
            <strong class="font-semibold underline-offset-4 group-hover:underline">{!! preg_replace('/\b(\d+)(st|nd|rd|th)\b/i', '$1<sup style="font-size:0.65em;top:-0.383em;">$2</sup>', e($announcement['title'])) !!}</strong>
            @if ($announcement['details'])
                <span>{{ $announcement['details'] }}</span>
            @endif
        </span>
    </a>
@endif
