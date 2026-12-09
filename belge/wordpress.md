# WordPress ile kurulum

Psikiyatri Rehberi Web Sitesi Kiti 1.0.2 · Ana belge: psikiyatrirehberi.com.tr/psikolog-web-sitesi-rehberi

WordPress için kit tek dosyalık bir eklentidir: "Psikiyatri Rehberi Site Kiti". Tema ya da sayfa oluşturucu fark etmez; eklenti tasarıma dokunmaz.

## Eklenti ne yapar

- Her sayfanın `<head>` bölümüne sayfa türüne uygun JSON-LD ekler (ana sayfa, Hakkımda, İletişim, yazılar, konu sayfaları, diğer sayfalar).
- Yasal altbilgiyi her sayfanın sonuna ekler ya da `[prsk_yasal tur="altbilgi"]` kısa koduyla istediğiniz yere koymanızı sağlar.
- KVKK aydınlatma metni, çerez politikası, online görüşme bilgisi ve iletişim formu notunu uzmanın bilgileriyle üretir (kısa kodlar).
- Yorumları kapatır (danışan yorumu yayımlanamaz; Tanıtım Yönetmeliği md. 5/1-e).
- Yoast SEO, Rank Math ve All in One SEO'nun şemasını kapatır; başlık, açıklama ve site haritası o eklentilerde kalır. Böylece sitede tek ve tutarlı bir şema olur.
- `/llms.txt` dosyasını sayfa ve yazılardan üretir.
- Yazı ve sayfa düzenleme ekranına "Site Kiti" kutusu ekler: sayfanın konuları (Wikidata bağlı) ve "sağlık bilgisi içeren yazı" seçeneği.
- Uzman bilgilerini kitin kurallarına göre denetler; hata varsa yönetim panelinde uyarı gösterir.

## Kurulum

