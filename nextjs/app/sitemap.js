// Psikiyatri Rehberi Web Sitesi Kiti · /sitemap.xml
import uzman from '@/data/uzman.json';
import { yaziListesi } from '@/data/yazilar';

export const SAYFALAR = [
  { yol: '/', baslik: 'Ana Sayfa', aciklama: uzman.kisi.aciklama },
  { yol: '/hakkimda', baslik: 'Hakkımda', aciklama: 'Eğitim, aldığı eğitimler ve çalışma alanları.' },
  { yol: '/iletisim', baslik: 'İletişim', aciklama: 'Adres, telefon ve görüşme saatleri.' },
  { yol: '/yazilar', baslik: 'Yazılar', aciklama: 'Ruh sağlığı üzerine bilgilendirici yazılar.' },
  ...yaziListesi().map((y) => ({ yol: '/yazilar/' + y.slug, baslik: y.baslik, aciklama: y.aciklama, guncelleme: y.guncelleme || y.yayin })),
  { yol: '/online-gorusme', baslik: 'Online Görüşme', aciklama: '' },
  { yol: '/kvkk-aydinlatma-metni', baslik: 'KVKK Aydınlatma Metni', aciklama: '' },
  { yol: '/cerez-politikasi', baslik: 'Çerez Politikası', aciklama: '' },
];

export default function siteHaritasi() {
  const site = uzman.site.url.replace(/\/+$/, '');
  return SAYFALAR.map((s) => ({ url: site + s.yol, lastModified: s.guncelleme || uzman.yasal.son_guncelleme }));
}
