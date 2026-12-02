<section class="block reveal" id="uslugi" aria-labelledby="svc-h" style="padding-top:0">
    <div class="wrap">
        <p class="kicker">~/uslugi</p>
        <h2 class="h2" id="svc-h">Wybierz, co chcesz odciążyć. Zobacz, co dostajesz.</h2>
        <p class="lead">Nie kolejna strona na WordPressie, tylko systemy pisane pod Twoją firmę. Tam, gdzie wystarczy prosta automatyzacja bez AI, powiem Ci to wprost.</p>

        <div class="grid3">
            <article class="svc entry">
                <div class="svc-top">
                    <div class="ic"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="14" width="3" height="6" rx="1"/><rect x="10.5" y="10" width="3" height="10" rx="1"/><rect x="18" y="6" width="3" height="14" rx="1"/><g class="a-lens"><circle cx="7.5" cy="7.5" r="3.5" class="lens-fill"/><path d="M10 10l2.5 2.5"/></g></svg></div>
                    <p class="pr">start<b>0 zł</b></p>
                </div>
                <h3>Audyt AI procesów</h3>
                <p class="desc">Sprawdzam, jak pracuje Twój zespół, i pokazuję, co warto zautomatyzować.</p>
                <div class="get">
                    <p>dostajesz</p>
                    <ul>
                        @foreach (['listę procesów do automatyzacji', 'cenę i termin dla każdego', 'od czego zacząć, żeby zwróciło się najszybciej'] as $item)
                            <li><x-glyph name="check" width="16" height="16" />{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
                <button class="btn want" type="button" data-need="audyt">Zacznij od audytu <x-glyph name="arrow-right" width="16" height="16" /></button>
            </article>
            <article class="svc">
                <div class="svc-top">
                    <div class="ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h14a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-8l-5 4v-4H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/><circle class="a-dot" cx="8" cy="10.5" r="1.2"/><circle class="a-dot" cx="12" cy="10.5" r="1.2"/><circle class="a-dot" cx="16" cy="10.5" r="1.2"/></svg></div>
                    <p class="pr">netto<b>od 3 000&nbsp;zł</b></p>
                </div>
                <h3>Chatboty AI 24/7</h3>
                <p class="desc">Nie szablon no-code, tylko bot pisany pod Twoją firmę.</p>
                <div class="get">
                    <p>dostajesz</p>
                    <ul>
                        @foreach (['bota w WhatsApp, Telegram, Messenger, Instagram lub na stronie', 'odpowiedzi z Twoich dokumentów i cennika', 'zapis na wizyty i przekazanie trudnych spraw człowiekowi'] as $item)
                            <li><x-glyph name="check" width="16" height="16" />{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
                <button class="btn want" type="button" data-need="chatbot">Chcę chatbota <x-glyph name="arrow-right" width="16" height="16" /></button>
            </article>
            <article class="svc">
                <div class="svc-top">
                    <div class="ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path class="a-flow" d="M7.5 6h9M17.8 8.2l-4.5 7.6M10.7 15.8L6.2 8.2"/><circle cx="5" cy="6" r="2.5"/><circle cx="19" cy="6" r="2.5"/><circle cx="12" cy="18" r="2.5"/><circle class="a-runner" r="1.4"><animateMotion dur="3.2s" repeatCount="indefinite" path="M5 6H19L12 18Z"/></circle></svg></div>
                    <p class="pr">netto<b>od 5 000&nbsp;zł</b></p>
                </div>
                <h3>Automatyzacja między działami</h3>
                <p class="desc">Nikt nie przepisuje danych z maila do Excela i CRM.</p>
                <div class="get">
                    <p>dostajesz</p>
                    <ul>
                        @foreach (['zgłoszenie samo trafia do CRM jako zadanie', 'faktury i raporty tworzone automatycznie', 'połączenie formularzy, poczty, arkuszy i CRM'] as $item)
                            <li><x-glyph name="check" width="16" height="16" />{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
                <button class="btn want" type="button" data-need="automatyzacja">Chcę automatyzację <x-glyph name="arrow-right" width="16" height="16" /></button>
            </article>
            <article class="svc">
                <div class="svc-top">
                    <div class="ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3.5 3h8l4 4v14h-12z"/><path d="M11.5 3v4h4"/><path class="a-line l1" d="M6.5 11h6"/><path class="a-line l2" d="M6.5 14h6"/><path class="a-line l3" d="M6.5 17h4"/><g class="a-up"><path d="M20 13v8M17.5 15.5L20 13l2.5 2.5"/></g></svg></div>
                    <p class="pr">netto<b>od 3 000&nbsp;zł</b></p>
                </div>
                <h3>Zbieranie i publikacja treści</h3>
                <p class="desc">AI zbiera, porządkuje, tłumaczy i publikuje materiały za Ciebie.</p>
                <div class="get">
                    <p>dostajesz</p>
                    <ul>
                        @foreach (['zbieranie danych z wybranych źródeł', 'teksty i tłumaczenia przygotowane przez AI', 'publikację na stronie, w katalogu lub social mediach'] as $item)
                            <li><x-glyph name="check" width="16" height="16" />{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
                <button class="btn want" type="button" data-need="tresci">Chcę to <x-glyph name="arrow-right" width="16" height="16" /></button>
            </article>
            <article class="svc">
                <div class="svc-top">
                    <div class="ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path class="a-star s1" d="M10 3c.6 4 2.6 6 6.5 6.5-3.9.6-5.9 2.6-6.5 6.5-.6-3.9-2.6-5.9-6.5-6.5C7.4 9 9.4 7 10 3z"/><path class="a-star s2" d="M18 14c.3 2 1.3 3 3 3.2-1.7.3-2.7 1.3-3 3.3-.3-2-1.3-3-3-3.3 1.7-.2 2.7-1.2 3-3.2z"/></svg></div>
                    <p class="pr">netto<b>od 4 000&nbsp;zł</b></p>
                </div>
                <h3>Wewnętrzny asystent AI</h3>
                <p class="desc">Pracownicy pytają, asystent odpowiada z Waszej bazy wiedzy.</p>
                <div class="get">
                    <p>dostajesz</p>
                    <ul>
                        @foreach (['asystenta znającego regulaminy, cenniki i instrukcje', 'odpowiedzi ze wskazaniem źródła', 'mniej pytań do szefa i działu kadr'] as $item)
                            <li><x-glyph name="check" width="16" height="16" />{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
                <button class="btn want" type="button" data-need="asystent">Chcę asystenta <x-glyph name="arrow-right" width="16" height="16" /></button>
            </article>
            <article class="svc">
                <div class="svc-top">
                    <div class="ic"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 8h18"/><circle cx="6" cy="6" r=".6" class="fill"/><circle cx="8" cy="6" r=".6" class="fill"/><path class="a-br l" d="M9 12l-2 2 2 2"/><path class="a-br r" d="M15 12l2 2-2 2"/><path class="a-cur" d="M12 12v4"/></svg></div>
                    <p class="pr">netto<b>od 5 000&nbsp;zł</b></p>
                </div>
                <h3>Strony i aplikacje webowe</h3>
                <p class="desc">Strony firmowe, panele klienta i systemy wewnętrzne na Laravel lub Symfony.</p>
                <div class="get">
                    <p>dostajesz</p>
                    <ul>
                        @foreach (['szybką stronę lub aplikację pod Twoje procesy', 'formularze połączone z CRM i pocztą', 'kod i hosting na Twoim koncie'] as $item)
                            <li><x-glyph name="check" width="16" height="16" />{{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
                <button class="btn want" type="button" data-need="strona">Chcę stronę lub aplikację <x-glyph name="arrow-right" width="16" height="16" /></button>
            </article>
        </div>

        <div class="price-note">
            <x-glyph name="piggy-bank" width="24" height="24" />
            <p><b>Dlaczego ceny są niższe?</b> Pracuję sam, bez zespołu, biura i działu sprzedaży. Nie doliczam kosztów, które nie tworzą nic dla Twojej firmy. Dokładną cenę dostajesz na piśmie przed startem.</p>
        </div>
    </div>
</section>
