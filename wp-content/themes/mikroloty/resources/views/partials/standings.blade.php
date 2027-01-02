{{--
  Cup standings by division. Used by the cup page and the plugin's block and shortcode. Needs $standings and $competitions.
  On phones the points of each competition go under the name instead of separate columns.
--}}
<div>
    <h2 class="section-title heading-line mb-6">{{ __('Klasyfikacja', 'mikroloty') }}</h2>
    @foreach ($standings as $division)
        @php
            $scored = array_column(array_merge([], ...array_column($division['rows'], 'breakdown')), 'competition_id');
            $columns = array_filter($competitions, fn ($competition) => in_array($competition['id'], $scored, true));
            $hasOther = (bool) array_filter(array_column($division['rows'], 'other_points'));
        @endphp
        <div class="mt-10 first-of-type:mt-0">
            @if ($division['division'] !== '')
                <h3 class="font-heading font-bold text-primary m-0 mb-4" style="font-size:20px;line-height:1.3;">{{ $division['division'] }}</h3>
            @endif
            <div class="border border-line overflow-x-auto" role="region" tabindex="0" aria-label="{{ $division['division'] ?: __('Klasyfikacja', 'mikroloty') }}">
                <table class="w-full border-collapse text-left" style="font-size:15px;">
                    <thead>
                        <tr class="bg-surface text-ink-4 align-bottom" style="font-size:11.5px;letter-spacing:0.06em;">
                            <th scope="col" class="uppercase font-bold py-3 pl-[18px] pr-4" style="width:74px;"><span class="sr-only">{{ __('Miejsce', 'mikroloty') }}</span></th>
                            <th scope="col" class="uppercase font-bold py-3 pr-4">{{ __('Załoga', 'mikroloty') }}</th>
                            @foreach ($columns as $competition)
                                <th scope="col" class="max-md:hidden font-bold py-3 pr-[18px] text-right" style="width:96px;letter-spacing:0;"><span class="inline-block" style="writing-mode:vertical-rl;text-align:left;transform:rotate(180deg);max-height:170px;line-height:1.3;">{{ $competition['title'] }}</span></th>
                            @endforeach
                            @if ($hasOther)
                                <th scope="col" class="max-md:hidden font-bold py-3 pr-[18px] text-right" style="width:96px;letter-spacing:0;"><span class="inline-block" style="writing-mode:vertical-rl;text-align:left;transform:rotate(180deg);max-height:170px;line-height:1.3;">{{ __('Inne zawody', 'mikroloty') }}</span></th>
                            @endif
                            <th scope="col" class="uppercase font-bold py-3 pr-[18px] text-right" style="width:110px;">{{ __('Suma', 'mikroloty') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($division['rows'] as $row)
                            @php $points = array_column($row['breakdown'], 'points', 'competition_id'); @endphp
                            <tr class="border-t border-line-3">
                                <td class="py-3.5 pl-[18px] pr-4"><span class="font-heading font-bold flex items-center justify-center {{ $row['place'] <= 3 ? 'bg-accent text-primary' : 'bg-line-3 text-ink-3' }}" style="width:40px;height:40px;">{{ $row['place'] }}</span></td>
                                <th scope="row" class="py-3.5 pr-4 font-semibold text-ink">
                                    {{ $row['competitor'] }}
                                    <span class="md:hidden block font-normal text-ink-3" style="font-size:13px;line-height:1.45;">
                                        @foreach ($columns as $competition)
                                            @if (isset($points[$competition['id']]))
                                                <span class="block">{{ $competition['title'] }}: {{ mikroloty_points($points[$competition['id']]) }}</span>
                                            @endif
                                        @endforeach
                                        @if ($row['other_points'])
                                            <span class="block">{{ __('Inne zawody', 'mikroloty') }}: {{ mikroloty_points($row['other_points']) }}</span>
                                        @endif
                                    </span>
                                </th>
                                @foreach ($columns as $competition)
                                    <td class="max-md:hidden py-3.5 pr-[18px] text-right text-ink-3">{{ isset($points[$competition['id']]) ? mikroloty_points($points[$competition['id']]) : '-' }}</td>
                                @endforeach
                                @if ($hasOther)
                                    <td class="max-md:hidden py-3.5 pr-[18px] text-right text-ink-3">{{ $row['other_points'] ? mikroloty_points($row['other_points']) : '-' }}</td>
                                @endif
                                <td class="py-3.5 pr-[18px] text-right font-heading font-bold text-primary" style="font-size:17px;">{{ mikroloty_points($row['total']) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endforeach
</div>
