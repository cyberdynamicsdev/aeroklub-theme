@props([
    'title' => '',
    'lead' => null,
    'crumbs' => [],   // [['label' => ..., 'url' => ...], ...] — last item without url = current page
    'width' => 'wide', // wide (1240) | narrow (820)
])

@php
    $maxw = $width === 'narrow' ? 'max-width:820px;' : '';
@endphp

<section class="bg-primary text-white">
    <div class="container-site" style="{{ $maxw }}padding-block:clamp(40px,6vw,68px);">
        <nav class="mb-4 text-onprimary-2" style="font-size:12.5px;" aria-label="{{ __('Okruszki', 'mikroloty') }}">
            <a href="{{ home_url('/') }}" class="text-onprimary-2 hover:text-white">{{ __('Home', 'mikroloty') }}</a>
            @foreach ($crumbs as $c)
                <span class="mx-2">/</span>
                @if (! empty($c['url']))
                    <a href="{{ $c['url'] }}" class="text-onprimary-2 hover:text-white">{{ $c['label'] }}</a>
                @else
                    <span class="text-white">{{ $c['label'] }}</span>
                @endif
            @endforeach
        </nav>

        <h1 class="font-heading font-bold m-0" style="font-size:clamp(30px,4.6vw,48px);">{{ $title }}</h1>

        @if ($lead)
            <p class="text-onprimary m-0 mt-3.5" style="font-size:clamp(15px,1.4vw,17px);max-width:640px;">{{ $lead }}</p>
        @endif

        {{ $slot }}
    </div>
</section>
