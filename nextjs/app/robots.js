// Psikiyatri Rehberi Web Sitesi Kiti · /robots.txt (arama motorlarına ve yapay zekâ tarayıcılarına izin verir)
import uzman from '@/data/uzman.json';

export default function robots() {
  const site = uzman.site.url.replace(/\/+$/, '');
  return { rules: [{ userAgent: '*', allow: '/' }], sitemap: site + '/sitemap.xml' };
}
