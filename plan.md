# Annapurna Agro Industries — Tailwind CSS Rebuild Plan

## Current Status
The following files have been rebuilt with Tailwind CSS + Alpine.js + AOS + Swiper:
- `includes/header.php` — CDN-loaded Tailwind, Alpine, AOS, Swiper + Alpine-powered navbar with mobile menu
- `includes/footer.php` — Tailwind footer with Alpine scroll-to-top button
- `index.php` — Full homepage with AOS animations, Swiper brand carousel, Tailwind utility classes
- `products.php` — Tailwind product listing with filter tabs, responsive grid
- `product-detail.php` — Tailwind product detail page
- `contact.php` — Tailwind contact form with validation
- `gallery.php` — Tailwind gallery with masonry grid, Alpine lightbox modal
- `about.php` — Tailwind about page
- `leadership.php` — Tailwind team cards
- `news.php` — Tailwind news grid
- `news-detail.php` — Tailwind article detail
- `technical.php` — Tailwind technical articles with filter tabs

## Remaining Work
The admin panel still uses old CSS. Need to rebuild with Tailwind:
- `admin/login.php`
- `admin/index.php` (dashboard)
- `admin/products.php`
- `admin/contacts.php`
- `admin/gallery.php`
- `admin/news.php`
- `admin/leadership.php`
- `admin/technical.php`
- `admin/includes/sidebar.php`
- `assets/css/style.css` — Can be deleted (no longer needed)
- `assets/css/navbar.css` — Can be deleted (no longer needed)
- `assets/css/page-specific.css` — Can be deleted (replaced by Tailwind)
- `assets/css/admin.css` — Can be deleted (replaced by Tailwind)
- `includes/footer.php` — Already rebuilt
- `main.js` — Can be deleted (replaced by Alpine.js + AOS)

## Libraries Used
- Tailwind CSS (CDN) — utility-first classes
- Alpine.js (CDN) — reactive components (nav dropdowns, mobile menu, lightbox, modals, scroll-to-top)
- AOS (CDN) — scroll-triggered animations
- Swiper (CDN) — infinite brand carousel with autoplay
- Heroicons (inline SVG) — all icons replaced with inline SVGs (no external icon library needed)

## Benefits
- Zero custom CSS files needed (all replaced by Tailwind classes)
- Zero custom JS files needed (Alpine.js handles interactivity, AOS handles animations)
- Fully responsive across all breakpoints via Tailwind's responsive prefixes
- Beautiful animations on scroll (fade-up, fade-right, fade-left, zoom-in)
- Smooth infinite brand carousel (Swiper)
- Clean, modern component design with rounded corners, subtle shadows, hover effects
