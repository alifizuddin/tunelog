# TuneLog — Design System

## 1. Design Philosophy

TuneLog uses a **neo-brutalist editorial aesthetic** inspired by independent music magazines such as Pitchfork. The visual language is characterized by:

- Bold, oversized typography
- Thick black borders (2px–3px)
- Offset drop-shadows rendered as solid black boxes (`box-shadow: Npx Npx 0 #171717`)
- High-contrast accent colors on black backgrounds
- Prominent album artwork with square aspect ratios
- Strong editorial layouts with large headlines and generous whitespace

## 2. Color Palette

| Name   | Hex       | Usage                                                      |
| ------ | --------- | ---------------------------------------------------------- |
| Cream  | `#f5f0e6` | Page backgrounds, form input backgrounds                   |
| Black  | `#171717` | Text, borders, shadows, primary buttons                    |
| Lime   | `#c7f36b` | Accent buttons, ratings, status badges, hover states       |
| Pink   | `#f7c8d9` | Accent sections, artwork placeholders, logout/error states |
| Yellow | `#ffd84d` | Accent artwork placeholders, secondary status badges       |
| White  | `#ffffff` | Card backgrounds, form containers                          |

Custom properties are defined in `:root` (see `public/assets/css/styles.css:232`):

```css
:root {
  --cream: #f5f0e6;
  --black: #171717;
  --lime: #c7f36b;
  --pink: #f7c8d9;
  --yellow: #ffd84d;
  --white: #ffffff;
}
```

## 3. Typography

- **Font stack:** `Arial, Helvetica, sans-serif` (system sans-serif)
- **Primary scale:** font sizes use `rem`, `px`, `vw`, and `clamp()` for fluid responsive type
- **Weights:** `400` (regular), `600` (semibold), `700` (bold), `800` (extra bold), `900` (black)
- **Headlines:** `font-weight: 900`, tight `line-height` (0.95–1.15), negative `letter-spacing` (-1px to -5px) for large display text
- **Body copy:** `line-height: 1.6`–`2.0`, `font-size: 14px`–`16px`
- **Labels / metadata:** `font-size: 10px`–`11px`, `font-weight: 900`, `letter-spacing: 1px`–`2px`, `text-transform: uppercase`

## 4. Core Visual Patterns

### Borders and Shadows

Nearly every interactive or contained element uses:

```css
border: 2px solid var(--black); /* or 3px for larger cards */
box-shadow: 2px 2px 0 var(--black); /* solid offset shadow */
```

Hover states typically translate the element and deepen the shadow:

```css
transform: translate(-2px, -2px);
box-shadow: 5px 5px 0 var(--black);
```

### Buttons

**Brutal button** (`public/assets/css/styles.css:341`):

- Black background, white text, 2px black border
- Hover: inverts to white background / black text, translates up-left, deepens shadow

**Admin primary button** (`admin-primary-btn`):

- Lime background, black text, 2px black border, 4px shadow
- Hover: translates down-right, shadow reduces to 2px

### Cards

Content cards use white backgrounds, 2px–3px black borders, and 6px–7px solid shadows. Album/review cards feature a square artwork area (aspect-ratio 1/1) with a bottom black border, followed by padded info content.

### Placeholders

When no artwork is available, colored square blocks are used:

- Yellow (`#ffd84d`) — albums
- Pink (`#f7c8d9`) — articles, artists, featured content

## 5. Layout System

### Containers

- Public layout: `.container` — `width: 90%`, `max-width: 1200px`, centered with `margin: 0 auto`
- Admin layout: `.admin-page` — `max-width: 1200px`, centered

### Admin Shell

- Two-column layout: fixed-width sidebar (250px) + flex main content area
- Sidebar: black background, white text, vertical navigation
- Topbar: flex row with page heading and admin user info
- Breakpoint: stacks to single column at 700px

### Grid Conventions

| Context           | Columns (desktop)    | Columns (tablet) | Columns (mobile) |
| ----------------- | -------------------- | ---------------- | ---------------- |
| Review grid       | 3                    | 2                | 1                |
| Article grid      | 2                    | 1                | 1                |
| Album grid        | 3                    | 2                | 1                |
| Artist grid       | 4                    | 2                | 1                |
| Dashboard stats   | 4                    | 2                | 1                |
| Dashboard actions | 3                    | 1                | 1                |
| Spotify results   | auto-fit (min 300px) | —                | —                |

