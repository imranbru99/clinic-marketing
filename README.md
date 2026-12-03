# Elmandco

Elmandco keeps Clinic Marketing on one screen so a healthcare team in Sao Paulo can see jobs, stock, and cash together.

![Dashboard of Elmandco](docs/screenshots/dashboard.svg)

Clinic Marketing is the healthcare desk Elmandco runs in Sao Paulo, Brazil. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in BRL. Tax is seeded as ICMS at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Elmandco
- Admin at `/admin` with a dashboard that counts every book in BRL
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `ELMA-0331`
- Three roles: owner, lead, and floor
- Sample rows that name Elmandco and are not the rows of another app
- Chat on the public site
- Brazil profile: BRL, ICMS 18%, timezone America/Sao_Paulo, locale pt_BR, address 431 Avenida Paulista
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Elmandco uses Clinic Marketing to keep the day's work in Sao Paulo: the main record, the people who pay, the money in BRL, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, ICMS, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `ELMA-0331`

This copy is seeded for Brazil (BRL, ICMS 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Elmandco only.

## Books

### Clinic Marketing

Table `b0331_record`.

- **Chart** (`chart_no`, string)
- **Clinician** (`clinician_name`, string)
- **Fee** (`fee_amount`, decimal)
- **Priority** (`priority_band`, select)
- **Window end** (`window_end`, datetime)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Clinic Marketing record 1 · Mateo Silva Elmandco · Elmandco · 1529.00
- Clinic Marketing record 2 · Sofia Pereira Elmandco · Elmandco · 1553.00
- Clinic Marketing record 3 · Camila Silva Elmandco · Elmandco · 1577.00
- Clinic Marketing record 4 · Andre Pereira Elmandco · Elmandco · 1601.00

### Accounts · Clinic Marketing

Table `b0331_party`.

- **Patient** (`patient_name`, string)
- **Chart** (`chart_no`, string)
- **Visits** (`visit_count`, int)
- **Next visit** (`next_visit`, date)
- **Quantity** (`quantity_count`, int)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Clinic Marketing party 1 · Lucia Silva Elmandco · Elmandco · 1540.00
- Clinic Marketing party 2 · Diego Pereira Elmandco · Elmandco · 1564.00
- Clinic Marketing party 3 · Valentina Silva Elmandco · Elmandco · 1588.00
- Clinic Marketing party 4 · Noah Pereira Elmandco · Elmandco · 1612.00

### Money · Elmandco

Table `b0331_cash`.

- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)
- **Issued** (`issued_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)

Sample rows already loaded:

- Clinic Marketing cash 1 · Isabella Silva Elmandco · Elmandco · 1551.00
- Clinic Marketing cash 2 · Leo Pereira Elmandco · Elmandco · 1575.00
- Clinic Marketing cash 3 · Maya Silva Elmandco · Elmandco · 1599.00
- Clinic Marketing cash 4 · Owen Pereira Elmandco · Elmandco · 1623.00

### Crew · Sao Paulo

Table `b0331_crew`.

- **Station** (`station_name`, string)
- **Badge** (`badge_code`, string)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)
- **Shift** (`shift_name`, select)
- **Hired** (`hired_on`, date)

Sample rows already loaded:

- Clinic Marketing crew 1 · Mateo Silva Elmandco · Elmandco · 1562.00
- Clinic Marketing crew 2 · Sofia Pereira Elmandco · Elmandco · 1586.00
- Clinic Marketing crew 3 · Camila Silva Elmandco · Elmandco · 1610.00
- Clinic Marketing crew 4 · Andre Pereira Elmandco · Elmandco · 1634.00

### Suppliers · Clinic Marketing

Table `b0331_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Next delivery** (`next_delivery`, date)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Clinic Marketing supply 1 · Lucia Silva Elmandco · Elmandco · 1573.00
- Clinic Marketing supply 2 · Diego Pereira Elmandco · Elmandco · 1597.00
- Clinic Marketing supply 3 · Valentina Silva Elmandco · Elmandco · 1621.00
- Clinic Marketing supply 4 · Noah Pereira Elmandco · Elmandco · 1645.00

### Diary · Elmandco

Table `b0331_diary`.

- **File reference** (`attachment_ref`, string)
- **Visible to the team** (`public_flag`, bool)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)
- **Time** (`happened_at`, datetime)
- **Severity** (`severity`, select)

Sample rows already loaded:

- Clinic Marketing diary 1 · Isabella Silva Elmandco · Elmandco · 1584.00
- Clinic Marketing diary 2 · Leo Pereira Elmandco · Elmandco · 1608.00
- Clinic Marketing diary 3 · Maya Silva Elmandco · Elmandco · 1632.00
- Clinic Marketing diary 4 · Owen Pereira Elmandco · Elmandco · 1656.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Elmandco Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Silva Elmandco | manager@clinic-marketing.test | password | Money, crew, and suppliers |
| Sofia Pereira Elmandco | staff@clinic-marketing.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Clinic Marketing**. The first sample already there is “Clinic Marketing record 1 · Mateo Silva Elmandco · Elmandco”.
3. The lead checks **Money · Elmandco** and marks what was paid.
4. Crew changes go on **Crew · Sao Paulo**. Supplier changes go on **Suppliers · Clinic Marketing**.
5. The day closes with a line on **Diary · Elmandco**.
6. Settings is where the owner changes the logo, the Brazil tax, or the BRL label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Elmandco.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Elmandco uses it for the desk assistant: draft a reply, summarize **Diary · Elmandco**, or turn a healthcare note into a customer message in the language of Brazil.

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

Elmandco uses it when a BRL document has to print in the script Sao Paulo actually uses. An invoice prefix `ELMA-0331`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Clinic Marketing stay readable in the local script. A post, a knowledge article, or a record title from **Clinic Marketing** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Elmandco in Sao Paulo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this healthcare desk
- Print a Unicode PDF of a record in BRL
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Brazil and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

