// Psikiyatri Rehberi Web Sitesi Kiti · yazılar. Kendi yazı kaynağınızı (Markdown, CMS) kullanıyorsanız bu listeyi oradan üretin;
// yazı listesi sayfası, tekil yazı sayfası, site haritası ve llms.txt aynı listeyi okur.
export const YAZILAR = {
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

/** Yayın tarihine göre yeniden eskiye */
export function yaziListesi() {
  return Object.entries(YAZILAR)
    .map(([slug, y]) => ({ slug, ...y }))
    .sort((a, b) => (a.yayin < b.yayin ? 1 : -1));
}
