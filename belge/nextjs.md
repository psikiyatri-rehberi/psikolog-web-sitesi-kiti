# Next.js ve React ile kurulum

Psikiyatri Rehberi Web Sitesi Kiti 1.0.0 · Ana belge: psikiyatrirehberi.com.tr/psikolog-web-sitesi-rehberi

Next.js App Router (13.4 ve üstü) için. Çekirdek bağımlılıksız bir JavaScript modülüdür; TypeScript projelerinde de çalışır (`allowJs` açık olmalı ya da dosya `.ts` olarak kopyalanabilir).

## Dosyalar

```
lib/psikiyatri-rehberi-site-kiti.js     Çekirdek (JSON-LD, yasal metin, llms.txt, denetim)
data/uzman.json                          Uzman bilgileri (kitin "uzman" biçimi)
components/Sema.jsx                      Sayfanın JSON-LD bloğu (sunucu bileşeni)
components/YasalMetin.jsx                Yasal blok
app/layout.jsx                           Kök düzen: menü ve yasal altbilgi
app/page.jsx                             Ana sayfa
app/hakkimda/page.jsx                    Hakkımda
app/iletisim/page.jsx                    İletişim ve form
app/yazilar/[slug]/page.jsx              Yazı sayfası örneği
app/kvkk-aydinlatma-metni/page.jsx       KVKK aydınlatma metni
app/cerez-politikasi/page.jsx            Çerez politikası
app/online-gorusme/page.jsx              Online görüşme bilgilendirmesi
app/sitemap.js, app/robots.js            Site haritası ve robots.txt
app/llms.txt/route.js                    /llms.txt
```

`@/` takma adı create-next-app'in varsayılanıdır (`jsconfig.json` ya da `tsconfig.json` içinde `"@/*": ["./*"]`). Proje `src/` klasörü kullanıyorsa dosyaları onun içine koyun.

## Adımlar

1. Dosyaları kopyalayın, `data/uzman.json` dosyasını doldurun.
2. Bir kez denetleyin: `node -e "import('./lib/psikiyatri-rehberi-site-kiti.js').then(k => console.log(k.denetle(require('./data/uzman.json'))))"`
3. Her sayfaya `<Sema sayfa={…} />` koyun; sayfa türünü doğru verin.
4. Kök düzendeki yasal altbilgiyi kaldırmayın.
5. `next build` sonrası sayfaların HTML kaynağında JSON-LD'nin bulunduğunu kontrol edin (tarayıcıda "Sayfa kaynağını görüntüle").

## Sunucuda üretim şart

Bazı yapay zekâ tarayıcıları JavaScript çalıştırmaz. `Sema` ve `YasalMetin` sunucu bileşenidir; sayfalar sunucuda ya da derleme sırasında HTML olarak üretilir. Bileşenleri `'use client'` dosyalarına taşımayın.

Vite ile kurulmuş tek sayfa React uygulamalarında (React Router) içerik tarayıcıda oluşur. Bu durumda:

- Sayfaları derleme sırasında HTML'e çeviren bir ön işleme (prerender ya da statik üretim) adımı ekleyin; her rotanın HTML'inde JSON-LD ve yasal altbilgi bulunmalı.
- Bu yapılamıyorsa en azından ana sayfanın JSON-LD bloğunu ve yasal altbilgiyi `index.html` içine elle koyun; bloğu kitin çekirdeğiyle ya da kit sayfasındaki şema oluşturucuyla üretin.
- Uzun vadede Next.js gibi sunucuda üreten bir yapıya geçmek en sağlam yoldur.

## Kod

`components/Sema.jsx`:

```jsx
// Psikiyatri Rehberi Web Sitesi Kiti · sayfanın JSON-LD bloğu (sunucu bileşeni).
// Kullanım: <Sema sayfa={{ tur: 'yazi', yol: '/yazilar/ornek', baslik: '…' }} />
// tur: anasayfa | hakkimda | iletisim | yazi | konu | sayfa
import { semaOlustur, jsonLd } from '@/lib/psikiyatri-rehberi-site-kiti';
import uzman from '@/data/uzman.json';

export default function Sema({ sayfa }) {
  return <script type="application/ld+json" dangerouslySetInnerHTML={{ __html: jsonLd(semaOlustur(uzman, sayfa)) }} />;
}
```

`components/YasalMetin.jsx`:

