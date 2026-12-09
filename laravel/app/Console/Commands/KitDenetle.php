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
