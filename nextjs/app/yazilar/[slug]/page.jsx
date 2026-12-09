// Tekil yazı sayfası. Yazılar data/yazilar.js'ten okunur (liste sayfası ve site haritasıyla aynı kaynak).
import { notFound } from 'next/navigation';
import Link from 'next/link';
import Sema from '@/components/Sema';
import uzman from '@/data/uzman.json';
import { tarihYazi } from '@/lib/psikiyatri-rehberi-site-kiti';
import { YAZILAR } from '@/data/yazilar';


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
