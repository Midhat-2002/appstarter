const header = document.querySelector('[data-header]');
const navToggle = document.querySelector('.nav-toggle');
const siteMenu = document.querySelector('#site-menu');

const setHeaderState = () => {
    if (!header) {
        return;
    }

    header.classList.toggle('is-scrolled', window.scrollY > 12);
};

setHeaderState();
window.addEventListener('scroll', setHeaderState, { passive: true });

if (navToggle && siteMenu && header) {
    navToggle.addEventListener('click', () => {
        const isOpen = navToggle.getAttribute('aria-expanded') === 'true';

        navToggle.setAttribute('aria-expanded', String(!isOpen));
        siteMenu.classList.toggle('is-open', !isOpen);
        header.classList.toggle('menu-active', !isOpen);
        document.body.classList.toggle('menu-open', !isOpen);
    });

    siteMenu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            navToggle.setAttribute('aria-expanded', 'false');
            siteMenu.classList.remove('is-open');
            header.classList.remove('menu-active');
            document.body.classList.remove('menu-open');
        });
    });
}

const stageButtons = document.querySelectorAll('[data-stage]');
const timeline = document.querySelector('[data-timeline]');
const deliverables = document.querySelectorAll('[data-deliverable]');
const daysOutput = document.querySelector('[data-days]');
const trackOutput = document.querySelector('[data-track]');
const sprintOutput = document.querySelector('[data-sprints]');
const scopeOutput = document.querySelector('[data-scope]');
const summaryOutput = document.querySelector('[data-summary]');
const focusList = document.querySelector('[data-focus-list]');

const stageProfiles = {
    idea: {
        label: 'Balanced MVP',
        weight: 1,
        focus: ['Confirm the release promise.', 'Prototype the core user path.', 'Ship analytics with the first production release.'],
    },
    prototype: {
        label: 'Launch Build',
        weight: 1.2,
        focus: ['Harden the prototype into production screens.', 'Connect accounts, data, and admin workflows.', 'Run acceptance checks before launch.'],
    },
    scale: {
        label: 'Growth Release',
        weight: 1.45,
        focus: ['Prioritize the highest-leverage product lane.', 'Refine performance and account workflows.', 'Create a supportable handoff plan.'],
    },
};

const deliverableWeights = {
    brand: 0.25,
    dashboard: 0.45,
    payments: 0.55,
    analytics: 0.25,
    handoff: 0.2,
};

let activeStage = 'idea';

const updatePlanner = () => {
    if (!timeline || !trackOutput || !sprintOutput || !scopeOutput || !summaryOutput || !focusList || !daysOutput) {
        return;
    }

    const days = Number(timeline.value);
    const selected = Array.from(deliverables).filter((item) => item.checked);
    const deliverableLoad = selected.reduce((total, item) => total + deliverableWeights[item.value], 0);
    const profile = stageProfiles[activeStage];
    const sprints = Math.max(2, Math.ceil((profile.weight + deliverableLoad) * (days <= 45 ? 2 : days <= 75 ? 2.4 : 2.9)));
    const pace = days <= 45 ? 'tight' : days <= 75 ? 'steady' : 'deliberate';

    daysOutput.textContent = String(days) + ' days';
    trackOutput.textContent = profile.label;
    sprintOutput.textContent = String(sprints);
    scopeOutput.textContent = String(selected.length);
    summaryOutput.textContent = profile.label + ' gives this ' + pace + ' launch a ' + sprints + '-sprint path with ' + selected.length + ' selected deliverable' + (selected.length === 1 ? '' : 's') + '.';

    focusList.replaceChildren(...profile.focus.map((text) => {
        const item = document.createElement('li');
        item.textContent = text;
        return item;
    }));
};

stageButtons.forEach((button) => {
    button.addEventListener('click', () => {
        activeStage = button.dataset.stage;
        stageButtons.forEach((item) => item.setAttribute('aria-pressed', String(item === button)));
        updatePlanner();
    });
});

if (timeline) {
    timeline.addEventListener('input', updatePlanner);
}

deliverables.forEach((item) => {
    item.addEventListener('change', updatePlanner);
});

updatePlanner();

const contactForm = document.querySelector('[data-contact-form]');
const formStatus = document.querySelector('[data-form-status]');

if (contactForm && formStatus) {
    contactForm.addEventListener('submit', (event) => {
        event.preventDefault();

        const formData = new FormData(contactForm);
        const name = String(formData.get('name') || 'there').trim();

        formStatus.textContent = 'Thanks, ' + name + '. Your launch brief is ready for follow-up.';
        contactForm.reset();
    });
}
