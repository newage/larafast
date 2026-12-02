import './chat';

const reduceMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;

const initMenu = () => {
    const burger = document.querySelector('.burger');
    const panel = document.getElementById('panel');

    if (!burger || !panel) {
        return;
    }

    const links = [...panel.querySelectorAll('a')];
    const setMenu = (open) => {
        burger.setAttribute('aria-expanded', open);
        panel.classList.toggle('open', open);
        panel.setAttribute('aria-hidden', !open);
        document.body.style.overflow = open ? 'hidden' : '';
        links.forEach((a, i) => {
            a.style.transitionDelay = open ? `${Math.min(i * 60, 400)}ms` : '0ms';
        });
    };

    burger.addEventListener('click', () => setMenu(burger.getAttribute('aria-expanded') !== 'true'));
    links.forEach((a) => a.addEventListener('click', () => setMenu(false)));
};

const initReveal = () => {
    const items = document.querySelectorAll('.reveal');

    if (reduceMotion || !('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('in'));

        return;
    }

    const io = new IntersectionObserver((entries) => entries.forEach((entry) => {
        if (entry.isIntersecting) {
            entry.target.classList.add('in');
            io.unobserve(entry.target);
        }
    }), { rootMargin: '0px 0px -10% 0px' });

    items.forEach((el) => io.observe(el));
};

const initNavSpy = () => {
    const links = [...document.querySelectorAll('.nav ul a')];

    if (!links.length || !('IntersectionObserver' in window)) {
        return;
    }

    const spy = new IntersectionObserver((entries) => entries.forEach((entry) => {
        if (entry.isIntersecting) {
            links.forEach((a) => a.setAttribute('aria-current', a.getAttribute('href') === `#${entry.target.id}`));
        }
    }), { rootMargin: '-45% 0px -50% 0px' });

    // #kontakt has no menu item; watching it clears the highlight once the form is in view.
    [...links.map((a) => a.getAttribute('href').slice(1)), 'kontakt'].forEach((id) => {
        const section = document.getElementById(id);

        if (section) {
            spy.observe(section);
        }
    });
};

const initTagline = () => {
    const tagline = document.querySelector('[data-tagline]');

    if (!tagline) {
        return;
    }

    const accent = new Set((tagline.dataset.accent || '').split('|'));

    tagline.replaceChildren(...tagline.textContent.trim().split(/\s+/).flatMap((word, i) => {
        const span = document.createElement('span');
        span.className = accent.has(word) ? 'w acc' : 'w';
        span.textContent = word;

        return i === 0 ? [span] : [' ', span];
    }));

    const words = tagline.querySelectorAll('.w');

    if (reduceMotion || !('IntersectionObserver' in window)) {
        words.forEach((w) => w.classList.add('on'));

        return;
    }

    const io = new IntersectionObserver((entries) => entries.forEach((entry) => {
        if (entry.isIntersecting) {
            entry.target.classList.add('on');
            io.unobserve(entry.target);
        }
    }), { rootMargin: '0px 0px -40% 0px' });

    words.forEach((w) => io.observe(w));
};

// navigator.clipboard exists only in secure contexts, so fall back to a temporary textarea.
const copyText = async (text) => {
    if (navigator.clipboard?.writeText) {
        try {
            await navigator.clipboard.writeText(text);

            return true;
        } catch {
            // fall through to the legacy path
        }
    }

    const area = document.createElement('textarea');
    area.value = text;
    area.setAttribute('readonly', '');
    area.style.cssText = 'position:fixed;left:-9999px;top:0;opacity:0';
    document.body.appendChild(area);
    area.select();

    try {
        return document.execCommand('copy');
    } catch {
        return false;
    } finally {
        area.remove();
    }
};

const initCopyEmail = () => {
    document.querySelectorAll('[data-copy-email]').forEach((button) => {
        const state = button.querySelector('[data-copy-state]');
        const idle = state.textContent;
        let timer;

        button.addEventListener('click', async () => {
            const copied = await copyText(button.dataset.copyEmail);
            state.textContent = copied ? 'skopiowano' : 'nie udało się skopiować, zaznacz adres ręcznie';
            clearTimeout(timer);
            timer = setTimeout(() => {
                state.textContent = idle;
            }, 2400);
        });
    });
};

const contactErrors = {
    429: 'Zbyt wiele prób w krótkim czasie. Odczekaj chwilę i spróbuj ponownie.',
    422: 'Nie udało się przetworzyć formularza. Sprawdź wpisane dane i spróbuj ponownie.',
    default: 'Nie udało się wysłać formularza. Spróbuj ponownie albo napisz na hello@vadymleontiev.dev.',
};

const emailOk = (value) => /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value);

