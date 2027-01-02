{{-- Results by class. Used by the competition page and the plugin's block and shortcode. Needs $results and $resultsStatus. --}}
<div id="wyniki" style="scroll-margin-top:110px;">
    <h2 class="section-title heading-line mb-6">{{ __('Wyniki', 'mikroloty') }}
        @if ($resultsStatus !== 'official')
            <span class="title-badge text-primary border-primary" style="vertical-align:5px;">{{ __('Nieoficjalne', 'mikroloty') }}</span>
        @endif
    </h2>
    @foreach ($results as $class)
        @php $hasScores = implode('', array_column($class['rows'], 'score')) !== ''; @endphp
        <div class="mt-8 first-of-type:mt-0">
            @if ($class['class'] !== '')
                <h3 class="font-heading font-bold text-primary m-0 mb-4" style="font-size:20px;line-height:1.3;">{{ $class['class'] }}</h3>
            @endif
            <div class="border border-line">
                <div class="flex items-center gap-4 px-[18px] py-3 bg-surface uppercase font-bold text-ink-4" style="font-size:11.5px;letter-spacing:0.06em;">
                    <span style="flex:0 0 40px;"><span class="sr-only">{{ __('Miejsce', 'mikroloty') }}</span></span>
                    <span class="flex-1">{{ __('Załoga', 'mikroloty') }}</span>
                    @if ($hasScores)
                        <span>{{ __('Wynik', 'mikroloty') }}</span>
                    @endif
                </div>
                @foreach ($class['rows'] as $row)
                    <div class="flex items-center gap-4 px-[18px] py-3.5 border-t border-line-3" style="font-size:15px;">
                        <span class="font-heading font-bold flex items-center justify-center {{ $row['place'] && $row['place'] <= 3 ? 'bg-accent text-primary' : 'bg-line-3 text-ink-3' }}" style="flex:0 0 40px;width:40px;height:40px;font-size:15px;">{{ $row['place'] ?? '-' }}</span>
                        <span class="flex-1 font-semibold text-ink">{{ $row['competitor'] }}</span>
                        <span class="text-ink-3">{{ mikroloty_score($row['score']) }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</div>
