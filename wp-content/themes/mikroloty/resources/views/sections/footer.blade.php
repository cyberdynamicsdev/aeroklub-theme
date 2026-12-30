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
                $contact = mikroloty_page_url('kontakt');
                // Chosen in the panel; a document without a file leads to the documents page.
                $regulations = [];
                foreach (get_field('footer_regulations', 'option') ?: [] as $id) {
                    $regulations[get_the_title($id)] = get_field('file', $id)['url'] ?? $documents;
                }
                $fallback = [
                    'Regulaminy' => $regulations,
                    // TODO: link the current cup from FlyResult Competitions (series) once the theme uses the plugin.
                    'Sport' => ['Kalendarz zawodów' => $competitions, 'Puchar Polski' => mikroloty_page_url('ranking'), 'Jak zacząć startować' => mikroloty_page_url('jak-zaczac')],
                    'Pomoc' => ['Kontakt' => $contact, 'FAQ' => mikroloty_page_url('faq'), 'Dokumenty do pobrania' => $documents],
                ];
            @endphp
            @foreach (array_filter($fallback) as $title => $links)
                <div>
                    <h4 class="font-heading font-bold uppercase text-white mb-[18px]" style="font-size:12.5px;letter-spacing:0.12em;">{{ $title }}</h4>
                    <ul class="list-none m-0 p-0 flex flex-col gap-[11px]">
                        @foreach (array_filter($links) as $label => $url)
                            <li><a href="{{ $url }}" class="text-onprimary-2 hover:text-accent" style="font-size:14px;">{{ $label }}</a></li>
                        @endforeach
                        @if ($title === 'Regulaminy' && $documents)
                            <li><a href="{{ $documents }}" class="inline-flex items-center gap-1.5 text-onprimary-3 opacity-80 hover:text-accent hover:opacity-100" style="font-size:14px;">{{ __('Wszystkie dokumenty', 'mikroloty') }}<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg></a></li>
                        @endif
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