## 6. Page-by-Page Design

### Public Website

**Homepage**

- Hero section with lime background, oversized clamp() headline, text link
- Featured review card: white card with pink artwork side, lime rating box
- Latest reviews grid (compact variant: 1px borders, smaller type)
- Section headings with black bottom border and right-aligned "view all" link

**Reviews archive**

- Large clamp() archive heading with pink accent span
- Lime count badge
- Review grid cards

**Individual review** (`app/Views/reviews/show.php`)

- Cream header panel with black border/shadow, split artwork (left) / info (right)
- Square artwork image (400×400)
- Score pill: lime background, 38px bold number
- Verdict pill: yellow background
- Body content: white card, 6px shadow, `nl2br()` rendered content with 1.9 line-height
- Tracklist section (when tracks exist): side-by-side with review body
- "You might also like" recommendations: pink background panel

**Articles archive / detail**

- Pink article banner on archive
- 16:9 artwork aspect ratio for article cards
- Centered detail header, large cover image (max-height 550px)

**Albums archive / detail**

- Search and filter form (cream input with lime focus shadow)
- Square album artwork, genre tags (lime chips)
- Review link card: yellow background
- Pagination with lime active state

**Artists archive / detail**

- Artist grid, square placeholder images (pink)
- Detail page: profile image + info side by side, discography section

**About page**

- Lime hero with oversized headline
- Two-column content grid
- Pink footer panel

### Admin Dashboard

**Layout** (`app/Views/layouts/admin.php`)

- Black sidebar with TuneLog brand, navigation (Dashboard, Reviews, Articles, Albums, Artists, Genres), View Website link, logout form
- Cream main background
- Topbar with page heading and admin username

**Dashboard**

- Lime welcome card
- Stat cards (lime/pink/yellow/white backgrounds) with 3rem big numbers
- Action cards grid

**CRUD forms** (`app/Views/admin/albums/create.php`)

- White form container with black border/shadow
- Stacked form groups: bold uppercase labels, cream inputs with black borders, lime focus outline (3px)
- Combobox select components for artist and genres (custom JS-driven dropdowns)
- Genre multi-select with selected chips (lime chips with black remove buttons)
- Cover image URL input (type=url)
- Spotify search section: cream background panel, grid of result cards with artwork thumbnails

**Tables**

- Yellow header cells, white body cells, 1px bottom borders
- Action buttons: edit (lime), view (yellow), delete (pink/red)

**Status badges**

- Published: lime background
- Draft: yellow background

## 7. Spotify Integration UI

- Search results rendered as a grid of cards with 90×90 artwork thumbnails
- Each result card: album title, artists, release date, Spotify link
- "Use result" button (lime) to populate the album creation form
- Attribution text: "Search results and album artwork provided by Spotify"
- Backfill button on album index to fetch Spotify ID and tracks for existing albums
- Backfill status indicators (success green `#1a7a1a`, error red `#d62828`)

## 8. Responsive Breakpoints

| Breakpoint | Max Width   | Behavior                                           |
| ---------- | ----------- | -------------------------------------------------- |
| Mobile     | 420px–600px | Single-column grids, stacked hero, reduced padding |
| Tablet     | 700px–900px | 2-column grids, admin sidebar stacks               |
| Desktop    | 900px+      | Full multi-column layouts                          |

Key breakpoints used in CSS: 420px, 500px, 560px, 600px, 650px, 700px, 768px, 800px, 900px, 1000px.

## 9. Accessibility

- Skip-to-content links on all pages (absolute positioned, visible on focus)
- ARIA attributes on combobox components (`role="combobox"`, `aria-expanded`, `aria-controls`, `aria-autocomplete`, `role="listbox"`, `role="option"`)
- `aria-live="polite"` on search message regions
- `aria-label` on search inputs
- `hidden` attribute toggled on dropdown listboxes
- Focus outlines (3px lime) on all form inputs
- `prefers-reduced-motion`: not explicitly implemented; transitions use 0.15s–0.2s ease

## 10. JavaScript Conventions

- Vanilla JavaScript only (no frameworks)
- IIFE module pattern per page (`(function () { ... })();`)
- Event delegation for document-level clicks (closing comboboxes)
- `base_url()` and `site_url()` PHP helpers for asset and route URLs
- `esc()` for output escaping in views
