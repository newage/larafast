@php
    $chips = ['Ile kosztuje strona?', 'Co można zautomatyzować?', 'Czy to bezpieczne dla danych klientów?'];
@endphp

<section class="block reveal" id="czat" aria-labelledby="chat-h" style="padding-top:0">
    <div class="wrap">
        <p class="kicker">~/czat</p>
        <h2 class="h2" id="chat-h">Zamiast FAQ: zapytaj mojego asystenta AI.</h2>
        <p class="lead">Prawdziwy asystent, nie symulacja. Odpowiada o usługach, terminach i technologii. Jeśli nie wie, powie, żeby napisać do mnie.</p>

        <div class="shell chat">
            <div data-chat data-max-messages="{{ (int) \App\Models\Setting::resolve('MAX_MESSAGES') }}" data-max-chars="{{ (int) \App\Models\Setting::resolve('MAX_MESSAGE_CHARS') }}" class="shell-in chat-win">
                <div data-chat-log role="log" aria-live="polite" aria-label="Rozmowa z asystentem" class="chat-log">
                    <div class="msg bot">Cześć! Jestem asystentem Vadyma. Zapytaj mnie o chatboty, automatyzacje, terminy albo to, jak wygląda współpraca.</div>
                </div>

                <div class="suggest">
                    @foreach ($chips as $chip)
                        <button type="button" class="chip" data-chat-chip>{{ $chip }}</button>
                    @endforeach
                </div>

                <form data-chat-form class="chat-form">
                    <input data-chat-input type="text" aria-label="Twoje pytanie" placeholder="Napisz pytanie…" autocomplete="off">
                    <button type="submit" class="btn btn-dark"><x-glyph name="send" />Wyślij</button>
                </form>
                <p class="chat-hint">Rozmawiasz z asystentem AI. Nie podawaj danych wrażliwych. <a href="/polityka-prywatnosci" style="text-decoration:underline">Polityka prywatności</a></p>
            </div>
        </div>
    </div>
</section>
