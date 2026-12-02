@php
    $steps = [
        ['Wysyłasz opis', 'Dwa zdania wystarczą. Zajmie Ci to 2 minuty.'],
        ['W kilka godzin dostajesz plan i cenę', 'Na e-mail, bez zobowiązań. Analiza zostaje u Ciebie.'],
        ['15 minut rozmowy i start', 'MVP po 2–3 dniach, wdrożenie po 6. Płacisz po zakończeniu.'],
    ];
@endphp

<section class="block reveal" id="kontakt" aria-labelledby="final-h" style="padding-top:0">
    <div class="wrap">
        <p class="kicker">~/kontakt</p>
        <h2 class="h2" id="final-h">Masz proces, który zjada czas Twojego zespołu?</h2>
        <p class="lead">Opowiedz o swoim problemie. Odpowiem w ciągu kilku godzin z orientacyjnym planem i ceną realizacji.</p>

        <div class="contact">
            <x-contact-form />

            <aside class="next" aria-labelledby="next-h">
                <h3 id="next-h">~/co-dalej</h3>
                <ol>
                    @foreach ($steps as $i => [$title, $text])
                        <li><span class="n">{{ $i + 1 }}</span><div><b>{{ $title }}</b><p>{{ $text }}</p></div></li>
                    @endforeach
                </ol>
                <div class="alt">
                    <p>Wolisz od razu porozmawiać?</p>
                    <a class="btn" href="{{ config('site.calendar_url') }}" target="_blank" rel="noopener" style="justify-content:center"><x-glyph name="calendar" />Umów 15 minut rozmowy</a>
                    <button class="copy" data-copy-email="hello@vadymleontiev.dev" type="button" aria-label="Skopiuj adres hello@vadymleontiev.dev">hello@vadymleontiev.dev <small data-copy-state>kopiuj</small></button>
                </div>
            </aside>
        </div>
    </div>
</section>