```jsx
// Psikiyatri Rehberi Web Sitesi Kiti · yasal blok (altbilgi | kvkk | cerez | online | form_notu).
// HTML çekirdekte kaçışlanarak üretilir; stil sitenin kendisine aittir.
import { yasalMetin } from '@/lib/psikiyatri-rehberi-site-kiti';
import uzman from '@/data/uzman.json';

export default function YasalMetin({ tur, className }) {
  return <div className={className} dangerouslySetInnerHTML={{ __html: yasalMetin(uzman, tur) }} />;
}
```

`app/layout.jsx`:

```jsx
// Psikiyatri Rehberi Web Sitesi Kiti · örnek kök düzen. Tasarım (CSS) sitenin kendisine aittir.
import Link from 'next/link';
import YasalMetin from '@/components/YasalMetin';
import uzman from '@/data/uzman.json';

export const metadata = {
  metadataBase: new URL(uzman.site.url),
  title: { default: uzman.site.ad, template: '%s – ' + uzman.site.ad },
  description: uzman.kisi.aciklama,
  alternates: { canonical: './' },
  openGraph: { locale: 'tr_TR', siteName: uzman.site.ad, type: 'website' },
};

export default function KokDuzen({ children }) {
  return (
    <html lang="tr">
      <body>
        <header>
          <Link href="/">{uzman.site.ad}</Link>
          <nav aria-label="Ana menü">
            <Link href="/">Ana Sayfa</Link> <Link href="/hakkimda">Hakkımda</Link> <Link href="/yazilar">Yazılar</Link>{' '}
            <Link href="/iletisim">İletişim</Link>
          </nav>
        </header>
        <main>{children}</main>
        <footer>
          <YasalMetin tur="altbilgi" className="yasal-altbilgi" />
        </footer>
      </body>
    </html>
  );
}
```

`app/page.jsx`:

```jsx
import Link from 'next/link';
import Sema from '@/components/Sema';
import uzman from '@/data/uzman.json';
import { KONULAR } from '@/lib/psikiyatri-rehberi-site-kiti';

export default function AnaSayfa() {
  const { kisi, hizmet } = uzman;
  return (
    <>
      <Sema sayfa={{ tur: 'anasayfa', baslik: uzman.site.ad, aciklama: kisi.aciklama }} />
      <h1>{kisi.unvan} {kisi.ad_soyad}</h1>
      <p>{kisi.aciklama}</p>
      <h2>Çalışma alanları</h2>
      <ul>
        {(hizmet.calisma_alanlari || []).map((k) => (
          <li key={typeof k === 'string' ? k : k.ad}>{typeof k === 'string' ? (KONULAR[k]?.ad || k) : k.ad}</li>
        ))}
      </ul>
      <p><Link href="/iletisim">İletişim ve randevu bilgisi</Link></p>
    </>
  );
}
```

`app/yazilar/[slug]/page.jsx`:

```jsx
// Örnek yazı sayfası. Yazıları kendi kaynağınızdan (Markdown, CMS) okuyun; burada tek örnek var.
import { notFound } from 'next/navigation';
import Link from 'next/link';
import Sema from '@/components/Sema';
import uzman from '@/data/uzman.json';
import { tarihYazi } from '@/lib/psikiyatri-rehberi-site-kiti';

const YAZILAR = {
  'panik-atakta-ne-olur': {
    baslik: 'Panik atak sırasında bedende ne olur',
    aciklama: 'Panik atağın bedensel belirtileri ve ne zaman destek alınması gerektiği.',
    yayin: '2026-11-20',
    guncelleme: '2026-12-02',
    gorsel: '/gorseller/panik.jpg',
    konular: ['panik-bozukluk'],
    saglik: true,
  },
};

export function generateStaticParams() {
  return Object.keys(YAZILAR).map((slug) => ({ slug }));
}

export async function generateMetadata({ params }) {
  const y = YAZILAR[(await params).slug];
  return y ? { title: y.baslik, description: y.aciklama, openGraph: { type: 'article' } } : {};
}

export default async function Yazi({ params }) {
  const slug = (await params).slug;
  const y = YAZILAR[slug];
  if (!y) notFound();
  return (
    <article>
      <Sema sayfa={{ tur: 'yazi', yol: '/yazilar/' + slug, ...y, ust: [{ ad: 'Yazılar', yol: '/yazilar' }] }} />
      <h1>{y.baslik}</h1>
      <p>
        Yazan: <Link href="/hakkimda">{uzman.kisi.unvan} {uzman.kisi.ad_soyad}</Link> · Yayın: <time dateTime={y.yayin}>{tarihYazi(y.yayin)}</time> ·
        Güncelleme: <time dateTime={y.guncelleme}>{tarihYazi(y.guncelleme)}</time>
      </p>
      {/* Yazının gövdesi. Sonunda tarafsız cümle: "Bu konuda bir ruh sağlığı uzmanına danışabilirsiniz." */}
    </article>
  );
}
```

