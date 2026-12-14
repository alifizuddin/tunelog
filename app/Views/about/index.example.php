<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About — TuneLog.</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config" data-stitch-original-src="0b9e61782c1194b9===../../tailwind.config.js">/** @type {import('tailwindcss').Config} */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'cream': '#f5f0e6',
        'black': '#171717',
        'lime': '#c7f36b',
        'pink': '#f7c8d9',
        'yellow': '#ffd84d',
        'white': '#ffffff',
        'light-surface': '#f5f0e6',
        'light-on-surface': '#171717',
        'light-surface-container': '#ffffff',
        'light-on-surface-variant': '#4a4a4a',
        'light-primary': '#171717',
        'light-on-primary': '#ffffff',
        'light-secondary': '#c7f36b',
        'light-on-secondary': '#171717',
        'light-tertiary': '#f7c8d9',
        'light-on-tertiary': '#171717',
        'light-highlight': '#ffd84d',
        'light-on-highlight': '#171717',
        'light-outline': '#171717',
      },
      borderRadius: {
        'none': '0px',
        'sm': '0px',
        'DEFAULT': '0px',
        'md': '0px',
        'lg': '0px',
        'full': '9999px',
      },
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '16px',
        'gutter-lg': '24px',
        'gutter-xl': '32px',
        'section': '48px',
        'page-margin': '24px',
      },
      fontFamily: {
        'display': ['"Archivo"', 'sans-serif'],
        'headline': ['"Archivo"', 'sans-serif'],
        'title': ['"Archivo"', 'sans-serif'],
        'body': ['"Inter"', 'sans-serif'],
        'label': ['"Inter"', 'sans-serif'],
      },
      fontSize: {
        'display-lg': ['56px', { lineHeight: '54px', letterSpacing: '-2px', fontWeight: '900' }],
        'display-lg-mobile': ['32px', { lineHeight: '34px', letterSpacing: '-1px', fontWeight: '900' }],
        'headline-lg': ['36px', { lineHeight: '38px', letterSpacing: '-1px', fontWeight: '900' }],
        'headline-lg-mobile': ['26px', { lineHeight: '28px', letterSpacing: '-0.5px', fontWeight: '900' }],
        'headline-md': ['24px', { lineHeight: '28px', letterSpacing: '-0.5px', fontWeight: '900' }],
        'title-lg': ['20px', { lineHeight: '24px', letterSpacing: '-0.25px', fontWeight: '800' }],
        'title-md': ['16px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '800' }],
        'body-lg': ['16px', { lineHeight: '26px', letterSpacing: '0px', fontWeight: '500' }],
        'body-md': ['14px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '400' }],
        'label-lg': ['12px', { lineHeight: '16px', letterSpacing: '1.2px', fontWeight: '800' }],
        'label-sm': ['10px', { lineHeight: '14px', letterSpacing: '1.5px', fontWeight: '800' }],
      },
      transitionDuration: {
        'state-change': '150ms',
        'card-lift': '200ms',
      },
      transitionDelay: {
        'state-change': '0ms',
        'card-lift': '0ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease',
        'card-lift': 'ease',
      },
    },
  },
};
if (typeof module !== 'undefined') module.exports = globalThis.tailwind.config;
</script>
  <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@700;800;900&amp;family=Inter:wght@400;500;700;800&amp;display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
  <style>.material-symbols-outlined, .material-symbols-rounded, .material-symbols-sharp, .material-icons { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; } [hidden] { display: none !important; }</style>
  <style>
    .brutal-shadow { box-shadow: 3px 3px 0 #171717; }
    .brutal-shadow:hover { transform: translate(-2px, -2px); box-shadow: 5px 5px 0 #171717; }
    .brutal-card-shadow { box-shadow: 6px 6px 0 #171717; }
    .brutal-badge-shadow { box-shadow: 2px 2px 0 #171717; }
  </style>
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
  <div class="min-h-[1024px] flex flex-col" data-stitch-vh="min-h-[1024px]===min-h-screen">

    <!-- Preserved Navbar Section (Shell Parity) -->
    <header class="sticky top-0 z-30 bg-light-surface border-b-2 border-light-outline">
      <div class="max-w-6xl mx-auto px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md">
        <a href="#home" class="font-headline text-title-lg text-light-on-surface tracking-tight">
          <span class="font-headline text-title-lg" data-design-text-token="title-lg">TuneLog.</span>
        </a>
        <nav aria-label="Primary navigation" class="flex flex-wrap items-center gap-gutter-lg">
          <a href="#home" class="font-label text-label-sm uppercase text-light-on-surface hover:underline underline-offset-4 pb-gutter-xs">
            <span class="font-label text-label-sm" data-design-text-token="label-sm">Home</span>
          </a>
          <a href="#reviews" class="font-label text-label-sm uppercase text-light-on-surface hover:underline underline-offset-4 pb-gutter-xs">
            <span class="font-label text-label-sm" data-design-text-token="label-sm">Reviews</span>
          </a>
          <a href="#articles" class="font-label text-label-sm uppercase text-light-on-surface hover:underline underline-offset-4 pb-gutter-xs">
            <span class="font-label text-label-sm" data-design-text-token="label-sm">Articles</span>
          </a>
          <a href="#artists" class="font-label text-label-sm uppercase text-light-on-surface hover:underline underline-offset-4 pb-gutter-xs">
            <span class="font-label text-label-sm" data-design-text-token="label-sm">Artists</span>
          </a>
          <a href="#albums" class="font-label text-label-sm uppercase text-light-on-surface hover:underline underline-offset-4 pb-gutter-xs">
            <span class="font-label text-label-sm" data-design-text-token="label-sm">Albums</span>
          </a>
          <a href="#about" aria-current="page" class="font-label text-label-sm uppercase text-light-on-surface border-b-2 border-light-outline pb-gutter-xs">
            <span class="font-label text-label-sm" data-design-text-token="label-sm">About</span>
          </a>
        </nav>
      </div>
    </header>

    <!-- Main About Page -->
    <main class="flex-1 max-w-6xl w-full mx-auto px-gutter-lg py-gutter-xl flex flex-col gap-gutter-xl">

      <!-- Lime Hero with Oversized Headline (per DESIGN.md) -->
      <section aria-label="About TuneLog hero" class="bg-lime border-2 border-light-outline brutal-card-shadow p-gutter-xl flex flex-col gap-gutter-lg">
        <div class="flex flex-wrap items-center justify-between gap-gutter-md">
          <span class="bg-white border-2 border-light-outline px-gutter-md py-gutter-xs brutal-badge-shadow font-label text-label-sm uppercase text-light-on-surface" data-design-text-token="label-sm">Independent Music Journal</span>
          
        </div>

        <h1 data-component-id="typography-display" data-component-type="typography" data-component-variant="display" data-design-text-token="display-lg" class="font-display text-display-lg-mobile md:text-display-lg uppercase text-light-on-secondary max-w-4xl text-balance">Music Deserves More Than A Playlist<span class="inline-block w-3 h-3 bg-pink border border-light-outline ml-gutter-xs align-baseline" aria-hidden="true"></span></h1>

        <p class="font-body text-body-lg text-light-on-secondary max-w-2xl text-pretty" data-design-text-token="body-lg">
          TuneLog is an independent editorial journal and catalog built for listeners who care about full albums, studio liner notes, and criticism written without algorithmic pressure.
        </p>
      </section>

      <!-- Two-Column Content Grid (per DESIGN.md) -->
      <section aria-label="Editorial philosophy and masthead" class="grid grid-cols-1 md:grid-cols-2 gap-gutter-xl items-stretch">

        <!-- Left Column: How We Score & Archive -->
        <article class="h-full bg-white border-2 border-light-outline brutal-card-shadow p-gutter-xl flex flex-col justify-between gap-gutter-lg">
          <div class="flex flex-col gap-gutter-md">
            <div class="flex items-center justify-between gap-gutter-sm border-b-2 border-light-outline pb-gutter-sm">
              <h2 class="font-headline text-headline-md uppercase text-light-on-surface" data-design-text-token="headline-md">How We Review</h2>
              
            </div>

            <p class="font-body text-body-md text-light-on-surface text-pretty" data-design-text-token="body-md">
              Every record enters our catalog with its full tracklist, label, and release date first. Reviews are published only after repeated, front-to-back listens—never rushed on release midnight.
            </p>

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md pt-gutter-sm">
              <div class="bg-light-surface border-2 border-light-outline p-gutter-md flex flex-col gap-gutter-xs">
                <dt class="font-label text-label-sm uppercase text-light-on-surface tabular-nums" data-design-text-token="label-sm">9.0 – 10.0 · Essential</dt>
                <dd class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Landmark records that redefine their scene or era.</dd>
              </div>
              <div class="bg-light-surface border-2 border-light-outline p-gutter-md flex flex-col gap-gutter-xs">
                <dt class="font-label text-label-sm uppercase text-light-on-surface tabular-nums" data-design-text-token="label-sm">8.0 – 8.9 · Amazing</dt>
                <dd class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Focused, replayable albums with clear artistic intent.</dd>
              </div>
              <div class="bg-light-surface border-2 border-light-outline p-gutter-md flex flex-col gap-gutter-xs">
                <dt class="font-label text-label-sm uppercase text-light-on-surface tabular-nums" data-design-text-token="label-sm">7.0 – 7.9 · Worth A Spin</dt>
                <dd class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Strong highlights and sharp craft, even with rough edges.</dd>
              </div>
              <div class="bg-light-surface border-2 border-light-outline p-gutter-md flex flex-col gap-gutter-xs">
                <dt class="font-label text-label-sm uppercase text-light-on-surface tabular-nums" data-design-text-token="label-sm">Queued · Unreviewed</dt>
                <dd class="font-body text-body-md text-light-on-surface-variant" data-design-text-token="body-md">Logged in the archive and waiting on the turntable.</dd>
              </div>
            </dl>
          </div>
        </article>

        <!-- Right Column: What You Will Find Here -->
        <article class="h-full bg-white border-2 border-light-outline brutal-card-shadow p-gutter-xl flex flex-col justify-between gap-gutter-lg">
          <div class="flex flex-col gap-gutter-md">
            <div class="flex items-center justify-between gap-gutter-sm border-b-2 border-light-outline pb-gutter-sm">
              <h2 class="font-headline text-headline-md uppercase text-light-on-surface" data-design-text-token="headline-md">What You Will Find Here</h2>
            </div>

            <p class="font-body text-body-md text-light-on-surface text-pretty" data-design-text-token="body-md">
              Everything on TuneLog is organized around full records and the people who make them—free of sponsored placements, PR embargoes, or algorithmic feeds.
            </p>

            <ul class="divide-y divide-light-outline border-2 border-light-outline bg-light-surface">
              <li class="px-gutter-md py-gutter-md flex items-center justify-between gap-gutter-md">
                <span class="font-title text-title-md text-light-on-surface" data-design-text-token="title-md">Album Reviews</span>
                <span class="font-label text-label-sm uppercase text-light-on-surface-variant" data-design-text-token="label-sm">0–10 Scores &amp; Verdicts</span>
              </li>
              <li class="px-gutter-md py-gutter-md flex items-center justify-between gap-gutter-md">
                <span class="font-title text-title-md text-light-on-surface" data-design-text-token="title-md">Editorial Articles</span>
                <span class="font-label text-label-sm uppercase text-light-on-surface-variant" data-design-text-token="label-sm">Essays &amp; Scene Reports</span>
              </li>
              <li class="px-gutter-md py-gutter-md flex items-center justify-between gap-gutter-md">
                <span class="font-title text-title-md text-light-on-surface" data-design-text-token="title-md">Artist Directory</span>
                <span class="font-label text-label-sm uppercase text-light-on-surface-variant" data-design-text-token="label-sm">Profiles &amp; Discographies</span>
              </li>
              <li class="px-gutter-md py-gutter-md flex items-center justify-between gap-gutter-md">
                <span class="font-title text-title-md text-light-on-surface" data-design-text-token="title-md">Record Catalog</span>
                <span class="font-label text-label-sm uppercase text-light-on-surface-variant" data-design-text-token="label-sm">Tracklists &amp; Liner Notes</span>
              </li>
            </ul>
          </div>
        </article>

      </section>

      <!-- Pink Footer Panel (per DESIGN.md) -->
      <section aria-label="Explore TuneLog archive" class="bg-pink border-2 border-light-outline brutal-card-shadow p-gutter-xl flex flex-col md:flex-row md:items-center justify-between gap-gutter-lg">
        <div class="flex flex-col gap-gutter-xs max-w-xl">
          <span class="font-label text-label-sm uppercase text-light-on-tertiary" data-design-text-token="label-sm">Start Listening</span>
          <h2 class="font-headline text-headline-md uppercase text-light-on-tertiary text-balance" data-design-text-token="headline-md">
            Ready to Dig Into the Archive?
          </h2>
          <p class="font-body text-body-md text-light-on-tertiary text-pretty" data-design-text-token="body-md">
            Read our latest album reviews, explore longform studio essays, or browse every logged record by artist and genre.
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-gutter-md shrink-0">
          <a href="#reviews" data-component-id="button-primary" data-component-type="button" data-component-variant="primary" class="inline-flex items-center gap-gutter-sm bg-light-primary text-light-on-primary border-2 border-light-outline px-gutter-lg py-gutter-sm font-label uppercase brutal-shadow transition-transform duration-state-change ease-state-change hover:bg-white hover:text-light-on-surface">
            <span class="font-label text-label-lg" data-design-text-token="label-lg">Explore Reviews</span>
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_outward</span>
          </a>
          <a href="#albums" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="inline-flex items-center gap-gutter-sm bg-white text-light-on-surface border-2 border-light-outline px-gutter-lg py-gutter-sm font-label uppercase brutal-shadow transition-transform duration-state-change ease-state-change hover:bg-yellow">
            <span class="font-label text-label-lg" data-design-text-token="label-lg">Browse Albums</span>
          </a>
        </div>
      </section>

    </main>

    <!-- Preserved Dark Footer -->
    <footer class="bg-black text-white border-t-2 border-light-outline mt-gutter-xl">
      <div class="max-w-6xl mx-auto px-gutter-lg py-gutter-xl flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
          <span class="font-headline text-title-lg text-white" data-design-text-token="title-lg">TuneLog.</span>
          <p class="font-body text-body-md text-white" data-design-text-token="body-md">Music deserves more than a playlist.</p>
        </div>
        <p class="font-label text-label-sm uppercase text-white tabular-nums" data-design-text-token="label-sm">© 2026 TuneLog. All rights reserved.</p>
      </div>
    </footer>

  </div>


<span id="PING_CONTENT_PUSH_NOTIFICATION" style="display: none;"></span></body></html>