{{-- Pytania FAQ rozwijane po kliknięciu: strona FAQ i „Jak zacząć”. --}}
@props(['questions' => []])

<div class="border-t border-line">
    @foreach ($questions as $question)
        <details class="border-b border-line">
            <summary class="cursor-pointer flex justify-between gap-5 items-center font-heading font-bold text-ink list-none" style="padding:18px 4px;font-size:17px;">
                {{ get_the_title($question) }}
                <span class="faq-toggle" aria-hidden="true"></span>
            </summary>
            <div class="prose max-w-none" style="padding:0 4px 22px;max-width:760px;">
                {!! get_field('answer', $question->ID) !!}
            </div>
        </details>
    @endforeach
</div>
