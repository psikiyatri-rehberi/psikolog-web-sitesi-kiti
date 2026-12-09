import Sema from '@/components/Sema';
import YasalMetin from '@/components/YasalMetin';

export const metadata = { title: 'KVKK Aydınlatma Metni' };

export default function Sayfa() {
  return (
    <>
      <Sema sayfa={{ tur: 'sayfa', yol: '/kvkk-aydinlatma-metni', baslik: 'KVKK Aydınlatma Metni' }} />
      <h1>KVKK Aydınlatma Metni</h1>
      <YasalMetin tur="kvkk" />
    </>
  );
}
