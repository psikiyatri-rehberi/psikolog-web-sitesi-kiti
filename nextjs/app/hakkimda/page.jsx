import Sema from '@/components/Sema';
import uzman from '@/data/uzman.json';
import { DERECELER } from '@/lib/psikiyatri-rehberi-site-kiti';

export const metadata = { title: 'Hakkımda', description: 'Eğitim, aldığı eğitimler ve çalışma alanları.' };

export default function Hakkimda() {
  const { kisi } = uzman;
  const pr = kisi.psikiyatri_rehberi?.profil;
  return (
    <>
      <Sema sayfa={{ tur: 'hakkimda', yol: '/hakkimda', baslik: 'Hakkımda', aciklama: metadata.description }} />
      <h1>{kisi.unvan} {kisi.ad_soyad}</h1>
      <h2>Eğitim</h2>
      <ul>
        {(kisi.egitim || []).map((e) => (
          <li key={e.bolum + e.yil}>{e.kurum}, {e.bolum} ({DERECELER[e.derece] || e.derece}), {e.yil}</li>
        ))}
      </ul>
      {kisi.sertifikalar?.length ? (
        <>
          <h2>Aldığı eğitimler</h2>
          <ul>{kisi.sertifikalar.map((s) => <li key={s.ad}>{s.ad}{s.veren ? ', ' + s.veren : ''}{s.yil ? ', ' + s.yil : ''}</li>)}</ul>
        </>
      ) : null}
      {pr ? <p><a href={pr}>Psikiyatri Rehberi profilim</a></p> : null}
    </>
  );
}
