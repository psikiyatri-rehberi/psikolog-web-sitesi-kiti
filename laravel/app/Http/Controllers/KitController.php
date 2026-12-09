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
