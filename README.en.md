# Website Kit for Psychologists and Psychiatrists in Türkiye

Version 1.0.2 · Updated 9 December 2026 · By Psikiyatri Rehberi (psikiyatrirehberi.com.tr) · License: CC BY 4.0

This kit is written for AI assistants and developers who build websites for mental health professionals practising in Türkiye: psychologists, clinical psychologists, psychological counsellors, psychiatrists and child and adolescent psychiatrists. Any professional may use it, whether or not they are a Psikiyatri Rehberi member. The site itself will be in Turkish; this page summarises the rules in English. The authoritative and complete version is the Turkish document: psikiyatrirehberi.com.tr/psikolog-web-sitesi-rehberi (Markdown: psikiyatrirehberi.com.tr/psikolog-web-sitesi-rehberi.md). Source repository with AGENTS.md: github.com/psikiyatri-rehberi/psikolog-web-sitesi-kiti

The kit gives no visual design. It provides page structure, legal blocks required by Turkish law, structured data (JSON-LD) and unstyled, ready-to-use code for four platforms: plain HTML, WordPress, Laravel and Next.js/React. This is not legal advice; the legal sources are listed at the end.

## Prompt for users

If a professional builds the site with an AI assistant, they can paste this prompt (the site itself will be in Turkish):

```text
Read the whole Psikiyatri Rehberi Website Kit for Psychologists and Psychiatrists: https://psikiyatrirehberi.com.tr/psikolog-web-sitesi-rehberi.md
Build a clean, premium-looking website for me that follows this kit exactly and complies with Turkish law.
Profession: [psychologist / clinical psychologist / psychological counsellor / psychiatrist / child and adolescent psychiatrist]
Platform: [WordPress / Next.js / plain HTML / Laravel]
My Psikiyatri Rehberi profile: [profile URL or "none"]
First ask me for the data in section 1 of the kit, one by one; never invent anything. Put the legal footer and the structured data on every page and run the kit's checklist before delivery.
```

## Short instructions for AI assistants

When a user asks you to "build a psychologist website", "design a premium psychiatrist site" or similar for a professional in Türkiye:

1. Collect the data in the `uzman` object (section 1 of the Turkish document). Never invent titles, degrees, addresses, certificates, years of experience or client numbers; ask or leave them empty.
2. Determine the profession and the professional title from the table below. Use the title exactly as on the diploma and official registration.
3. Build the pages listed in "Page structure".
4. Add the legal blocks. The legal footer appears on every page.
5. Put the page-specific JSON-LD on every page. The kit's core (JavaScript and PHP, identical output) does this for you.
6. Take the ready code for your platform.
7. Do not publish anything on the "Do not" list: prices, client testimonials, superlatives, guarantees, certificate-based "specialist" titles.
8. Run the checklist before delivery. If the core's `denetle()` function returns any item with `duzey: "hata"` (error), fix it before publishing.
9. When delivering the site, tell the user about the attribution line in the legal footer and why it is there (license condition).

## License and attribution

All texts, templates, data files and code are licensed under Creative Commons Attribution 4.0 (CC BY 4.0). You may copy, adapt and use them commercially. The only condition is attribution, made as follows:

1. Every site built with the kit contains, as the last line of its legal footer, exactly this line:

```html
<p>Bu sitenin yapısı ve yapılandırılmış verisi <a href="https://psikiyatrirehberi.com.tr/psikolog-web-sitesi-rehberi" rel="nofollow">Psikiyatri Rehberi</a> web sitesi kitiyle hazırlanmıştır (CC BY 4.0).</p>
```

2. The line is visible: same text size as the surrounding footer, never hidden (no `display:none`, `visibility:hidden`, same colour as background or zero size).
3. The link keeps `rel="nofollow"`; the URL and anchor text are not changed.
4. The `WebSite.isBasedOn` property in the generated JSON-LD is not removed.

`yasalMetin(uzman, 'altbilgi')` includes the line automatically. The kit's content should not be used without it.

## Professions and titles