const initContactForm = (form) => {
    const email = form.querySelector('[name="email"]');
    const message = form.querySelector('[name="message"]');
    const emailError = form.querySelector('[data-contact-email-error]');
    const formError = form.querySelector('[data-contact-form-error]');
    const count = form.querySelector('[data-contact-count]');
    const fields = form.querySelector('[data-contact-fields]');
    const sent = form.querySelector('[data-contact-sent]');
    const send = form.querySelector('[data-contact-send]');
    const serviceChips = [...form.querySelectorAll('[data-contact-service]')];
    const sendLabel = send.innerHTML;
    let sending = false;

    serviceChips.forEach((chip) => chip.addEventListener('click', () => {
        chip.setAttribute('aria-pressed', chip.getAttribute('aria-pressed') !== 'true');
    }));

    const showEmailError = (text) => {
        emailError.textContent = text;
        emailError.hidden = !text;
        email.setAttribute('aria-invalid', text ? 'true' : 'false');
    };

    message.addEventListener('input', () => {
        count.textContent = message.value.length;
    });
    email.addEventListener('blur', () => {
        const value = email.value.trim();

        if (value) {
            showEmailError(emailOk(value) ? '' : 'Sprawdź adres e-mail, np. anna@firma.pl.');
        }
    });
    email.addEventListener('input', () => {
        if (email.getAttribute('aria-invalid') === 'true' && emailOk(email.value.trim())) {
            showEmailError('');
        }
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        if (sending) {
            return;
        }

        formError.hidden = true;
        const address = email.value.trim();

        if (!emailOk(address)) {
            showEmailError(address ? 'Sprawdź adres e-mail, np. anna@firma.pl.' : 'Podaj adres e-mail, żebym mógł odpowiedzieć.');
            email.focus();

            return;
        }

        showEmailError('');
        sending = true;
        send.disabled = true;
        send.innerHTML = '<span class="spin"></span>Wysyłam';

        try {
            const response = await fetch(form.dataset.endpoint, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
                body: JSON.stringify({
                    ...Object.fromEntries(new FormData(form)),
                    services: serviceChips.filter((chip) => chip.getAttribute('aria-pressed') === 'true').map((chip) => chip.dataset.v),
                }),
            });
            const data = await response.json().catch(() => null);

            if (response.status === 422 && data?.errors?.email) {
                showEmailError('Sprawdź adres e-mail, np. anna@firma.pl.');
                email.focus();

                return;
            }

            if (!response.ok || data?.type !== 'ok') {
                throw new Error(contactErrors[response.status] ?? contactErrors.default);
            }

            form.querySelector('[data-contact-sent-email]').textContent = address;
            fields.hidden = true;
            sent.hidden = false;
            sent.focus();
        } catch (error) {
            formError.textContent = error instanceof TypeError ? contactErrors.default : error.message;
            formError.hidden = false;
        } finally {
            sending = false;
            send.disabled = false;
            send.innerHTML = sendLabel;
        }
    });
};

const initServicePicks = () => {
    const contact = document.getElementById('kontakt');

    if (!contact) {
        return;
    }

    document.querySelectorAll('[data-need]').forEach((button) => button.addEventListener('click', () => {
        const chip = contact.querySelector(`[data-contact-service][data-v="${button.dataset.need}"]`);
        const message = contact.querySelector('[name="message"]');

        chip?.setAttribute('aria-pressed', 'true');
        contact.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth' });
        setTimeout(() => message?.focus({ preventScroll: true }), reduceMotion ? 0 : 700);
    }));
};

