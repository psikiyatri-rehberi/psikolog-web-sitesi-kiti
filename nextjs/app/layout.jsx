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