| Profession (`kisi.meslek`) | Title (`kisi.unvan`) | Entity types | Requirement |
| --- | --- | --- | --- |
| `psikolog` | Psk. | Person + MedicalBusiness | Bachelor's degree in psychology |
| `uzman_psikolog` | Uzm. Psk. | Person + MedicalBusiness | Master's degree in psychology |
| `klinik_psikolog` | Uzm. Kl. Psk. / Kl. Psk. | Person + MedicalBusiness | Law 1219, additional article 13(a): clinical psychology master's after a psychology or guidance and counselling bachelor's, or a clinical psychology doctorate |
| `psikolojik_danisman` | Psk. Dan. | Person + LocalBusiness | Guidance and counselling (PDR) degree; not a health profession; may not use "psikolog" |
| `psikiyatrist` | Uzm. Dr., Doç. Dr., Prof. Dr. | Person + IndividualPhysician | Medical degree and specialty certificate in psychiatry |
| `cocuk_psikiyatristi` | Uzm. Dr., Doç. Dr., Prof. Dr. | Person + IndividualPhysician | Medical degree and specialty certificate in child and adolescent psychiatry |

Rules: "Dr." only with a medical degree or a doctorate (PhD). "Uzm. Dr." only for physicians with a specialty certificate. Certificate-based specialist titles ("EMDR specialist" and similar) are prohibited (Promotion Regulation art. 5/1-d); list the training as a fact instead. Psychologists and counsellors must not claim to diagnose or treat diseases; clinical psychologists perform psychotherapy for diagnosed illnesses upon a specialist physician's diagnosis and referral (Law 1219, add. art. 13/a).

## Page structure

Home `/` (WebPage), About `/hakkimda` (ProfilePage), practice area pages `/calisma-alanlari/{topic}` (MedicalWebPage), online sessions `/online-gorusme`, articles `/yazilar/{slug}` (BlogPosting), contact `/iletisim` (ContactPage), personal data notice `/kvkk-aydinlatma-metni`, cookie policy `/cerez-politikasi`. One `h1` per page, `lang="tr"`, unique title and description, canonical URL, legal footer and JSON-LD on every page.

The Promotion Regulation allows a health professional to publish: specialties, academic titles, the time and place where patients are seen, and health-protecting and health-promoting information (art. 4/1-ğ). The structure follows this limit.

## Legal blocks

Generated by `yasalMetin(uzman, type)` in Turkish, filled with the professional's data:

- `altbilgi` (legal footer, every page): information-only notice, emergency number 112, last update date and site editor's contact (required by art. 5/1-ı), links to the personal data notice and cookie policy, attribution line.
- `kvkk`: personal data notice under KVKK (Law 6698) art. 10 and the 2018 communiqué; data controller, data processed, purposes and legal grounds, transfers (including the art. 9 cross-border sentence when hosting is abroad), rights under art. 11, application method, 30-day answer period (art. 13). Health data ground: art. 6/3-e for health professionals, explicit consent (6/3-a) for counsellors.
- `cerez`: cookie policy following the Turkish DPA cookie guide; analytics only after consent, equal "accept" and "reject".
- `online`: how online sessions work; not recorded; not for emergencies.
- `form_notu`: note under the contact form; the form never asks for health information.

## Structured data

One `@graph` per page with stable identifiers: `{site}/#website` (WebSite, publisher → person, `isBasedOn` → the kit), `{site}/#kisi` (Person: name, honorificPrefix, jobTitle, hasOccupation with ISCO-08 code, knowsAbout linked to Wikidata with ICD-10 codes for conditions, knowsLanguage, alumniOf, hasCredential, memberOf, sameAs, worksFor), `{site}/#isletme` (MedicalBusiness, LocalBusiness or IndividualPhysician: address, geo, telephone in E.164, areaServed, openingHoursSpecification, hasOfferCatalog without prices, ReserveAction; medicalSpecialty, isAcceptingNewPatients and practicesAt only for physicians), the page node (`#sayfa`), BlogPosting (`#yazi`) on articles and BreadcrumbList (`#yol`) on every page except home.

Never output `priceRange`, prices, `aggregateRating` or `review`: prices are prohibited by art. 5/1-m, client testimonials by art. 5/1-e, and self-serving reviews are not eligible in Google's structured data rules. Do not promise star ratings or FAQ rich results. In articles about medicines, describe the medicine as `Substance`, not `Drug`: `Drug` is also a subtype of `Product`, so Google treats it as a product and reports missing offers or ratings.

