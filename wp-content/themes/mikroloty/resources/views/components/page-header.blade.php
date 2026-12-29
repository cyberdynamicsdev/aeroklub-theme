{{--
  Baner podstrony, jak w paralotniach: zdjęcie z fioletowym przejściem w szerokości treści.
  Wstęp (`lead`) stoi pod banerem. Przejście jest już w pliku page-header.jpg (2400x800), bez nakładki w CSS.
--}}
@props([
    'title' => '',
    'lead' => null,
    'crumbs' => [],   // [['label' => ..., 'url' => ...], ...] - last item without url = current page
])

<section class="bg-white">
    <div class="container-site">
        <div class="relative overflow-hidden bg-primary text-white flex flex-col justify-center min-h-[175px] px-6 sm:px-8 py-7">
            <img src="{{ get_theme_file_uri('resources/images/page-header.jpg') }}" alt="" class="absolute inset-0 w-full h-full object-cover object-[25%_70%] md:object-[50%_70%]" />
            <div class="relative">
                <h1 class="font-heading font-bold m-0 text-[32px]/[1.2] md:text-[40px]/[1.2]">{{ $title }}</h1>
                <nav class="mt-2.5" style="font-size:15px;line-height:1.4;" aria-label="{{ __('Okruszki', 'mikroloty') }}">
                    <a href="{{ home_url('/') }}" class="underline hover:no-underline">{{ __('Strona główna', 'mikroloty') }}</a>
                    @foreach ($crumbs as $c)
                        /
                        @if (! empty($c['url']))
                            <a href="{{ $c['url'] }}" class="underline hover:no-underline">{{ $c['label'] }}</a>
                        @else
                            <span aria-current="page">{{ $c['label'] }}</span>
                        @endif
                    @endforeach
                </nav>

                {{ $slot }}
            </div>
        </div>

        @if ($lead)
            <p class="text-ink-3 m-0 mt-6" style="font-size:17px;line-height:1.5;max-width:820px;">{{ $lead }}</p>
        @endif
    </div>
</section>
