<?php

namespace App\Http\Controllers;

use App\Support\PsikiyatriRehberiSiteKiti;
use Illuminate\Http\Response;

/**
 * Psikiyatri Rehberi Web Sitesi Kiti · llms.txt ve site haritası.
 * sayfalar(): sitenin herkese açık sayfaları. Yazılar veritabanındaysa onları da buraya ekleyin.
 */
class KitController extends Controller
{
    private function sayfalar(): array
    {
        $guncelleme = config('uzman.yasal.son_guncelleme');
        return [
            ['yol' => '/', 'baslik' => 'Ana Sayfa', 'aciklama' => config('uzman.kisi.aciklama'), 'guncelleme' => $guncelleme],
            ['yol' => '/hakkimda', 'baslik' => 'Hakkımda', 'aciklama' => 'Eğitim, aldığı eğitimler ve çalışma alanları.', 'guncelleme' => $guncelleme],
            ['yol' => '/calisma-alanlari', 'baslik' => 'Çalışma Alanları', 'aciklama' => '', 'guncelleme' => $guncelleme],
            ['yol' => '/yazilar', 'baslik' => 'Yazılar', 'aciklama' => '', 'guncelleme' => $guncelleme],
            ['yol' => '/iletisim', 'baslik' => 'İletişim', 'aciklama' => 'Adres, telefon ve görüşme saatleri.', 'guncelleme' => $guncelleme],
            ['yol' => '/kvkk-aydinlatma-metni', 'baslik' => 'KVKK Aydınlatma Metni', 'aciklama' => '', 'guncelleme' => $guncelleme],
            ['yol' => '/cerez-politikasi', 'baslik' => 'Çerez Politikası', 'aciklama' => '', 'guncelleme' => $guncelleme],
        ];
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
