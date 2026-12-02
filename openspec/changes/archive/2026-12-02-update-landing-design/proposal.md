# Proposal

## Why

Макет `.agents/propose/index.html` оновлено: блоки йдуть в іншому порядку, з'явились нові (демо-симуляція, `~/co-dalej`, плаваюча кнопка, смуга прогресу, мережа під курсором), а картки послуг, блок «jak» і форма змінились. Сайт досі показує попередню версію. Через це відвідувач проходить стару воронку: CTA ведуть у календар, а не до форми, і немає демо, яке показує цінність до першого контакту. Джерело рішень: `decisions.md` цієї зміни.

## What Changes

- Головна сторінка перебудовується за новим макетом і в його порядку: hero (+ схема «ryc. 1») → demo → uslugi → jak (таймлайн разом із tagline і принципами) → vs → realizacje → rekomendacje → czat → kontakt. Глобально додаються смуга прогресу прокрутки, canvas-мережа під курсором, мобільна панель і плаваюча кнопка (FAB).
- Новий блок «Demo»: фронтенд-симуляція для чотирьох галузей (чат клієнта, картка CRM, сповіщення працівнику, таймер). Бекенду немає.
- Картки послуг (6 штук) отримують ціни, перелік «dostajesz» і кнопку, яка вибирає відповідний чип у формі та скролить до неї.
- **BREAKING (UX):** головні CTA в шапці, мобільній панелі, hero і FAB ведуть до форми `#kontakt` («Wycena za 0 zł» / «Opisz problem»), а не в календар. «Umów 15 minut rozmowy» лишається тільки в блоці `~/co-dalej`.
- Секція контакту: чипи «Czego potrzebujesz?», кнопка «Wyślij i dostań wycenę», блок `~/co-dalej` з трьома кроками, кнопкою календаря й адресою для копіювання (підпис «kopiuj»).
- `POST /contact` приймає необов'язкове поле `services` (масив значень з білого списку) і показує його в листі.
- Не змінюються: фото `images/photo.gif`, карусель реалізацій, логіка чату (`POST /chat`), тема листа, логіка копіювання email.

## Capabilities

### New Capabilities
<!-- немає -->

### Modified Capabilities
- `landing-page`: новий порядок секцій, блок демо, CTA до форми, вигляд секції контакту (чипи, кнопка «Wyślij i dostań wycenę», `~/co-dalej`), підпис кнопки копіювання email.
- `contact-form`: необов'язкове поле `services` з білим списком значень, яке показується в листі; текст кнопки в сценарії успішної відправки.

## Impact

- Розмітка: `resources/views/pages/home.blade.php`, компоненти в `resources/views/components/` (nav, hero, services, process, vs, recommendations, ai-chat, cta, contact-form, footer, glyph). Додається новий компонент demo, а tagline і rules зливаються в блок jak. `projects.blade.php` не змінюється.
- Стилі й поведінка: `resources/css/app.css` (скоуп `.lp`), `resources/js/app.js`; у `resources/js/chat.js` змінюються лише селектори, якщо зміниться розмітка.
- Бекенд: `app/Http/Requests/ContactRequest.php`, `app/Mail/ContactMessage.php`, `resources/views/mail/contact.blade.php`.
- Тести: `tests/Feature/ContactTest.php`, `tests/Feature/LandingPageTest.php`.
- Залежності не додаються: іконки Phosphor замінюються на inline-SVG через `x-glyph`, CDN не підключається.