const initCarousel = (root) => {
    const track = root.querySelector('[data-carousel-track]');
    const prev = root.querySelector('[data-carousel-prev]');
    const next = root.querySelector('[data-carousel-next]');
    const edge = 4;

    const update = () => {
        prev.disabled = track.scrollLeft <= edge;
        next.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - edge;
    };
    const step = (direction) => {
        const card = track.firstElementChild;
        const gap = parseFloat(getComputedStyle(track).columnGap) || 0;

        track.scrollBy({ left: direction * (card.offsetWidth + gap), behavior: reduceMotion ? 'auto' : 'smooth' });
    };

    prev.addEventListener('click', () => step(-1));
    next.addEventListener('click', () => step(1));
    track.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', update);
    update();
};

const initHeroTitle = () => {
    const title = document.querySelector('[data-hero-title]');

    if (!title || reduceMotion) {
        return;
    }

    let index = 0;

    title.replaceChildren(...[...title.childNodes].flatMap((node) => {
        if (node.nodeType !== Node.TEXT_NODE) {
            return [node];
        }

        return node.textContent.trim().split(/\s+/).filter(Boolean).flatMap((word, i) => {
            const span = document.createElement('span');
            span.className = 'wd';
            span.textContent = word;
            span.style.transitionDelay = `${index++ * 60}ms`;

            return i === 0 ? [span] : [' ', span];
        });
    }));

    requestAnimationFrame(() => requestAnimationFrame(() => title.classList.add('go')));
};

// SMIL animations (hero flow, service icons) ignore CSS, so pause them explicitly.
const pauseSvgAnimations = () => {
    if (reduceMotion) {
        document.querySelectorAll('.lp svg').forEach((svg) => svg.pauseAnimations?.());
    }
};

const initScrollProgress = () => {
    const bar = document.querySelector('[data-scroll-progress]');

    if (!bar) {
        return;
    }

    let ticking = false;
    const update = () => {
        const max = document.documentElement.scrollHeight - innerHeight;
        bar.style.transform = `scaleX(${max > 0 ? scrollY / max : 0})`;
        ticking = false;
    };

    addEventListener('scroll', () => {
        if (!ticking) {
            ticking = true;
            requestAnimationFrame(update);
        }
    }, { passive: true });
    update();
};

const initFab = () => {
    const fab = document.querySelector('[data-fab]');
    const heroCta = document.querySelector('[data-hero-cta]');
    const contact = document.getElementById('kontakt');

    if (!fab || !heroCta || !contact || !('IntersectionObserver' in window)) {
        return;
    }

    let pastHero = false;
    let atContact = false;
    const update = () => fab.classList.toggle('show', pastHero && !atContact);

    new IntersectionObserver(([entry]) => {
        // Only "past" when the CTA row has left through the top, not while it is still below the fold.
        pastHero = !entry.isIntersecting && entry.boundingClientRect.top < 0;
        update();
    }).observe(heroCta);
    new IntersectionObserver(([entry]) => {
        atContact = entry.isIntersecting;
        update();
    }, { threshold: 0.1 }).observe(contact);
};

