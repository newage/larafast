# Tasks

## Межі зміни

Змінюємо: `resources/views/pages/home.blade.php`, `resources/views/components/*` (крім `projects.blade.php`), `resources/css/app.css` (блок `.lp`), `resources/js/app.js`, `resources/js/chat.js` (тільки селектори), `app/Http/Requests/ContactRequest.php`, `app/Http/Controllers/ContactController.php` (тільки передати `services`), `app/Mail/ContactMessage.php`, `resources/views/mail/contact.blade.php`, `tests/Feature/ContactTest.php`, `tests/Feature/LandingPageTest.php`, `CLAUDE.md` (абзац про `/contact`).
Не чіпаємо: `projects.blade.php` і стилі каруселі, `public/images/photo.gif` і правило `.avatar`, `app/Faq/**`, `routes/*`, тему листа й rate limits, `privacy.blade.php`.
Нові залежності: немає (без npm/composer-пакетів і CDN).
Публічні контракти: `POST /contact` приймає необов'язкове поле `services[]` з білого списку; решта без змін.

Еталон вигляду й текстів: `.agents/propose/index.html`.

## 1. Бекенд: поле services у формі контакту

Іде першим, бо форма з розділу 5 шле `services`, і без бекенду вона отримає 422 або втратить поле.

- [x] 1.1 Спершу додати тест у `ContactTest`: `services: ['hacking']` дає 422 і лист не надсилається. Потім додати `services` у `ContactRequest::rules()`: `nullable|array`, а `services.*` перевіряти через `Rule::in(['chatbot','automatyzacja','tresci','asystent','strona','audyt'])`. Тест зелений.
- [x] 1.2 Спершу додати тести в `ContactTest`: лист містить рядок «Usługi: …», коли послуги вибрано, і не містить його, коли їх немає. Потім додати параметр `array $services = []` у `ContactMessage` за зразком наявних полів, передати `$request->input('services', [])` у `ContactController.php:22` і вивести рядок у `mail/contact.blade.php` лише для непорожнього масиву. Решту контролера не чіпати. Тести зелені.
- [x] 1.3 Прогнати `php artisan test tests/Feature/ContactTest.php` і `vendor/bin/pint --dirty --format agent`, усе зелене.

## 2. Каркас сторінки, токени й іконки

Спільна основа для всіх секцій: без токенів, іконок і нового порядку секції з розділів 3–5 нема куди ставити.

- [x] 2.1 Перенести токени й базові стилі макета (`--accent-2`, `--ok-soft`, `.progress`, `canvas.net`, `.fab`, `.kicker`, `.lead`, `.chip`, `.shell`) у блок `.lp` в `app.css`. Не змінювати `.avatar` і стилі каруселі. Перевірити, що `npm run build` проходить без помилок.
- [x] 2.2 Додати в `glyph.blade.php` іконки, яких бракує (список у `design.md`, розділ «Іконки»), за зразком наявних `@case`. Перевірити, що на сторінці не лишилось класів `ph ph-`: `grep -r "ph ph-" resources/views` нічого не знаходить.
- [x] 2.3 Переставити секції в `home.blade.php` у порядку специфікації `landing-page` («Порядок секцій головної»). Додати `<x-demo />` і глобальні `.progress`, `canvas.net`, FAB поза `<main>`. У `LandingPageTest` оновити тільки `SECTIONS` (порядок `id`) і `test_navigation_links_to_section_anchors` під якір `#demo`. Текстові `assertSeeInOrder` у `test_home_page_has_all_sections_in_order` тут не чіпати: кожен пункт розділів 3–5 оновлює текст своєї секції.

## 3. Шапка, hero, демо

- [x] 3.1 Оновити `nav.blade.php` за макетом: пункти меню з `#demo`; кнопка «Wycena za 0 zł» і пункт мобільної панелі ведуть на `#kontakt`. Оновити `test_call_buttons_open_the_calendar_in_a_new_tab_without_mailto`: календар тепер є лише в `~/co-dalej`, тож кнопка одна, а не чотири. Додати перевірку, що шапка посилається на `href="#kontakt"`.
- [x] 3.2 Оновити `hero.blade.php` за макетом: eyebrow, підзаголовок, CTA «Opisz problem, wycena za 0 zł» → `#kontakt`, «Zobacz, jak to działa» → `#demo`, ticks, SVG-схема «ryc. 1». Лишити `<img src="{{ asset('images/photo.gif') }}">` і розмір аватара. Оновити SEO title/description у `home.blade.php` з макета, `test_home_page_is_polish_and_public` і рядок hero в `assertSeeInOrder`. Тести зелені.
- [x] 3.3 Створити `components/demo.blade.php` з розміткою макета. У `app.js` додати ініціалізатор демо за зразком `initCarousel`: 4 сценарії з макета константою в `app.js`, кнопка «Wyślij jako klient», скидання при зміні галузі, таймер. Без нового JS-файлу і без `fetch`/мережевих запитів. Вручну в браузері перевірити обидва сценарії зі специфікації («Запуск демо», «Зміна галузі»).

