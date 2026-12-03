# Rivergate

Rivergate keeps Professional Dashboard on one screen so a professional services team in London can see jobs, stock, and cash together.

![Dashboard of Rivergate](docs/screenshots/dashboard.svg)

Professional Dashboard is the professional services desk Rivergate runs in London, United Kingdom. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in GBP. Tax is seeded as VAT at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Rivergate
- Admin at `/admin` with a dashboard that counts every book in GBP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `RIVE-0611`
- Three roles: owner, lead, and floor
- Sample rows that name Rivergate and are not the rows of another app
- Chat on the public site
- United Kingdom profile: GBP, VAT 20%, timezone Europe/London, locale en_GB, address 711 High Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Rivergate uses Professional Dashboard to keep the day's work in London: the main record, the people who pay, the money in GBP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `RIVE-0611`

This copy is seeded for United Kingdom (GBP, VAT 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Rivergate only.

## Books

### Professional Dashboard

Table `b0611_record`.

- **Matter** (`matter_code`, string)
- **Client** (`client_name`, string)
- **Handler** (`handler_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Approved** (`approved_flag`, bool)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Professional Dashboard record 1 · Elena Berg Rivergate · Rivergate · 2049.00
- Professional Dashboard record 2 · Jonas Rossi Rivergate · Rivergate · 2073.00
- Professional Dashboard record 3 · Ines Berg Rivergate · Rivergate · 2097.00
- Professional Dashboard record 4 · Hugo Rossi Rivergate · Rivergate · 2121.00

### Accounts · Professional Dashboard

Table `b0611_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Reference** (`reference_code`, string)
- **Due** (`due_on`, date)
- **Approved** (`approved_flag`, bool)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Professional Dashboard party 1 · Greta Berg Rivergate · Rivergate · 2060.00
- Professional Dashboard party 2 · Luca Rossi Rivergate · Rivergate · 2084.00
- Professional Dashboard party 3 · Freya Berg Rivergate · Rivergate · 2108.00
- Professional Dashboard party 4 · Mateo Rossi Rivergate · Rivergate · 2132.00

### Money · Rivergate

Table `b0611_cash`.

- **Money record** (`money_title`, string)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Professional Dashboard cash 1 · Clara Berg Rivergate · Rivergate · 2071.00
- Professional Dashboard cash 2 · Soren Rossi Rivergate · Rivergate · 2095.00
- Professional Dashboard cash 3 · Petra Berg Rivergate · Rivergate · 2119.00
- Professional Dashboard cash 4 · Nolan Rossi Rivergate · Rivergate · 2143.00

### Crew · London

Table `b0611_crew`.

- **Person** (`crew_name`, string)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Professional Dashboard crew 1 · Elena Berg Rivergate · Rivergate · 2082.00
- Professional Dashboard crew 2 · Jonas Rossi Rivergate · Rivergate · 2106.00
- Professional Dashboard crew 3 · Ines Berg Rivergate · Rivergate · 2130.00
- Professional Dashboard crew 4 · Hugo Rossi Rivergate · Rivergate · 2154.00

### Suppliers · Professional Dashboard

Table `b0611_supply`.

- **Supplier** (`supplier_name`, string)
- **Preferred** (`preferred`, bool)
- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Professional Dashboard supply 1 · Greta Berg Rivergate · Rivergate · 2093.00
- Professional Dashboard supply 2 · Luca Rossi Rivergate · Rivergate · 2117.00
- Professional Dashboard supply 3 · Freya Berg Rivergate · Rivergate · 2141.00
- Professional Dashboard supply 4 · Mateo Rossi Rivergate · Rivergate · 2165.00

### Diary · Rivergate

Table `b0611_diary`.

- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **Minutes** (`minutes_spent`, int)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Professional Dashboard diary 1 · Clara Berg Rivergate · Rivergate · 2104.00
- Professional Dashboard diary 2 · Soren Rossi Rivergate · Rivergate · 2128.00
- Professional Dashboard diary 3 · Petra Berg Rivergate · Rivergate · 2152.00
- Professional Dashboard diary 4 · Nolan Rossi Rivergate · Rivergate · 2176.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Rivergate Owner | admin@example.com | password | Every book, settings, and users |
| Elena Berg Rivergate | manager@professional-dashboard.test | password | Money, crew, and suppliers |
| Jonas Rossi Rivergate | staff@professional-dashboard.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Professional Dashboard**. The first sample already there is “Professional Dashboard record 1 · Elena Berg Rivergate · Rivergate”.
3. The lead checks **Money · Rivergate** and marks what was paid.
4. Crew changes go on **Crew · London**. Supplier changes go on **Suppliers · Professional Dashboard**.
5. The day closes with a line on **Diary · Rivergate**.
6. Settings is where the owner changes the logo, the United Kingdom tax, or the GBP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Rivergate.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Rivergate uses it for the desk assistant: draft a reply, summarize **Diary · Rivergate**, or turn a professional services note into a customer message in the language of United Kingdom.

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

Rivergate uses it when a GBP document has to print in the script London actually uses. An invoice prefix `RIVE-0611`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Professional Dashboard stay readable in the local script. A post, a knowledge article, or a record title from **Professional Dashboard** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Rivergate in London
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
- Print a Unicode PDF of a record in GBP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for United Kingdom and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

