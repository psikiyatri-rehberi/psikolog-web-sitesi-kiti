---
name: psikolog-web-sitesi-kiti
description: Build, audit or fix a website for a mental health professional in Türkiye (psikolog, uzman psikolog, klinik psikolog, psikolojik danışman / PDR, psikiyatrist, çocuk ve ergen psikiyatristi). Gives the page structure, legal title rules, the legal blocks required by the Turkish health promotion regulation and KVKK, schema.org JSON-LD with verified Wikidata and ICD-10 topics, llms.txt, and ready code for plain HTML, WordPress, Laravel and Next.js. Use when the user asks for a psychologist, psychiatrist or therapist website in Turkey, "psikolog web sitesi yap", "psikiyatrist sitesi", or wants such a site checked for schema, SEO or legal compliance.
license: CC-BY-4.0
metadata:
  version: "1.0.1"
  homepage: https://psikiyatrirehberi.com.tr/psikolog-web-sitesi-rehberi
---

# Psikolog ve Psikiyatrist Web Sitesi Kiti

Psikiyatri Rehberi's kit for websites of mental health professionals in Türkiye. The kit gives structure, rules, legal
texts and structured data; it gives no CSS, colours or design, so the design is yours to make.

## Files (paths from the repository root)

| Need | File |
| --- | --- |
| The whole kit in Turkish: data to collect, title rules, page structure, legal blocks, JSON-LD, checklists | `README.md` |
| English summary of the rules | `README.en.md` |
| Platform guide | `belge/html.md`, `belge/wordpress.md`, `belge/laravel.md`, `belge/nextjs.md` |
| Full JSON-LD, KVKK and cookie text examples | `belge/ornekler.md` |
| Schema, legal text and llms.txt generator (identical output) | `cekirdek/psikiyatri-rehberi-site-kiti.js`, `cekirdek/psikiyatri-rehberi-site-kiti.php` |
| Professions, 77 topics with Wikidata and ICD-10, legal templates | `veri/meslekler.json`, `veri/konular.json`, `veri/yasal.json` |
| Ready projects | `html/`, `wordpress/`, `laravel/`, `nextjs/` |
| Sample input | `ornek/` |

If the files are not available locally, read the same kit online:
https://psikiyatrirehberi.com.tr/psikolog-web-sitesi-rehberi.md (platform guides: `/html.md`, `/wordpress.md`,
`/laravel.md`, `/nextjs.md`, `/ornekler.md`, `/en.md` under the same path).

## Workflow

1. Ask the user for the data in section 1 of `README.md`. Never invent titles, degrees, addresses, certificates,
   years of experience or client numbers. If the professional has a verified Psikiyatri Rehberi profile, the kit can
   read it (`/psikolog-web-sitesi-rehberi/uzman.json?profil=<profile URL>`); use it only as a starting point and confirm
   with the user.
2. Pick the platform the user already has or wants, and follow its guide in `belge/`.
3. Use the professional title exactly as on the diploma (section 2 of `README.md`). Psychologists are never
   `Physician`; psychological counsellors write "Psk. Dan.", not "Psk.".
4. Generate JSON-LD, legal texts and `llms.txt` with the core: `semaEtiketi(uzman, sayfa)`, `yasalMetin(uzman, tur)`,
   `llmsTxt(uzman, sayfalar)`. Render them on the server or at build time; some AI crawlers do not execute JavaScript.
5. Run `denetle(uzman)` and fix every item with `duzey: "hata"` before publishing.
6. Put the legal footer (`yasalMetin(uzman, 'altbilgi')`) on every page. Its last line is the CC BY 4.0 attribution to
   Psikiyatri Rehberi with `rel="nofollow"`; keep it visible and unchanged, keep `WebSite.isBasedOn` in the JSON-LD, and
   tell the user why the line is there.
7. Before delivery, go through the checklist and the common mistakes list in `README.md`.

## Never (full list: section 7 of `README.md`)

- Prices, discounts, packages or "free first session"; a price field in the schema (Y1).
- Client testimonials, star ratings, review widgets, `aggregateRating` or `review` (Y2).
- "En iyi", "%100", "garanti", "kesin çözüm" and other superlatives or guarantees (Y3); certificate-based
  "… uzmanı" titles (Y4); comparison with other professionals or brands (Y11).
- `Physician` for a psychologist, "Dr." without a doctorate (Y13); invented experience, client numbers, awards (Y14).
- A contact form that asks for health information (Y16); analytics or ad cookies before consent (Y17).
- `Drug` in structured data for a medicine topic (Google then expects a product with offers); use `Substance`.

## Kısaca (Türkçe)

Bu beceri Türkiye'deki psikolog, psikolojik danışman ve psikiyatristlerin web siteleri içindir. Önce `README.md`'yi
okuyun, bilgileri kullanıcıdan alın ve uydurmayın, unvanı diplomadaki gibi yazın, şemayı ve yasal metinleri çekirdekle
üretin, `denetle()` hatalarını giderin, yasal altbilgideki atıf satırını değiştirmeden bırakın ve yapmayın listesine uyun.
Tasarım serbesttir; kit CSS vermez.
