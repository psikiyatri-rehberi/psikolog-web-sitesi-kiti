# Laravel ile kurulum

Psikiyatri Rehberi Web Sitesi Kiti 1.0.1 · Ana belge: psikiyatrirehberi.com.tr/psikolog-web-sitesi-rehberi

Laravel 10 ve üstü için. Kit; uzman bilgilerini tek bir JSON dosyasında tutar, çekirdek sınıfla JSON-LD ve yasal metinleri üretir, Blade parçalarıyla sayfalara koyar.

## Dosyalar

```
config/uzman.php                              resources/data/uzman.json dosyasını okur
resources/data/uzman.json                     Uzman bilgileri (kitin "uzman" biçimi)
app/Support/PsikiyatriRehberiSiteKiti.php     Çekirdek (JSON-LD, yasal metin, llms.txt, denetim)
resources/views/kit/sema.blade.php            Sayfanın JSON-LD bloğu
resources/views/kit/yasal.blade.php           Yasal blok
resources/views/kit/yasal-sayfa.blade.php     KVKK, çerez ve online görüşme sayfaları
resources/views/layouts/site.blade.php        Örnek düzen (stilsiz)
routes/kit.php                                Yasal sayfalar, llms.txt, sitemap.xml
app/Http/Controllers/KitController.php        llms.txt ve site haritası
app/Console/Commands/KitDenetle.php           php artisan kit:denetle
```

## Adımlar

1. Dosyaları projenin aynı yollarına kopyalayın.
2. `resources/data/uzman.json` dosyasını uzmanın bilgileriyle doldurun.
3. `routes/web.php` dosyasının sonuna `require base_path('routes/kit.php');` ekleyin.
4. `php artisan kit:denetle` çalıştırın; "Hata" kalmayana kadar bilgileri düzeltin.
5. Sayfa görünümlerinizde düzeni kullanın ve her sayfaya kendi `sayfa` bilgisini verin:

```blade
@extends('layouts.site', [
    'baslik' => 'Panik atak sırasında bedende ne olur – ' . config('uzman.site.ad'),
    'aciklama' => 'Panik atağın bedensel belirtileri ve nedenleri.',
    'sayfa' => [
        'tur' => 'yazi',
        'yol' => '/yazilar/panik-atakta-ne-olur',
        'baslik' => 'Panik atak sırasında bedende ne olur',
        'yayin' => '2026-11-20',
        'guncelleme' => '2026-12-02',
        'konular' => ['panik-bozukluk'],
        'saglik' => true,
        'ust' => [['ad' => 'Yazılar', 'yol' => '/yazilar']],
    ],
])
```

6. Yazılar veritabanındaysa `KitController::sayfalar()` içine onları da ekleyin (llms.txt ve site haritası için).
7. Yapılandırma önbelleği kullanıyorsanız bilgi değiştikçe `php artisan config:cache`.

## Kod

`config/uzman.php`:

```php
<?php
// Psikiyatri Rehberi Web Sitesi Kiti · uzman bilgileri.
// Bilgiler resources/data/uzman.json dosyasındadır (kitin "uzman" biçimi); bütün platformlarda aynı dosya kullanılır.
// Değişiklikten sonra config önbelleği kullanılıyorsa: php artisan config:cache

$dosya = resource_path('data/uzman.json');

return is_file($dosya) ? (json_decode((string) file_get_contents($dosya), true) ?: []) : [];
```

`resources/views/layouts/site.blade.php`:

```blade
<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $baslik }}</title>
    <meta name="description" content="{{ $aciklama ?? '' }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="{{ ($sayfa['tur'] ?? '') === 'yazi' ? 'article' : 'website' }}">
    <meta property="og:title" content="{{ $baslik }}">
    <meta property="og:description" content="{{ $aciklama ?? '' }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:locale" content="tr_TR">
    @include('kit.sema', ['sayfa' => $sayfa])
    {{-- Tasarım (CSS) sitenin kendisine aittir; kit stil vermez. --}}
</head>
<body>
<header>
    <a href="/">{{ config('uzman.site.ad') }}</a>
    <nav aria-label="Ana menü">
        <a href="/">Ana Sayfa</a>
        <a href="/hakkimda">Hakkımda</a>
        <a href="/calisma-alanlari">Çalışma Alanları</a>
        <a href="/yazilar">Yazılar</a>
        <a href="/iletisim">İletişim</a>
    </nav>
</header>
<main>
    @yield('icerik')
</main>
<footer>
    <div class="yasal-altbilgi">
        @include('kit.yasal', ['tur' => 'altbilgi'])
    </div>
</footer>
</body>
</html>
```

