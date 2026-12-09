import Sema from '@/components/Sema';
import YasalMetin from '@/components/YasalMetin';
import uzman from '@/data/uzman.json';
import { telefon } from '@/lib/psikiyatri-rehberi-site-kiti';

export const metadata = { title: 'İletişim', description: 'Adres, telefon ve görüşme saatleri.' };

// Formu kendi gönderim altyapınıza bağlayın (Server Action ya da API rotası). Sağlık bilgisi istemeyin.
export default function Iletisim() {
  const { hizmet } = uzman;
  return (
    <>
      <Sema sayfa={{ tur: 'iletisim', yol: '/iletisim', baslik: 'İletişim', aciklama: metadata.description }} />
      <h1>İletişim</h1>
      {hizmet.adres ? <p>{hizmet.adres.sokak}, {hizmet.adres.posta_kodu} {hizmet.adres.ilce}/{hizmet.adres.il}</p> : null}
      {hizmet.telefon ? <p>Telefon: <a href={'tel:' + telefon(hizmet.telefon)}>{hizmet.telefon}</a></p> : null}
      {hizmet.eposta ? <p>E-posta: <a href={'mailto:' + hizmet.eposta}>{hizmet.eposta}</a></p> : null}
      <form method="post" action="/api/iletisim">
        <p><label htmlFor="ad">Ad soyad</label><br /><input id="ad" name="ad" autoComplete="name" required /></p>
        <p><label htmlFor="telefon">Telefon</label><br /><input id="telefon" name="telefon" type="tel" autoComplete="tel" required /></p>
        <p><label htmlFor="eposta">E-posta</label><br /><input id="eposta" name="eposta" type="email" autoComplete="email" /></p>
        <p><label htmlFor="mesaj">Mesajınız</label><br /><textarea id="mesaj" name="mesaj" rows={4} maxLength={500} /></p>
        <p hidden><label>Bu alanı boş bırakın <input name="web_sitesi" tabIndex={-1} autoComplete="off" /></label></p>
        <YasalMetin tur="form_notu" />
        <p><button type="submit">Gönder</button></p>
      </form>
    </>
  );
}