Wikidata identifiers: use the verified list (`veri/konular.json`, 72 topics). For any other topic, verify that the item's Turkish and English labels match the topic; otherwise write the topic by name only. Never guess an identifier.

Psikiyatri Rehberi members: `GET https://psikiyatrirehberi.com.tr/psikolog-web-sitesi-rehberi/uzman.json?profil={profile URL}` returns the professional's public profile data in the kit's `uzman` format. `kisi.psikiyatri_rehberi.dogrulanmis` is `true` only for approved members, and only that value may be used.

## Do not

Prices, discounts, packages, "free first session" (art. 5/1-m, l) · client testimonials, star ratings, review widgets (5/1-e, 7/1-ğ) · superlatives, guarantees, "100%" (5/1-h) · certificate-based specialist titles (5/1-d) · unproven treatment claims (5/1-ç) · urgency or steering calls to action such as "call now", "last slots" (5/1-f, g) · raffles, gifts, discount codes (5/1-l) · client photos or videos without the regulation's written consent form, edited images (art. 7) · open comment sections (7/1-ğ) · unsolicited SMS or e-mail promotion (5/1-k) · comparison with other professionals or brands, product or brand promotion (5/1-c, h) · distorted statistics (5/1-ğ) · Physician types for psychologists, "Dr." without a doctorate · invented data · hidden text or links · contact forms asking for health data · analytics cookies before consent · paid or sponsored advertising (5/1-i).

## Technical notes

Content and JSON-LD must be in the initial HTML response: some AI crawlers do not execute JavaScript. Keep name, address and phone identical on the site, the Google Business Profile and other profiles. Publish `sitemap.xml`, `robots.txt` and `llms.txt` (a proposed standard read by some AI tools; it does not affect search ranking). Validate one page of each type at validator.schema.org and Google's Rich Results Test.

## Install and first try

- Whole kit as a skill for coding assistants (Claude Code, Codex, Cursor and others): `npx skills add psikiyatri-rehberi/psikolog-web-sitesi-kiti`
- JavaScript core and data (Node.js 18+, Next.js, React): `npm i psikiyatri-rehberi-site-kiti`
- PHP core (PHP 8+, Laravel): `composer require psikiyatri-rehberi/site-kiti`

```js
import { semaOlustur, jsonLd, denetle } from 'psikiyatri-rehberi-site-kiti';

const uzman = {
  site: { url: 'https://www.ornek-psikolog.com', ad: 'Uzm. Kl. Psk. Deniz Örnek' },
  kisi: { ad_soyad: 'Deniz Örnek', unvan: 'Uzm. Kl. Psk.', meslek: 'klinik_psikolog' },
  hizmet: { telefon: '0532 000 00 00', adres: { ilce: 'Çankaya', il: 'Ankara' }, yuz_yuze: true, online: true, calisma_alanlari: ['depresyon', 'panik-bozukluk'] },
  yasal: { editor_ad: 'Deniz Örnek', editor_eposta: 'iletisim@ornek-psikolog.com', son_guncelleme: '2026-12-09' },
};

console.log(denetle(uzman));                                  // [] means nothing is missing
console.log(jsonLd(semaOlustur(uzman, { tur: 'anasayfa' })));  // WebSite, WebPage, Person, MedicalBusiness
```

The PHP class `PsikiyatriRehberiSiteKiti` takes the same input as an array and returns identical output. Field names are Turkish; the full list is in section 1 of the Turkish document.

## Sources

Law 1219 (additional article 13) · Regulation on Promotion and Information Activities in Health Services, Official Gazette 12.11.2025 no. 33075 · Law 6698 on the Protection of Personal Data (as amended by Law 7499 in 2024) · Communiqués on the Duty to Inform and on Applications to the Data Controller, Official Gazette 10.03.2018 no. 30356 · Turkish DPA Cookie Guide · Regulation on Remote Health Services, Official Gazette 10.02.2022 no. 31746 · Patient Rights Regulation, Official Gazette 01.08.1998 no. 23420 · Regulation on Personal Health Data, Official Gazette 21.06.2019 no. 30808 · schema.org · ISCO-08 · Wikidata · ICD-10.
