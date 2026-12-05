# Premium Dandeli Resort

An editorial luxury eco-retreat website built as a custom WordPress theme (`premium-dandeli`) with a self-contained static export (`dist/`) for zero-cost portfolio hosting on **Cloudflare Pages**.

## Tech Stack

- **Theme Architecture**: Custom WordPress PHP theme (`header.php`, `front-page.php`, `footer.php`, `functions.php`)
- **Styling**: Pre-compiled Tailwind CSS v3 (`assets/css/tailwind.min.css`) + bespoke CSS overrides (`style.css`)
- **Typography & Icons**: Playfair Display, Montserrat, and Phosphor Icons Light
- **Motion Choreography**: Lenis Smooth Scroll + GSAP ScrollTrigger (`gsap.matchMedia()`, scrubbed cinema aperture reveal)
- **Optimization**: WebP image pipeline via Sharp (`scripts/build-assets.js`)

## Local Development & Static Build

```bash
# Rebuild minified Tailwind CSS
npm run build:css

# Export static portfolio bundle into dist/ (runs build:css + renders PHP templates)
npm run build:static
```

## Cloudflare Pages Deployment

Because Cloudflare Pages hosts static sites (HTML/CSS/JS), this repository includes a pre-built `dist/` directory generated from the WordPress templates:

- **Framework preset**: `None`
- **Build command**: *(leave blank)*
- **Build output directory**: `dist`