## 4. Послуги, «Jak pracuję», «Dlaczego ja», опінії

- [x] 4.1 Переписати `services.blade.php` у 6 карток макета з цінами, переліком «dostajesz» і кнопками `want` з `data-need`. Оновити `test_home_page_card_counts` і рядок послуг в `assertSeeInOrder`. Тести зелені.
- [x] 4.2 Переписати `process.blade.php` у блок `#jak` за макетом: таймлайн плюс band з tagline і чотирма принципами. У band зберегти `data-tagline` і `data-accent`: їх читає наявний ініціалізатор `app.js:70`. Оновити лічильник `.rule` у `test_home_page_card_counts` і рядки «Jak pracuję», tagline та «Proste zasady współpracy.» в `assertSeeInOrder`. Видалити `tagline.blade.php` і `rules.blade.php`, коли `grep -r "x-tagline\|x-rules" resources/views` нічого не знаходить.
- [x] 4.3 Оновити `vs.blade.php` і `recommendations.blade.php` за макетом: тексти без змін, міняються тільки розмітка й іконки. Перевірити, що `LandingPageTest` зелений.

## 5. Чат і контакт

- [x] 5.1 Оновити розмітку `ai-chat.blade.php` за макетом (підказки, hint). Зберегти `data-max-messages`, `data-max-chars` і гачки, які читає `chat.js` (`data-chat`, `data-chat-log`, `data-chat-form`, `data-chat-input`, `data-chat-chip`). Вручну перевірити, що питання з підказки отримує відповідь від `POST /chat`; тест `test_page_has_chat_chips_and_footer` зелений.
- [x] 5.2 Оновити `contact-form.blade.php`: чипи «Czego potrzebujesz?» з `data-v`, кнопка «Wyślij i dostań wycenę». Зберегти `data-contact-form`, `data-endpoint` і honeypot. У `app.js`, в `initContactForm`, перемикати чипи (`aria-pressed`) і додавати масив `services` у JSON запиту; решту логіки відправки не чіпати. Вручну в DevTools перевірити, що тіло запиту містить `services`.
- [x] 5.3 У `app.js`, поруч з `initContactForm`, підключити кнопки `want` з карток послуг: кнопка позначає відповідний чип (`data-need` → `data-v`) і прокручує сторінку до `#kontakt`. Вручну перевірити сценарій «Кнопка Chcę chatbota».
- [x] 5.4 Оновити `cta.blade.php` під секцію контакту з макета з блоком `~/co-dalej`. Кнопка «Umów 15 minut rozmowy» веде на `config('site.calendar_url')` у новій вкладці. Кнопка копіювання має `data-copy-email` і підпис «kopiuj» та працює через наявний `copyText`; нового механізму копіювання не писати. Оновити `test_contact_section_has_the_form_and_copyable_email` (тексти «kopiuj», «Wyślij i dostań wycenę»), `test_calendar_url_comes_from_config` і рядок контакту в `assertSeeInOrder`. Тести зелені.
- [x] 5.5 Оновити `footer.blade.php` за макетом, зберігши вимоги спеки «Футер із посиланням на політику». Тест футера зелений.

## 6. Поведінка й анімації

Кожен ініціалізатор додається в `app.js` за зразком наявних: `querySelector` з раннім виходом, якщо елемента немає. Анімацію слів tagline (`app.js:70`) не писати заново і не чіпати.

- [x] 6.1 Смуга прогресу прокрутки через `requestAnimationFrame`; при `prefers-reduced-motion` вона не анімується. Перевірити вручну.
- [x] 6.2 Підсвічування поточного пункту меню: розширити наявний обробник `.nav ul a` (`app.js:48`), а не додавати другий. Перевірити вручну, зокрема з якорем `#demo`.
- [x] 6.3 FAB через IntersectionObserver: кнопку видно після hero, прихована, коли видно `#kontakt`. Перевірити вручну сценарій «Плаваюча кнопка біля форми» на десктопі й при ширині 375px.
- [x] 6.4 Анімація заголовка hero; при `prefers-reduced-motion` вимкнена. Перевірити вручну з емуляцією reduced motion у DevTools.
- [x] 6.5 Canvas-мережа під курсором: малюється через `requestAnimationFrame` лише під час руху курсора, вимкнена на touch і при `prefers-reduced-motion`. Перевірити вручну на десктопі й в емуляції мобільного.

