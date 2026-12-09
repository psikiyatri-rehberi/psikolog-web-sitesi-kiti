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
