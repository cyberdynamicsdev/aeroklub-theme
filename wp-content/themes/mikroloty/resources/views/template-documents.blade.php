{{--
  Template Name: Dokumenty
--}}

@extends('layouts.app')

@section('content')
    @php
        the_post();
        $title = get_the_title();
        $labels = [
            'regulation' => __('Regulaminy', 'mikroloty'),
            'rule' => __('Przepisy sportowe', 'mikroloty'),
            'form' => __('Formularze', 'mikroloty'),
            'catalog' => __('Katalogi konkurencji', 'mikroloty'),
            'results' => __('Wyniki', 'mikroloty'),
            'other' => __('Inne', 'mikroloty'),
        ];

        // Without a known category a document lands in "Inne" instead of disappearing.
        $groups = array_fill_keys(array_keys($labels), []);
        $documents = get_posts(['post_type' => 'document', 'posts_per_page' => -1, 'orderby' => 'title', 'order' => 'ASC', 'suppress_filters' => false]);
        foreach ($documents as $document) {
            $file = get_field('file', $document->ID) ?: [];
            $category = get_field('category', $document->ID);
            $name = get_the_title($document);
            $description = (string) get_field('description', $document->ID);
            $groups[isset($labels[$category]) ? $category : 'other'][] = [
                'name' => $name,
                'description' => $description,
                'url' => $file['url'] ?? '',
                'meta' => implode(', ', array_filter([
                    strtoupper(pathinfo($file['filename'] ?? '', PATHINFO_EXTENSION)),
                    ! empty($file['filesize']) ? size_format($file['filesize']) : '',
                ])),
                'search' => mb_strtolower($name . ' ' . $description),
            ];
        }
        $groups = array_filter($groups);
        $js = fn ($value) => \Illuminate\Support\Js::from($value);
    @endphp

    <x-page-header :title="$title" :crumbs="[['label' => $title]]" />

    <section class="bg-white" style="padding-block:24px clamp(44px,6vw,72px);"
             x-data="{ q: '', has(texts) { const q = this.q.trim().toLowerCase(); return texts.some((text) => text.includes(q)); } }">
        <div class="container-site">
            @if ($groups)
                <label class="relative block max-w-[460px]">
                    <span class="sr-only">{{ __('Szukaj dokumentu…', 'mikroloty') }}</span>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="absolute left-4 top-1/2 -translate-y-1/2 text-ink-4 pointer-events-none" aria-hidden="true"><circle cx="11" cy="11" r="7" /><path d="M20 20l-4-4" /></svg>
                    <input type="search" x-model="q" placeholder="{{ __('Szukaj dokumentu…', 'mikroloty') }}" class="form-control" style="padding-left:46px;" />
                </label>

                @foreach ($groups as $slug => $items)
                    <div class="mt-10" x-show="has({{ $js(array_column($items, 'search')) }})">
                        <x-section-head :title="$labels[$slug]" />
                        <ul class="list-none m-0 bg-surface px-5 sm:px-6 py-2">
                            @foreach ($items as $item)
                                <li class="flex flex-wrap items-baseline justify-between gap-x-6 gap-y-1 py-3 border-t border-line-2 first:border-t-0" style="line-height:1.4;" x-show="has({{ $js([$item['search']]) }})">
                                    <div class="min-w-0">
                                        @if ($item['url'])
                                            <a href="{{ $item['url'] }}" target="_blank" rel="noopener" class="font-medium text-primary hover:underline" style="font-size:17px;">{{ $item['name'] }}</a>
                                        @else
                                            <span class="font-medium text-ink" style="font-size:17px;">{{ $item['name'] }}</span>
                                        @endif
                                        @if ($item['description'])
                                            <div class="text-ink-3 mt-0.5" style="font-size:15px;">{{ $item['description'] }}</div>
                                        @endif
                                    </div>
                                    <span class="flex-none text-ink-3" style="font-size:14.4px;">{{ $item['meta'] }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach

                <p class="text-ink-3 m-0 mt-10" role="status"><span x-cloak x-show="! has({{ $js(array_merge(...array_map(fn ($items) => array_column($items, 'search'), array_values($groups)))) }})">{{ __('Nie znaleziono dokumentów.', 'mikroloty') }}</span></p>
            @else
                <p class="text-ink-3 m-0">{{ __('Brak dokumentów do wyświetlenia.', 'mikroloty') }}</p>
            @endif
        </div>
    </section>
@endsection
