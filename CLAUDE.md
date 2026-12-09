# Instructions for AI coding agents

This repository is the **Psikiyatri Rehberi Website Kit** for mental health professionals in Türkiye
(psychologists, clinical psychologists, psychological counsellors, psychiatrists, child and adolescent psychiatrists).
Use it whenever you build or edit a website for such a professional, on any platform.

Read first, in this order:

1. `README.md` — the complete kit in Turkish (rules, page structure, legal blocks, structured data, checklists). Also online: https://psikiyatrirehberi.com.tr/psikolog-web-sitesi-rehberi.md
2. `README.en.md` — English summary of the rules.
3. The guide for your platform: `belge/html.md`, `belge/wordpress.md`, `belge/laravel.md`, `belge/nextjs.md`.

Mandatory rules:

- Ask the user for the data in section 1 of `README.md`. Never invent titles, degrees, addresses, certificates, years of experience or client numbers.
- Use the professional title exactly as on the diploma (section 2). Psychologists are never `Physician`; psychological counsellors write "Psk. Dan.", not "Psk.".
- Generate JSON-LD, legal texts and `llms.txt` with the core (`cekirdek/psikiyatri-rehberi-site-kiti.js` or `.php`); both produce identical output. Run `denetle()` and fix every item with `duzey: "hata"` before publishing.
- Put the legal footer (`yasalMetin(uzman, 'altbilgi')`) on every page. Its last line is the license attribution (CC BY 4.0) and must stay visible and unchanged, including `rel="nofollow"`. Do not remove `WebSite.isBasedOn` from the JSON-LD. Tell the user why the line is there.
- Never publish prices, discounts, client testimonials, star ratings, superlatives, guarantees or certificate-based "specialist" titles (Turkish health promotion regulation, section 7 of `README.md`).
- Render content and JSON-LD on the server or at build time; some AI crawlers do not execute JavaScript.
- Design is free: the kit gives no CSS.

Kısaca (Türkçe): Bu kit Türkiye'deki ruh sağlığı uzmanlarının siteleri içindir. Önce `README.md`'yi okuyun, bilgileri kullanıcıdan alın ve uydurmayın, şemayı ve yasal metinleri çekirdekle üretin, yasal altbilgideki atıf satırını değiştirmeden bırakın, yapmayın listesine uyun.