`resources/views/kit/sema.blade.php`:

```blade
{{-- Psikiyatri Rehberi Web Sitesi Kiti · sayfanın JSON-LD bloğu.
     Kullanım: @include('kit.sema', ['sayfa' => ['tur' => 'yazi', 'yol' => '/yazilar/ornek', 'baslik' => '…']])
     tur: anasayfa | hakkimda | iletisim | yazi | konu | sayfa --}}
{!! \App\Support\PsikiyatriRehberiSiteKiti::semaEtiketi(config('uzman'), $sayfa ?? ['tur' => 'sayfa', 'yol' => '/' . request()->path(), 'baslik' => $baslik ?? '']) !!}
```

`resources/views/kit/yasal.blade.php`:

```blade
{{-- Psikiyatri Rehberi Web Sitesi Kiti · yasal blok. tur: altbilgi | kvkk | cerez | online | form_notu
     Kullanım: @include('kit.yasal', ['tur' => 'altbilgi']) --}}
{!! \App\Support\PsikiyatriRehberiSiteKiti::yasalMetin(config('uzman'), $tur ?? 'altbilgi') !!}
```

`resources/views/kit/yasal-sayfa.blade.php`:

```blade
{{-- KVKK, çerez ve online görüşme sayfaları (routes/kit.php) --}}
@extends('layouts.site', ['baslik' => $baslik . ' – ' . config('uzman.site.ad'), 'aciklama' => $aciklama, 'sayfa' => ['tur' => 'sayfa', 'yol' => '/' . request()->path(), 'baslik' => $baslik, 'aciklama' => $aciklama]])

@section('icerik')
    <h1>{{ $baslik }}</h1>
    @include('kit.yasal', ['tur' => $tur])
@endsection
```

`routes/kit.php`:

```php
<?php
// Psikiyatri Rehberi Web Sitesi Kiti · yasal sayfalar, llms.txt ve site haritası.
// routes/web.php dosyasının sonuna ekleyin:  require base_path('routes/kit.php');

use App\Http\Controllers\KitController;
use Illuminate\Support\Facades\Route;

Route::view('/kvkk-aydinlatma-metni', 'kit.yasal-sayfa', ['tur' => 'kvkk', 'baslik' => 'KVKK Aydınlatma Metni', 'aciklama' => 'Kişisel verilerin işlenmesine ilişkin aydınlatma metni.']);
Route::view('/cerez-politikasi', 'kit.yasal-sayfa', ['tur' => 'cerez', 'baslik' => 'Çerez Politikası', 'aciklama' => 'Sitede kullanılan çerezler.']);
Route::view('/online-gorusme', 'kit.yasal-sayfa', ['tur' => 'online', 'baslik' => 'Online Görüşme', 'aciklama' => 'Online görüşmenin nasıl yapıldığı.']);
Route::get('/llms.txt', [KitController::class, 'llms']);
Route::get('/sitemap.xml', [KitController::class, 'siteHaritasi']);
```

`app/Http/Controllers/KitController.php`:

