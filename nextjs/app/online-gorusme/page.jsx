import Sema from '@/components/Sema';
import YasalMetin from '@/components/YasalMetin';

export const metadata = { title: 'Online Görüşme' };

export default function Sayfa() {
  return (
    <>
      <Sema sayfa={{ tur: 'sayfa', yol: '/online-gorusme', baslik: 'Online Görüşme' }} />
      <h1>Online Görüşme</h1>
      <YasalMetin tur="online" />
    </>
  );
}