1. Eklenti dosyasını indirin: psikiyatrirehberi.com.tr/psikolog-web-sitesi-rehberi/dosya?yol=wordpress/psikiyatri-rehberi-site-kiti/psikiyatri-rehberi-site-kiti.php
2. `wp-content/plugins/psikiyatri-rehberi-site-kiti/` klasörüne koyun (ya da klasörü zipleyip Eklentiler › Yeni Ekle › Eklenti Yükle ile yükleyin) ve etkinleştirin.
3. Ayarlar › Site Kiti sayfasına uzmanın `uzman` JSON'unu yapıştırın ve kaydedin. Denetim tablosunda "Hata" kalmamalı.
4. Şu sayfaları oluşturun (adresler kitin varsayılanlarıdır; farklıysa JSON'daki `sayfalar` alanına yazın):

| Sayfa | Kısa ad (slug) | İçerik |
| --- | --- | --- |
| Hakkımda | `hakkimda` | Eğitim, aldığı eğitimler, üyelikler |
| İletişim | `iletisim` | Adres, telefon, saatler, form ve `[prsk_yasal tur="form_notu"]` |
| KVKK Aydınlatma Metni | `kvkk-aydinlatma-metni` | `[prsk_yasal tur="kvkk"]` |
| Çerez Politikası | `cerez-politikasi` | `[prsk_yasal tur="cerez"]` |
| Online Görüşme | `online-gorusme` | `[prsk_yasal tur="online"]` |

5. Ayarlar › Okuma: ana sayfa olarak statik bir sayfa, yazılar sayfası olarak "Yazılar" sayfası seçin.
6. Ayarlar › Kalıcı Bağlantılar: "Yazı adı".
7. Tema altbilgisinde yasal altbilginin bir kez göründüğünü kontrol edin. Blok temalarda kendiliğinden ekleme yerine altbilgi şablon parçasına bir "Kısa kod" bloğu koyup `[prsk_yasal tur="altbilgi"]` yazabilir, ayarlardaki "kendiliğinden ekle" seçeneğini kapatabilirsiniz.

WP-CLI ile (yapay zekâ ajanları için):

```
wp plugin activate psikiyatri-rehberi-site-kiti
wp option update prsk_uzman "$(cat uzman.json)"
wp post create --post_type=page --post_status=publish --post_title='KVKK Aydınlatma Metni' --post_name=kvkk-aydinlatma-metni --post_content='[prsk_yasal tur="kvkk"]'
wp post create --post_type=page --post_status=publish --post_title='Çerez Politikası' --post_name=cerez-politikasi --post_content='[prsk_yasal tur="cerez"]'
```

## Yazılar

Her yazıda "Site Kiti" kutusundan yazının konusunu seçin; sağlıkla ilgili bilgi veren yazılarda "Sağlık bilgisi içeren yazı" kutusunu işaretleyin. Öne çıkan görsel yazının şemasına (`image`) ve sayfa görseline eklenir. Yazının değiştirilme tarihi şemada `dateModified` olur.

## Çerezler

WordPress kendi başına ziyaretçiye analitik çerez bırakmaz. Analitik eklentisi kullanılmıyorsa çerez paneli gerekmez; çerez politikası sayfası yeterlidir. Analitik kullanılacaksa, onaydan önce betikleri engelleyen bir çerez onayı aracı kullanın ve JSON'da `yasal.analitik` alanını `true` yapın.

## Eklenti kodu

Aşağıdaki kod eklentinin WordPress'e özgü bölümüdür. Dosyanın tamamı (çekirdek sınıf dahil) yukarıdaki indirme adresindedir; çekirdek, ana belgedeki JavaScript sürümüyle birebir aynı çıktıyı verir.

```php
<?php
/**
 * Plugin Name:       Psikiyatri Rehberi Site Kiti
 * Plugin URI:        https://psikiyatrirehberi.com.tr/psikolog-web-sitesi-rehberi/wordpress
 * Description:       Psikolog, klinik psikolog, psikolojik danışman ve psikiyatrist siteleri için yapılandırılmış veri (JSON-LD), yasal altbilgi, KVKK ve çerez metinleri, llms.txt. Türkiye mevzuatına göre hazırlanmıştır.
 * Version:           1.0.2
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Psikiyatri Rehberi
 * Author URI:        https://psikiyatrirehberi.com.tr
 * License:           CC BY 4.0
 * License URI:       https://creativecommons.org/licenses/by/4.0/
 * Text Domain:       psikiyatri-rehberi-site-kiti
 *
 * Kurulum: Bu dosyayı wp-content/plugins/psikiyatri-rehberi-site-kiti/ klasörüne koyun ve eklentiyi etkinleştirin.
 * Ayarlar › Site Kiti sayfasına uzman bilgilerini (kitin "uzman" JSON'u) yapıştırın.
 */

if (!defined('ABSPATH')) {
    exit;
}

define('PRSK_SURUM', '1.0.2');

/* Çekirdek sınıf PsikiyatriRehberiSiteKiti burada yer alır (tam dosya indirme adresinde). */

/** Kaydedilmiş uzman bilgileri (dizi) */
function prsk_uzman(): array
{
    $json = get_option('prsk_uzman', '');
    $v = is_string($json) && $json !== '' ? json_decode($json, true) : null;
    if (!is_array($v)) {
        return [];
    }
    if (empty($v['site']['url'])) {
        $v['site']['url'] = home_url();
    }
    return $v;
}

/** Uzman bilgisi girilmiş ve denetimde "hata" yok mu (şema yalnız bu durumda tek kaynak olabilir) */
function prsk_uzman_gecerli(): bool
{
    $uzman = prsk_uzman();
    if (!$uzman) {
        return false;
    }
    foreach (PsikiyatriRehberiSiteKiti::denetle($uzman) as $b) {
        if ($b['duzey'] === 'hata') {
            return false;
        }
    }
    return true;
}

function prsk_ayar(string $ad): bool
{
    $ayarlar = get_option('prsk_ayarlar', []);
    $varsayilan = ['seo_semasini_kapat' => true, 'yorumlari_kapat' => true, 'altbilgi_otomatik' => true, 'llms_txt' => true];
    return (bool) (is_array($ayarlar) && array_key_exists($ad, $ayarlar) ? $ayarlar[$ad] : $varsayilan[$ad]);
}

/** Sayfa yolu ayarındaki son parçayı ("/hakkimda" → "hakkimda") döndürür */
function prsk_yol_adi(array $uzman, string $sayfa): string
{
    $yollar = array_merge(PsikiyatriRehberiSiteKiti::SAYFALAR, isset($uzman['sayfalar']) && is_array($uzman['sayfalar']) ? $uzman['sayfalar'] : []);
    return trim(basename((string) wp_parse_url($yollar[$sayfa] ?? '', PHP_URL_PATH)), '/');
}

function prsk_duz_metin(string $html): string
{
    return trim(wp_strip_all_tags(html_entity_decode($html, ENT_QUOTES, 'UTF-8')));
}

/** WordPress'in o anki sayfasını kitin sayfa bilgisine çevirir */
function prsk_sayfa(array $uzman): array
{
    if (is_front_page()) {
        return ['tur' => 'anasayfa', 'baslik' => get_bloginfo('name'), 'aciklama' => get_bloginfo('description')];
    }
    if (is_singular()) {
        $p = get_queried_object();
        if (!$p instanceof WP_Post) {
            return [];
        }
        $aciklama = has_excerpt($p) ? get_the_excerpt($p) : wp_trim_words(strip_shortcodes($p->post_content), 30, '…');
        $sayfa = [
            'tur' => 'sayfa',
            'yol' => get_permalink($p),
            'baslik' => prsk_duz_metin(get_the_title($p)),
            'aciklama' => prsk_duz_metin((string) $aciklama),
            'yayin' => get_the_date('Y-m-d', $p),
            'guncelleme' => get_the_modified_date('Y-m-d', $p),
            'gorsel' => (string) get_the_post_thumbnail_url($p, 'full'),
            'konular' => array_values(array_filter(array_map('trim', explode(',', (string) get_post_meta($p->ID, '_prsk_konular', true))))),
            'saglik' => get_post_meta($p->ID, '_prsk_saglik', true) === '1',
            'ust' => [],
        ];
        if ($p->post_type === 'post') {
            $sayfa['tur'] = 'yazi';
            $yazilar = (int) get_option('page_for_posts');
            if ($yazilar) {
                $sayfa['ust'][] = ['ad' => prsk_duz_metin(get_the_title($yazilar)), 'yol' => get_permalink($yazilar)];
            }
        } elseif ($p->post_type === 'page') {
            foreach (array_reverse(get_post_ancestors($p)) as $ata) {
                $sayfa['ust'][] = ['ad' => prsk_duz_metin(get_the_title($ata)), 'yol' => get_permalink($ata)];
            }
            if ($p->post_name === prsk_yol_adi($uzman, 'hakkimda')) {
                $sayfa['tur'] = 'hakkimda';
            } elseif ($p->post_name === prsk_yol_adi($uzman, 'iletisim')) {
                $sayfa['tur'] = 'iletisim';
            } elseif ($sayfa['konular']) {
                $sayfa['tur'] = 'konu';
            }
        }
        return $sayfa;
    }
    if (is_home()) {
        $yazilar = (int) get_option('page_for_posts');
        return ['tur' => 'sayfa', 'yol' => $yazilar ? get_permalink($yazilar) : home_url('/'), 'baslik' => $yazilar ? prsk_duz_metin(get_the_title($yazilar)) : 'Yazılar'];
    }
    return [];
}

// ------------------------------------------------------------------ ön yüz

add_action('wp_head', function () {
    if (!prsk_uzman_gecerli()) {
        return;
    }
    $uzman = prsk_uzman();
    $sayfa = prsk_sayfa($uzman);
    if (!$sayfa) {
        return;
    }
    echo "\n" . PsikiyatriRehberiSiteKiti::semaEtiketi($uzman, $sayfa) . "\n";
}, 20);

add_action('wp_footer', function () {
    if (!prsk_ayar('altbilgi_otomatik')) {
        return;
    }
    $uzman = prsk_uzman();
    if ($uzman) {
        echo "\n<div class=\"prsk-yasal-altbilgi\">\n" . PsikiyatriRehberiSiteKiti::yasalMetin($uzman, 'altbilgi') . "\n</div>\n";
    }
}, 5);

/** [prsk_yasal tur="altbilgi|kvkk|cerez|online|form_notu"] */
add_shortcode('prsk_yasal', function ($ozellik) {
    $o = shortcode_atts(['tur' => 'altbilgi'], $ozellik, 'prsk_yasal');
    $uzman = prsk_uzman();
    if (!$uzman || !in_array($o['tur'], ['altbilgi', 'kvkk', 'cerez', 'online', 'form_notu'], true)) {
        return '';
    }
    return PsikiyatriRehberiSiteKiti::yasalMetin($uzman, $o['tur']);
});

// Danışan yorumu yayımlanamaz (Tanıtım Yönetmeliği md. 5/1-e, 7/1-ğ): yorumlar kapatılır
add_action('init', function () {
    if (!prsk_ayar('yorumlari_kapat')) {
        return;
    }
    add_filter('comments_open', '__return_false', 20);
    add_filter('pings_open', '__return_false', 20);
    add_filter('comments_array', '__return_empty_array', 20);
});

// Tek şema kaynağı: SEO eklentilerinin kendi şeması kapatılır (başlık, açıklama ve site haritası onlarda kalır).
// Yalnız kullanıcı ayarları kaydedip bu seçeneği açık bıraktıysa ve uzman bilgisi hatasızsa; aksi hâlde site şemasız kalırdı.
add_action('plugins_loaded', function () {
    if (!is_array(get_option('prsk_ayarlar')) || !prsk_ayar('seo_semasini_kapat') || !prsk_uzman_gecerli()) {
        return;
    }
    add_filter('wpseo_json_ld_output', '__return_false', 99);
    add_filter('rank_math/json_ld', function () {
        return [];
    }, 99);
    add_filter('aioseo_schema_disable', '__return_true', 99);
});

// /llms.txt
add_action('parse_request', function () {
    if (!prsk_ayar('llms_txt')) {
        return;
    }
    $yol = (string) wp_parse_url(isset($_SERVER['REQUEST_URI']) ? wp_unslash($_SERVER['REQUEST_URI']) : '', PHP_URL_PATH);
    $kok = (string) wp_parse_url(home_url('/'), PHP_URL_PATH);
    if ($yol !== rtrim($kok, '/') . '/llms.txt') {
        return;
    }
    $uzman = prsk_uzman();
    if (!$uzman) {
        return;
    }
    $sayfalar = [];
    foreach (get_pages(['sort_column' => 'menu_order,post_title']) as $p) {
        $sayfalar[] = ['baslik' => prsk_duz_metin(get_the_title($p)), 'yol' => get_permalink($p), 'aciklama' => has_excerpt($p) ? prsk_duz_metin(get_the_excerpt($p)) : ''];
    }
    foreach (get_posts(['numberposts' => 20]) as $p) {
        $sayfalar[] = ['baslik' => prsk_duz_metin(get_the_title($p)), 'yol' => get_permalink($p), 'aciklama' => has_excerpt($p) ? prsk_duz_metin(get_the_excerpt($p)) : ''];
    }
    header('Content-Type: text/plain; charset=utf-8');
    echo PsikiyatriRehberiSiteKiti::llmsTxt($uzman, $sayfalar); // phpcs:ignore WordPress.Security.EscapeOutput -- düz metin
    exit;
});

// ------------------------------------------------------------------ yazı ve sayfa kutusu (konular, sağlık yazısı)

add_action('add_meta_boxes', function () {
    foreach (['post', 'page'] as $tur) {
        add_meta_box('prsk_konular', 'Site Kiti', 'prsk_kutu', $tur, 'side');
    }
});

function prsk_kutu(WP_Post $p): void
{
    wp_nonce_field('prsk_kutu', 'prsk_kutu_nonce');
    $secili = array_filter(array_map('trim', explode(',', (string) get_post_meta($p->ID, '_prsk_konular', true))));
    $saglik = get_post_meta($p->ID, '_prsk_saglik', true) === '1';
    echo '<p><label><input type="checkbox" name="prsk_saglik" value="1"' . checked($saglik, true, false) . '> Sağlık bilgisi içeren yazı (MedicalWebPage)</label></p>';
    echo '<p>Sayfanın konuları:</p><div style="max-height:220px;overflow:auto">';
    $gruplar = ['durum' => 'Durumlar', 'konu' => 'Konular', 'yontem' => 'Yöntemler', 'degerlendirme' => 'Değerlendirme'];
    foreach ($gruplar as $grup => $baslik) {
        echo '<p><strong>' . esc_html($baslik) . '</strong><br>';
        foreach (PsikiyatriRehberiSiteKiti::KONULAR as $kod => $k) {
            if ($k['grup'] !== $grup) {
                continue;
            }
            echo '<label><input type="checkbox" name="prsk_konular[]" value="' . esc_attr($kod) . '"' . checked(in_array($kod, $secili, true), true, false) . '> ' . esc_html($k['ad']) . '</label><br>';
        }
        echo '</p>';
    }
    echo '</div>';
}

add_action('save_post', function ($id) {
    if (!isset($_POST['prsk_kutu_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['prsk_kutu_nonce'])), 'prsk_kutu')) {
        return;
    }
    if ((defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || !current_user_can('edit_post', $id)) {
        return;
    }
    $gelen = isset($_POST['prsk_konular']) ? array_map('sanitize_key', (array) wp_unslash($_POST['prsk_konular'])) : [];
    $gecerli = array_values(array_intersect($gelen, array_keys(PsikiyatriRehberiSiteKiti::KONULAR)));
    update_post_meta($id, '_prsk_konular', implode(',', $gecerli));
    update_post_meta($id, '_prsk_saglik', isset($_POST['prsk_saglik']) ? '1' : '0');
});

// ------------------------------------------------------------------ ayar sayfası

add_action('admin_menu', function () {
    add_options_page('Site Kiti', 'Site Kiti', 'manage_options', 'prsk', 'prsk_ayar_sayfasi');
});

add_action('admin_post_prsk_kaydet', function () {
    if (!current_user_can('manage_options')) {
        wp_die('Yetkiniz yok.');
    }
    check_admin_referer('prsk_kaydet');
    $json = isset($_POST['prsk_uzman']) ? trim((string) wp_unslash($_POST['prsk_uzman'])) : '';
    $hata = '';
    if ($json !== '') {
        $v = json_decode($json, true);
        if (!is_array($v)) {
            $hata = 'json';
        } else {
            update_option('prsk_uzman', wp_json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT));
        }
    } else {
        update_option('prsk_uzman', '');
    }
    $ayarlar = [];
    foreach (['seo_semasini_kapat', 'yorumlari_kapat', 'altbilgi_otomatik', 'llms_txt'] as $ad) {
        $ayarlar[$ad] = !empty($_POST['prsk_' . $ad]);
    }
    update_option('prsk_ayarlar', $ayarlar);
    wp_safe_redirect(add_query_arg(['page' => 'prsk', 'prsk' => $hata ?: 'tamam'], admin_url('options-general.php')));
    exit;
});

function prsk_ayar_sayfasi(): void
{
    if (!current_user_can('manage_options')) {
        return;
    }
    $uzman = prsk_uzman();
    $durum = isset($_GET['prsk']) ? sanitize_key(wp_unslash($_GET['prsk'])) : '';
    echo '<div class="wrap"><h1>Psikiyatri Rehberi Site Kiti</h1>';
    if ($durum === 'tamam') {
        echo '<div class="notice notice-success"><p>Kaydedildi.</p></div>';
    } elseif ($durum === 'json') {
        echo '<div class="notice notice-error"><p>Yapıştırılan metin geçerli JSON değil; kaydedilmedi.</p></div>';
    }
    echo '<p>Uzman bilgilerini kitin <code>uzman</code> biçiminde yapıştırın. Bilgileri hazırlamak için: <code>https://psikiyatrirehberi.com.tr/psikolog-web-sitesi-rehberi#olusturucu</code></p>';
    echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '">';
    wp_nonce_field('prsk_kaydet');
    echo '<input type="hidden" name="action" value="prsk_kaydet">';
    echo '<p><textarea name="prsk_uzman" rows="18" class="large-text code">' . esc_textarea((string) get_option('prsk_uzman', '')) . '</textarea></p>';
    $etiketler = [
        'seo_semasini_kapat' => 'Yoast SEO, Rank Math ve All in One SEO şemasını kapat (tek şema kaynağı bu eklenti olur; yalnız uzman bilgisi hatasızken uygulanır)',
        'yorumlari_kapat' => 'Yorumları kapat (danışan yorumu yayımlanamaz)',
        'altbilgi_otomatik' => 'Yasal altbilgiyi her sayfanın sonuna kendiliğinden ekle (kapalıysa [prsk_yasal tur="altbilgi"] kısa kodunu temanın altbilgisine koyun)',
        'llms_txt' => '/llms.txt dosyasını yayımla',
    ];
    foreach ($etiketler as $ad => $etiket) {
        echo '<p><label><input type="checkbox" name="prsk_' . esc_attr($ad) . '" value="1"' . checked(prsk_ayar($ad), true, false) . '> ' . esc_html($etiket) . '</label></p>';
    }
    submit_button('Kaydet');
    echo '</form>';

    if ($uzman) {
        $bulgular = PsikiyatriRehberiSiteKiti::denetle($uzman);
        echo '<h2>Denetim</h2>';
        if (!$bulgular) {
            echo '<p>Sorun bulunmadı.</p>';
        } else {
            echo '<table class="widefat striped"><thead><tr><th>Düzey</th><th>Alan</th><th>Açıklama</th></tr></thead><tbody>';
            foreach ($bulgular as $b) {
                echo '<tr><td>' . esc_html($b['duzey'] === 'hata' ? 'Hata' : 'Uyarı') . '</td><td><code>' . esc_html($b['alan']) . '</code></td><td>' . esc_html($b['mesaj']) . '</td></tr>';
            }
            echo '</tbody></table>';
        }
        echo '<h2>Kısa kodlar</h2><p><code>[prsk_yasal tur="kvkk"]</code> KVKK aydınlatma metni · <code>[prsk_yasal tur="cerez"]</code> çerez politikası · <code>[prsk_yasal tur="online"]</code> online görüşme bilgisi · <code>[prsk_yasal tur="form_notu"]</code> iletişim formu notu · <code>[prsk_yasal tur="altbilgi"]</code> yasal altbilgi</p>';
        echo '<h2>Ana sayfa şeması (önizleme)</h2><pre style="max-height:420px;overflow:auto;background:#fff;padding:12px">' . esc_html(PsikiyatriRehberiSiteKiti::jsonLd(PsikiyatriRehberiSiteKiti::semaOlustur($uzman, ['tur' => 'anasayfa', 'baslik' => get_bloginfo('name')]))) . '</pre>';
    }
    echo '</div>';
}

add_action('admin_notices', function () {
    if (!current_user_can('manage_options')) {
        return;
    }
    $uzman = prsk_uzman();
    $adres = esc_url(admin_url('options-general.php?page=prsk'));
    if (!$uzman) {
        echo '<div class="notice notice-warning"><p>Site Kiti: uzman bilgileri henüz girilmedi. <a href="' . $adres . '">Ayarlar › Site Kiti</a></p></div>';
        return;
    }
    $hatalar = array_filter(PsikiyatriRehberiSiteKiti::denetle($uzman), function ($b) {
        return $b['duzey'] === 'hata';
    });
    if ($hatalar) {
        echo '<div class="notice notice-error"><p>Site Kiti: ' . count($hatalar) . ' hata var; site yayına alınmadan düzeltilmeli. Hatalar giderilene kadar SEO eklentisinin şeması kapatılmaz ve kitin şeması da basılmaz. <a href="' . $adres . '">Ayrıntılar</a></p></div>';
    }
});
```
