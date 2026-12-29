@extends('layouts.app')

@section('content')
    @while (have_posts())
        @php the_post(); @endphp
        @php
            $photos = [];
            foreach (get_field('photos') ?: [] as $photo) {
                $photos[] = [
                    'id' => $photo['ID'],
                    'url' => wp_get_attachment_image_url($photo['ID'], '2048x2048') ?: $photo['url'],
                    'alt' => $photo['alt'] ?: sprintf(__('%1$s, zdjęcie %2$d', 'mikroloty'), get_the_title(), count($photos) + 1),
                    'caption' => $photo['caption'] ?: '',
                ];
            }
        @endphp

        <x-page-header
            :title="get_the_title()"
            :crumbs="[['label' => __('Galeria', 'mikroloty'), 'url' => get_post_type_archive_link('album')], ['label' => get_the_title()]]" />

        <section class="bg-white" style="padding-block:clamp(24px,3vw,32px) clamp(44px,6vw,72px);">
            <div class="container-site" x-data="lightbox({{ \Illuminate\Support\Js::from($photos) }})">
                @if ($photos)
                    <div class="grid gap-3 sm:gap-5 grid-cols-2 sm:grid-cols-3 lg:grid-cols-4">
                        @foreach ($photos as $i => $photo)
                            {{-- Bez JS link po prostu otwiera zdjęcie. --}}
                            <a href="{{ $photo['url'] }}" x-on:click.prevent="open({{ $i }})" class="block relative overflow-hidden aspect-[3/2] bg-placeholder">
                                {!! wp_get_attachment_image($photo['id'], 'medium_large', false, ['class' => 'absolute inset-0 w-full h-full object-cover', 'alt' => $photo['alt'], 'sizes' => '(min-width: 1024px) 275px, (min-width: 640px) 33vw, 50vw']) !!}
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-ink-3 m-0">{{ __('Zdjęcia dodamy wkrótce.', 'mikroloty') }}</p>
                @endif

                <a href="{{ get_post_type_archive_link('album') }}" class="btn btn-quiet mt-12">{{ __('Wróć do galerii', 'mikroloty') }}</a>

                {{-- Natywny <dialog>: Esc, blokada tła i powrót fokusu są wbudowane. --}}
                <dialog x-ref="dialog" class="lightbox" aria-label="{{ __('Podgląd zdjęcia', 'mikroloty') }}"
                        x-on:click.self="close()" x-on:keydown.left.prevent="move(-1)" x-on:keydown.right.prevent="move(1)"
                        x-on:touchstart.passive="touchX = $event.changedTouches[0].clientX" x-on:touchend.passive="swipe($event.changedTouches[0].clientX)">
                    <img x-bind:src="photo.url" x-bind:alt="photo.alt" class="lightbox-image" />
                    <p class="lightbox-caption" aria-live="polite"><span x-text="`${index + 1} / ${photos.length}`"></span><span x-show="photo.caption" x-text="`, ${photo.caption}`"></span></p>
                    <button type="button" class="lightbox-btn top-3 right-3" x-on:click="close()" aria-label="{{ __('Zamknij', 'mikroloty') }}"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" /></svg></button>
                    <button type="button" class="lightbox-btn left-3 top-1/2 -translate-y-1/2" x-show="photos.length > 1" x-on:click="move(-1)" aria-label="{{ __('Poprzednie zdjęcie', 'mikroloty') }}"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 5l-7 7 7 7" /></svg></button>
                    <button type="button" class="lightbox-btn right-3 top-1/2 -translate-y-1/2" x-show="photos.length > 1" x-on:click="move(1)" aria-label="{{ __('Następne zdjęcie', 'mikroloty') }}"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 5l7 7-7 7" /></svg></button>
                </dialog>
            </div>
        </section>
    @endwhile
@endsection
