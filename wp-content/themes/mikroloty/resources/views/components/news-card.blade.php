{{-- Kafelek aktualności: lista i „Powiązane”. Wymiary jak w /komunikaty/ paralotni.
     Cały jest linkiem; hover ma tylko „+ Więcej”, jak w oryginale. --}}
@props(['id' => null])

@php
    $pid = $id ?: get_the_ID();
    $permalink = get_permalink($pid);
    $tag = mikroloty_post_category($pid);
@endphp

<article class="relative flex flex-col bg-surface">
    <div class="relative aspect-[3/2] overflow-hidden">
        <x-post-thumb :id="$pid" />
    </div>
    <div class="flex-1 p-6 xl:p-8">
        @if ($tag)
            <div class="uppercase font-bold text-primary mb-2" style="font-size:12px;line-height:1.4;">{{ $tag }}</div>
        @endif
        <div class="text-ink-3 mb-2" style="font-size:14.4px;line-height:1.4;">{{ get_the_date('d.m.Y', $pid) }}</div>
        <h3 class="font-heading font-bold text-ink m-0 mb-2" style="font-size:22px;line-height:1.3;">
            <a href="{{ $permalink }}" class="after:absolute after:inset-0">{{ get_the_title($pid) }}</a>
        </h3>
        <p class="text-ink m-0 line-clamp-3" style="font-size:15px;line-height:1.4;">{{ get_the_excerpt($pid) }}</p>
        <a href="{{ $permalink }}" tabindex="-1" aria-hidden="true" class="group/more relative z-[1] inline-flex items-center gap-[7px] mt-6 uppercase text-ink-4 hover:text-primary transition-colors duration-300" style="font-size:15px;line-height:18px;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="group-hover/more:text-accent transition-colors duration-300"><path d="M12 5v14M5 12h14" /></svg>{{ __('Więcej', 'mikroloty') }}
        </a>
    </div>
</article>