```php
<?php

namespace App\Http\Controllers;

use App\Support\PsikiyatriRehberiSiteKiti;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Psikiyatri Rehberi Web Sitesi Kiti · llms.txt ve site haritası.
 * sayfalar(): sitenin herkese açık sayfaları. Yazılar veritabanındaysa onları da buraya ekleyin.
 * Rotası olmayan adres (ör. sitede henüz /yazilar yoksa) site haritasına ve llms.txt'ye yazılmaz.
 */
class KitController extends Controller
{
    private function sayfalar(): array
    {
        $guncelleme = config('uzman.yasal.son_guncelleme');
        $sayfalar = [
            ['yol' => '/', 'baslik' => 'Ana Sayfa', 'aciklama' => config('uzman.kisi.aciklama'), 'guncelleme' => $guncelleme],
            ['yol' => '/hakkimda', 'baslik' => 'Hakkımda', 'aciklama' => 'Eğitim, aldığı eğitimler ve çalışma alanları.', 'guncelleme' => $guncelleme],
            ['yol' => '/calisma-alanlari', 'baslik' => 'Çalışma Alanları', 'aciklama' => '', 'guncelleme' => $guncelleme],
            ['yol' => '/yazilar', 'baslik' => 'Yazılar', 'aciklama' => '', 'guncelleme' => $guncelleme],
            ['yol' => '/iletisim', 'baslik' => 'İletişim', 'aciklama' => 'Adres, telefon ve görüşme saatleri.', 'guncelleme' => $guncelleme],
            ['yol' => '/online-gorusme', 'baslik' => 'Online Görüşme', 'aciklama' => '', 'guncelleme' => $guncelleme],
            ['yol' => '/kvkk-aydinlatma-metni', 'baslik' => 'KVKK Aydınlatma Metni', 'aciklama' => '', 'guncelleme' => $guncelleme],
            ['yol' => '/cerez-politikasi', 'baslik' => 'Çerez Politikası', 'aciklama' => '', 'guncelleme' => $guncelleme],
        ];
        return array_values(array_filter($sayfalar, function ($s) {
            return $this->rotaVar($s['yol']);
        }));
    }

    private function rotaVar(string $yol): bool
    {
        try {
            app('router')->getRoutes()->match(Request::create($yol, 'GET'));
            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function llms(): Response
    {
        return response(PsikiyatriRehberiSiteKiti::llmsTxt(config('uzman'), $this->sayfalar()), 200)
            ->header('Content-Type', 'text/plain; charset=utf-8');
    }

    public function siteHaritasi(): Response
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($this->sayfalar() as $s) {
            $xml .= '  <url><loc>' . e(url($s['yol'])) . '</loc>' . (!empty($s['guncelleme']) ? '<lastmod>' . e($s['guncelleme']) . '</lastmod>' : '') . "</url>\n";
        }
        $xml .= '</urlset>' . "\n";
        return response($xml, 200)->header('Content-Type', 'application/xml; charset=utf-8');
    }
}
```

`app/Console/Commands/KitDenetle.php`:

```php
<?php

namespace App\Console\Commands;

use App\Support\PsikiyatriRehberiSiteKiti;
use Illuminate\Console\Command;

/** php artisan kit:denetle — uzman bilgilerini kitin kurallarına göre denetler; hata varsa 1 döner. */
class KitDenetle extends Command
{
    protected $signature = 'kit:denetle';

    protected $description = 'Psikiyatri Rehberi Web Sitesi Kiti: uzman bilgilerini denetler';

    public function handle(): int
    {
        $bulgular = PsikiyatriRehberiSiteKiti::denetle(config('uzman'));
        if (!$bulgular) {
            $this->info('Sorun bulunmadı.');
            return self::SUCCESS;
        }
        $this->table(['Düzey', 'Alan', 'Açıklama'], array_map(function ($b) {
            return [$b['duzey'] === 'hata' ? 'Hata' : 'Uyarı', $b['alan'], $b['mesaj']];
        }, $bulgular));
        $hata = count(array_filter($bulgular, function ($b) {
            return $b['duzey'] === 'hata';
        }));
        return $hata ? self::FAILURE : self::SUCCESS;
    }
}
```

Çekirdek sınıf (`app/Support/PsikiyatriRehberiSiteKiti.php`) uzun olduğu için burada yok: psikiyatrirehberi.com.tr/psikolog-web-sitesi-rehberi/dosya?yol=laravel/app/Support/PsikiyatriRehberiSiteKiti.php
