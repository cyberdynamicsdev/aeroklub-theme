@php
    $description = get_field('footer_description', 'option') ?: 'Komisja Mikrolotowa Aeroklubu Polskiego - organizacja sportu mikrolotowego w Polsce.';
    $address = get_field('footer_address', 'option') ?: "Aeroklub Polski<br>ul. Wybrzeże Gdyńskie 4<br>01-531 Warszawa";
    $columns = get_field('footer_columns', 'option') ?: [];
    $bottomLinks = get_field('footer_bottom_links', 'option') ?: [];
    $copyright = get_field('footer_copyright', 'option') ?: '© 1999-2026 Aeroklub Polski. Wszelkie prawa zastrzeżone.';
@endphp

<footer class="bg-primary text-onprimary-2">
    <div class="container-site grid gap-10" style="grid-template-columns:repeat(auto-fit,minmax(200px,1fr));padding-block:clamp(48px,7vw,72px);">
        {{-- Logo + address column --}}
        <div>
            <x-logo variant="footer" class="mb-[18px]" />
            <p class="mb-4 text-onprimary-3" style="font-size:13.5px;line-height:1.6;max-width:260px;">{{ mikroloty_t($description) }}</p>
            <div class="text-onprimary-3" style="font-size:13px;line-height:1.7;">{!! mikroloty_t($address) !!}</div>
        </div>

        {{-- Link columns --}}
        @forelse ($columns as $column)
            <div>
                <h4 class="font-heading font-bold uppercase text-white mb-[18px]" style="font-size:12.5px;letter-spacing:0.12em;">{{ mikroloty_t($column['title']) }}</h4>
                <ul class="list-none m-0 p-0 flex flex-col gap-[11px]">
                    @foreach (($column['links'] ?: []) as $link)
                        <li><a href="{{ $link['url'] }}" class="text-onprimary-2 hover:text-accent" style="font-size:14px;">{{ mikroloty_t($link['label']) }}</a></li>
                    @endforeach
                </ul>
            </div>
        @empty
            @php
                // Links without an existing page are left out.
                $competitions = get_post_type_archive_link('competition');
                $documents = mikroloty_page_url('dokumenty');
                $fallback = [
                    'Komisja' => ['O komisji' => mikroloty_page_url('o-komisji'), 'Zarząd' => mikroloty_page_url('zarzad'), 'Kadra narodowa' => get_post_type_archive_link('athlete'), 'Kontakt' => mikroloty_page_url('kontakt')],
                    'Sport' => ['Kalendarz zawodów' => $competitions, 'Wyniki' => $competitions, 'Przepisy sportowe' => $documents, 'Jak zacząć startować' => mikroloty_page_url('jak-zaczac')],
                    'Pomoc' => ['FAQ' => mikroloty_page_url('faq'), 'Dokumenty do pobrania' => $documents, 'Przydatne linki' => mikroloty_page_url('przydatne-linki'), 'aeroklub-polski.pl' => 'https://www.aeroklub-polski.pl/'],
                ];
            @endphp
            @foreach ($fallback as $title => $links)
                <div>
                    <h4 class="font-heading font-bold uppercase text-white mb-[18px]" style="font-size:12.5px;letter-spacing:0.12em;">{{ $title }}</h4>
                    <ul class="list-none m-0 p-0 flex flex-col gap-[11px]">
                        @foreach (array_filter($links) as $label => $url)
                            <li><a href="{{ $url }}" class="text-onprimary-2 hover:text-accent" style="font-size:14px;">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        @endforelse
    </div>

    {{-- Bottom bar --}}
    <div class="bg-white text-ink-3 border-t border-line">
        <div class="container-site flex flex-wrap items-center justify-between gap-x-6 gap-y-2.5 py-5" style="font-size:12.5px;">
            <span>{{ mikroloty_t($copyright) }}</span>
            @if ($bottomLinks)
                <div class="flex gap-5">
                    @foreach ($bottomLinks as $link)
                        <a href="{{ $link['url'] }}" class="text-ink-3 hover:text-primary">{{ mikroloty_t($link['label']) }}</a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</footer>
