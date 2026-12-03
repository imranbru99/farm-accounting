# Fieldpost

Farm Accounting at Fieldpost is how a Mumbai farm opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Fieldpost](docs/screenshots/dashboard.svg)

Farm Accounting is the agriculture desk Fieldpost runs in Mumbai, India. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in INR. Tax is seeded as GST at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Fieldpost
- Admin at `/admin` with a dashboard that counts every book in INR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `FIEL-0508`
- Three roles: owner, lead, and floor
- Sample rows that name Fieldpost and are not the rows of another app
- Chat on the public site
- India profile: INR, GST 18%, timezone Asia/Kolkata, locale en_IN, address 608 Linking Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Fieldpost uses Farm Accounting to keep the day's work in Mumbai: the main record, the people who pay, the money in INR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `FIEL-0508`

This copy is seeded for India (INR, GST 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Fieldpost only.

## Books

### Farm Accounting

Table `b0508_record`.

- **Field** (`field_code`, string)
- **Crop or herd** (`crop_name`, string)
- **Irrigated** (`irrigated`, bool)
- **Location** (`location_name`, string)
- **Amount** (`money_amount`, decimal)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Farm Accounting record 1 · Amina Ahmed Fieldpost · Fieldpost · 92.00
- Farm Accounting record 2 · Yusuf Chowdhury Fieldpost · Fieldpost · 116.00
- Farm Accounting record 3 · Noor Ahmed Fieldpost · Fieldpost · 140.00
- Farm Accounting record 4 · Farid Chowdhury Fieldpost · Fieldpost · 164.00

### Accounts · Farm Accounting

Table `b0508_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Amount** (`money_amount`, decimal)
- **Handler** (`handler_name`, string)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Farm Accounting party 1 · Hana Ahmed Fieldpost · Fieldpost · 103.00
- Farm Accounting party 2 · Imran Chowdhury Fieldpost · Fieldpost · 127.00
- Farm Accounting party 3 · Sadia Ahmed Fieldpost · Fieldpost · 151.00
- Farm Accounting party 4 · Rahim Chowdhury Fieldpost · Fieldpost · 175.00

### Money · Fieldpost

Table `b0508_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Paid** (`paid_amount`, decimal)
- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Farm Accounting cash 1 · Lamia Ahmed Fieldpost · Fieldpost · 114.00
- Farm Accounting cash 2 · Kabir Chowdhury Fieldpost · Fieldpost · 138.00
- Farm Accounting cash 3 · Nusrat Ahmed Fieldpost · Fieldpost · 162.00
- Farm Accounting cash 4 · Tariq Chowdhury Fieldpost · Fieldpost · 186.00

### Crew · Mumbai

Table `b0508_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Skill** (`skill_name`, string)

Sample rows already loaded:

- Farm Accounting crew 1 · Amina Ahmed Fieldpost · Fieldpost · 125.00
- Farm Accounting crew 2 · Yusuf Chowdhury Fieldpost · Fieldpost · 149.00
- Farm Accounting crew 3 · Noor Ahmed Fieldpost · Fieldpost · 173.00
- Farm Accounting crew 4 · Farid Chowdhury Fieldpost · Fieldpost · 197.00

### Suppliers · Farm Accounting

Table `b0508_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Next delivery** (`next_delivery`, date)
- **Supply note** (`supply_note`, text)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Farm Accounting supply 1 · Hana Ahmed Fieldpost · Fieldpost · 136.00
- Farm Accounting supply 2 · Imran Chowdhury Fieldpost · Fieldpost · 160.00
- Farm Accounting supply 3 · Sadia Ahmed Fieldpost · Fieldpost · 184.00
- Farm Accounting supply 4 · Rahim Chowdhury Fieldpost · Fieldpost · 208.00

### Diary · Fieldpost

Table `b0508_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)

Sample rows already loaded:

- Farm Accounting diary 1 · Lamia Ahmed Fieldpost · Fieldpost · 147.00
- Farm Accounting diary 2 · Kabir Chowdhury Fieldpost · Fieldpost · 171.00
- Farm Accounting diary 3 · Nusrat Ahmed Fieldpost · Fieldpost · 195.00
- Farm Accounting diary 4 · Tariq Chowdhury Fieldpost · Fieldpost · 219.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Fieldpost Owner | admin@example.com | password | Every book, settings, and users |
| Amina Ahmed Fieldpost | manager@farm-accounting.test | password | Money, crew, and suppliers |
| Yusuf Chowdhury Fieldpost | staff@farm-accounting.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Farm Accounting**. The first sample already there is “Farm Accounting record 1 · Amina Ahmed Fieldpost · Fieldpost”.
3. The lead checks **Money · Fieldpost** and marks what was paid.
4. Crew changes go on **Crew · Mumbai**. Supplier changes go on **Suppliers · Farm Accounting**.
5. The day closes with a line on **Diary · Fieldpost**.
6. Settings is where the owner changes the logo, the India tax, or the INR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Fieldpost.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Fieldpost uses it for the desk assistant: draft a reply, summarize **Diary · Fieldpost**, or turn a agriculture note into a customer message in the language of India.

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

Fieldpost uses it when a INR document has to print in the script Mumbai actually uses. An invoice prefix `FIEL-0508`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Farm Accounting stay readable in the local script. A post, a knowledge article, or a record title from **Farm Accounting** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Fieldpost in Mumbai
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this agriculture desk
- Print a Unicode PDF of a record in INR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for India and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