`app/iletisim/page.jsx`:

```jsx
import Sema from '@/components/Sema';
import YasalMetin from '@/components/YasalMetin';
import uzman from '@/data/uzman.json';
import { telefon } from '@/lib/psikiyatri-rehberi-site-kiti';

export const metadata = { title: 'İletişim', description: 'Adres, telefon ve görüşme saatleri.' };

// Formu kendi gönderim altyapınıza bağlayın (Server Action ya da API rotası). Sağlık bilgisi istemeyin.
export default function Iletisim() {
  const { hizmet } = uzman;
  return (
    <>
      <Sema sayfa={{ tur: 'iletisim', yol: '/iletisim', baslik: 'İletişim', aciklama: metadata.description }} />
      <h1>İletişim</h1>
      {hizmet.adres ? <p>{hizmet.adres.sokak}, {hizmet.adres.posta_kodu} {hizmet.adres.ilce}/{hizmet.adres.il}</p> : null}
      {hizmet.telefon ? <p>Telefon: <a href={'tel:' + telefon(hizmet.telefon)}>{hizmet.telefon}</a></p> : null}
      {hizmet.eposta ? <p>E-posta: <a href={'mailto:' + hizmet.eposta}>{hizmet.eposta}</a></p> : null}
      <form method="post" action="/api/iletisim">
        <p><label htmlFor="ad">Ad soyad</label><br /><input id="ad" name="ad" autoComplete="name" required /></p>
        <p><label htmlFor="telefon">Telefon</label><br /><input id="telefon" name="telefon" type="tel" autoComplete="tel" required /></p>
        <p><label htmlFor="eposta">E-posta</label><br /><input id="eposta" name="eposta" type="email" autoComplete="email" /></p>
        <p><label htmlFor="mesaj">Mesajınız</label><br /><textarea id="mesaj" name="mesaj" rows={4} maxLength={500} /></p>
        <p hidden><label>Bu alanı boş bırakın <input name="web_sitesi" tabIndex={-1} autoComplete="off" /></label></p>
        <YasalMetin tur="form_notu" />
        <p><button type="submit">Gönder</button></p>
      </form>
    </>
  );
}
```

`app/sitemap.js`:

```js
// Psikiyatri Rehberi Web Sitesi Kiti · /sitemap.xml
import uzman from '@/data/uzman.json';

export const SAYFALAR = [
  { yol: '/', baslik: 'Ana Sayfa', aciklama: uzman.kisi.aciklama },
  { yol: '/hakkimda', baslik: 'Hakkımda', aciklama: 'Eğitim, aldığı eğitimler ve çalışma alanları.' },
  { yol: '/iletisim', baslik: 'İletişim', aciklama: 'Adres, telefon ve görüşme saatleri.' },
  { yol: '/yazilar/panik-atakta-ne-olur', baslik: 'Panik atak sırasında bedende ne olur', aciklama: '' },
  { yol: '/online-gorusme', baslik: 'Online Görüşme', aciklama: '' },
  { yol: '/kvkk-aydinlatma-metni', baslik: 'KVKK Aydınlatma Metni', aciklama: '' },
  { yol: '/cerez-politikasi', baslik: 'Çerez Politikası', aciklama: '' },
];

export default function siteHaritasi() {
  const site = uzman.site.url.replace(/\/+$/, '');
  return SAYFALAR.map((s) => ({ url: site + s.yol, lastModified: uzman.yasal.son_guncelleme }));
}
```

`app/llms.txt/route.js`:

```js
// Psikiyatri Rehberi Web Sitesi Kiti · /llms.txt
import { llmsTxt } from '@/lib/psikiyatri-rehberi-site-kiti';
import uzman from '@/data/uzman.json';
import { SAYFALAR } from '@/app/sitemap';

export const dynamic = 'force-static';

export function GET() {
  return new Response(llmsTxt(uzman, SAYFALAR), { headers: { 'Content-Type': 'text/plain; charset=utf-8' } });
}
```

Çekirdek modül (`lib/psikiyatri-rehberi-site-kiti.js`) uzun olduğu için burada yok: psikiyatrirehberi.com.tr/psikolog-web-sitesi-rehberi/dosya?yol=cekirdek/psikiyatri-rehberi-site-kiti.js
