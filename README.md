# Ridgehouse

In Medellin, Ridgehouse runs Weekly Production Review as the daily book of the plant, from the first quote to the paid invoice.

![Dashboard of Ridgehouse](docs/screenshots/dashboard.svg)

Weekly Production Review is the manufacturing desk Ridgehouse runs in Medellin, Colombia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in COP. Tax is seeded as IVA at 19%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Ridgehouse
- Admin at `/admin` with a dashboard that counts every book in COP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `RIDG-0194`
- Three roles: owner, lead, and floor
- Sample rows that name Ridgehouse and are not the rows of another app
- Chat on the public site
- Colombia profile: COP, IVA 19%, timezone America/Bogota, locale es_CO, address 294 Carrera 70
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Ridgehouse uses Weekly Production Review to keep the day's work in Medellin: the main record, the people who pay, the money in COP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `RIDG-0194`

This copy is seeded for Colombia (COP, IVA 19%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Ridgehouse only.

## Books

### Weekly Production Review

Table `b0194_record`.

- **Work order** (`work_order_no`, string)
- **Batch** (`batch_code`, string)
- **Good quantity** (`qty_good`, int)
- **Reference** (`reference_code`, string)
- **Quantity** (`quantity_count`, int)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Weekly Production Review record 1 · Mateo Santos Ridgehouse · Ridgehouse · 3726.00
- Weekly Production Review record 2 · Sofia Oliveira Ridgehouse · Ridgehouse · 3750.00
- Weekly Production Review record 3 · Camila Santos Ridgehouse · Ridgehouse · 3774.00
- Weekly Production Review record 4 · Andre Oliveira Ridgehouse · Ridgehouse · 3798.00

### Accounts · Weekly Production Review

Table `b0194_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Owner** (`owner_name`, string)
- **Channel** (`channel_name`, string)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Weekly Production Review party 1 · Lucia Santos Ridgehouse · Ridgehouse · 3737.00
- Weekly Production Review party 2 · Diego Oliveira Ridgehouse · Ridgehouse · 3761.00
- Weekly Production Review party 3 · Valentina Santos Ridgehouse · Ridgehouse · 3785.00
- Weekly Production Review party 4 · Noah Oliveira Ridgehouse · Ridgehouse · 3809.00

### Money · Ridgehouse

Table `b0194_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)
- **Chase on** (`chase_on`, date)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Weekly Production Review cash 1 · Isabella Santos Ridgehouse · Ridgehouse · 3748.00
- Weekly Production Review cash 2 · Leo Oliveira Ridgehouse · Ridgehouse · 3772.00
- Weekly Production Review cash 3 · Maya Santos Ridgehouse · Ridgehouse · 3796.00
- Weekly Production Review cash 4 · Owen Oliveira Ridgehouse · Ridgehouse · 3820.00

### Crew · Medellin

Table `b0194_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Station** (`station_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Weekly Production Review crew 1 · Mateo Santos Ridgehouse · Ridgehouse · 3759.00
- Weekly Production Review crew 2 · Sofia Oliveira Ridgehouse · Ridgehouse · 3783.00
- Weekly Production Review crew 3 · Camila Santos Ridgehouse · Ridgehouse · 3807.00
- Weekly Production Review crew 4 · Andre Oliveira Ridgehouse · Ridgehouse · 3831.00

### Suppliers · Weekly Production Review

Table `b0194_supply`.

- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Preferred** (`preferred`, bool)
- **Supplier contact** (`contact_name`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Weekly Production Review supply 1 · Lucia Santos Ridgehouse · Ridgehouse · 3770.00
- Weekly Production Review supply 2 · Diego Oliveira Ridgehouse · Ridgehouse · 3794.00
- Weekly Production Review supply 3 · Valentina Santos Ridgehouse · Ridgehouse · 3818.00
- Weekly Production Review supply 4 · Noah Oliveira Ridgehouse · Ridgehouse · 3842.00

### Diary · Ridgehouse

Table `b0194_diary`.

- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)
- **File reference** (`attachment_ref`, string)
- **Extra note** (`diary_note`, text)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Weekly Production Review diary 1 · Isabella Santos Ridgehouse · Ridgehouse · 3781.00
- Weekly Production Review diary 2 · Leo Oliveira Ridgehouse · Ridgehouse · 3805.00
- Weekly Production Review diary 3 · Maya Santos Ridgehouse · Ridgehouse · 3829.00
- Weekly Production Review diary 4 · Owen Oliveira Ridgehouse · Ridgehouse · 3853.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Ridgehouse Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Santos Ridgehouse | manager@weekly-production-review.test | password | Money, crew, and suppliers |
| Sofia Oliveira Ridgehouse | staff@weekly-production-review.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Weekly Production Review**. The first sample already there is “Weekly Production Review record 1 · Mateo Santos Ridgehouse · Ridgehouse”.
3. The lead checks **Money · Ridgehouse** and marks what was paid.
4. Crew changes go on **Crew · Medellin**. Supplier changes go on **Suppliers · Weekly Production Review**.
5. The day closes with a line on **Diary · Ridgehouse**.
6. Settings is where the owner changes the logo, the Colombia tax, or the COP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Ridgehouse.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Ridgehouse uses it for the desk assistant: draft a reply, summarize **Diary · Ridgehouse**, or turn a manufacturing note into a customer message in the language of Colombia.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Ridgehouse uses it when a COP document has to print in the script Medellin actually uses. An invoice prefix `RIDG-0194`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Weekly Production Review stay readable in the local script. A post, a knowledge article, or a record title from **Weekly Production Review** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Ridgehouse in Medellin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this manufacturing desk
- Print a Unicode PDF of a record in COP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Colombia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

