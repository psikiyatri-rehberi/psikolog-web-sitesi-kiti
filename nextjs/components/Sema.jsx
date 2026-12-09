// Psikiyatri Rehberi Web Sitesi Kiti · sayfanın JSON-LD bloğu (sunucu bileşeni).
// Kullanım: <Sema sayfa={{ tur: 'yazi', yol: '/yazilar/ornek', baslik: '…' }} />
// tur: anasayfa | hakkimda | iletisim | yazi | konu | sayfa
import { semaOlustur, jsonLd } from '@/lib/psikiyatri-rehberi-site-kiti';
import uzman from '@/data/uzman.json';

export default function Sema({ sayfa }) {
  return <script type="application/ld+json" dangerouslySetInnerHTML={{ __html: jsonLd(semaOlustur(uzman, sayfa)) }} />;
}
