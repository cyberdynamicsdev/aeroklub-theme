@extends('layouts.app')

@section('content')
    @while (have_posts())
        @php the_post(); @endphp
        @php
            $state = mikroloty_competition_state(get_the_ID());
            $status = mikroloty_competition_status($state);
            $liveUrl = $state === 'ongoing' ? get_field('live_url') : '';
            $date = mikroloty_date_range(get_field('start_date'), get_field('end_date'));
            $location = get_field('location');
            $results = get_field('results') ?: [];
            $documents = get_field('documents') ?: [];
            $signupUrl = mikroloty_competition_signup_url(get_the_ID());
            $deadline = $state === 'planned' ? mikroloty_date_range(get_field('signup_deadline')) : '';
            $related = array_filter((array) get_field('related_posts'), fn ($id) => $id && get_post_status($id) === 'publish');
        @endphp

        <x-page-header
            :title="get_the_title()"
            :crumbs="[['label' => __('Zawody', 'mikroloty'), 'url' => get_post_type_archive_link('competition')], ['label' => get_the_title()]]">
            <div class="flex flex-wrap items-center gap-x-6 gap-y-3 mt-5 text-white" style="font-size:17px;line-height:1.3;">
                @if ($date)
                    <span class="inline-flex items-center gap-2"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 2v4M16 2v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z" /></svg>{{ $date }}</span>
                @endif
                @if ($location)
                    <span class="inline-flex items-center gap-2"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z" /><circle cx="12" cy="10" r="3" /></svg>{{ $location }}</span>
                @endif
                <span class="title-badge {{ $status['classes'] }}" style="margin-left:0;">{{ $status['label'] }}</span>
            </div>
            @if ($liveUrl)
                <a href="{{ esc_url($liveUrl) }}" target="_blank" rel="noopener" class="btn btn-primary mt-7">{{ __('Śledź na żywo', 'mikroloty') }}</a>
            @endif
            @if ($signupUrl || $deadline)
                <div class="flex flex-wrap items-center gap-x-5 gap-y-3 mt-7">
                    @if ($signupUrl)
                        <a href="{{ esc_url($signupUrl) }}" target="_blank" rel="noopener" class="btn btn-primary">{{ __('Zapisz się', 'mikroloty') }}</a>
                    @endif
                    @if ($deadline)
                        <span style="font-size:17px;line-height:1.3;">{{ __('Zgłoszenia do', 'mikroloty') }} {{ $deadline }}</span>
                    @endif
                </div>
            @endif
        </x-page-header>

        <section style="padding-block:clamp(32px,5vw,64px);" class="bg-white">
            <div class="container-site">
                <div class="grid gap-y-14" style="max-width:820px;">

                @if (has_post_thumbnail())
                    {!! get_the_post_thumbnail(get_the_ID(), 'full', ['class' => 'block w-full object-cover', 'style' => 'aspect-ratio:3/2;', 'sizes' => '(max-width: 860px) 100vw, 820px']) !!}
                @endif

                @if ($state !== 'finished' && ! get_the_content() && ! $results && ! $documents && ! $related)
                    <p class="text-ink-3 m-0" style="font-size:17px;">{{ __('Szczegóły podamy wkrótce.', 'mikroloty') }}</p>
                @endif

                @if (get_the_content())
                    <div class="prose prose-lg max-w-none prose-headings:font-heading prose-headings:font-bold prose-headings:text-primary prose-a:text-primary">
                        @php the_content(); @endphp                    </div>
                @endif

                {{-- Results --}}
                @if ($results)
                    <div id="wyniki" style="scroll-margin-top:110px;">
                        <h2 class="section-title heading-line mb-6">{{ __('Wyniki', 'mikroloty') }}</h2>
                        <div class="border border-line">
                            <div class="flex items-center gap-4 px-[18px] py-3 bg-surface uppercase font-bold text-ink-4" style="font-size:11.5px;letter-spacing:0.06em;">
                                <span style="flex:0 0 48px;">{{ __('Msc.', 'mikroloty') }}</span>
                                <span class="flex-1">{{ __('Pilot', 'mikroloty') }}</span>
                                <span>{{ __('Wynik', 'mikroloty') }}</span>
                            </div>
                            @foreach ($results as $row)
                                @php $place = (int) ($row['place'] ?? 0); @endphp
                                <div class="flex items-center gap-4 px-[18px] py-3.5 border-t border-line-3" style="font-size:15px;">
                                    <span class="font-heading font-bold flex items-center justify-center {{ $place >= 1 && $place <= 3 ? 'bg-accent text-primary' : 'bg-line-3 text-ink-3' }}" style="flex:0 0 40px;width:40px;height:40px;font-size:15px;">{{ $row['place'] }}</span>
                                    <span class="flex-1 font-semibold text-ink">{{ $row['pilot'] }}</span>
                                    <span class="text-ink-3">{{ $row['score'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Competition documents --}}
                @if ($documents)
                    <div>
                        <h2 class="section-title heading-line mb-4">{{ __('Dokumenty', 'mikroloty') }}</h2>
                        <div class="flex flex-col">
                            @foreach ($documents as $doc)
                                @php $file = $doc['file'] ?? null; @endphp
                                @if ($file)
                                    <a href="{{ $file['url'] }}" target="_blank" rel="noopener" class="flex items-center gap-[18px] border-b border-line hover:bg-surface transition-colors" style="padding:16px 8px;">
                                        <span class="font-heading font-bold bg-primary text-accent flex items-center justify-center" style="flex:0 0 auto;width:40px;height:48px;font-size:11px;">PDF</span>
                                        <span class="flex-1 font-semibold text-ink" style="font-size:15.5px;">{{ $doc['name'] }}</span>
                                        <span class="uppercase font-bold text-primary" style="font-size:12.5px;letter-spacing:0.04em;">{{ __('Pobierz', 'mikroloty') }} <span class="text-primary">↓</span></span>
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- News about this competition: invitation, organisational letter, results --}}
                @if ($related)
                    <div>
                        <h2 class="section-title heading-line mb-4">{{ __('Powiązane aktualności', 'mikroloty') }}</h2>
                        <ul class="list-none m-0 p-0">
                            @foreach ($related as $relatedId)
                                <li class="border-b border-line">
                                    <a href="{{ get_permalink($relatedId) }}" class="block hover:bg-surface transition-colors" style="padding:16px 8px;">
                                        <span class="block text-ink-3" style="font-size:14.4px;line-height:1.4;">{{ get_the_date('d.m.Y', $relatedId) }}</span>
                                        <span class="block font-heading font-semibold text-ink" style="font-size:17px;line-height:1.3;">{{ get_the_title($relatedId) }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <a href="{{ get_post_type_archive_link('competition') }}" class="btn btn-quiet justify-self-start">{{ __('Wróć do kalendarza', 'mikroloty') }}</a>
                </div>
            </div>
        </section>
    @endwhile
@endsection
