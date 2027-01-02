{{--
  Template Name: Kontakt
--}}

@extends('layouts.app')

@section('content')
    @php
        the_post();
        $title = get_the_title();

        $address = get_field('contact_address', 'option');
        $email = get_field('contact_email', 'option') ?: 'komisja.mikrolotowa@aeroklubpolski.pl';
        $phone = get_field('contact_phone', 'option');
        // Shared with the top bar.
        $facebook = get_field('bar_facebook_url', 'option');
        $instagram = get_field('bar_instagram_url', 'option');
        $people = get_field('contact_people', 'option') ?: [];
        $map = get_field('contact_map', 'option');

        $addressLines = array_filter(array_map('trim', preg_split('/<br\s*\/?>|\R/i', (string) mikroloty_t($address))));
        $phoneText = $phone ? mikroloty_t($phone) : '';

        // Icon = SVG path, lines = visible text, url = optional link.
        $info = array_filter([
            ['icon' => 'M3 7l9 6 9-6M5 5h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2z', 'label' => __('E-mail', 'mikroloty'), 'lines' => [$email], 'url' => 'mailto:' . $email],
            $facebook ? ['icon' => 'M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z', 'label' => 'Facebook', 'lines' => ['Polish Microlight Flying Team'], 'url' => $facebook, 'external' => true] : null,
            $instagram ? ['icon' => 'M7 2h10a5 5 0 0 1 5 5v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5V7a5 5 0 0 1 5-5zM12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8zM17.5 6.5h.01', 'label' => 'Instagram', 'lines' => ['@' . basename(untrailingslashit($instagram))], 'url' => $instagram, 'external' => true] : null,
            $phoneText ? ['icon' => 'M8 2h8a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2zM11 18h2', 'label' => __('Telefon', 'mikroloty'), 'lines' => [$phoneText], 'url' => 'tel:' . preg_replace('/[^\d+]/', '', $phoneText)] : null,
            $addressLines ? ['icon' => 'M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0zM12 7a3 3 0 1 0 0 6 3 3 0 0 0 0-6z', 'label' => __('Adres', 'mikroloty'), 'lines' => $addressLines, 'url' => null] : null,
        ]);

        $topics = [
            'start' => __('Chcę zacząć startować', 'mikroloty'),
            __('Pytanie o zawody', 'mikroloty'),
            __('Licencje i przepisy', 'mikroloty'),
            __('Media / współpraca', 'mikroloty'),
            __('Inne', 'mikroloty'),
        ];
        $boxes = array_filter(array_map('trim', preg_split('/(?=<h2)/i', apply_filters('the_content', get_the_content()))));
        $status = $_GET['contact'] ?? null;
        $topic = $_GET['temat'] ?? null; // from "Jak zacząć"
    @endphp

    <x-page-header :title="$title" :crumbs="[['label' => $title]]" />

    <section class="bg-white" style="padding-block:24px clamp(44px,6vw,72px);">
        <div class="container-site grid grid-cols-1 items-start gap-5 lg:grid-cols-2">

            <div class="flex flex-col gap-5">
                {{-- Info --}}
                <div class="bg-surface" style="padding:30px clamp(16px,2vw,25px);">
                    <h2 class="section-title heading-line mb-[25px]">{{ __('Dane kontaktowe', 'mikroloty') }}</h2>
                    <div class="flex flex-col gap-5">
                        @foreach ($info as $c)
                            <div class="flex gap-4 items-start">
                                <span class="flex-none bg-primary text-white flex items-center justify-center" style="width:44px;height:44px;"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $c['icon'] }}" /></svg></span>
                                <div class="min-w-0">
                                    <div class="text-ink-3" style="font-size:14.4px;line-height:1.4;">{{ $c['label'] }}</div>
                                    <div class="text-ink font-medium break-words" style="font-size:17px;line-height:1.4;">
                                        @if ($c['url'])
                                            <a href="{{ $c['url'] }}" @if (! empty($c['external'])) target="_blank" rel="noopener" @endif class="hover:text-primary">{!! str_replace('@', '@<wbr>', e($c['lines'][0])) !!}</a>
                                        @else
                                            @foreach ($c['lines'] as $line)<span class="block">{{ $line }}</span>@endforeach
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if ($people)
                        <h3 class="font-heading font-bold text-primary mt-9 mb-2" style="font-size:20px;line-height:1.3;">{{ __('Kontakty tematyczne', 'mikroloty') }}</h3>
                        <ul class="list-none m-0 p-0">
                            @foreach ($people as $person)
                                <li class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1 py-3 border-t border-line-2 first:border-t-0" style="line-height:1.4;">
                                    <div>
                                        <div class="font-semibold text-ink" style="font-size:17px;">{{ mikroloty_t($person['name']) }}</div>
                                        @if (! empty($person['role']))<div class="text-ink-3" style="font-size:14.4px;">{{ mikroloty_t($person['role']) }}</div>@endif
                                    </div>
                                    @if (! empty($person['email']))
                                        <a href="mailto:{{ $person['email'] }}" class="text-primary hover:underline break-all" style="font-size:15px;">{{ $person['email'] }}</a>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    @if ($map)
                        <div class="mt-7 overflow-hidden [&_iframe]:w-full [&_iframe]:block" style="aspect-ratio:16/9;">
                            {!! $map !!}
                        </div>
                    @endif
                </div>

                {{-- Page content (members of the Commission, coach): one box per heading --}}
                @foreach ($boxes as $box)
                    <div class="contact-content prose max-w-none bg-surface" style="padding:30px clamp(16px,2vw,25px);">{!! $box !!}</div>
                @endforeach
            </div>

            {{-- Form --}}
            <div class="bg-surface" style="padding:30px clamp(16px,2vw,25px);">
                <h2 class="section-title heading-line mb-[25px]">{{ __('Napisz do nas', 'mikroloty') }}</h2>

                @if ($status === 'sent')
                    <div class="mb-5 border border-[var(--color-status-live)] text-[var(--color-status-live)] bg-white" style="padding:14px 16px;font-size:14px;">{{ __('Dziękujemy! Wiadomość została wysłana.', 'mikroloty') }}</div>
                @elseif ($status === 'error')
                    <div class="mb-5 border border-error text-error bg-white" style="padding:14px 16px;font-size:14px;">{{ __('Nie udało się wysłać wiadomości. Sprawdź pola i spróbuj ponownie.', 'mikroloty') }}</div>
                @endif

                <form action="{{ esc_url(admin_url('admin-post.php')) }}" method="post" class="flex flex-col gap-[18px]">
                    <input type="hidden" name="action" value="mikroloty_contact">
                    {!! wp_nonce_field('mikroloty_contact', '_contact_nonce', true, false) !!}
                    {{-- honeypot --}}
                    <div style="position:absolute;left:-9999px;" aria-hidden="true">
                        <label>Strona WWW<input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                    </div>

                    <div class="grid gap-[18px]" style="grid-template-columns:repeat(auto-fit,minmax(160px,1fr));">
                        <label class="flex flex-col gap-[7px] font-semibold text-ink-2" style="font-size:15px;">{{ __('Imię i nazwisko', 'mikroloty') }}
                            <input type="text" name="name" required placeholder="Jan Kowalski" class="form-control">
                        </label>
                        <label class="flex flex-col gap-[7px] font-semibold text-ink-2" style="font-size:15px;">{{ __('Adres e-mail', 'mikroloty') }}
                            <input type="email" name="email" required placeholder="jan@example.com" class="form-control">
                        </label>
                    </div>
                    <label class="flex flex-col gap-[7px] font-semibold text-ink-2" style="font-size:15px;">{{ __('Temat', 'mikroloty') }}
                        <select name="subject" class="form-control">
                            @foreach ($topics as $key => $t)<option @selected($key === $topic)>{{ $t }}</option>@endforeach
                        </select>
                    </label>
                    <label class="flex flex-col gap-[7px] font-semibold text-ink-2" style="font-size:15px;">{{ __('Wiadomość', 'mikroloty') }}
                        <textarea name="message" rows="6" required placeholder="{{ __('Twoja wiadomość...', 'mikroloty') }}" class="form-control"></textarea>
                    </label>
                    <label class="flex gap-2.5 items-start text-ink-3" style="font-size:14.4px;line-height:1.4;">
                        <input type="checkbox" name="consent" required style="margin-top:3px;">
                        {{ __('Wyrażam zgodę na przetwarzanie danych w celu udzielenia odpowiedzi zgodnie z polityką prywatności.', 'mikroloty') }}
                    </label>
                    <button type="submit" class="btn btn-primary self-start">{{ __('Wyślij wiadomość', 'mikroloty') }}</button>
                </form>
            </div>
        </div>
    </section>
@endsection
