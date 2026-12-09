{{-- Psikiyatri Rehberi Web Sitesi Kiti · yasal blok. tur: altbilgi | kvkk | cerez | online | form_notu
     Kullanım: @include('kit.yasal', ['tur' => 'altbilgi']) --}}
{!! \App\Support\PsikiyatriRehberiSiteKiti::yasalMetin(config('uzman'), $tur ?? 'altbilgi') !!}
