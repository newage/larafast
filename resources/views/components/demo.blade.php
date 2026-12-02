@php
    $scenarios = [
        ['tooth', 'Gabinet stomatologiczny'],
        ['calculator', 'Biuro rachunkowe'],
        ['wrench', 'Warsztat samochodowy'],
        ['package', 'Sklep internetowy'],
    ];
    $channels = [
        ['whatsapp', 'WhatsApp'],
        ['envelope', 'E-mail'],
        ['messenger', 'Messenger'],
        ['chat', 'Czat na stronie'],
    ];
@endphp

<section class="block reveal" id="demo" aria-labelledby="demo-h" style="padding-top:var(--s8)" data-demo>
    <div class="wrap">
        <p class="kicker">~/demo</p>
        <h2 class="h2" id="demo-h">Zobacz, co dzieje się, gdy klient napisze do Twojej firmy.</h2>
        <p class="lead">Wybierz branżę i wyślij wiadomość jako klient. Bot odpowie, założy kartę w CRM i powiadomi Ciebie lub pracownika.</p>

        <div class="scen" role="group" aria-label="Wybierz branżę">
            @foreach ($scenarios as $i => [$icon, $label])
                <button class="chip" type="button" data-demo-scenario="{{ $i }}" aria-pressed="{{ $i === 0 ? 'true' : 'false' }}"><x-glyph :name="$icon" width="16" height="16" />{{ $label }}</button>
            @endforeach
        </div>

        <div class="shell" style="margin-top:var(--s4)">
            <div class="demo">
                <div class="pane">
                    <div class="pane-h">
                        @foreach ($channels as $i => [$icon, $label])
                            <span class="chan" data-demo-channel="{{ $i }}" @if ($i !== 0) hidden @endif><x-glyph :name="$icon" width="16" height="16" />{{ $label }}</span>
                        @endforeach
                        <span data-demo-time>23:14</span>
                    </div>
                    <div class="dchat" data-demo-chat aria-live="polite"></div>
                </div>
                <div class="dright">
                    <div class="pane crm">
                        <div class="pane-h"><span><x-glyph name="address-book" width="16" height="16" />CRM: nowy lead</span><span class="tag wait" data-demo-tag>czeka</span></div>
                        <dl data-demo-crm></dl>
                    </div>
                    <div class="pane">
                        <div class="pane-h"><span><x-glyph name="device-mobile" width="16" height="16" />Telefon pracownika</span><span data-demo-time>23:14</span></div>
                        <div class="notif" data-demo-notif>
                            <div class="ni"><x-glyph name="bell-ringing" /></div>
                            <div><b data-demo-notif-title>Brak powiadomień</b><p data-demo-notif-text>Pojawi się, gdy sprawa wymaga człowieka.</p></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="demo-bar">
            <button class="btn btn-dark btn-lg" type="button" data-demo-send>
                <span class="btn-in" data-demo-label="send"><x-glyph name="send" />Wyślij jako klient</span>
                <span class="btn-in" data-demo-label="again" hidden><x-glyph name="arrow-counter-clockwise" />Jeszcze raz</span>
            </button>
            <p class="timer">czas obsługi: <b data-demo-timer>0,0 s</b></p>
        </div>
        <p class="demo-note">Przykład działania na danych przykładowych. W Twojej firmie bot odpowiada na podstawie Twojego cennika, grafiku i dokumentów.</p>
    </div>
</section>
