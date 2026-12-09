// Psikiyatri Rehberi Web Sitesi Kiti · yasal blok (altbilgi | kvkk | cerez | online | form_notu).
// HTML çekirdekte kaçışlanarak üretilir; stil sitenin kendisine aittir.
import { yasalMetin } from '@/lib/psikiyatri-rehberi-site-kiti';
import uzman from '@/data/uzman.json';

export default function YasalMetin({ tur, className }) {
  return <div className={className} dangerouslySetInnerHTML={{ __html: yasalMetin(uzman, tur) }} />;
}
