@php
    $days = range(1, 6);
    $steps = [
        ['Rozmowa i projekt', '15 min · potrzeby · projekt', '1/2', 'k', '0s', 'akceptujesz projekt', false],
        ['Wersja MVP', 'do kliknięcia w przeglądarce', '2/4', '', '.15s', 'testujesz na żywo', false],
        ['Funkcje i integracje', 'czat AI · CRM · automaty', '4/6', '', '.3s', 'chatbot, CRM, poczta', false],
        ['Start', 'testy · hosting · przekazanie', '6/7', 'k', '.45s', 'działa u Ciebie', true],
    ];
    $rules = [
        ['15 minut za darmo', 'Mówisz o problemie, ja mówię, czy i jak mogę pomóc.'],
        ['Analiza zostaje u Ciebie', 'Nawet jeśli nie będziemy dalej współpracować.'],
        ['Płatność po zakończeniu', 'Realizacja trwa dni, więc bez zaliczek i rat.'],
        ['Faktura VAT, B2B', 'Kod i dostępy należą do Ciebie.'],
    ];
@endphp

<section class="wrap reveal" id="jak" aria-labelledby="jak-h">
    <p class="kicker">~/jak-pracuje</p>
    <h2 class="h2" id="jak-h">Od rozmowy do działającego systemu w 6 dni.</h2>
    <p class="lead">Po 2–3 dniach klikasz MVP w przeglądarce. Płacisz dopiero wtedy, gdy wszystko działa u Ciebie.</p>
    <div class="shell" style="margin-top:var(--s8)">
        <div class="shell-in">
            <div class="shell-head">
                <h3 class="mono" style="font-size:14px;line-height:20px;font-weight:500;letter-spacing:0">~/projekt · dzień 1 → 6</h3>
                <div class="legend"><span><b></b>praca</span><span><b class="k"></b>Twoja akceptacja</span></div>
            </div>
            <div class="tl">
                <div class="days"><span></span>@foreach ($days as $day)<span class="day">dzień {{ $day }}</span>@endforeach</div>
                @foreach ($steps as [$title, $meta, $column, $kind, $delay, $note, $atEnd])
                    <div class="lbl"><h3>{{ $title }}</h3><p>{{ $meta }}</p></div>
                    <div class="track"><div class="bar {{ $kind }}" style="grid-column:{{ $column }};transition-delay:{{ $delay }}"><span class="bar-note {{ $atEnd ? 'end' : '' }}">{{ $note }}</span></div></div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="band">
        <p class="kicker">~/zasady</p>
        <p class="big" data-tagline data-accent="działające,">Płacisz za działające, nie za obietnice. Najpierw testujesz, potem dostajesz fakturę.</p>
        <ol>
            @foreach ($rules as $i => [$title, $text])
                <li class="rule"><span class="n">{{ sprintf('%02d', $i + 1) }}</span><b>{{ $title }}</b><p>{{ $text }}</p></li>
            @endforeach
        </ol>
    </div>
</section>
