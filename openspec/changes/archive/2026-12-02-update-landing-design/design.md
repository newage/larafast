# Design

## Context

Мотивація в `proposal.md`, рішення й припущення в `decisions.md`. Лендинг зібраний із Blade-компонентів (`resources/views/components/`), стилі лендингу живуть у `resources/css/app.css` у скоупі `.lp` на CSS-змінних, поведінка в `resources/js/app.js` (меню, reveal, карусель, копіювання, форма контакту) і `resources/js/chat.js` (чат). Макет `.agents/propose/index.html` — одна статична сторінка з CDN-іконками Phosphor, base64-фото, inline-стилями та скриптом.

## Goals / Non-Goals

**Goals:**
- Візуально й поведінково відтворити макет на наявних компонентах.
- Зберегти робочі контракти: `POST /chat`, `POST /contact`, `data-*` гачки JS, `Setting::resolve`-ліміти чату, `site.calendar_url`, `site.contact_email`.

**Non-Goals:**
- Фото hero, карусель реалізацій (`projects.blade.php`) і їхні стилі не змінюються.
- Бекенд чату, тема листа й rate limits не змінюються.
- Нових залежностей (npm, composer, CDN) немає.

## Decisions

- **Компоненти, а не статична сторінка.** Кожну секцію макета переносимо в однойменний компонент: `hero`, `services`, `process` (стає блоком «jak» і вбирає вміст `tagline` і `rules`), `vs`, `recommendations`, `ai-chat`, `cta` (контакт + `~/co-dalej`), `contact-form`, `nav`, `footer`. Новий `demo.blade.php`. Компоненти `tagline` і `rules` видаляємо, якщо після злиття на них ніхто не посилається. Альтернатива (вставити `index.html` як view) відкинута: втрачаються фото, карусель і серверні значення.
- **Порядок задає `home.blade.php`.** Глобальні елементи (`.progress`, `canvas.net`, FAB) розміщуються там же, поза `<main>`, як у макеті.
- **Іконки через `x-glyph`.** Потрібні іконки Phosphor (tooth, calculator, wrench, package, whatsapp-logo, address-book, device-mobile, bell-ringing, piggy-bank, play-circle, paper-plane-tilt, arrow-right, arrow-down-right, arrow-up-right, check, x, buildings, user, quotes, calendar-blank) додаємо як inline-SVG у `glyph.blade.php`. CDN відкинуто через зовнішній скрипт і проєктну конвенцію.
- **CSS.** Стилі макета переносяться в блок `.lp` у `app.css` з наявними токенами. Нові токени (`--accent-2`, `--ok-soft`) додаються туди ж. Правила `.avatar` і каруселі лишаються як є (фото 190px).
- **JS.** Логіку макета (прогрес, мережа на canvas, FAB через IntersectionObserver, підсвічування меню, анімація заголовка й принципів, демо, чипи, кнопки `want`) переносимо в `app.js` як окремі ініціалізатори за зразком наявних (`querySelectorAll('[data-…]')`, ранній вихід, якщо елемента немає). Анімації вимикаються при `prefers-reduced-motion`. Чат лишається в `chat.js`; міняються тільки розмітка й селектори, якщо треба. Fallback-копіювання (`copyText`) перевикористовуємо для нової кнопки.
- **Поле `services`.** Фронт збирає вибрані чипи в масив і шле його в JSON `POST /contact` разом з іншими полями. `ContactRequest`: `services` — `nullable|array`, кожен елемент проходить `Rule::in([...])`. `ContactMessage` приймає `array $services = []`, і шаблон листа виводить рядок «Usługi: …» лише за непорожнього масиву. Альтернатива (дописувати в `message` на фронті) відкинута в `decisions.md`.
- **Демо — дані в JS.** Чотири сценарії з макета зберігаються масивом об'єктів у модулі. Серверних запитів немає.

## Risks / Trade-offs

- [Canvas-мережа навантажує слабкі пристрої] → малюємо через `requestAnimationFrame` лише під час руху курсора, вимикаємо на touch і при `prefers-reduced-motion`.
- [Тести `LandingPageTest` перевіряють старі тексти, порядок і календар у шапці] → оновлюємо їх під нові вимоги специфікації.
- [Зміна JS-гачків ламає форму або чат] → зберігаємо наявні `data-contact-form`, `data-copy-email` та атрибути чату (`data-max-messages`, `data-max-chars`).
- [Новий макет довшає сторінку, а SVG-схема важка] → SVG інлайниться один раз, без зовнішніх запитів.

## Migration Plan

Зміна тільки в коді. Деплой звичайний: `npm run build` + реліз. Відкат — revert коміту. Бекенд-поле `services` необов'язкове, тож старий фронт із кешу далі працює.
