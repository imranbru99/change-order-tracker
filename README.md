# Pebbleforge

In Santiago, Pebbleforge runs Change Order Tracker as the daily book of the site, from the first quote to the paid invoice.

![Dashboard of Pebbleforge](docs/screenshots/dashboard.svg)

Change Order Tracker is the construction desk Pebbleforge runs in Santiago, Chile. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in CLP. Tax is seeded as IVA at 19%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Pebbleforge
- Admin at `/admin` with a dashboard that counts every book in CLP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `PEBB-0242`
- Three roles: owner, lead, and floor
- Sample rows that name Pebbleforge and are not the rows of another app
- Chat on the public site
- Chile profile: CLP, IVA 19%, timezone America/Santiago, locale es_CL, address 342 Avenida Providencia
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Pebbleforge uses Change Order Tracker to keep the day's work in Santiago: the main record, the people who pay, the money in CLP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `PEBB-0242`

This copy is seeded for Chile (CLP, IVA 19%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Pebbleforge only.

## Books

### Change Order Tracker

Table `b0242_record`.

- **Job code** (`job_code`, string)
- **Site** (`site_name`, string)
- **Percent done** (`percent_done`, int)
- **Quantity** (`quantity_count`, int)
- **External reference** (`external_ref`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Change Order Tracker record 1 · Mateo Costa Pebbleforge · Pebbleforge · 4638.00
- Change Order Tracker record 2 · Sofia Almeida Pebbleforge · Pebbleforge · 4662.00
- Change Order Tracker record 3 · Camila Costa Pebbleforge · Pebbleforge · 4686.00
- Change Order Tracker record 4 · Andre Almeida Pebbleforge · Pebbleforge · 4710.00

### Accounts · Change Order Tracker

Table `b0242_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Window start** (`window_start`, datetime)
- **Approved** (`approved_flag`, bool)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Change Order Tracker party 1 · Lucia Costa Pebbleforge · Pebbleforge · 4649.00
- Change Order Tracker party 2 · Diego Almeida Pebbleforge · Pebbleforge · 4673.00
- Change Order Tracker party 3 · Valentina Costa Pebbleforge · Pebbleforge · 4697.00
- Change Order Tracker party 4 · Noah Almeida Pebbleforge · Pebbleforge · 4721.00

### Money · Pebbleforge

Table `b0242_cash`.

- **Payer** (`payer_name`, string)
- **Net** (`net_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Change Order Tracker cash 1 · Isabella Costa Pebbleforge · Pebbleforge · 4660.00
- Change Order Tracker cash 2 · Leo Almeida Pebbleforge · Pebbleforge · 4684.00
- Change Order Tracker cash 3 · Maya Costa Pebbleforge · Pebbleforge · 4708.00
- Change Order Tracker cash 4 · Owen Almeida Pebbleforge · Pebbleforge · 4732.00

### Crew · Santiago

Table `b0242_crew`.

- **Role title** (`role_title`, string)
- **Phone** (`phone_no`, string)
- **Station** (`station_name`, string)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Change Order Tracker crew 1 · Mateo Costa Pebbleforge · Pebbleforge · 4671.00
- Change Order Tracker crew 2 · Sofia Almeida Pebbleforge · Pebbleforge · 4695.00
- Change Order Tracker crew 3 · Camila Costa Pebbleforge · Pebbleforge · 4719.00
- Change Order Tracker crew 4 · Andre Almeida Pebbleforge · Pebbleforge · 4743.00

### Suppliers · Change Order Tracker

Table `b0242_supply`.

- **Item** (`item_name`, string)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Quality ok** (`quality_ok`, bool)
- **Supply note** (`supply_note`, text)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Change Order Tracker supply 1 · Lucia Costa Pebbleforge · Pebbleforge · 4682.00
- Change Order Tracker supply 2 · Diego Almeida Pebbleforge · Pebbleforge · 4706.00
- Change Order Tracker supply 3 · Valentina Costa Pebbleforge · Pebbleforge · 4730.00
- Change Order Tracker supply 4 · Noah Almeida Pebbleforge · Pebbleforge · 4754.00

### Diary · Pebbleforge

Table `b0242_diary`.

- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)
- **Happened** (`happened_on`, date)
- **Follow up** (`follow_up_on`, date)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Change Order Tracker diary 1 · Isabella Costa Pebbleforge · Pebbleforge · 4693.00
- Change Order Tracker diary 2 · Leo Almeida Pebbleforge · Pebbleforge · 4717.00
- Change Order Tracker diary 3 · Maya Costa Pebbleforge · Pebbleforge · 4741.00
- Change Order Tracker diary 4 · Owen Almeida Pebbleforge · Pebbleforge · 4765.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Pebbleforge Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Costa Pebbleforge | manager@change-order-tracker.test | password | Money, crew, and suppliers |
| Sofia Almeida Pebbleforge | staff@change-order-tracker.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Change Order Tracker**. The first sample already there is “Change Order Tracker record 1 · Mateo Costa Pebbleforge · Pebbleforge”.
3. The lead checks **Money · Pebbleforge** and marks what was paid.
4. Crew changes go on **Crew · Santiago**. Supplier changes go on **Suppliers · Change Order Tracker**.
5. The day closes with a line on **Diary · Pebbleforge**.
6. Settings is where the owner changes the logo, the Chile tax, or the CLP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Pebbleforge.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Pebbleforge uses it for the desk assistant: draft a reply, summarize **Diary · Pebbleforge**, or turn a construction note into a customer message in the language of Chile.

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

Pebbleforge uses it when a CLP document has to print in the script Santiago actually uses. An invoice prefix `PEBB-0242`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Change Order Tracker stay readable in the local script. A post, a knowledge article, or a record title from **Change Order Tracker** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Pebbleforge in Santiago
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this construction desk
- Print a Unicode PDF of a record in CLP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Chile and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

