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
