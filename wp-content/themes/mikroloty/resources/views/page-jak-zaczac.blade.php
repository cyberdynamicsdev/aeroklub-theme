@extends('layouts.app')

@section('content')
    @while (have_posts())
        @php the_post(); @endphp
        @php
            $content = get_the_content();
            // Questions already answered in the page text are not repeated.
            $questions = array_filter(
                get_posts(['post_type' => 'faq', 'posts_per_page' => -1, 'orderby' => 'menu_order', 'order' => 'ASC', 'meta_key' => 'group', 'meta_value' => 'start', 'suppress_filters' => false]),
                fn ($question) => ! str_contains($content, get_the_title($question)),
            );
            $contactUrl = mikroloty_start_contact_url();
        @endphp

        <x-page-header :title="get_the_title()" :lead="has_excerpt() ? get_the_excerpt() : null" :crumbs="[['label' => get_the_title()]]" />

        <section class="bg-white" style="padding-block:clamp(32px,4vw,48px) clamp(44px,6vw,72px);">
            <div class="container-site"><div class="grid gap-y-14" style="max-width:900px;">
                @if ($content)
                    <div class="prose prose-lg prose-headings:font-heading prose-headings:font-bold prose-headings:text-primary prose-a:text-primary prose-h2:first:mt-0" style="max-width:820px;">
                        @php the_content(); @endphp
                    </div>
                @endif

                @if ($questions)
                    <div>
                        <x-section-head :title="__('Częste pytania', 'mikroloty')" />
                        <x-faq-list :questions="$questions" />
                    </div>
                @endif

                @if ($contactUrl)
                    <x-contact-box :title="__('Chcesz wystartować?', 'mikroloty')" :url="$contactUrl" />
                @endif
            </div></div>
        </section>
    @endwhile
@endsection
