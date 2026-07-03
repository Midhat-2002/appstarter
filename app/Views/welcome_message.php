<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Appstarter | Launch-ready web apps</title>
    <meta name="description" content="Appstarter plans, designs, and builds launch-ready web apps with a focused product team.">
    <link rel="shortcut icon" type="image/png" href="/favicon.ico">
    <link rel="preload" href="/assets/appstarter-hero.svg" as="image">
    <link rel="stylesheet" href="/assets/site.css">
    <script src="/assets/site.js" defer></script>
</head>
<body>
    <a class="skip-link" href="#main">Skip to content</a>

    <header class="site-header" data-header>
        <nav class="nav-shell" aria-label="Primary navigation">
            <a class="brand" href="#top" aria-label="Appstarter home">
                <span class="brand-mark" aria-hidden="true">A</span>
                <span>Appstarter</span>
            </a>

            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-menu" aria-label="Open menu">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <div class="site-menu" id="site-menu">
                <a href="#workbench">Workbench</a>
                <a href="#planner">Planner</a>
                <a href="#launches">Launches</a>
                <a href="#pricing">Pricing</a>
                <a class="nav-cta" href="#contact">Start</a>
            </div>
        </nav>
    </header>

    <main id="main">
        <section class="hero" id="top" aria-labelledby="hero-title">
            <img class="hero-media" src="/assets/appstarter-hero.svg" alt="Modern app dashboard shown across laptop and tablet screens">
            <div class="hero-shade" aria-hidden="true"></div>

            <div class="hero-content">
                <p class="eyebrow">Strategy, design, and CodeIgniter builds</p>
                <h1 id="hero-title">Appstarter</h1>
                <p class="hero-copy">A focused launch team for founders who need a product people can understand, trust, and use from day one.</p>

                <div class="hero-actions" aria-label="Primary actions">
                    <a class="button button-primary" href="#planner">Plan my launch <span aria-hidden="true">-&gt;</span></a>
                    <a class="button button-secondary" href="#workbench">See the workbench</a>
                </div>

                <dl class="hero-stats" aria-label="Appstarter highlights">
                    <div>
                        <dt>14 days</dt>
                        <dd>to a clickable launch plan</dd>
                    </div>
                    <div>
                        <dt>4 sprints</dt>
                        <dd>from scope to shipped app</dd>
                    </div>
                    <div>
                        <dt>1 team</dt>
                        <dd>covering product, UI, and code</dd>
                    </div>
                </dl>
            </div>
        </section>

        <section class="signal-strip" aria-label="Launch strengths">
            <div class="signal-inner">
                <span>Product brief</span>
                <span>Interface system</span>
                <span>CodeIgniter delivery</span>
                <span>Release support</span>
            </div>
        </section>

        <section class="section section-light" id="workbench" aria-labelledby="workbench-title">
            <div class="section-inner">
                <div class="section-heading">
                    <p class="eyebrow">Workbench</p>
                    <h2 id="workbench-title">Everything needed to turn a raw idea into a launchable web app.</h2>
                    <p>Appstarter keeps the moving parts visible: product shape, interface decisions, implementation, release readiness, and the first round of improvements.</p>
                </div>

                <div class="feature-grid">
                    <article class="feature-card">
                        <span class="feature-icon" aria-hidden="true">01</span>
                        <h3>Product map</h3>
                        <p>Clarify the audience, core jobs, account flows, data model, and the smallest useful release.</p>
                    </article>
                    <article class="feature-card">
                        <span class="feature-icon" aria-hidden="true">02</span>
                        <h3>Interface kit</h3>
                        <p>Design screens, components, empty states, and responsive behavior before code locks in the shape.</p>
                    </article>
                    <article class="feature-card">
                        <span class="feature-icon" aria-hidden="true">03</span>
                        <h3>Build track</h3>
                        <p>Ship secure CodeIgniter features with clean routes, maintainable views, and pragmatic test coverage.</p>
                    </article>
                    <article class="feature-card">
                        <span class="feature-icon" aria-hidden="true">04</span>
                        <h3>Launch rhythm</h3>
                        <p>Prepare acceptance checks, analytics, feedback loops, and production handoff without last-minute fog.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="section section-planner" id="planner" aria-labelledby="planner-title">
            <div class="section-inner">
                <div class="section-heading compact">
                    <p class="eyebrow">Launch planner</p>
                    <h2 id="planner-title">Tune the first release.</h2>
                    <p>Pick the stage, timeline, and deliverables. The launch plan adjusts instantly.</p>
                </div>

                <div class="planner-shell">
                    <div class="planner-controls">
                        <fieldset class="control-group">
                            <legend>Launch stage</legend>
                            <div class="segmented" data-stage-buttons>
                                <button type="button" data-stage="idea" aria-pressed="true">Idea</button>
                                <button type="button" data-stage="prototype" aria-pressed="false">Prototype</button>
                                <button type="button" data-stage="scale" aria-pressed="false">Scale</button>
                            </div>
                        </fieldset>

                        <div class="control-group">
                            <label class="range-label" for="timeline">
                                <span>Target timeline</span>
                                <strong data-days>60 days</strong>
                            </label>
                            <input id="timeline" data-timeline type="range" min="30" max="120" step="15" value="60">
                        </div>

                        <fieldset class="control-group">
                            <legend>Deliverables</legend>
                            <div class="check-grid">
                                <label>
                                    <input type="checkbox" data-deliverable value="brand" checked>
                                    <span>Brand pass</span>
                                </label>
                                <label>
                                    <input type="checkbox" data-deliverable value="dashboard" checked>
                                    <span>Dashboard</span>
                                </label>
                                <label>
                                    <input type="checkbox" data-deliverable value="payments">
                                    <span>Payments</span>
                                </label>
                                <label>
                                    <input type="checkbox" data-deliverable value="analytics" checked>
                                    <span>Analytics</span>
                                </label>
                                <label>
                                    <input type="checkbox" data-deliverable value="handoff">
                                    <span>Team handoff</span>
                                </label>
                            </div>
                        </fieldset>
                    </div>

                    <aside class="planner-result" aria-live="polite" aria-label="Recommended launch plan">
                        <p class="result-kicker">Recommended track</p>
                        <h3 data-track>Balanced MVP</h3>
                        <div class="result-metrics">
                            <div>
                                <span data-sprints>4</span>
                                <small>sprints</small>
                            </div>
                            <div>
                                <span data-scope>3</span>
                                <small>deliverables</small>
                            </div>
                        </div>
                        <p data-summary>Product map, dashboard build, analytics, and a design pass fit comfortably in a four-sprint launch.</p>
                        <ul data-focus-list>
                            <li>Confirm the release promise.</li>
                            <li>Prototype the core user path.</li>
                            <li>Ship analytics with the first production release.</li>
                        </ul>
                    </aside>
                </div>
            </div>
        </section>

        <section class="section section-dark" id="launches" aria-labelledby="launches-title">
            <div class="section-inner">
                <div class="section-heading">
                    <p class="eyebrow">Selected launches</p>
                    <h2 id="launches-title">Built for teams that need momentum and a sturdy product foundation.</h2>
                </div>

                <div class="case-grid">
                    <article class="case-card">
                        <div class="case-art case-art-a" aria-hidden="true"></div>
                        <p class="case-type">Ops portal</p>
                        <h3>Internal workflow suite</h3>
                        <p>Mapped messy approval paths into a dashboard with role-based queues, audit notes, and release metrics.</p>
                    </article>
                    <article class="case-card">
                        <div class="case-art case-art-b" aria-hidden="true"></div>
                        <p class="case-type">Marketplace</p>
                        <h3>Service booking MVP</h3>
                        <p>Launched search, vendor profiles, payments, and admin review tools inside a lean release window.</p>
                    </article>
                    <article class="case-card">
                        <div class="case-art case-art-c" aria-hidden="true"></div>
                        <p class="case-type">SaaS</p>
                        <h3>Founder analytics app</h3>
                        <p>Turned spreadsheet-led reporting into a responsive SaaS experience with charts, exports, and accounts.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="section section-light" id="process" aria-labelledby="process-title">
            <div class="section-inner process-layout">
                <div class="section-heading compact">
                    <p class="eyebrow">Process</p>
                    <h2 id="process-title">A clear path from first brief to first users.</h2>
                </div>

                <ol class="timeline">
                    <li>
                        <span>01</span>
                        <h3>Frame</h3>
                        <p>Define the promise, release shape, risks, and key screens.</p>
                    </li>
                    <li>
                        <span>02</span>
                        <h3>Design</h3>
                        <p>Build a visual system and prototype the flows that matter.</p>
                    </li>
                    <li>
                        <span>03</span>
                        <h3>Develop</h3>
                        <p>Implement the app in focused slices with visible checkpoints.</p>
                    </li>
                    <li>
                        <span>04</span>
                        <h3>Launch</h3>
                        <p>Run acceptance checks, production setup, monitoring, and handoff.</p>
                    </li>
                </ol>
            </div>
        </section>

        <section class="section section-pricing" id="pricing" aria-labelledby="pricing-title">
            <div class="section-inner">
                <div class="section-heading">
                    <p class="eyebrow">Pricing</p>
                    <h2 id="pricing-title">Pick the engagement that matches the shape of the launch.</h2>
                </div>

                <div class="pricing-grid">
                    <article class="price-card">
                        <p class="plan-name">Blueprint</p>
                        <h3>$2.5k</h3>
                        <p>For founders who need the product shape before they commit to the full build.</p>
                        <ul>
                            <li>Launch brief</li>
                            <li>Core flow prototype</li>
                            <li>Technical scope</li>
                        </ul>
                    </article>
                    <article class="price-card featured">
                        <p class="plan-name">MVP Build</p>
                        <h3>$12k+</h3>
                        <p>For teams ready to design, build, test, and release the first usable version.</p>
                        <ul>
                            <li>Product and UI system</li>
                            <li>CodeIgniter implementation</li>
                            <li>Launch support</li>
                        </ul>
                    </article>
                    <article class="price-card">
                        <p class="plan-name">Growth Desk</p>
                        <h3>$4k/mo</h3>
                        <p>For live products that need focused feature work and steady iteration.</p>
                        <ul>
                            <li>Monthly roadmap</li>
                            <li>UX improvements</li>
                            <li>Maintenance lane</li>
                        </ul>
                    </article>
                </div>
            </div>
        </section>

        <section class="section section-contact" id="contact" aria-labelledby="contact-title">
            <div class="section-inner contact-layout">
                <div>
                    <p class="eyebrow">Start</p>
                    <h2 id="contact-title">Bring the rough version. We will make it launchable.</h2>
                    <p>Share the product, timeline, and biggest unknown. Appstarter will turn it into a clear next move.</p>
                </div>

                <form class="contact-form" data-contact-form>
                    <label>
                        <span>Name</span>
                        <input name="name" type="text" autocomplete="name" required>
                    </label>
                    <label>
                        <span>Email</span>
                        <input name="email" type="email" autocomplete="email" required>
                    </label>
                    <label>
                        <span>Launch goal</span>
                        <textarea name="goal" rows="5" required></textarea>
                    </label>
                    <button class="button button-primary" type="submit">Send brief <span aria-hidden="true">-&gt;</span></button>
                    <p class="form-status" data-form-status role="status"></p>
                </form>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="footer-inner">
            <a class="brand footer-brand" href="#top" aria-label="Appstarter home">
                <span class="brand-mark" aria-hidden="true">A</span>
                <span>Appstarter</span>
            </a>
            <p>&copy; <?= date('Y') ?> Appstarter. Launch-ready web apps.</p>
        </div>
    </footer>
</body>
</html>
