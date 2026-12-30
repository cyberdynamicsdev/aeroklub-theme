{{-- Ogłoszenie na górze podstron: jedna linijka z linkiem. Granat z identyfikacji WMC 2027. --}}
@if ($announcement = mikroloty_announcement())
    <a href="{{ esc_url($announcement['url']) }}" target="_blank" rel="noopener" class="group block text-white" style="background:#040f2e;">
        <span class="container-site flex flex-wrap items-baseline justify-center gap-x-4 py-2.5 text-center" style="font-size:15px;line-height:1.4;">
            <strong class="font-semibold underline underline-offset-4 group-hover:no-underline">{{ $announcement['title'] }}</strong>
            @if ($announcement['details'])
                <span>{{ $announcement['details'] }}</span>
            @endif
        </span>
    </a>
@endif
