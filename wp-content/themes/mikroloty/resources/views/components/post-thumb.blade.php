{{-- Zdjęcie wpisu wypełniające rodzica (rodzic: relative + overflow-hidden); bez zdjęcia — sygnet AP. --}}
@props(['id', 'size' => 'large'])

@if (has_post_thumbnail($id))
    {!! get_the_post_thumbnail($id, $size, ['class' => 'absolute inset-0 w-full h-full object-cover']) !!}
@else
    <span class="absolute inset-0 flex items-center justify-center bg-placeholder">
        <img src="{{ get_theme_file_uri('resources/images/ap-signet.png') }}" alt="" class="h-1/2 w-auto max-h-[120px] opacity-40 saturate-0" />
    </span>
@endif
