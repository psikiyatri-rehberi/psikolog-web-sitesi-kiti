import Sema from '@/components/Sema';
import YasalMetin from '@/components/YasalMetin';

export const metadata = { title: 'Çerez Politikası' };

export default function Sayfa() {
  return (
    <>
      <Sema sayfa={{ tur: 'sayfa', yol: '/cerez-politikasi', baslik: 'Çerez Politikası' }} />
      <h1>Çerez Politikası</h1>
      <YasalMetin tur="cerez" />
    </>
  );
}
