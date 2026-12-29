{{-- Kafelek albumu, jak w galerii paralotni: zdjęcie 4:3, tytuł w lewym dolnym rogu, zbliżenie po najechaniu. --}}
@props(['id'])

@php
    $cover = get_post_thumbnail_id($id) ?: (get_post_meta($id, 'photos', true)[0] ?? 0);
@endphp

<article class="group relative overflow-hidden aspect-[4/3] bg-placeholder">
    @if ($cover)
        {!! wp_get_attachment_image($cover, 'large', false, ['class' => 'absolute inset-0 w-full h-full object-cover transition-transform duration-[350ms] ease-in-out group-hover:scale-105 group-focus-within:scale-105', 'alt' => '', 'sizes' => '(min-width: 1024px) 370px, (min-width: 640px) 50vw, 100vw']) !!}
    @endif
    <div class="album-overlay absolute inset-0"></div>
    <a href="{{ get_permalink($id) }}" class="absolute inset-0 flex items-end px-6 pt-6 pb-[34px] focus-visible:-outline-offset-4">
        <h3 class="font-heading font-bold text-white m-0" style="font-size:20px;line-height:1.3;">{{ get_the_title($id) }}</h3>
    </a>
</article>