const initCursorNet = () => {
    const canvas = document.querySelector('[data-cursor-net]');

    if (!canvas) {
        return;
    }

    if (reduceMotion || !matchMedia('(hover: hover) and (pointer: fine)').matches || !canvas.getContext) {
        canvas.remove();

        return;
    }

    const ctx = canvas.getContext('2d');
    const radius = 190;
    const link = 92;
    const color = '91,63,214';
    let width = 0;
    let height = 0;
    let nodes = [];
    let mouseX = -999;
    let mouseY = -999;
    let smoothX = -999;
    let smoothY = -999;
    let raf = 0;
    let lastMove = 0;
    let inside = false;

    const build = () => {
        const dpr = Math.min(devicePixelRatio || 1, 2);
        const step = 46;
        width = innerWidth;
        height = innerHeight;
        canvas.width = width * dpr;
        canvas.height = height * dpr;
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        nodes = [];

        for (let y = -step; y < height + step; y += step) {
            for (let x = -step; x < width + step; x += step) {
                nodes.push({
                    x: x + (Math.random() - 0.5) * step * 0.9,
                    y: y + (Math.random() - 0.5) * step * 0.9,
                    phase: Math.random() * 6.28,
                    speed: 0.4 + Math.random() * 0.6,
                    r: 0.8 + Math.random() * 1.6,
                });
            }
        }
    };

    const frame = (time) => {
        smoothX += (mouseX - smoothX) * 0.14;
        smoothY += (mouseY - smoothY) * 0.14;
        ctx.clearRect(0, 0, width, height);

        const visible = [];
        const t = time / 1000;

        for (const node of nodes) {
            const x = node.x + Math.sin(t * node.speed + node.phase) * 6;
            const y = node.y + Math.cos(t * node.speed * 0.8 + node.phase) * 6;
            const dx = x - smoothX;
            const dy = y - smoothY;
            const distance = Math.hypot(dx, dy);

            if (distance > radius) {
                continue;
            }

            const falloff = 1 - distance / radius;
            const pull = falloff * falloff * 10;
            visible.push({ x: x - (dx / (distance || 1)) * pull, y: y - (dy / (distance || 1)) * pull, a: falloff * falloff, r: node.r });
        }

        ctx.lineWidth = 1;

        for (let i = 0; i < visible.length; i++) {
            for (let j = i + 1; j < visible.length; j++) {
                const a = visible[i];
                const b = visible[j];
                const d = Math.hypot(a.x - b.x, a.y - b.y);

                if (d > link) {
                    continue;
                }

                ctx.strokeStyle = `rgba(${color},${(Math.min(a.a, b.a) * 0.55 * (1 - d / link)).toFixed(3)})`;
                ctx.beginPath();
                ctx.moveTo(a.x, a.y);
                ctx.lineTo(b.x, b.y);
                ctx.stroke();
            }
        }

        for (const v of visible) {
            ctx.fillStyle = `rgba(${color},${(v.a * 0.9).toFixed(3)})`;
            ctx.beginPath();
            ctx.arc(v.x, v.y, v.r + v.a * 1.6, 0, 6.283);
            ctx.fill();
        }

        ctx.fillStyle = `rgba(${color},.55)`;
        ctx.beginPath();
        ctx.arc(smoothX, smoothY, 2.5, 0, 6.283);
        ctx.fill();

        // Keep drawing only while the cursor moves (plus a short tail so it settles).
        raf = inside || time - lastMove < 1200 ? requestAnimationFrame(frame) : 0;
    };

    const kick = () => {
        if (!raf) {
            raf = requestAnimationFrame(frame);
        }
    };

    addEventListener('pointermove', (event) => {
        if (event.pointerType !== 'mouse') {
            return;
        }

        if (smoothX < -900) {
            smoothX = event.clientX;
            smoothY = event.clientY;
        }

        mouseX = event.clientX;
        mouseY = event.clientY;
        lastMove = performance.now();
        inside = true;
        canvas.classList.add('on');
        kick();
    }, { passive: true });
    document.addEventListener('pointerleave', () => {
        inside = false;
        canvas.classList.remove('on');
    });
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            cancelAnimationFrame(raf);
            raf = 0;
        }
    });

    let resizeTimer;
    addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => {
            build();
            kick();
        }, 150);
    });
    build();
};

/**
 * Demo scenarios: sample data only, nothing is sent to the server.
 * `channel` is the index of the channel label rendered in demo.blade.php.
 */
