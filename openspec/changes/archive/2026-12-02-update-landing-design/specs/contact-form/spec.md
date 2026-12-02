## MODIFIED Requirements

### Requirement: Надсилання запиту з форми
Сервіс SHALL приймати `POST /contact` з полями `name`, `email`, `message` і необов'язковим `services` та надсилати лист на `hello@vadymleontiev.dev` з темою `Mam proces, który wymaga automatyzacji.`. Лист SHALL містити імʼя, email, вибрані послуги (якщо є, підписами, які відвідувач бачив на чипах) і повідомлення відвідувача, а його `Reply-To` SHALL бути email відвідувача. Відправка SHALL відбуватися в межах запиту.

#### Scenario: Успішна відправка
- **WHEN** відвідувач заповнює форму коректним email і натискає «Wyślij i dostań wycenę»
- **THEN** лист з темою `Mam proces, który wymaga automatyzacji.` іде на `hello@vadymleontiev.dev`, а форма показує стан «Zapytanie wysłane»

#### Scenario: Вибрані послуги в листі
- **WHEN** відвідувач вибрав чипи «Chatbot AI» і «Automatyzacja» та надіслав форму
- **THEN** лист містить окремий рядок із цими послугами

#### Scenario: Без вибраних послуг
- **WHEN** відвідувач не вибрав жодного чипа
- **THEN** лист надсилається без рядка послуг

#### Scenario: Збій пошти
- **WHEN** поштовий транспорт повертає помилку
- **THEN** сервіс відповідає 5xx із `type: "error"`, а форма показує помилку й лишає введений текст

### Requirement: Валідація форми
Сервіс SHALL відхиляти запит з HTTP 422, якщо `email` відсутній або не є адресою. Довжини `name`, `email`, `message` SHALL бути обмежені 120, 160 і 3000 символами. Імʼя, повідомлення й послуги SHALL бути необовʼязковими. `services` SHALL бути масивом різних значень лише з переліку `chatbot`, `automatyzacja`, `tresci`, `asystent`, `strona`, `audyt`.

#### Scenario: Некоректний email
- **WHEN** `email` порожній або без домену
- **THEN** відповідь HTTP 422, лист не надсилається, форма показує помилку біля поля email

#### Scenario: Занадто довге повідомлення
- **WHEN** `message` має 3001 символ
- **THEN** відповідь HTTP 422, лист не надсилається

#### Scenario: Невідома послуга
- **WHEN** `services` містить значення `hacking`
- **THEN** відповідь HTTP 422, лист не надсилається

#### Scenario: Повторена послуга
- **WHEN** `services` містить `chatbot` двічі
- **THEN** відповідь HTTP 422, лист не надсилається
