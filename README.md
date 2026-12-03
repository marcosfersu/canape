# Canapé — Creative Events & Hospitality Studio

Canapé is a creative studio from Mendoza, Argentina, specializing in events, brand experiences and hospitality.

We design distinctive encounters, atmospheres and experiences that connect people and cultures. From the first concept to the final detail, we transform ideas into meaningful experiences with identity.

**From Mendoza to the world.**

## About the project

This website presents Canapé's creative universe, services and approach to hospitality. It combines visual storytelling, creative direction and an immersive digital experience to communicate the studio's identity.

The website includes:

- **Manifesto** — Canapé's philosophy and approach to hospitality.
- **Concept Lab** — Creative concepts, art direction and experience development.
- **Services** — Event production, hospitality consulting and brand experiences.
- **Behind Canapé** — The story and creative vision behind the studio.
- **Journal** — Editorial content and newsletter subscription.
- **Contact** — Direct channels to get in touch and develop new ideas.

## Services

Canapé develops and produces experiences across three main areas:

- **Event design & full production** — Weddings, destination weddings, private celebrations and corporate events.
- **Creative direction & hospitality consulting** — Concepts, atmospheres and hospitality strategies that combine creativity with operational experience.
- **Brand experiences** — Launches, activations, pop-ups and anniversaries that bring brands to life.

## Languages

The website supports three languages:

- Spanish (`es`)
- English (`en`)
- Portuguese (`pt`)

Content and interface text are managed through JSON translation files.

## Tech stack

- [Astro](https://astro.build/) — Static site generation
- [Tailwind CSS](https://tailwindcss.com/) — Styling
- [GSAP](https://gsap.com/) — Animations and scroll-based interactions
- [pnpm](https://pnpm.io/) — Package manager

## Project structure

```text
/
├── public/
├── src/
│   ├── assets/
│   ├── components/
│   ├── layouts/
│   ├── pages/
│   ├── data/
│   └── i18n/
├── astro.config.mjs
├── package.json
└── pnpm-lock.yaml
```

## Getting started

Make sure you have Node.js and pnpm installed.

Install the project dependencies:

```sh
pnpm install
```

Start the local development server:

```sh
pnpm dev
```

The site will be available at:

```text
http://localhost:4321
```

## Available commands

| Command          | Description                                |
| ---------------- | ------------------------------------------ |
| `pnpm dev`       | Starts the local development server        |
| `pnpm build`     | Builds the production website into `dist/` |
| `pnpm preview`   | Previews the production build locally      |
| `pnpm astro ...` | Runs Astro CLI commands                    |

## Build and deployment

Generate the production build:

```sh
pnpm build
```

Astro outputs the static website to the `dist/` directory.

The site is deployed to DonWeb hosting, with the production build uploaded to the hosting server.

## Contact

**Canapé — Creative Events & Hospitality Studio**

Mendoza, Argentina  
[holacanape.com](https://holacanape.com/)  
[Instagram](https://instagram.com/holacanape)

For collaborations, events and creative projects, get in touch through the website.
