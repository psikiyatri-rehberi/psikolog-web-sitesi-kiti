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