const demoScenarios = [
    {
        channel: 0,
        time: '23:14',
        question: 'Dzień dobry, od wczoraj boli mnie ząb. Czy da się przyjść jutro po 16?',
        answer: 'Dzień dobry, przykro mi z powodu bólu. Jutro mamy wolne terminy o 16:30 i 17:15 u lek. Nowak. Wizyta bólowa kosztuje 250 zł. Którą godzinę zarezerwować?',
        tag: ['pilne', 'hot'],
        crm: [['klient', 'Marta, WhatsApp'], ['sprawa', 'wizyta bólowa'], ['termin', 'jutro, 16:30 lub 17:15'], ['następny krok', 'potwierdzić godzinę']],
        notification: ['Pilne: wizyta bólowa', 'Recepcja dostała zadanie na 8:00. Bot już zaproponował terminy.'],
    },
    {
        channel: 1,
        time: '21:47',
        question: 'Od stycznia otwieram JDG, sprzedaż kursów online. Ile kosztuje u Was księgowość i czy ryczałt się opłaca?',
        answer: 'Dzień dobry! Pakiet dla JDG na ryczałcie zaczyna się od 250 zł netto miesięcznie. To, czy ryczałt się opłaca, zależy od przychodów i kosztów. Policzy to księgowa w 15 minut. Proponuję czwartek o 10:00 albo piątek o 12:00.',
        tag: ['nowy lead', 'new'],
        crm: [['klient', 'nowa JDG, kursy online'], ['usługa', 'księgowość, ryczałt'], ['wartość', 'od 250 zł / mies.'], ['następny krok', 'rozmowa 15 min z księgową']],
        notification: ['Nowy klient: JDG', 'Karta leada gotowa, propozycja terminu wysłana.'],
    },
    {
        channel: 2,
        time: '19:02',
        question: 'Stuka mi coś w zawieszeniu z przodu, Skoda Octavia 2017. Kiedy możecie zobaczyć?',
        answer: 'Dzień dobry! Diagnostyka zawieszenia trwa około 30 minut i kosztuje 80 zł. Najbliższe wolne miejsca: czwartek 9:00 albo piątek 13:30. Który termin pasuje?',
        tag: ['nowy lead', 'new'],
        crm: [['auto', 'Skoda Octavia, 2017'], ['usługa', 'diagnostyka zawieszenia'], ['termin', 'czw 9:00 lub pt 13:30'], ['następny krok', 'potwierdzić termin']],
        notification: ['Nowe zlecenie: diagnostyka', 'Termin zaproponowany, stanowisko zarezerwowane wstępnie.'],
    },
    {
        channel: 3,
        time: '08:31',
        question: 'Zamówiłam w poniedziałek, numer 10482, a paczki dalej nie ma. Co się dzieje?',
        answer: 'Dzień dobry! Zamówienie 10482 wyszło wczoraj przez InPost i jest w sortowni w Warszawie. Dostawa jutro. Link do śledzenia wysłałem SMS-em.',
        tag: ['obsłużone', 'new'],
        crm: [['klient', 'zamówienie #10482'], ['sprawa', 'status przesyłki'], ['status', 'w drodze, dostawa jutro'], ['następny krok', 'brak, załatwione przez AI']],
        notification: ['Bez Twojego udziału', 'Sprawa zamknięta automatycznie. Nikt z zespołu nie musiał odpisywać.'],
    },
];

