# Журнал рішень: перенесення нового дизайну лендингу

## Проблема
Макет `.agents/propose/index.html` оновлено: блоки йдуть в іншому порядку, з'явились нові (демо-симуляція, `~/co-dalej`, FAB, смуга прогресу, мережа під курсором), а картки послуг, блок «jak» і форма змінились. Сайт досі показує попередню версію. Поки нічого не зроблено, відвідувач проходить стару воронку: CTA ведуть у календар, а не до форми, і немає демо, яке показує цінність до першого контакту.

## Дано
- Сторінка: `resources/views/pages/home.blade.php`, Blade-компоненти в `resources/views/components/`, стилі лендингу в `resources/css/app.css` (скоуп `.lp`), JS у `resources/js/app.js` і `resources/js/chat.js`. Перевірено: файли.
- Поточний порядок: hero → process → vs → services → tagline → rules → projects → recommendations → ai-chat → cta.
- Порядок у макеті: hero (+SVG-схема «ryc. 1») → demo → uslugi (6 карток із цінами та кнопками `want`) → jak (таймлайн + `band`, у якому об'єднані tagline і rules) → vs → realizacje → rekomendacje → czat → kontakt (чипи «Czego potrzebujesz?», форма, `~/co-dalej`). Глобально: `.progress`, `canvas.net`, мобільна панель, FAB. Перевірено: diff `.agents/propose/index.html` проти HEAD.
- **Не змінюються** (вимога в `.agents/propose/update-design.md`): фото `public/images/photo.gif` і блок реалізацій `components/projects.blade.php` (карусель, спека `landing-page`).
- Іконки в макеті підключені з CDN Phosphor, а на сайті прийнято inline-SVG через `components/glyph.blade.php`. Перевірено: hero, nav, contact-form.
- Чат: `POST /chat` і `resources/js/chat.js` уже працюють, змінюється лише розмітка `ai-chat.blade.php` (спека `chat-widget`).
- `POST /contact`: `ContactRequest` (name, email, message, company_website), `ContactMessage` з темою «Mam proces, który wymaga automatyzacji.», тест `tests/Feature/ContactTest.php`.
- Копіювання email реалізоване в `app.js` (`data-copy-email`, fallback через `execCommand`), спека `landing-page` («Копіювання email»).
- Календар: `config('site.calendar_url')`, спека `landing-page` («Дзвінок на 15 хвилин через Google Calendar»).
- Домен: зачеплено лише презентаційний шар лендингу і контекст contact-form, терміни збігаються з кодом.

## Концепт рішення
**Обрано:** переносимо макет у наявні Blade-компоненти (переписуємо розмітку, CSS у `.lp`, JS у `app.js`) у порядку з макета; фото, карусель реалізацій і робоча логіка (чат, форма, копіювання, календар) лишаються.
**Чий:** задано розробником (`update-design.md`)
**Чому:** макет уже затверджений, а компонентна структура й бекенд працюють, тож змінюється тільки вигляд і порядок.
**Відкинуто:**
- Вставити `index.html` як статичну сторінку: втрачаються фото, карусель, CSRF-free JSON-ендпоінти й `Setting::resolve`-ліміти чату.
**ADR:** ні — це презентаційна зміна, легко відкочується.

## Вектор
```
home.blade.php
  nav ─ hero(+flow svg) ─ demo* ─ services ─ jak(timeline+band) ─ vs
      ─ projects (без змін) ─ recommendations ─ ai-chat ─ contact(+chips, co-dalej)
  footer        + progress, canvas.net, fab (глобально)       * новий компонент
contact form ──POST /contact {name,email,message,services[]}──▶ ContactRequest ─▶ ContactMessage
ai-chat ──POST /chat──▶ (без змін)
```
- Зміна бекенду одна: поле `services` у contact-form.
- Компоненти `tagline` і `rules` зливаються в блок `jak`. Окремі файли зникають або перевикористовуються всередині (вирішить реалізація).
- Демо — чиста фронтенд-симуляція з прикладами з макета, без бекенду.

## Деталі
### Чипи «Czego potrzebujesz?»
**Рішення:** передавати вибрані послуги окремим полем `services` у `POST /contact`. `ContactRequest` валідує його як необов'язковий масив значень з білого списку (`chatbot`, `automatyzacja`, `tresci`, `asystent`, `strona`, `audyt`), а `ContactMessage` показує його в листі окремим рядком. Кнопки `want` у картках послуг попередньо вибирають відповідний чип і скролять до форми.
**Чому:** потреба клієнта приходить структуровано, окремо від тексту, а правка мала.
**Альтернатива:** дописувати перелік у `message` на фронті (дані «брудні») або лишити чипи декорацією (вибір губиться).
**ADR:** ні — це додаткове необов'язкове поле, зворотно сумісне.

### CTA і текст кнопки форми
**Рішення:** як у макеті. Головні CTA в шапці, мобільній панелі, hero і FAB ведуть до `#kontakt` («Wycena za 0 zł» / «Opisz problem»). Кнопка форми: «Wyślij i dostań wycenę». Кнопка «Umów 15 minut rozmowy» лишається тільки в `~/co-dalej` і веде на `site.calendar_url`. Спеку `landing-page` оновлюємо відповідно.
**Чому:** макет навмисно перебудовує воронку довкола форми; старі CTA зламали б її логіку.
**Альтернатива:** лишити календар у шапці/hero і кнопку «Wyślij», як вирішено раніше в `update.design.md`. Відкинуто, бо сайт розійшовся б із макетом.
**ADR:** ні — це копірайт і навігація, легко змінити.

## Відкриті питання
- (немає)

## Припущення
- Фото лишається `images/photo.gif` у поточному розмірі (190px) — не блокує, бо користувач заборонив міняти фото.
- Іконки Phosphor замінюємо на `x-glyph` (glyph-набір розширюється потрібними SVG), CDN не підключаємо — не блокує, так прийнято в проєкті.
- Тема листа не змінюється: «Mam proces, który wymaga automatyzacji.».
- Робоча логіка копіювання email (`data-copy-email`) переноситься на нову кнопку `copy`; підпис стану береться з макета («kopiuj»).
- Тексти, ціни послуг, сценарії демо, SEO title/description і пункт меню «Demo» беремо з макета.
- Canvas-мережа, анімації й смуга прогресу поважають `prefers-reduced-motion`, як і наявний `reveal`.
- Форма шле на наявний `url('/contact')` (не на `/kontakt` з макета) без `@csrf`, бо ендпоінт stateless. `/polityka-prywatnosci` вже існує.
- Тести: оновити `ContactTest` (поле services і білий список) і, за потреби, `LandingPageTest`. Чисто візуальні зміни нових тестів не потребують.
