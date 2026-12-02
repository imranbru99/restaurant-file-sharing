# Timberdesk

In Mexico City, Timberdesk runs Restaurant File Sharing as the daily book of the kitchen, from the first quote to the paid invoice.

![Dashboard of Timberdesk](docs/screenshots/dashboard.svg)

Restaurant File Sharing is the restaurant desk Timberdesk runs in Mexico City, Mexico. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in MXN. Tax is seeded as IVA at 16%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Timberdesk
- Admin at `/admin` with a dashboard that counts every book in MXN
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `TIMB-0146`
- Three roles: owner, lead, and floor
- Sample rows that name Timberdesk and are not the rows of another app
- Chat on the public site
- Mexico profile: MXN, IVA 16%, timezone America/Mexico_City, locale es_MX, address 246 Avenida Reforma
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Timberdesk uses Restaurant File Sharing to keep the day's work in Mexico City: the main record, the people who pay, the money in MXN, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `TIMB-0146`

This copy is seeded for Mexico (MXN, IVA 16%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Timberdesk only.

## Books

### Restaurant File Sharing

Table `b0146_record`.

- **Ticket** (`ticket_no`, string)
- **Table** (`table_code`, string)
- **Course** (`course_name`, string)
- **Bill** (`bill_total`, decimal)
- **Location** (`location_name`, string)
- **Window start** (`window_start`, datetime)

Sample rows already loaded:

- Restaurant File Sharing record 1 · Mateo Pereira Timberdesk · Timberdesk · 2814.00
- Restaurant File Sharing record 2 · Sofia Silva Timberdesk · Timberdesk · 2838.00
- Restaurant File Sharing record 3 · Camila Pereira Timberdesk · Timberdesk · 2862.00
- Restaurant File Sharing record 4 · Andre Silva Timberdesk · Timberdesk · 2886.00

### Accounts · Restaurant File Sharing

Table `b0146_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **Contact** (`contact_name`, string)
- **Open balance** (`open_balance`, decimal)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Restaurant File Sharing party 1 · Lucia Pereira Timberdesk · Timberdesk · 2825.00
- Restaurant File Sharing party 2 · Diego Silva Timberdesk · Timberdesk · 2849.00
- Restaurant File Sharing party 3 · Valentina Pereira Timberdesk · Timberdesk · 2873.00
- Restaurant File Sharing party 4 · Noah Silva Timberdesk · Timberdesk · 2897.00

### Money · Timberdesk

Table `b0146_cash`.

- **Money record** (`money_title`, string)
- **Tax** (`tax_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)
- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Restaurant File Sharing cash 1 · Isabella Pereira Timberdesk · Timberdesk · 2836.00
- Restaurant File Sharing cash 2 · Leo Silva Timberdesk · Timberdesk · 2860.00
- Restaurant File Sharing cash 3 · Maya Pereira Timberdesk · Timberdesk · 2884.00
- Restaurant File Sharing cash 4 · Owen Silva Timberdesk · Timberdesk · 2908.00

### Crew · Mexico City

Table `b0146_crew`.

- **Person** (`crew_name`, string)
- **Hours this week** (`hours_week`, int)
- **Skill** (`skill_name`, string)
- **Badge** (`badge_code`, string)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Restaurant File Sharing crew 1 · Mateo Pereira Timberdesk · Timberdesk · 2847.00
- Restaurant File Sharing crew 2 · Sofia Silva Timberdesk · Timberdesk · 2871.00
- Restaurant File Sharing crew 3 · Camila Pereira Timberdesk · Timberdesk · 2895.00
- Restaurant File Sharing crew 4 · Andre Silva Timberdesk · Timberdesk · 2919.00

### Suppliers · Restaurant File Sharing

Table `b0146_supply`.

- **Supplier** (`supplier_name`, string)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Restaurant File Sharing supply 1 · Lucia Pereira Timberdesk · Timberdesk · 2858.00
- Restaurant File Sharing supply 2 · Diego Silva Timberdesk · Timberdesk · 2882.00
- Restaurant File Sharing supply 3 · Valentina Pereira Timberdesk · Timberdesk · 2906.00
- Restaurant File Sharing supply 4 · Noah Silva Timberdesk · Timberdesk · 2930.00

### Diary · Timberdesk

Table `b0146_diary`.

- **Owner** (`owner_name`, string)
- **Closed** (`closed_flag`, bool)
- **Witness** (`witness_name`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Restaurant File Sharing diary 1 · Isabella Pereira Timberdesk · Timberdesk · 2869.00
- Restaurant File Sharing diary 2 · Leo Silva Timberdesk · Timberdesk · 2893.00
- Restaurant File Sharing diary 3 · Maya Pereira Timberdesk · Timberdesk · 2917.00
- Restaurant File Sharing diary 4 · Owen Silva Timberdesk · Timberdesk · 2941.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Timberdesk Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Pereira Timberdesk | manager@restaurant-file-sharing.test | password | Money, crew, and suppliers |
| Sofia Silva Timberdesk | staff@restaurant-file-sharing.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Restaurant File Sharing**. The first sample already there is “Restaurant File Sharing record 1 · Mateo Pereira Timberdesk · Timberdesk”.
3. The lead checks **Money · Timberdesk** and marks what was paid.
4. Crew changes go on **Crew · Mexico City**. Supplier changes go on **Suppliers · Restaurant File Sharing**.
5. The day closes with a line on **Diary · Timberdesk**.
6. Settings is where the owner changes the logo, the Mexico tax, or the MXN label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Timberdesk.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Timberdesk uses it for the desk assistant: draft a reply, summarize **Diary · Timberdesk**, or turn a restaurant note into a customer message in the language of Mexico.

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

Timberdesk uses it when a MXN document has to print in the script Mexico City actually uses. An invoice prefix `TIMB-0146`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Restaurant File Sharing stay readable in the local script. A post, a knowledge article, or a record title from **Restaurant File Sharing** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Timberdesk in Mexico City
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
- Print a Unicode PDF of a record in MXN
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Mexico and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