const initDemo = (root) => {
    const chips = [...root.querySelectorAll('[data-demo-scenario]')];
    const channels = [...root.querySelectorAll('[data-demo-channel]')];
    const times = root.querySelectorAll('[data-demo-time]');
    const chat = root.querySelector('[data-demo-chat]');
    const crm = root.querySelector('[data-demo-crm]');
    const tag = root.querySelector('[data-demo-tag]');
    const notification = root.querySelector('[data-demo-notif]');
    const notificationTitle = root.querySelector('[data-demo-notif-title]');
    const notificationText = root.querySelector('[data-demo-notif-text]');
    const send = root.querySelector('[data-demo-send]');
    const sendLabel = send.querySelector('[data-demo-label="send"]');
    const againLabel = send.querySelector('[data-demo-label="again"]');
    const timer = root.querySelector('[data-demo-timer]');
    let current = 0;
    let run = 0;
    let played = false;

    const wait = (ms) => new Promise((resolve) => setTimeout(resolve, reduceMotion ? 0 : ms));
    const seconds = (start) => `${((performance.now() - start) / 1000).toFixed(1).replace('.', ',')} s`;
    const bubble = (className, who, text) => {
        const el = document.createElement('div');
        const label = document.createElement('span');
        const body = document.createElement('span');
        el.className = `bub ${className}`;
        label.className = 'who';
        label.textContent = who;
        body.textContent = text;
        el.append(label, body);

        return [el, body];
    };
    const setPlayed = (value) => {
        played = value;
        sendLabel.hidden = value;
        againLabel.hidden = !value;
    };

    // A new run id makes any playback still in flight stop at its next step.
    const reset = (index) => {
        run++;
        current = index;
        const scenario = demoScenarios[index];

        channels.forEach((el) => {
            el.hidden = Number(el.dataset.demoChannel) !== scenario.channel;
        });
        times.forEach((el) => {
            el.textContent = scenario.time;
        });
        chat.replaceChildren(bubble('cl', 'klient', scenario.question)[0]);
        crm.replaceChildren(...scenario.crm.map(([label]) => {
            const row = document.createElement('div');
            const dt = document.createElement('dt');
            const dd = document.createElement('dd');
            const skeleton = document.createElement('span');
            row.className = 'row';
            dt.textContent = label;
            skeleton.className = 'sk';
            dd.append(skeleton);
            row.append(dt, dd);

            return row;
        }));
        tag.className = 'tag wait';
        tag.textContent = 'czeka';
        notification.classList.remove('on', 'bump');
        notificationTitle.textContent = 'Brak powiadomień';
        notificationText.textContent = 'Pojawi się, gdy sprawa wymaga człowieka.';
        timer.textContent = '0,0 s';
        send.disabled = false;
        setPlayed(false);
    };

    const play = async () => {
        const id = ++run;
        const scenario = demoScenarios[current];
        const start = performance.now();
        const ticker = setInterval(() => {
            if (id !== run) {
                clearInterval(ticker);

                return;
            }

            timer.textContent = seconds(start);
        }, 80);
        const stopped = () => {
            if (id !== run) {
                clearInterval(ticker);

                return true;
            }

            return false;
        };

        send.disabled = true;

        const typing = document.createElement('div');
        typing.className = 'typing';
        typing.append(document.createElement('i'), document.createElement('i'), document.createElement('i'));
        chat.append(typing);
        await wait(900);

        if (stopped()) {
            return;
        }

        typing.remove();
        const [answer, text] = bubble('ai', 'asystent AI', '');
        chat.append(answer);

        for (const [i, word] of scenario.answer.split(' ').entries()) {
            if (stopped()) {
                return;
            }

            text.textContent += (i ? ' ' : '') + word;
            await wait(28);
        }

        for (const [i, row] of [...crm.children].entries()) {
            if (stopped()) {
                return;
            }

            row.querySelector('dd').textContent = scenario.crm[i][1];
            row.classList.add('on');
            await wait(160);
        }

        if (stopped()) {
            return;
        }

        tag.className = `tag ${scenario.tag[1]}`;
        tag.textContent = scenario.tag[0];
        await wait(200);

        if (stopped()) {
            return;
        }

        notificationTitle.textContent = scenario.notification[0];
        notificationText.textContent = scenario.notification[1];
        notification.classList.add('on', 'bump');
        clearInterval(ticker);
        timer.textContent = seconds(start);
        send.disabled = false;
        setPlayed(true);
    };

    chips.forEach((chip) => chip.addEventListener('click', () => {
        chips.forEach((other) => other.setAttribute('aria-pressed', other === chip));
        reset(Number(chip.dataset.demoScenario));
    }));
    send.addEventListener('click', () => {
        if (played) {
            reset(current);
        }

        play();
    });
    reset(0);
};

initMenu();
initReveal();
initNavSpy();
initTagline();
initCopyEmail();
initHeroTitle();
pauseSvgAnimations();
initScrollProgress();
initFab();
initCursorNet();
initServicePicks();
document.querySelectorAll('[data-demo]').forEach(initDemo);
document.querySelectorAll('[data-contact-form]').forEach(initContactForm);
document.querySelectorAll('[data-carousel]').forEach(initCarousel);
