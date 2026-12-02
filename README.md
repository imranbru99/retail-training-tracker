# Fablelane

For retail in Accra, Fablelane uses Retail Training Tracker instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Fablelane](docs/screenshots/dashboard.svg)

Retail Training Tracker is the retail desk Fablelane runs in Accra, Ghana. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in GHS. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Fablelane
- Admin at `/admin` with a dashboard that counts every book in GHS
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `FABL-0032`
- Three roles: owner, lead, and floor
- Sample rows that name Fablelane and are not the rows of another app
- Chat on the public site
- Ghana profile: GHS, VAT 15%, timezone Africa/Accra, locale en_GH, address 132 Oxford Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Fablelane uses Retail Training Tracker to keep the day's work in Accra: the main record, the people who pay, the money in GHS, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `FABL-0032`

This copy is seeded for Ghana (GHS, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Fablelane only.

## Books

### Retail Training Tracker

Table `b0032_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **Shelf price** (`shelf_price`, decimal)
- **Renewal** (`renewal_on`, date)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Retail Training Tracker record 1 · Amara Mensah · Fablelane · 648.00
- Retail Training Tracker record 2 · Chika Nkrumah · Fablelane · 672.00
- Retail Training Tracker record 3 · Kwame Mensah · Fablelane · 696.00
- Retail Training Tracker record 4 · Amina Nkrumah · Fablelane · 720.00

### Accounts · Retail Training Tracker

Table `b0032_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Preferred aisle** (`preferred_aisle`, string)
- **Phone** (`phone_no`, string)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Retail Training Tracker party 1 · Jelani Mensah · Fablelane · 659.00
- Retail Training Tracker party 2 · Zuri Nkrumah · Fablelane · 683.00
- Retail Training Tracker party 3 · Kofi Mensah · Fablelane · 707.00
- Retail Training Tracker party 4 · Ayo Nkrumah · Fablelane · 731.00

### Money · Fablelane

Table `b0032_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Tax** (`tax_amount`, decimal)
- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Retail Training Tracker cash 1 · Imani Mensah · Fablelane · 670.00
- Retail Training Tracker cash 2 · Thabo Nkrumah · Fablelane · 694.00
- Retail Training Tracker cash 3 · Nia Mensah · Fablelane · 718.00
- Retail Training Tracker cash 4 · Sefu Nkrumah · Fablelane · 742.00

### Crew · Accra

Table `b0032_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Active** (`active_crew`, bool)
- **Review** (`review_on`, date)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Retail Training Tracker crew 1 · Amara Mensah Fablelane · Fablelane · 681.00
- Retail Training Tracker crew 2 · Chika Nkrumah Fablelane · Fablelane · 705.00
- Retail Training Tracker crew 3 · Kwame Mensah Fablelane · Fablelane · 729.00
- Retail Training Tracker crew 4 · Amina Nkrumah Fablelane · Fablelane · 753.00

### Suppliers · Retail Training Tracker

Table `b0032_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Ships from** (`warehouse_name`, string)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Retail Training Tracker supply 1 · Jelani Mensah Fablelane · Fablelane · 692.00
- Retail Training Tracker supply 2 · Zuri Nkrumah Fablelane · Fablelane · 716.00
- Retail Training Tracker supply 3 · Kofi Mensah Fablelane · Fablelane · 740.00
- Retail Training Tracker supply 4 · Ayo Nkrumah Fablelane · Fablelane · 764.00

### Diary · Fablelane

Table `b0032_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Owner** (`owner_name`, string)
- **Severity** (`severity`, select)
- **Cost impact** (`cost_impact`, decimal)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Retail Training Tracker diary 1 · Imani Mensah Fablelane · Fablelane · 703.00
- Retail Training Tracker diary 2 · Thabo Nkrumah Fablelane · Fablelane · 727.00
- Retail Training Tracker diary 3 · Nia Mensah Fablelane · Fablelane · 751.00
- Retail Training Tracker diary 4 · Sefu Nkrumah Fablelane · Fablelane · 775.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Fablelane Owner | admin@example.com | password | Every book, settings, and users |
| Amara Mensah Fablelane | manager@retail-training-tracker.test | password | Money, crew, and suppliers |
| Chika Nkrumah Fablelane | staff@retail-training-tracker.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Retail Training Tracker**. The first sample already there is “Retail Training Tracker record 1 · Amara Mensah · Fablelane”.
3. The lead checks **Money · Fablelane** and marks what was paid.
4. Crew changes go on **Crew · Accra**. Supplier changes go on **Suppliers · Retail Training Tracker**.
5. The day closes with a line on **Diary · Fablelane**.
6. Settings is where the owner changes the logo, the Ghana tax, or the GHS label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Fablelane.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Fablelane uses it for the desk assistant: draft a reply, summarize **Diary · Fablelane**, or turn a retail note into a customer message in the language of Ghana.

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

Fablelane uses it when a GHS document has to print in the script Accra actually uses. An invoice prefix `FABL-0032`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Retail Training Tracker stay readable in the local script. A post, a knowledge article, or a record title from **Retail Training Tracker** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Fablelane in Accra
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in GHS
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Ghana and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

