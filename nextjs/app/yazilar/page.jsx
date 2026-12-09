import Link from 'next/link';
import Sema from '@/components/Sema';
import { yaziListesi } from '@/data/yazilar';
import { tarihYazi } from '@/lib/psikiyatri-rehberi-site-kiti';

export const metadata = { title: 'Yazılar', description: 'Ruh sağlığı üzerine bilgilendirici yazılar.' };

export default function Yazilar() {
  const yazilar = yaziListesi();
  return (
    <>
      <Sema sayfa={{ tur: 'sayfa', yol: '/yazilar', baslik: 'Yazılar', aciklama: metadata.description }} />
      <h1>Yazılar</h1>
      <ul>
        {yazilar.map((y) => (
          <li key={y.slug}>
            <Link href={'/yazilar/' + y.slug}>{y.baslik}</Link> · <time dateTime={y.yayin}>{tarihYazi(y.yayin)}</time>
            {y.aciklama ? <p>{y.aciklama}</p> : null}
          </li>
        ))}
      </ul>
    </>
  );
}
