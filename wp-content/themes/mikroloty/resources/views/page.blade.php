@extends('layouts.app')

@section('content')
    @while (have_posts())
        @php the_post(); @endphp        <x-page-header :title="get_the_title()" :lead="has_excerpt() ? get_the_excerpt() : null" :crumbs="[['label' => get_the_title()]]" />

        @if (get_the_content())
            <section class="bg-white" style="padding-block:clamp(48px,7vw,80px);">
                <div class="container-site"><div style="max-width:820px;">
                    <div class="prose prose-lg max-w-none prose-headings:font-heading prose-headings:font-bold prose-headings:text-primary prose-a:text-primary prose-img:shadow-sm">
                        @php the_content(); @endphp                    </div>
                </div></div>
            </section>
        @endif
    @endwhile
@endsection
