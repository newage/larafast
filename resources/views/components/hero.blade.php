<section class="hero">
    <div class="wrap">
        <div class="avatar">
            <img src="{{ asset('images/photo.gif') }}" alt="Vadym Leontiev" width="180" height="180">
        </div>
        <span class="eyebrow"><span class="dot"></span>Przyjmuję nowe projekty · Warszawa</span>
        <h1 data-hero-title>Chatboty i automatyzacje AI,<br>które pracują za Twój zespół.</h1>
        <p class="sub">Opisz problem, a w kilka godzin dostaniesz plan i cenę. Działające MVP po 2–3 dniach, płacisz po zakończeniu. Jedna osoba zamiast software house'u.</p>
        <div class="cta-row" data-hero-cta>
            <a class="btn btn-dark btn-lg" href="#kontakt"><x-glyph name="send" />Opisz problem, wycena za 0 zł</a>
            <a class="btn btn-lg" href="#demo"><x-glyph name="play-circle" />Zobacz, jak to działa</a>
        </div>
        <div class="ticks">
            @foreach (['plan i cena w kilka godzin', 'MVP w 2–3 dni', 'płatność po zakończeniu', 'faktura VAT B2B'] as $tick)
                <span><x-glyph name="check" width="16" height="16" />{{ $tick }}</span>
            @endforeach
        </div>

        <figure class="flow" aria-label="Wiadomość klienta trafia do asystenta AI, który w razie potrzeby sprawdza dane w bazie i kalendarzu, odpowiada i zakłada kartę w CRM z powiadomieniem">
          <svg viewBox="0 0 960 420" role="img" aria-hidden="true">
            <!-- labels -->
            <text class="lbl" x="125" y="20" text-anchor="middle"><tspan class="num">1</tspan>  wiadomość klienta</text>
            <text class="lbl" x="480" y="20" text-anchor="middle"><tspan class="num">2</tspan>  AI odpowiada w 2 s</text>
            <text class="lbl" x="835" y="20" text-anchor="middle"><tspan class="num">3</tspan>  karta w CRM + powiadomienie</text>

            <!-- main flow 1 → 2 → 3 -->
            <path class="path pa" pathLength="1" d="M230 119 C 300 119, 300 70, 375 92"/>
            <path class="path pb" pathLength="1" d="M585 119 C 660 119, 650 170, 730 140"/>
            <circle r="5" class="acc">
              <animateMotion dur="8s" repeatCount="indefinite" keyPoints="0;0.5;0.5;1;1" keyTimes="0;0.15;0.33;0.48;1" calcMode="linear" path="M230 119 C 300 119, 300 70, 375 92 L 585 119 C 660 119, 650 170, 730 140"/>
            </circle>
            <!-- 2 ⇢ 2.1 / 2.2 : optional lookups (dashed) -->
            <path class="dash" id="d21" d="M440 202 C 440 240, 375 240, 375 280"/>
            <path class="dash" id="d22" d="M520 202 C 520 240, 585 240, 585 280"/>
            <circle r="3.5" class="acc pkt p21"><animateMotion dur="8s" repeatCount="indefinite" keyPoints="0;0;1;0;0" keyTimes="0;0.15;0.2;0.25;1" calcMode="linear"><mpath href="#d21"/></animateMotion><animate attributeName="opacity" dur="8s" repeatCount="indefinite" values="0;0;1;1;0;0" keyTimes="0;0.15;0.16;0.25;0.26;1"/></circle>
            <circle r="3.5" class="acc pkt p22"><animateMotion dur="8s" repeatCount="indefinite" keyPoints="0;0;1;0;0" keyTimes="0;0.21;0.26;0.31;1" calcMode="linear"><mpath href="#d22"/></animateMotion><animate attributeName="opacity" dur="8s" repeatCount="indefinite" values="0;0;1;1;0;0" keyTimes="0;0.21;0.22;0.31;0.32;1"/></circle>
            <!-- 1: client message -->
    <rect fill="#FFFFFF" x="20" y="36" width="210" height="166" rx="16"/>
            <g class="st st1">
              <rect class="card" x="20" y="36" width="210" height="166" rx="16"/>
              <text class="tm" x="40" y="62">WhatsApp · 23:14</text>
              <rect x="40" y="78" width="170" height="54" rx="12" fill="#0B0B0F"/>
              <rect x="54" y="92" width="120" height="6" rx="3" fill="#fff" opacity=".8"/>
              <rect x="54" y="106" width="90" height="6" rx="3" fill="#fff" opacity=".5"/>
              <rect x="54" y="118" width="60" height="6" rx="3" fill="#fff" opacity=".5"/>
              <text class="t" x="40" y="162">„Czy macie jutro wolny</text>
              <text class="t" x="40" y="180">termin po 16?”</text>
            </g>

            <!-- 2: AI -->
    <rect fill="#FFFFFF" x="375" y="36" width="210" height="166" rx="16"/>
            <g class="st st2">
              <rect class="card ai" x="375" y="36" width="210" height="166" rx="16"/>
              <rect class="acc-soft" x="395" y="54" width="32" height="32" rx="10"/>
              <path d="M411 60c.5 3.6 2.4 5.4 6 6-3.6.6-5.5 2.4-6 6-.5-3.6-2.4-5.4-6-6 3.6-.6 5.5-2.4 6-6z" class="acc"/>
              <text class="lbl" x="437" y="75" style="font-size:12px">asystent AI</text>
              <rect x="395" y="102" width="170" height="6" rx="3" fill="#D6D3D1"/>
              <rect x="395" y="116" width="150" height="6" rx="3" fill="#D6D3D1"/>
              <rect x="395" y="130" width="110" height="6" rx="3" fill="#D6D3D1"/>
              <rect x="395" y="154" width="76" height="28" rx="14" class="acc-soft"/>
              <text class="t" x="414" y="173" style="fill:#5B3FD6">16:30</text>
              <rect x="479" y="154" width="76" height="28" rx="14" class="acc-soft"/>
              <text class="t" x="498" y="173" style="fill:#5B3FD6">17:15</text>
            </g>

            <rect x="438" y="226" width="84" height="20" rx="10" fill="#FAFAF9" stroke="#E7E5E4"/>
            <text class="tm" x="480" y="240" text-anchor="middle">opcjonalnie</text>

            <!-- 2.1: database -->
    <rect fill="#FFFFFF" x="285" y="280" width="180" height="92" rx="14"/>
            <g class="st st21">
              <rect class="card sub" x="285" y="280" width="180" height="92" rx="14"/>
              <g transform="translate(301 296)" fill="none" stroke="#5B3FD6" stroke-width="1.6">
                <ellipse cx="12" cy="5" rx="10" ry="4"/><path d="M2 5v14c0 2.2 4.5 4 10 4s10-1.8 10-4V5"/><path d="M2 12c0 2.2 4.5 4 10 4s10-1.8 10-4"/>
              </g>
              <text class="lbl" x="333" y="308" style="font-size:12px">baza danych</text>
              <text class="tm" x="333" y="324">cennik · klienci</text>
              <rect x="301" y="344" width="148" height="16" rx="5" fill="#F0EEEC"/>
              <text class="tm" x="309" y="356">wizyta: 250 zł</text>
            </g>
            <!-- 2.2: calendar -->
    <rect fill="#FFFFFF" x="495" y="280" width="180" height="92" rx="14"/>
            <g class="st st22">
              <rect class="card sub" x="495" y="280" width="180" height="92" rx="14"/>
              <g transform="translate(511 296)" fill="none" stroke="#5B3FD6" stroke-width="1.6" stroke-linecap="round">
                <rect x="1" y="3" width="22" height="20" rx="4"/><path d="M1 9h22M7 1v4M17 1v4"/>
              </g>
              <text class="lbl" x="543" y="308" style="font-size:12px">kalendarz</text>
              <text class="tm" x="543" y="324">Google · Booksy</text>
              <rect x="511" y="344" width="70" height="16" rx="5" class="okf"/>
              <text class="okt" x="519" y="356">16:30 ✓</text>
              <rect x="587" y="344" width="72" height="16" rx="5" class="okf"/>
              <text class="okt" x="595" y="356">17:15 ✓</text>
            </g>
            <text class="tm" x="375" y="394" text-anchor="middle"><tspan class="num-s">2.1</tspan> sprawdza dane</text>
            <text class="tm" x="585" y="394" text-anchor="middle"><tspan class="num-s">2.2</tspan> sprawdza terminy</text>

            <!-- 3: CRM -->
    <rect fill="#FFFFFF" x="730" y="36" width="210" height="166" rx="16"/>
            <g class="st st3">
              <rect class="card" x="730" y="36" width="210" height="166" rx="16"/>
              <circle cx="764" cy="70" r="16" class="acc-soft"/>
              <circle cx="764" cy="66" r="5" class="acc"/>
              <path d="M755 80c2-5 16-5 18 0" stroke="#5B3FD6" stroke-width="2" fill="none" stroke-linecap="round"/>
              <rect x="790" y="60" width="90" height="7" rx="3.5" fill="#A8A29E"/>
              <rect x="790" y="74" width="60" height="6" rx="3" fill="#D6D3D1"/>
              <rect class="okf" x="750" y="100" width="74" height="22" rx="11"/>
              <text class="okt" x="760" y="115">nowy lead</text>
              <rect x="750" y="136" width="170" height="6" rx="3" fill="#D6D3D1"/>
              <rect x="750" y="150" width="130" height="6" rx="3" fill="#D6D3D1"/>
              <rect x="750" y="170" width="170" height="20" rx="6" fill="#F0EEEC"/>
              <text class="tm" x="760" y="184">zadanie: oddzwoń</text>
            </g>

          </svg>
          <figcaption><b>ryc. 1</b> Klient pisze w nocy. Asystent w razie potrzeby sprawdza cennik i wolne terminy, odpowiada od razu, a Ty rano masz gotowy lead.</figcaption>
        </figure>
    </div>
</section>
