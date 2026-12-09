{{-- Psikiyatri Rehberi Web Sitesi Kiti · sayfanın JSON-LD bloğu.
     Kullanım: @include('kit.sema', ['sayfa' => ['tur' => 'yazi', 'yol' => '/yazilar/ornek', 'baslik' => '…']])
     tur: anasayfa | hakkimda | iletisim | yazi | konu | sayfa --}}
{!! \App\Support\PsikiyatriRehberiSiteKiti::semaEtiketi(config('uzman'), $sayfa ?? ['tur' => 'sayfa', 'yol' => '/' . request()->path(), 'baslik' => $baslik ?? '']) !!}