## 7. Незалежна перевірка

Виконує окремий агент у власному процесі (`dev-flow:change-reviewer`), а не той, що писав код. Він отримує діф зміни, специфікації зміни й правила проєкту; контекст реалізації йому навмисно не передається.

- [x] 7.1 Рев'ю коду за правилами проєкту: `.ai/rules/app.md`, `.ai/rules/views.md`, `CLAUDE.md` (розділ Laravel Boost: PHP, тести, Pint). Перевірити конвенції компонентів, `data-*` гачки, іменування й обробку помилок форми.
- [x] 7.2 Звірка реалізації зі `specs/landing-page/spec.md` і `specs/contact-form/spec.md`: для кожної вимоги й сценарію назвати місце в коді, що її виконує (`<файл>:<функція/рядок>`). Вимога без такого місця вважається незакритою, навіть якщо тести зелені.
- [x] 7.3 Пошук помилок реалізації: порожній і невалідний `services`, повторне натискання чипа, зміна галузі посеред програвання демо, FAB на короткому екрані, копіювання без Clipboard API.
- [x] 7.4 Пошук хибної логіки: поведінка, що формально відповідає вимозі, але дає неправильний результат у реальному сценарії. Наприклад, кнопка `want` позначає не той чип, або демо після скидання показує дані попередньої галузі.
- [x] 7.5 Звірка діфа з блоком «Межі зміни»: `git diff --name-only` проти переліку «Змінюємо». Кожен файл поза межами — дефект, а не бонус. Окремо переконатися, що `projects.blade.php`, `photo.gif` і `.avatar` не змінені.
- [x] 7.6 Знайдене оформити окремими пунктами в цьому файлі або окремою зміною.
  - [x] 7.6.1 Лист показує слаги послуг (`tresci`, `audyt`) замість підписів, які бачив відвідувач (`resources/views/mail/contact.blade.php:4`). Звести перелік «слаг → підпис» в одне місце (`ContactRequest::SERVICES`) і брати його в листі, `contact-form.blade.php:3-9` та `data-need` у `services.blade.php`, щоб списки не розходились.
  - [x] 7.6.2 Посилити `test_the_mail_has_no_services_line_without_services` (`tests/Feature/ContactTest.php:111-122`): один запит на тест, щоб `Mail::assertSent` з колбеком не проходив через інший лист, і окремий випадок `services: []`, який реально надсилає форма.
  - [x] 7.6.3 Додати `distinct` до `services.*` у `ContactRequest::rules` (`app/Http/Requests/ContactRequest.php:28`), щоб повторений слаг не дублювався в листі; покрити тестом.
  - [x] 7.6.4 Кнопка «Zacznij od audytu» (`services.blade.php:23`) позначала чип `audyt` з підписом «Nie wiem, doradź», тож у листі запит на аудит виглядав як «не знаю». Підпис `audyt` у `ContactRequest::SERVICES` змінено на «Nie wiem, zacznijmy od audytu»; тест листа оновлено.
  - [x] 7.6.5 `data-need` у `services.blade.php` лишаються рядками в розмітці карток; розходження з `ContactRequest::SERVICES` ловить `test_service_cards_point_to_known_contact_services` (`tests/Feature/LandingPageTest.php:59`). Окремої зміни коду не треба.
  - [x] 7.6.6 Пункт 5.5: `footer.blade.php` уже збігався з еталоном (`.agents/propose/index.html`, `<footer>`), тому файл не змінювався; тест футера зелений.
  - [x] 7.6.7 Прибрано з індексу git застарілі `openspec/changes/update-ai-chat/*` (стан `AD`); їхня архівна копія `2026-11-03-update-ai-chat` уже в HEAD. Файли `.agents/propose/*` поза межами зміни — їх буде видалено окремо.

## 8. Закриття

- [x] 8.1 Оновити абзац про `POST /contact` у `CLAUDE.md`: необов'язкове поле `services` з білого списку виводиться в листі.
- [x] 8.2 Прогнати `php artisan test`, `vendor/bin/pint --dirty --format agent` і `npm run build`, усе зелене. Переглянути сторінку в браузері поруч із `.agents/propose/index.html` на ширинах 1440px і 375px: фото й карусель реалізацій не змінились, консоль без помилок.
- [x] 8.3 `openspec validate update-landing-design` проходить.

## Workflow follow-up

- Після рев'ю архівувати зміну через `/opsx:archive`.
