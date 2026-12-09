<?php
/**
 * Plugin Name:       Psikiyatri Rehberi Site Kiti
 * Plugin URI:        https://psikiyatrirehberi.com.tr/psikolog-web-sitesi-rehberi/wordpress
 * Description:       Psikolog, klinik psikolog, psikolojik danışman ve psikiyatrist siteleri için yapılandırılmış veri (JSON-LD), yasal altbilgi, KVKK ve çerez metinleri, llms.txt. Türkiye mevzuatına göre hazırlanmıştır.
 * Version:           1.0.1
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

define('PRSK_SURUM', '1.0.1');

/*! Psikiyatri Rehberi Web Sitesi Kiti · şema çekirdeği (PHP 7.4+)
 *  Sürüm ve belgeler: https://psikiyatrirehberi.com.tr/psikolog-web-sitesi-rehberi
 *  Lisans: CC BY 4.0 (https://creativecommons.org/licenses/by/4.0/deed.tr). Atıf koşulu belgelerde.
 *  Aynı girdiden JavaScript çekirdeğiyle (psikiyatri-rehberi-site-kiti.js) birebir aynı JSON-LD'yi üretir.
 *  Bağımlılık yok; WordPress, Laravel ve düz PHP'de çalışır. */

if (!class_exists('PsikiyatriRehberiSiteKiti')) {

class PsikiyatriRehberiSiteKiti
{
    const KIT = [
        'ad' => 'Psikiyatri Rehberi Web Sitesi Kiti',
        'surum' => '1.0.1',
        'url' => 'https://psikiyatrirehberi.com.tr/psikolog-web-sitesi-rehberi',
        'lisans' => 'https://creativecommons.org/licenses/by/4.0/',
    ];

    // VERI-BASLA (araclar/derle.py veri/*.json dosyalarından doldurur; elle değiştirmeyin)
    const MESLEKLER = [
        'psikolog' => [
            'ad' => 'Psikolog',
            'unvanlar' => ['Psk.'],
            'sart' => 'Psikoloji lisans diploması.',
            'saglik_meslegi' => true,
            'isletme_tipi' => 'MedicalBusiness',
            'isco' => '2634',
            'isco_ad' => 'Psychologists',
            'alan' => 'psikoloji',
            'tibbi_brans' => null,
        ],
        'uzman_psikolog' => [
            'ad' => 'Uzman Psikolog',
            'unvanlar' => ['Uzm. Psk.'],
            'sart' => 'Psikoloji lisansı üzerine psikoloji alanında yüksek lisans.',
            'saglik_meslegi' => true,
            'isletme_tipi' => 'MedicalBusiness',
            'isco' => '2634',
            'isco_ad' => 'Psychologists',
            'alan' => 'psikoloji',
            'tibbi_brans' => null,
        ],
        'klinik_psikolog' => [
            'ad' => 'Klinik Psikolog',
            'unvanlar' => ['Uzm. Kl. Psk.', 'Kl. Psk.'],
            'sart' => '1219 sayılı Kanun ek madde 13(a): psikoloji ya da psikolojik danışma ve rehberlik lisansı üzerine klinik psikoloji yüksek lisansı; ya da başka bir lisans üzerine psikoloji veya klinik psikoloji yüksek lisansına ek olarak klinik psikoloji doktorası.',
            'saglik_meslegi' => true,
            'isletme_tipi' => 'MedicalBusiness',
            'isco' => '2634',
            'isco_ad' => 'Psychologists',
            'alan' => 'klinik-psikoloji',
            'tibbi_brans' => null,
        ],
        'psikolojik_danisman' => [
            'ad' => 'Psikolojik Danışman',
            'unvanlar' => ['Psk. Dan.'],
            'sart' => 'Psikolojik danışma ve rehberlik (PDR) lisans diploması. 1219 sayılı Kanun\'da sağlık meslek mensubu olarak sayılmaz; psikolog unvanı kullanılamaz.',
            'saglik_meslegi' => false,
            'isletme_tipi' => 'LocalBusiness',
            'isco' => '2635',
            'isco_ad' => 'Social work and counselling professionals',
            'alan' => 'psikolojik-danismanlik',
            'tibbi_brans' => null,
        ],
        'psikiyatrist' => [
            'ad' => 'Psikiyatrist',
            'tam_ad' => 'Ruh Sağlığı ve Hastalıkları Uzmanı',
            'unvanlar' => ['Uzm. Dr.', 'Doç. Dr.', 'Prof. Dr.'],
            'sart' => 'Tıp fakültesi diploması ve Ruh Sağlığı ve Hastalıkları alanında tıpta uzmanlık belgesi.',
            'saglik_meslegi' => true,
            'isletme_tipi' => 'IndividualPhysician',
            'isco' => '2212',
            'isco_ad' => 'Specialist medical practitioners',
            'alan' => 'psikiyatri',
            'tibbi_brans' => 'https://schema.org/Psychiatric',
        ],
        'cocuk_psikiyatristi' => [
            'ad' => 'Çocuk ve Ergen Psikiyatristi',
            'tam_ad' => 'Çocuk ve Ergen Ruh Sağlığı ve Hastalıkları Uzmanı',
            'unvanlar' => ['Uzm. Dr.', 'Doç. Dr.', 'Prof. Dr.'],
            'sart' => 'Tıp fakültesi diploması ve Çocuk ve Ergen Ruh Sağlığı ve Hastalıkları alanında tıpta uzmanlık belgesi.',
            'saglik_meslegi' => true,
            'isletme_tipi' => 'IndividualPhysician',
            'isco' => '2212',
            'isco_ad' => 'Specialist medical practitioners',
            'alan' => 'cocuk-ergen-psikiyatrisi',
            'tibbi_brans' => 'https://schema.org/Psychiatric',
        ],
    ];
    const KONULAR = [
        'psikoloji' => [
            'ad' => 'Psikoloji',
            'en' => 'Psychology',
            'grup' => 'alan',
            'tip' => 'Thing',
            'wikidata' => 'Q9418',
            'icd10' => null,
        ],
        'klinik-psikoloji' => [
            'ad' => 'Klinik psikoloji',
            'en' => 'Clinical psychology',
            'grup' => 'alan',
            'tip' => 'Thing',
            'wikidata' => 'Q199906',
            'icd10' => null,
        ],
        'psikolojik-danismanlik' => [
            'ad' => 'Psikolojik danışmanlık',
            'en' => 'Counseling psychology',
            'grup' => 'alan',
            'tip' => 'Thing',
            'wikidata' => 'Q12166572',
            'icd10' => null,
        ],
        'psikiyatri' => [
            'ad' => 'Psikiyatri',
            'en' => 'Psychiatry',
            'grup' => 'alan',
            'tip' => 'Thing',
            'wikidata' => 'Q7867',
            'icd10' => null,
        ],
        'cocuk-ergen-psikiyatrisi' => [
            'ad' => 'Çocuk ve ergen psikiyatrisi',
            'en' => 'Child and adolescent psychiatry',
            'grup' => 'alan',
            'tip' => 'Thing',
            'wikidata' => 'Q1741745',
            'icd10' => null,
        ],
        'depresyon' => [
            'ad' => 'Depresyon',
            'en' => 'Major depressive disorder',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q42844',
            'icd10' => null,
        ],
        'anksiyete-bozukluklari' => [
            'ad' => 'Anksiyete bozuklukları',
            'en' => 'Anxiety disorder',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q544006',
            'icd10' => null,
        ],
        'yaygin-anksiyete' => [
            'ad' => 'Yaygın anksiyete bozukluğu',
            'en' => 'Generalized anxiety disorder',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q845224',
            'icd10' => null,
        ],
        'panik-bozukluk' => [
            'ad' => 'Panik bozukluk',
            'en' => 'Panic disorder',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q741713',
            'icd10' => 'F41.0',
        ],
        'sosyal-anksiyete' => [
            'ad' => 'Sosyal anksiyete bozukluğu',
            'en' => 'Social anxiety disorder',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q281928',
            'icd10' => 'F40.1',
        ],
        'agorafobi' => [
            'ad' => 'Agorafobi',
            'en' => 'Agoraphobia',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q174589',
            'icd10' => 'F40.0',
        ],
        'ozgul-fobi' => [
            'ad' => 'Özgül fobiler',
            'en' => 'Specific phobia',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q2015728',
            'icd10' => null,
        ],
        'okb' => [
            'ad' => 'Obsesif kompulsif bozukluk',
            'en' => 'Obsessive-compulsive disorder',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q178190',
            'icd10' => 'F42',
        ],
        'tssb' => [
            'ad' => 'Travma sonrası stres bozukluğu',
            'en' => 'Post-traumatic stress disorder',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q202387',
            'icd10' => 'F43.1',
        ],
        'uyum-bozuklugu' => [
            'ad' => 'Uyum bozukluğu',
            'en' => 'Adjustment disorder',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q317158',
            'icd10' => 'F43.2',
        ],
        'dehb' => [
            'ad' => 'Dikkat eksikliği ve hiperaktivite bozukluğu',
            'en' => 'Attention deficit hyperactivity disorder',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q181923',
            'icd10' => 'F90.0',
        ],
        'otizm' => [
            'ad' => 'Otizm spektrum bozukluğu',
            'en' => 'Autism spectrum disorder',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q1436063',
            'icd10' => null,
        ],
        'ogrenme-guclugu' => [
            'ad' => 'Özgül öğrenme güçlüğü',
            'en' => 'Learning disability',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q860740',
            'icd10' => null,
        ],
        'bipolar' => [
            'ad' => 'Bipolar bozukluk',
            'en' => 'Bipolar disorder',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q131755',
            'icd10' => 'F31',
        ],
        'sizofreni' => [
            'ad' => 'Şizofreni',
            'en' => 'Schizophrenia',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q41112',
            'icd10' => 'F20',
        ],
        'psikoz' => [
            'ad' => 'Psikoz',
            'en' => 'Psychosis',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q170082',
            'icd10' => null,
        ],
        'kisilik-bozukluklari' => [
            'ad' => 'Kişilik bozuklukları',
            'en' => 'Personality disorder',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q270673',
            'icd10' => 'F60',
        ],
        'sinirda-kisilik' => [
            'ad' => 'Sınırda (borderline) kişilik bozukluğu',
            'en' => 'Borderline personality disorder',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q208166',
            'icd10' => 'F60.3',
        ],
        'yeme-bozukluklari' => [
            'ad' => 'Yeme bozuklukları',
            'en' => 'Eating disorder',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q373822',
            'icd10' => 'F50',
        ],
        'anoreksiya' => [
            'ad' => 'Anoreksiya nervoza',
            'en' => 'Anorexia nervosa',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q131749',
            'icd10' => 'F50.0',
        ],
        'bulimiya' => [
            'ad' => 'Bulimiya nervoza',
            'en' => 'Bulimia nervosa',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q64513386',
            'icd10' => 'F50.2',
        ],
        'uykusuzluk' => [
            'ad' => 'Uykusuzluk (insomnia)',
            'en' => 'Insomnia',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q1869874',
            'icd10' => 'F51.0',
        ],
        'uyku-bozukluklari' => [
            'ad' => 'Uyku bozuklukları',
            'en' => 'Sleep disorder',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q177190',
            'icd10' => null,
        ],
        'madde-bagimliligi' => [
            'ad' => 'Madde bağımlılığı',
            'en' => 'Substance dependence',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q3378593',
            'icd10' => null,
        ],
        'alkol-bagimliligi' => [
            'ad' => 'Alkol bağımlılığı',
            'en' => 'Alcohol dependence',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q4713263',
            'icd10' => 'F10.2',
        ],
        'nikotin-bagimliligi' => [
            'ad' => 'Sigara (nikotin) bağımlılığı',
            'en' => 'Nicotine dependence',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q18553444',
            'icd10' => null,
        ],
        'kumar-bagimliligi' => [
            'ad' => 'Kumar bağımlılığı',
            'en' => 'Problem gambling',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q748309',
            'icd10' => 'F63.0',
        ],
        'internet-bagimliligi' => [
            'ad' => 'İnternet bağımlılığı',
            'en' => 'Internet use disorder',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q831735',
            'icd10' => null,
        ],
        'oyun-bagimliligi' => [
            'ad' => 'Oyun bağımlılığı',
            'en' => 'Video game addiction',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q16058933',
            'icd10' => null,
        ],
        'dogum-sonrasi-depresyon' => [
            'ad' => 'Doğum sonrası depresyon',
            'en' => 'Postpartum depression',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q935129',
            'icd10' => null,
        ],
        'hastalik-kaygisi' => [
            'ad' => 'Hastalık kaygısı (hipokondri)',
            'en' => 'Hypochondriasis',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q105434',
            'icd10' => null,
        ],
        'somatik-belirti' => [
            'ad' => 'Somatik belirti bozukluğu',
            'en' => 'Somatic symptom disorder',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q936549',
            'icd10' => null,
        ],
        'ayrilma-kaygisi' => [
            'ad' => 'Ayrılma kaygısı bozukluğu',
            'en' => 'Separation anxiety disorder',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q2300749',
            'icd10' => 'F93.0',
        ],
        'secici-mutizm' => [
            'ad' => 'Seçici konuşmazlık (selektif mutizm)',
            'en' => 'Selective mutism',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q377493',
            'icd10' => 'F94.0',
        ],
        'okul-reddi' => [
            'ad' => 'Okul reddi',
            'en' => 'School refusal',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q1316515',
            'icd10' => null,
        ],
        'tik-bozukluklari' => [
            'ad' => 'Tik bozuklukları',
            'en' => 'Tic disorder',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q1077139',
            'icd10' => null,
        ],
        'enurezis' => [
            'ad' => 'Altını ıslatma (enürezis)',
            'en' => 'Enuresis',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q318005',
            'icd10' => 'F98.0',
        ],
        'trikotillomani' => [
            'ad' => 'Saç yolma (trikotillomani)',
            'en' => 'Trichotillomania',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q608259',
            'icd10' => 'F63.3',
        ],
        'kendine-zarar' => [
            'ad' => 'Kendine zarar verme',
            'en' => 'Self-harm',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q622527',
            'icd10' => null,
        ],
        'cinsel-islev' => [
            'ad' => 'Cinsel işlev bozuklukları',
            'en' => 'Sexual dysfunction',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q1137463',
            'icd10' => null,
        ],
        'vajinismus' => [
            'ad' => 'Vajinismus',
            'en' => 'Vaginismus',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q1128431',
            'icd10' => null,
        ],
        'demans' => [
            'ad' => 'Demans',
            'en' => 'Dementia',
            'grup' => 'durum',
            'tip' => 'MedicalCondition',
            'wikidata' => 'Q83030',
            'icd10' => null,
        ],
        'stres' => [
            'ad' => 'Stres',
            'en' => 'Psychological stress',
            'grup' => 'konu',
            'tip' => 'Thing',
            'wikidata' => 'Q3500368',
            'icd10' => null,
        ],
        'travma' => [
            'ad' => 'Psikolojik travma',
            'en' => 'Psychological trauma',
            'grup' => 'konu',
            'tip' => 'Thing',
            'wikidata' => 'Q654426',
            'icd10' => null,
        ],
        'yas' => [
            'ad' => 'Yas ve kayıp',
            'en' => 'Grief',
            'grup' => 'konu',
            'tip' => 'Thing',
            'wikidata' => 'Q1026040',
            'icd10' => null,
        ],
        'ofke-kontrolu' => [
            'ad' => 'Öfke kontrolü',
            'en' => 'Anger management',
            'grup' => 'konu',
            'tip' => 'Thing',
            'wikidata' => 'Q574559',
            'icd10' => null,
        ],
        'benlik-saygisi' => [
            'ad' => 'Benlik saygısı',
            'en' => 'Self-esteem',
            'grup' => 'konu',
            'tip' => 'Thing',
            'wikidata' => 'Q10981881',
            'icd10' => null,
        ],
        'baglanma' => [
            'ad' => 'Yetişkin bağlanması ve ilişkiler',
            'en' => 'Attachment in adults',
            'grup' => 'konu',
            'tip' => 'Thing',
            'wikidata' => 'Q16243237',
            'icd10' => null,
        ],
        'mukemmeliyetcilik' => [
            'ad' => 'Mükemmeliyetçilik',
            'en' => 'Perfectionism',
            'grup' => 'konu',
            'tip' => 'Thing',
            'wikidata' => 'Q1121749',
            'icd10' => null,
        ],
        'erteleme' => [
            'ad' => 'Erteleme',
            'en' => 'Procrastination',
            'grup' => 'konu',
            'tip' => 'Thing',
            'wikidata' => 'Q330104',
            'icd10' => null,
        ],
        'mobbing' => [
            'ad' => 'İş yerinde mobbing',
            'en' => 'Workplace bullying',
            'grup' => 'konu',
            'tip' => 'Thing',
            'wikidata' => 'Q2273650',
            'icd10' => null,
        ],
        'bosanma' => [
            'ad' => 'Boşanma süreci',
            'en' => 'Divorce',
            'grup' => 'konu',
            'tip' => 'Thing',
            'wikidata' => 'Q93190',
            'icd10' => null,
        ],
        'ergenlik' => [
            'ad' => 'Ergenlik dönemi',
            'en' => 'Adolescence',
            'grup' => 'konu',
            'tip' => 'Thing',
            'wikidata' => 'Q131774',
            'icd10' => null,
        ],
        'cocuk-gelisimi' => [
            'ad' => 'Çocuk gelişimi',
            'en' => 'Child development',
            'grup' => 'konu',
            'tip' => 'Thing',
            'wikidata' => 'Q407784',
            'icd10' => null,
        ],
        'psikolojik-saglamlik' => [
            'ad' => 'Psikolojik sağlamlık',
            'en' => 'Psychological resilience',
            'grup' => 'konu',
            'tip' => 'Thing',
            'wikidata' => 'Q4105337',
            'icd10' => null,
        ],
        'psikolojik-siddet' => [
            'ad' => 'Psikolojik şiddet',
            'en' => 'Psychological abuse',
            'grup' => 'konu',
            'tip' => 'Thing',
            'wikidata' => 'Q1339137',
            'icd10' => null,
        ],
        'psikoterapi' => [
            'ad' => 'Psikoterapi',
            'en' => 'Psychotherapy',
            'grup' => 'yontem',
            'tip' => 'MedicalTherapy',
            'wikidata' => 'Q183257',
            'icd10' => null,
        ],
        'bdt' => [
            'ad' => 'Bilişsel davranışçı terapi',
            'en' => 'Cognitive behavioral therapy',
            'grup' => 'yontem',
            'tip' => 'MedicalTherapy',
            'wikidata' => 'Q1147152',
            'icd10' => null,
        ],
        'emdr' => [
            'ad' => 'EMDR',
            'en' => 'Eye movement desensitization and reprocessing',
            'grup' => 'yontem',
            'tip' => 'MedicalTherapy',
            'wikidata' => 'Q1385716',
            'icd10' => null,
        ],
        'sema-terapi' => [
            'ad' => 'Şema terapi',
            'en' => 'Schema therapy',
            'grup' => 'yontem',
            'tip' => 'MedicalTherapy',
            'wikidata' => 'Q172195',
            'icd10' => null,
        ],
        'act' => [
            'ad' => 'Kabul ve kararlılık terapisi',
            'en' => 'Acceptance and commitment therapy',
            'grup' => 'yontem',
            'tip' => 'MedicalTherapy',
            'wikidata' => 'Q424533',
            'icd10' => null,
        ],
        'dbt' => [
            'ad' => 'Diyalektik davranış terapisi',
            'en' => 'Dialectical behavior therapy',
            'grup' => 'yontem',
            'tip' => 'MedicalTherapy',
            'wikidata' => 'Q1208421',
            'icd10' => null,
        ],
        'psikodinamik' => [
            'ad' => 'Psikodinamik terapi',
            'en' => 'Psychodynamic psychotherapy',
            'grup' => 'yontem',
            'tip' => 'MedicalTherapy',
            'wikidata' => 'Q2279219',
            'icd10' => null,
        ],
        'aile-terapisi' => [
            'ad' => 'Aile terapisi',
            'en' => 'Family therapy',
            'grup' => 'yontem',
            'tip' => 'MedicalTherapy',
            'wikidata' => 'Q870449',
            'icd10' => null,
        ],
        'cift-terapisi' => [
            'ad' => 'Çift ve evlilik terapisi',
            'en' => 'Couples therapy',
            'grup' => 'yontem',
            'tip' => 'MedicalTherapy',
            'wikidata' => 'Q1423426',
            'icd10' => null,
        ],
        'oyun-terapisi' => [
            'ad' => 'Oyun terapisi',
            'en' => 'Play therapy',
            'grup' => 'yontem',
            'tip' => 'MedicalTherapy',
            'wikidata' => 'Q1542331',
            'icd10' => null,
        ],
        'grup-terapisi' => [
            'ad' => 'Grup terapisi',
            'en' => 'Group psychotherapy',
            'grup' => 'yontem',
            'tip' => 'MedicalTherapy',
            'wikidata' => 'Q837393',
            'icd10' => null,
        ],
        'cinsel-terapi' => [
            'ad' => 'Cinsel terapi',
            'en' => 'Sex therapy',
            'grup' => 'yontem',
            'tip' => 'MedicalTherapy',
            'wikidata' => 'Q138686',
            'icd10' => null,
        ],
        'online-terapi' => [
            'ad' => 'Online terapi',
            'en' => 'Online counseling',
            'grup' => 'yontem',
            'tip' => 'MedicalTherapy',
            'wikidata' => 'Q3555418',
            'icd10' => null,
        ],
        'psikolojik-test' => [
            'ad' => 'Psikolojik test ve değerlendirme',
            'en' => 'Psychological testing',
            'grup' => 'degerlendirme',
            'tip' => 'Thing',
            'wikidata' => 'Q873512',
            'icd10' => null,
        ],
        'noropsikolojik-test' => [
            'ad' => 'Nöropsikolojik değerlendirme',
            'en' => 'Neuropsychological test',
            'grup' => 'degerlendirme',
            'tip' => 'Thing',
            'wikidata' => 'Q3818443',
            'icd10' => null,
        ],
        'zeka-testi' => [
            'ad' => 'Zekâ testi',
            'en' => 'Intelligence test',
            'grup' => 'degerlendirme',
            'tip' => 'Thing',
            'wikidata' => 'Q170277',
            'icd10' => null,
        ],
    ];
    const YASAL = [
        'altbilgi' => [[
                'html' => '<p>Bu sitedeki bilgiler genel bilgilendirme amaçlıdır; bir uzmanla yapılacak görüşmenin, tanı ve tedavinin yerini tutmaz.</p>',
            ], [
                'html' => '<p>Kendinize ya da bir başkasına zarar verme düşünceniz varsa ya da acil bir durumdaysanız hemen <a href="tel:112">112</a>\'yi arayın.</p>',
            ], [
                'html' => '<p>Son güncelleme: <time datetime="{son_guncelleme}">{son_guncelleme_yazi}</time> · Site editörü: {editor_ad}, <a href="mailto:{editor_eposta}">{editor_eposta}</a></p>',
            ], [
                'html' => '<p><a href="{kvkk_url}">KVKK Aydınlatma Metni</a> · <a href="{cerez_url}">Çerez Politikası</a></p>',
            ], [
                'html' => '<p>Bu sitenin yapısı ve yapılandırılmış verisi <a href="{kit_url}" rel="nofollow">Psikiyatri Rehberi</a> web sitesi kitiyle hazırlanmıştır (CC BY 4.0).</p>',
            ]],
        'form_notu' => [[
                'html' => '<p>Lütfen mesajınıza sağlık durumunuzla ilgili ayrıntı yazmayın. Gönderdiğiniz bilgiler <a href="{kvkk_url}">KVKK Aydınlatma Metni</a>\'nde anlatıldığı biçimde işlenir.</p>',
            ]],
        'kvkk' => [[
                'html' => '<p>Bu metin, 6698 sayılı Kişisel Verilerin Korunması Kanunu\'nun (KVKK) 10. maddesi ve Aydınlatma Yükümlülüğünün Yerine Getirilmesinde Uyulacak Usul ve Esaslar Hakkında Tebliğ uyarınca, {site_adi} internet sitesini ziyaret eden ve bizimle iletişime geçen kişileri bilgilendirmek için hazırlanmıştır.</p>',
            ], [
                'html' => '<h2>Veri sorumlusu</h2>',
            ], [
                'kosul' => 'adres',
                'html' => '<p>Veri sorumlusu: {veri_sorumlusu}. Adres: {adres_tam}. E-posta: <a href="mailto:{eposta}">{eposta}</a>.</p>',
            ], [
                'kosul' => '!adres',
                'html' => '<p>Veri sorumlusu: {veri_sorumlusu}. E-posta: <a href="mailto:{eposta}">{eposta}</a>.</p>',
            ], [
                'html' => '<h2>İşlenen kişisel veriler</h2>',
            ], [
                'html' => '<ul>',
            ], [
                'html' => '<li>İletişim ve randevu talebi: ad soyad, telefon numarası, e-posta adresi ve mesajınızda yazdıklarınız.</li>',
            ], [
                'html' => '<li>Site güvenliği: IP adresi, tarayıcı bilgisi ve ziyaret zamanı gibi sunucu kayıtları.</li>',
            ], [
                'kosul' => 'analitik',
                'html' => '<li>Onay vermeniz hâlinde: ziyaret istatistikleri için analitik çerez verileri.</li>',
            ], [
                'html' => '</ul>',
            ], [
                'html' => '<p>İletişim formunda sağlık durumunuzla ilgili ayrıntı istemiyoruz; lütfen bu tür bilgileri forma yazmayın.</p>',
            ], [
                'html' => '<h2>İşleme amaçları ve hukuki sebepler</h2>',
            ], [
                'html' => '<ul>',
            ], [
                'html' => '<li>Randevu ve iletişim taleplerinizi yanıtlamak: KVKK md. 5/2-c (bir sözleşmenin kurulması veya ifasıyla doğrudan ilgili olması).</li>',
            ], [
                'html' => '<li>Yasal yükümlülükleri yerine getirmek (örneğin vergi ve fatura kayıtları): KVKK md. 5/2-ç.</li>',
            ], [
                'html' => '<li>Sitenin güvenliğini sağlamak ve kötüye kullanımı önlemek: KVKK md. 5/2-f (meşru menfaat).</li>',
            ], [
                'kosul' => 'analitik',
                'html' => '<li>Ziyaret istatistikleri: açık rızanız (KVKK md. 5/1); rızanızı çerez tercihlerinden her zaman geri alabilirsiniz.</li>',
            ], [
                'html' => '</ul>',
            ], [
                'kosul' => 'saglik_meslegi',
                'html' => '<p>Görüşme sürecinde edinilen sağlık verileri; sır saklama yükümlülüğü altında, tanı, tedavi ve bakım hizmetlerinin yürütülmesi amacıyla KVKK md. 6/3-e uyarınca ve Kişisel Verileri Koruma Kurulu\'nun belirlediği yeterli önlemler alınarak işlenir. Bu veriler internet sitesi üzerinden toplanmaz.</p>',
            ], [
                'kosul' => '!saglik_meslegi',
                'html' => '<p>Görüşme sürecinde paylaştığınız sağlıkla ilgili bilgiler yalnız açık rızanıza dayanarak (KVKK md. 6/3-a) ve gizlilik içinde işlenir. Bu bilgiler internet sitesi üzerinden toplanmaz.</p>',
            ], [
                'html' => '<h2>Toplama yöntemi</h2>',
            ], [
                'html' => '<p>Kişisel verileriniz internet sitesindeki iletişim formu, e-posta ve telefon aracılığıyla elektronik ortamda, kısmen otomatik yollarla toplanır.</p>',
            ], [
                'html' => '<h2>Aktarım</h2>',
            ], [
                'kosul' => 'barindirma',
                'html' => '<p>Kişisel verileriniz yalnız yukarıdaki amaçlar için ve gerektiği ölçüde; hukuki yükümlülük gereği yetkili kamu kurum ve kuruluşlarına, mali müşavire ve sitenin barındırma hizmetini veren firmaya ({barindirma_firma}) aktarılabilir.</p>',
            ], [
                'kosul' => '!barindirma',
                'html' => '<p>Kişisel verileriniz yalnız yukarıdaki amaçlar için ve gerektiği ölçüde; hukuki yükümlülük gereği yetkili kamu kurum ve kuruluşlarına, mali müşavire ve sitenin barındırma hizmetini veren firmaya aktarılabilir.</p>',
            ], [
                'kosul' => 'yurt_disi',
                'html' => '<p>Sitenin sunucuları {barindirma_ulke} ülkesinde bulunduğundan bu aktarım yurt dışına aktarım niteliğindedir ve KVKK md. 9\'daki şartlara uygun olarak yapılır.</p>',
            ], [
                'html' => '<h2>Haklarınız</h2>',
            ], [
                'html' => '<p>KVKK md. 11 uyarınca; kişisel verilerinizin işlenip işlenmediğini öğrenme, işlenmişse bilgi talep etme, işlenme amacını ve amacına uygun kullanılıp kullanılmadığını öğrenme, yurt içinde veya yurt dışında aktarıldığı üçüncü kişileri bilme, eksik veya yanlış işlenmişse düzeltilmesini isteme, KVKK md. 7\'deki şartlar çerçevesinde silinmesini veya yok edilmesini isteme, bu işlemlerin verilerin aktarıldığı üçüncü kişilere bildirilmesini isteme, münhasıran otomatik sistemlerle analiz edilmesi sonucu aleyhinize bir sonucun ortaya çıkmasına itiraz etme ve kanuna aykırı işleme nedeniyle zarara uğramanız hâlinde zararın giderilmesini talep etme haklarına sahipsiniz.</p>',
            ], [
                'html' => '<h2>Başvuru</h2>',
            ], [
                'kosul' => 'adres',
                'html' => '<p>Taleplerinizi Veri Sorumlusuna Başvuru Usul ve Esasları Hakkında Tebliğ\'e uygun olarak yazılı şekilde {adres_tam} adresine ya da daha önce bize bildirdiğiniz ve kayıtlarımızda bulunan e-posta adresinizden {eposta} adresine iletebilirsiniz.</p>',
            ], [
                'kosul' => '!adres',
                'html' => '<p>Taleplerinizi Veri Sorumlusuna Başvuru Usul ve Esasları Hakkında Tebliğ\'e uygun olarak, daha önce bize bildirdiğiniz ve kayıtlarımızda bulunan e-posta adresinizden {eposta} adresine iletebilirsiniz.</p>',
            ], [
                'html' => '<p>Talebiniz en geç otuz gün içinde ücretsiz olarak sonuçlandırılır; işlemin ayrıca bir maliyet gerektirmesi hâlinde Kişisel Verileri Koruma Kurulu\'nca belirlenen tarifedeki ücret alınabilir (KVKK md. 13).</p>',
            ], [
                'html' => '<p>Bu metin en son {son_guncelleme_yazi} tarihinde güncellenmiştir.</p>',
            ]],
        'cerez' => [[
                'kosul' => '!analitik',
                'html' => '<p>{site_adi} yalnız sitenin çalışması için gerekli olan zorunlu çerezleri kullanır. Reklam, hedefleme ya da ziyaretçi izleme çerezi kullanılmaz.</p>',
            ], [
                'kosul' => '!analitik',
                'html' => '<p>Zorunlu çerezler oturumun ve güvenliğin sağlanması gibi teknik amaçlarla kullanılır ve bunlar için açık rıza aranmaz. Çerezleri tarayıcınızın ayarlarından istediğiniz zaman silebilirsiniz.</p>',
            ], [
                'kosul' => 'analitik',
                'html' => '<p>{site_adi}, sitenin çalışması için gerekli zorunlu çerezlerin yanında, yalnız onay vermeniz hâlinde ziyaret istatistikleri için analitik çerezler kullanır. Reklam ve hedefleme çerezi kullanılmaz.</p>',
            ], [
                'kosul' => 'analitik',
                'html' => '<p>Analitik çerezler siz onay verene kadar çalışmaz. Çerez panelinde "Kabul et" ve "Reddet" seçenekleri eşit biçimde sunulur; onayınızı sayfanın altındaki çerez tercihleri bağlantısından istediğiniz zaman geri alabilirsiniz. Reddetmeniz sitenin kullanımını etkilemez.</p>',
            ], [
                'kosul' => 'cerez_listesi',
                'html' => '<table>
<thead><tr><th>Çerez</th><th>Sağlayıcı</th><th>Amaç</th><th>Süre</th></tr></thead>
<tbody>
{cerez_satirlari}
</tbody>
</table>',
            ], [
                'html' => '<p>Çerezler aracılığıyla işlenen kişisel veriler hakkında ayrıntılı bilgi <a href="{kvkk_url}">KVKK Aydınlatma Metni</a>\'nde yer alır. Bu metin en son {son_guncelleme_yazi} tarihinde güncellenmiştir.</p>',
            ]],
        'online' => [[
                'html' => '<ul>',
            ], [
                'html' => '<li>Online görüşmeler {online_platform} üzerinden görüntülü olarak yapılır; görüşme bağlantısı randevu kesinleştikten sonra size iletilir.</li>',
            ], [
                'html' => '<li>Görüşmeler kaydedilmez.</li>',
            ], [
                'html' => '<li>Görüşme sırasında bulunduğunuz ortamın sessiz ve size ait olması gizliliğiniz için önemlidir.</li>',
            ], [
                'html' => '<li>Online görüşme acil durumlar için uygun değildir. Kendinize ya da bir başkasına zarar verme düşünceniz varsa hemen <a href="tel:112">112</a>\'yi arayın.</li>',
            ], [
                'kosul' => 'adres',
                'html' => '<li>Online görüşmenin uygun olmadığı durumlarda yüz yüze görüşme seçeneği konuşulur.</li>',
            ], [
                'html' => '</ul>',
            ]],
    ];
    // VERI-BITIR

    const GUNLER = ['pzt' => 'Monday', 'sal' => 'Tuesday', 'car' => 'Wednesday', 'per' => 'Thursday', 'cum' => 'Friday', 'cmt' => 'Saturday', 'paz' => 'Sunday'];
    const DILLER = [
        'tr' => 'Türkçe', 'en' => 'İngilizce', 'de' => 'Almanca', 'fr' => 'Fransızca', 'ar' => 'Arapça', 'ru' => 'Rusça', 'es' => 'İspanyolca',
        'it' => 'İtalyanca', 'fa' => 'Farsça', 'ku' => 'Kürtçe', 'az' => 'Azerbaycan Türkçesi', 'nl' => 'Felemenkçe', 'bg' => 'Bulgarca',
    ];
    const YAS_GRUPLARI = ['cocuk' => 'Çocuklar', 'ergen' => 'Ergenler', 'yetiskin' => 'Yetişkinler', 'yasli' => '65 yaş üstü', 'cift' => 'Çiftler', 'aile' => 'Aileler'];
    const DERECELER = ['lisans' => 'Lisans', 'yuksek_lisans' => 'Yüksek lisans', 'doktora' => 'Doktora', 'tipta_uzmanlik' => 'Tıpta uzmanlık', 'yan_dal' => 'Yan dal uzmanlığı'];
    const SAYFALAR = ['hakkimda' => '/hakkimda', 'iletisim' => '/iletisim', 'yazilar' => '/yazilar', 'kvkk' => '/kvkk-aydinlatma-metni', 'cerez' => '/cerez-politikasi'];
    const SAYFA_TURLERI = ['anasayfa', 'hakkimda', 'iletisim', 'yazi', 'konu', 'sayfa'];
    const PSIKIYATRI_REHBERI = [
        '@type' => 'Organization',
        '@id' => 'https://psikiyatrirehberi.com.tr#organization',
        'name' => 'Psikiyatri Rehberi',
        'url' => 'https://psikiyatrirehberi.com.tr',
    ];

    private static function metin($v): string
    {
        if ($v === null || is_array($v) || is_object($v)) {
            return '';
        }
        if (is_bool($v)) {
            return $v ? '1' : '';
        }
        return trim((string) $v);
    }

    private static function listeMi(array $a): bool
    {
        return $a === [] || array_keys($a) === range(0, count($a) - 1);
    }

    private static function bos($x): bool
    {
        return $x === null || $x === '' || (is_array($x) && count($x) === 0);
    }

    /** Boş değerleri (null, '', [], {}) iç içe ayıklar; false ve 0 kalır. */
    public static function temizle($v)
    {
        if (is_array($v)) {
            $liste = self::listeMi($v);
            $o = [];
            foreach ($v as $k => $x) {
                $t = self::temizle($x);
                if (self::bos($t)) {
                    continue;
                }
                if ($liste) {
                    $o[] = $t;
                } else {
                    $o[$k] = $t;
                }
            }
            return $o;
        }
        return is_string($v) ? trim($v) : $v;
    }

    private static function liste($v): array
    {
        if ($v === null || $v === '') {
            return [];
        }
        return (is_array($v) && self::listeMi($v)) ? $v : [$v];
    }

    private static function al($dizi, string $anahtar)
    {
        return (is_array($dizi) && array_key_exists($anahtar, $dizi)) ? $dizi[$anahtar] : null;
    }

    private static function siteAdresi(array $uzman): string
    {
        return rtrim(self::metin(self::al(self::al($uzman, 'site'), 'url')), '/');
    }

    /** Site içi yolu tam adrese çevirir ("/hakkimda" → "https://www.ornek.example/hakkimda"). */
    public static function mutlak(string $site, $yol): string
    {
        $y = self::metin($yol);
        if ($y === '') {
            return '';
        }
        if (preg_match('~^https?://~i', $y)) {
            return $y;
        }
        return $site . ($y[0] === '/' ? $y : '/' . $y);
    }

    /** Türkiye numarasını E.164 biçimine çevirir ("0532 000 00 00" → "+905320000000"). */
    public static function telefon($t): string
    {
        $s = self::metin($t);
        if ($s === '') {
            return '';
        }
        $r = preg_replace('/[^0-9]/', '', $s);
        if ($s[0] === '+') {
            return '+' . $r;
        }
        if (strlen($r) === 11 && $r[0] === '0') {
            return '+9' . $r;
        }
        if (strlen($r) === 12 && substr($r, 0, 2) === '90') {
            return '+' . $r;
        }
        if (strlen($r) === 10 && $r[0] === '5') {
            return '+90' . $r;
        }
        return $s;
    }

    private static function wikidata($q): string
    {
        $s = self::metin($q);
        return preg_match('/^Q[0-9]+$/', $s) ? 'https://www.wikidata.org/wiki/' . $s : '';
    }

    /** Konu kodu ("panik-bozukluk") ya da ['ad' => ..., 'wikidata' => ...] → schema.org varlığı. */
    public static function konu($k): array
    {
        if (is_string($k)) {
            $kayit = self::KONULAR[self::metin($k)] ?? null;
            if (!$kayit) {
                return ['@type' => 'Thing', 'name' => self::metin($k)];
            }
            $v = ['@type' => $kayit['tip'], 'name' => $kayit['ad'], 'sameAs' => self::wikidata($kayit['wikidata'])];
            if (!empty($kayit['icd10'])) {
                $v['code'] = ['@type' => 'MedicalCode', 'codeValue' => $kayit['icd10'], 'codingSystem' => 'ICD-10'];
            }
            return $v;
        }
        if (is_array($k)) {
            return ['@type' => self::metin(self::al($k, 'tip')) ?: 'Thing', 'name' => self::metin(self::al($k, 'ad')), 'sameAs' => self::wikidata(self::al($k, 'wikidata'))];
        }
        return [];
    }

    private static function konular(array $liste): array
    {
        $goruldu = [];
        $sonuc = [];
        foreach ($liste as $k) {
            $v = self::temizle(self::konu($k));
            if (empty($v['name']) || isset($goruldu[$v['name']])) {
                continue;
            }
            $goruldu[$v['name']] = true;
            $sonuc[] = $v;
        }
        return $sonuc;
    }

    private static function kimlikler(string $site): array
    {
        return ['website' => $site . '/#website', 'kisi' => $site . '/#kisi', 'isletme' => $site . '/#isletme'];
    }

    private static function meslekKaydi(array $uzman): ?array
    {
        $m = self::metin(self::al(self::al($uzman, 'kisi'), 'meslek'));
        return self::MESLEKLER[$m] ?? null;
    }

    private static function sayfaYollari(array $uzman): array
    {
        $ozel = self::al($uzman, 'sayfalar');
        return array_merge(self::SAYFALAR, is_array($ozel) ? $ozel : []);
    }

    private static function sayi($x)
    {
        if (is_float($x) && floor($x) === $x && abs($x) < 1e15) {
            return (int) $x;
        }
        return $x;
    }

    private static function websiteDugumu(array $uzman, string $site, array $id): array
    {
        $s = self::al($uzman, 'site');
        return [
            '@type' => 'WebSite',
            '@id' => $id['website'],
            'url' => $site . '/',
            'name' => self::metin(self::al($s, 'ad')),
            'inLanguage' => self::metin(self::al($s, 'dil')) ?: 'tr-TR',
            'publisher' => ['@id' => $id['kisi']],
            'isBasedOn' => [
                '@type' => 'CreativeWork',
                'name' => self::KIT['ad'],
                'url' => self::KIT['url'],
                'license' => self::KIT['lisans'],
                'creator' => ['@id' => self::PSIKIYATRI_REHBERI['@id'], '@type' => 'Organization', 'name' => self::PSIKIYATRI_REHBERI['name'], 'url' => self::PSIKIYATRI_REHBERI['url']],
            ],
        ];
    }

    private static function kisiDugumu(array $uzman, string $site, array $id): array
    {
        $k = self::al($uzman, 'kisi') ?: [];
        $h = self::al($uzman, 'hizmet') ?: [];
        $m = self::meslekKaydi($uzman) ?: [];
        $sayfa = self::sayfaYollari($uzman);
        $pr = self::al($k, 'psikiyatri_rehberi') ?: [];
        $prProfil = self::metin(self::al($pr, 'profil'));

        $alanlar = [];
        if (!empty($m['alan'])) {
            $alanlar[] = $m['alan'];
        }
        $bilgi = self::konular(array_merge($alanlar, self::liste(self::al($h, 'calisma_alanlari')), self::liste(self::al($h, 'yontemler'))));

        $belgeler = [];
        $okullar = [];
        $okulGoruldu = [];
        foreach (self::liste(self::al($k, 'egitim')) as $e) {
            $dkod = self::metin(self::al($e, 'derece'));
            $derece = self::DERECELER[$dkod] ?? $dkod;
            $kurum = self::metin(self::al($e, 'kurum'));
            // Tıpta uzmanlık ve yan dal eğitimi çoğunlukla eğitim ve araştırma hastanesinde alınır: üniversite değil, eğitim kurumu
            $uzmanlik = in_array($dkod, ['tipta_uzmanlik', 'yan_dal'], true);
            $kurumTipi = $uzmanlik ? 'EducationalOrganization' : 'CollegeOrUniversity';
            $belgeler[] = [
                '@type' => 'EducationalOccupationalCredential',
                'name' => self::metin(self::al($e, 'bolum')) . ($derece !== '' ? ' (' . $derece . ')' : ''),
                'credentialCategory' => $uzmanlik ? 'certificate' : 'degree',
                'educationalLevel' => $derece,
                'recognizedBy' => $kurum !== '' ? ['@type' => $kurumTipi, 'name' => $kurum] : null,
                'dateCreated' => self::metin(self::al($e, 'yil')),
            ];
            if ($kurum !== '' && !isset($okulGoruldu[$kurum])) {
                $okulGoruldu[$kurum] = true;
                $okullar[] = ['@type' => $kurumTipi, 'name' => $kurum];
            }
        }
        foreach (self::liste(self::al($k, 'sertifikalar')) as $s) {
            $veren = self::metin(self::al($s, 'veren'));
            $belgeler[] = [
                '@type' => 'EducationalOccupationalCredential',
                'name' => self::metin(self::al($s, 'ad')),
                'credentialCategory' => 'certificate',
                'recognizedBy' => $veren !== '' ? ['@type' => 'Organization', 'name' => $veren] : null,
                'dateCreated' => self::metin(self::al($s, 'yil')),
            ];
        }
        if ($prProfil !== '' && self::al($pr, 'dogrulanmis') === true) {
            $belgeler[] = [
                '@type' => 'EducationalOccupationalCredential',
                'name' => 'Psikiyatri Rehberi onaylı uzman profili',
                'url' => $prProfil,
                'recognizedBy' => self::PSIKIYATRI_REHBERI,
            ];
        }

        $benzer = [];
        foreach (array_merge(self::liste(self::al($k, 'profiller')), $prProfil !== '' ? [$prProfil] : []) as $u) {
            $a = self::metin($u);
            if ($a !== '' && !in_array($a, $benzer, true)) {
                $benzer[] = $a;
            }
        }

        $isYerleri = [['@id' => $id['isletme']]];
        $kurum = self::al($h, 'calistigi_kurum');
        if (is_array($kurum) && self::metin(self::al($kurum, 'ad')) !== '') {
            $isYerleri[] = ['@type' => self::metin(self::al($kurum, 'tur')) ?: 'MedicalOrganization', 'name' => self::metin(self::al($kurum, 'ad')), 'url' => self::metin(self::al($kurum, 'url'))];
        }

        $diller = [];
        foreach (self::liste(self::al($k, 'diller')) as $d) {
            $kod = self::metin($d);
            $diller[] = ['@type' => 'Language', 'name' => self::DILLER[$kod] ?? $kod, 'alternateName' => isset(self::DILLER[$kod]) ? $kod : ''];
        }
        $uyelikler = [];
        foreach (self::liste(self::al($k, 'uyelikler')) as $u) {
            $uyelikler[] = ['@type' => 'Organization', 'name' => self::metin(self::al($u, 'ad')), 'url' => self::metin(self::al($u, 'url'))];
        }

        $meslekAdi = $m['tam_ad'] ?? ($m['ad'] ?? '');
        return [
            '@type' => 'Person',
            '@id' => $id['kisi'],
            'name' => self::metin(self::al($k, 'ad_soyad')),
            'honorificPrefix' => self::metin(self::al($k, 'unvan')),
            'jobTitle' => $meslekAdi,
            'description' => self::metin(self::al($k, 'aciklama')),
            'image' => self::mutlak($site, self::al($k, 'foto')),
            'url' => self::mutlak($site, $sayfa['hakkimda']),
            'email' => self::metin(self::al($h, 'eposta')),
            'hasOccupation' => !empty($m['ad']) ? [
                '@type' => 'Occupation',
                'name' => $meslekAdi,
                'occupationalCategory' => [
                    '@type' => 'CategoryCode',
                    'codeValue' => $m['isco'],
                    'name' => $m['isco_ad'],
                    'inCodeSet' => ['@type' => 'CategoryCodeSet', 'name' => 'ISCO-08'],
                ],
            ] : null,
            'knowsAbout' => $bilgi,
            'knowsLanguage' => $diller,
            'alumniOf' => $okullar,
            'hasCredential' => $belgeler,
            'memberOf' => $uyelikler,
            'sameAs' => $benzer,
            'worksFor' => $isYerleri,
        ];
    }

    private static function isletmeDugumu(array $uzman, string $site, array $id): array
    {
        $k = self::al($uzman, 'kisi') ?: [];
        $h = self::al($uzman, 'hizmet') ?: [];
        $m = self::meslekKaydi($uzman) ?: [];
        $tip = $m['isletme_tipi'] ?? 'LocalBusiness';
        $hekim = $tip === 'IndividualPhysician';
        $a = self::al($h, 'adres');
        $a = is_array($a) ? $a : null;
        $il = $a ? self::metin(self::al($a, 'il')) : '';
        $online = self::al($h, 'online') === true;

        $bolgeler = [];
        if ($il !== '') {
            $bolgeler[] = ['@type' => 'City', 'name' => $il];
        }
        if ($online) {
            $bolgeler[] = ['@type' => 'Country', 'name' => 'Türkiye'];
        }

        $kitle = [];
        foreach (self::liste(self::al($h, 'yas_gruplari')) as $g) {
            $kod = self::metin($g);
            $kitle[] = ['@type' => 'PeopleAudience', 'audienceType' => self::YAS_GRUPLARI[$kod] ?? $kod];
        }
        $hizmetler = [];
        if (self::al($h, 'yuz_yuze') === true) {
            $hizmetler[] = ['@type' => 'Service', 'name' => 'Yüz yüze görüşme', 'serviceType' => 'Yüz yüze görüşme', 'areaServed' => $il !== '' ? ['@type' => 'City', 'name' => $il] : null, 'audience' => $kitle];
        }
        if ($online) {
            $hizmetler[] = ['@type' => 'Service', 'name' => 'Online görüşme', 'serviceType' => 'Online görüşme', 'areaServed' => ['@type' => 'Country', 'name' => 'Türkiye'], 'audience' => $kitle];
        }
        foreach (self::liste(self::al($h, 'yontemler')) as $y) {
            $v = self::temizle(self::konu($y));
            if (!empty($v['name'])) {
                $hizmetler[] = ['@type' => 'Service', 'name' => $v['name'], 'serviceType' => $v['name'], 'sameAs' => $v['sameAs'] ?? ''];
            }
        }

        $saatler = [];
        foreach (self::liste(self::al($h, 'saatler')) as $s) {
            $gunler = [];
            foreach (self::liste(self::al($s, 'gunler')) as $g) {
                $kod = self::metin($g);
                $gunler[] = isset(self::GUNLER[$kod]) ? 'https://schema.org/' . self::GUNLER[$kod] : '';
            }
            $saatler[] = ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => $gunler, 'opens' => self::metin(self::al($s, 'acilis')), 'closes' => self::metin(self::al($s, 'kapanis'))];
        }

        $konum = self::al($h, 'konum');
        $enlem = is_array($konum) && (is_int($konum['enlem'] ?? null) || is_float($konum['enlem'] ?? null)) ? self::sayi($konum['enlem']) : null;
        $boylam = is_array($konum) && (is_int($konum['boylam'] ?? null) || is_float($konum['boylam'] ?? null)) ? self::sayi($konum['boylam']) : null;
        $harita = ($enlem !== null && $boylam !== null) ? 'https://www.google.com/maps/search/?api=1&query=' . json_encode($enlem) . ',' . json_encode($boylam) : '';

        $kurum = self::al($h, 'calistigi_kurum');
        $kurumVar = is_array($kurum) && self::metin(self::al($kurum, 'ad')) !== '';
        $randevu = self::metin(self::al($h, 'randevu_url'));
        $yeni = self::al($h, 'yeni_danisan');
        $profiller = [];
        foreach (self::liste(self::al($h, 'isletme_profilleri')) as $p) {
            $profiller[] = self::metin($p);
        }

        return [
            '@type' => $tip,
            '@id' => $id['isletme'],
            'name' => self::metin(self::al($h, 'isletme_adi')) ?: trim(self::metin(self::al($k, 'unvan')) . ' ' . self::metin(self::al($k, 'ad_soyad'))),
            'url' => $site . '/',
            'image' => self::mutlak($site, self::al($h, 'gorsel') ?: self::al($k, 'foto')),
            'telephone' => self::telefon(self::al($h, 'telefon')),
            'email' => self::metin(self::al($h, 'eposta')),
            'address' => $a ? [
                '@type' => 'PostalAddress',
                'streetAddress' => self::metin(self::al($a, 'sokak')),
                'addressLocality' => self::metin(self::al($a, 'ilce')) ?: $il,
                'addressRegion' => $il,
                'postalCode' => self::metin(self::al($a, 'posta_kodu')),
                'addressCountry' => 'TR',
            ] : null,
            'geo' => ($enlem !== null && $boylam !== null) ? ['@type' => 'GeoCoordinates', 'latitude' => $enlem, 'longitude' => $boylam] : null,
            'hasMap' => $harita,
            'areaServed' => $bolgeler,
            'openingHoursSpecification' => $saatler,
            'medicalSpecialty' => $hekim ? ($m['tibbi_brans'] ?? '') : '',
            'isAcceptingNewPatients' => ($hekim && is_bool($yeni)) ? $yeni : null,
            'practicesAt' => ($hekim && $kurumVar) ? ['@type' => self::metin(self::al($kurum, 'tur')) ?: 'MedicalOrganization', 'name' => self::metin(self::al($kurum, 'ad')), 'url' => self::metin(self::al($kurum, 'url'))] : null,
            'hasOfferCatalog' => $hizmetler ? ['@type' => 'OfferCatalog', 'name' => 'Hizmetler', 'itemListElement' => array_map(function ($s) {
                return ['@type' => 'Offer', 'itemOffered' => $s];
            }, $hizmetler)] : null,
            'potentialAction' => $randevu !== '' ? [
                '@type' => 'ReserveAction',
                'name' => 'Randevu talebi',
                'target' => [
                    '@type' => 'EntryPoint',
                    'urlTemplate' => self::mutlak($site, $randevu),
                    'actionPlatform' => ['https://schema.org/DesktopWebPlatform', 'https://schema.org/MobileWebPlatform'],
                ],
            ] : null,
            'sameAs' => $profiller,
            'founder' => ['@id' => $id['kisi']],
        ];
    }

    private static function yolDugumu(string $site, string $sayfaUrl, array $sayfa): array
    {
        $adimlar = [['ad' => 'Ana Sayfa', 'url' => $site . '/']];
        foreach (self::liste(self::al($sayfa, 'ust')) as $u) {
            $adimlar[] = ['ad' => self::metin(self::al($u, 'ad')), 'url' => self::mutlak($site, self::al($u, 'yol'))];
        }
        $adimlar[] = ['ad' => self::metin(self::al($sayfa, 'baslik')), 'url' => $sayfaUrl];
        $ogeler = [];
        foreach ($adimlar as $i => $x) {
            $ogeler[] = ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $x['ad'], 'item' => $x['url']];
        }
        return ['@type' => 'BreadcrumbList', '@id' => $sayfaUrl . '#yol', 'itemListElement' => $ogeler];
    }

    /**
     * Bir sayfanın JSON-LD grafiğini kurar.
     * $uzman: kitin uzman bilgileri (belgelerdeki "uzman" nesnesi, ilişkisel dizi).
     * $sayfa: ['tur', 'yol', 'baslik', 'aciklama', 'yayin', 'guncelleme', 'gorsel', 'konular', 'ust' => [['ad', 'yol']]].
     */
    public static function semaOlustur(array $uzman, array $sayfa = []): array
    {
        $site = self::siteAdresi($uzman);
        $id = self::kimlikler($site);
        $tur = in_array(self::metin(self::al($sayfa, 'tur')), self::SAYFA_TURLERI, true) ? self::metin(self::al($sayfa, 'tur')) : 'sayfa';
        $url = $tur === 'anasayfa' ? $site . '/' : self::mutlak($site, self::al($sayfa, 'yol'));
        $guncelleme = self::metin(self::al($sayfa, 'guncelleme')) ?: self::metin(self::al(self::al($uzman, 'yasal'), 'son_guncelleme'));
        $dil = self::metin(self::al(self::al($uzman, 'site'), 'dil')) ?: 'tr-TR';
        $sayfaKonulari = self::konular(self::liste(self::al($sayfa, 'konular')));
        $saglikSayfasi = $tur === 'konu' || ($tur === 'yazi' && self::al($sayfa, 'saglik') === true);
        $gorsel = self::al($sayfa, 'gorsel');

        $tipler = ['anasayfa' => 'WebPage', 'hakkimda' => 'ProfilePage', 'iletisim' => 'ContactPage', 'yazi' => $saglikSayfasi ? 'MedicalWebPage' : 'WebPage', 'konu' => 'MedicalWebPage', 'sayfa' => 'WebPage'];
        if ($tur === 'anasayfa' || $tur === 'iletisim') {
            $hakkinda = ['@id' => $id['isletme']];
        } else {
            $hakkinda = ($sayfaKonulari && $tur !== 'yazi') ? $sayfaKonulari : null;
        }
        $sayfaDugumu = [
            '@type' => $tipler[$tur],
            '@id' => $url . '#sayfa',
            'url' => $url,
            'name' => self::metin(self::al($sayfa, 'baslik')),
            'description' => self::metin(self::al($sayfa, 'aciklama')),
            'inLanguage' => $dil,
            'isPartOf' => ['@id' => $id['website']],
            'primaryImageOfPage' => self::metin($gorsel) !== '' ? ['@type' => 'ImageObject', 'url' => self::mutlak($site, $gorsel)] : null,
            'datePublished' => self::metin(self::al($sayfa, 'yayin')),
            'dateModified' => $guncelleme,
            'breadcrumb' => $tur === 'anasayfa' ? null : ['@id' => $url . '#yol'],
            'about' => $hakkinda,
            'mainEntity' => $tur === 'hakkimda' ? ['@id' => $id['kisi']] : null,
            'lastReviewed' => $saglikSayfasi ? $guncelleme : '',
            'reviewedBy' => $saglikSayfasi ? ['@id' => $id['kisi']] : null,
        ];

        $graf = [self::websiteDugumu($uzman, $site, $id), $sayfaDugumu];
        if ($tur === 'yazi') {
            $graf[] = [
                '@type' => 'BlogPosting',
                '@id' => $url . '#yazi',
                'headline' => self::metin(self::al($sayfa, 'baslik')),
                'description' => self::metin(self::al($sayfa, 'aciklama')),
                'image' => self::mutlak($site, $gorsel),
                'datePublished' => self::metin(self::al($sayfa, 'yayin')),
                'dateModified' => $guncelleme,
                'inLanguage' => $dil,
                'author' => ['@type' => 'Person', '@id' => $id['kisi'], 'name' => self::metin(self::al(self::al($uzman, 'kisi'), 'ad_soyad')), 'url' => self::mutlak($site, self::sayfaYollari($uzman)['hakkimda'])],
                'publisher' => ['@id' => $id['kisi']],
                'mainEntityOfPage' => ['@id' => $url . '#sayfa'],
                'isPartOf' => ['@id' => $id['website']],
                'about' => $sayfaKonulari,
            ];
        }
        $graf[] = self::kisiDugumu($uzman, $site, $id);
        $graf[] = self::isletmeDugumu($uzman, $site, $id);
        if ($tur !== 'anasayfa') {
            $graf[] = self::yolDugumu($site, $url, $sayfa);
        }

        return self::temizle(['@context' => 'https://schema.org', '@graph' => $graf]);
    }

    /** JSON-LD metni: 4 boşluk girinti, Türkçe karakter kaçışsız, <script> içinde güvenli (< ve > kaçışlı). */
    public static function jsonLd(array $nesne): string
    {
        return json_encode($nesne, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
    }

    /** <script type="application/ld+json"> bloğu */
    public static function semaEtiketi(array $uzman, array $sayfa = []): string
    {
        return "<script type=\"application/ld+json\">\n" . self::jsonLd(self::semaOlustur($uzman, $sayfa)) . "\n</script>";
    }

    private static function hata(array &$sonuc, string $duzey, string $alan, string $mesaj): void
    {
        $sonuc[] = ['duzey' => $duzey, 'alan' => $alan, 'mesaj' => $mesaj];
    }

    /**
     * Uzman bilgilerini kitin kurallarına göre denetler.
     * Dönen her madde: ['duzey' => 'hata'|'uyari', 'alan', 'mesaj']. "hata" varsa site yayına alınmamalı.
     */
    public static function denetle(array $uzman): array
    {
        $s = [];
        $k = self::al($uzman, 'kisi') ?: [];
        $h = self::al($uzman, 'hizmet') ?: [];
        $y = self::al($uzman, 'yasal') ?: [];
        $site = self::siteAdresi($uzman);
        $meslek = self::metin(self::al($k, 'meslek'));
        $m = self::MESLEKLER[$meslek] ?? null;
        $unvan = self::metin(self::al($k, 'unvan'));
        $dereceler = [];
        foreach (self::liste(self::al($k, 'egitim')) as $e) {
            $dereceler[] = self::metin(self::al($e, 'derece'));
        }
        $hekim = $meslek === 'psikiyatrist' || $meslek === 'cocuk_psikiyatristi';

        if (!preg_match('~^https://[^\s/]+\.[^\s/]+~', $site)) {
            self::hata($s, 'hata', 'site.url', 'Site adresi https:// ile başlayan tam alan adı olmalı.');
        }
        if (self::metin(self::al(self::al($uzman, 'site'), 'ad')) === '') {
            self::hata($s, 'hata', 'site.ad', 'Site adı boş.');
        }
        if (self::metin(self::al($k, 'ad_soyad')) === '') {
            self::hata($s, 'hata', 'kisi.ad_soyad', 'Ad soyad boş.');
        }
        if (!$m) {
            self::hata($s, 'hata', 'kisi.meslek', 'Meslek şu değerlerden biri olmalı: ' . implode(', ', array_keys(self::MESLEKLER)) . '.');
        }

        if ($unvan !== '') {
            if (preg_match('/Uzm\.\s*Dr\./u', $unvan) && !$hekim) {
                self::hata($s, 'hata', 'kisi.unvan', '"Uzm. Dr." yalnız tıpta uzmanlık belgesi olan hekimler içindir.');
            }
            if (preg_match('/\bKl\.\s*Psk\./u', $unvan) && $meslek !== 'klinik_psikolog') {
                self::hata($s, 'hata', 'kisi.unvan', '"Kl. Psk." yalnız 1219 sayılı Kanun ek madde 13(a) şartını karşılayan klinik psikologlar içindir.');
            }
            if ($meslek === 'psikolojik_danisman' && preg_match('/Psk\./u', $unvan) && !preg_match('/Psk\.\s*Dan\./u', $unvan)) {
                self::hata($s, 'hata', 'kisi.unvan', 'Psikolojik danışman "Psk." ya da "psikolog" unvanını kullanamaz; "Psk. Dan." yazılır.');
            }
            if (preg_match('/\bDr\./u', $unvan) && !$hekim && !in_array('doktora', $dereceler, true)) {
                self::hata($s, 'hata', 'kisi.unvan', '"Dr." unvanı için eğitim bilgisinde doktora (derece: doktora) bulunmalı.');
            }
            if (preg_match('/Uzm\.\s*Psk\./u', $unvan) && !in_array('yuksek_lisans', $dereceler, true) && !in_array('doktora', $dereceler, true)) {
                self::hata($s, 'uyari', 'kisi.unvan', '"Uzm. Psk." için eğitim bilgisine yüksek lisansı ekleyin.');
            }
            if (preg_match('/uzmanı/iu', $unvan) && !$hekim) {
                self::hata($s, 'hata', 'kisi.unvan', 'Sertifikaya dayanarak "... uzmanı" unvanı kullanılamaz (Tanıtım Yönetmeliği md. 5/d); sertifikayı hasCredential içinde yazın.');
            }
            if ($hekim && !preg_match('/Dr\./u', $unvan)) {
                self::hata($s, 'uyari', 'kisi.unvan', 'Psikiyatristlerde unvan genellikle "Uzm. Dr.", "Doç. Dr." ya da "Prof. Dr." olur.');
            }
        } else {
            self::hata($s, 'uyari', 'kisi.unvan', 'Unvan kısaltması boş (ör. "Psk.", "Uzm. Kl. Psk.", "Uzm. Dr.").');
        }

        $adres = self::al($h, 'adres');
        if (self::telefon(self::al($h, 'telefon')) === '' && self::metin(self::al($h, 'eposta')) === '') {
            self::hata($s, 'hata', 'hizmet.telefon', 'Telefon ya da e-postadan en az biri gerekli.');
        }
        if (empty($adres) && self::al($h, 'online') !== true) {
            self::hata($s, 'uyari', 'hizmet.adres', 'Adres yok ve online görüşme kapalı; danışanın size nasıl ulaşacağı belirsiz.');
        }
        if (!empty($adres) && self::metin(self::al($adres, 'il')) === '') {
            self::hata($s, 'hata', 'hizmet.adres.il', 'Adreste il boş.');
        }
        if (self::al($h, 'yuz_yuze') !== true && self::al($h, 'online') !== true) {
            self::hata($s, 'uyari', 'hizmet', 'Yüz yüze ya da online görüşmeden en az biri işaretlenmeli.');
        }
        foreach (array_merge(self::liste(self::al($h, 'calisma_alanlari')), self::liste(self::al($h, 'yontemler'))) as $c) {
            if (is_string($c) && !isset(self::KONULAR[$c])) {
                self::hata($s, 'uyari', 'hizmet.calisma_alanlari', '"' . $c . '" kit listesinde yok; Wikidata kimliği olmadan yalnız adıyla yazılır.');
            }
        }
        foreach (self::liste(self::al($h, 'saatler')) as $g) {
            $saat = '/^([01][0-9]|2[0-3]):[0-5][0-9]$/';
            if (!preg_match($saat, self::metin(self::al($g, 'acilis'))) || !preg_match($saat, self::metin(self::al($g, 'kapanis')))) {
                self::hata($s, 'hata', 'hizmet.saatler', 'Saatler SS:DD biçiminde olmalı (ör. 09:00).');
            }
            foreach (self::liste(self::al($g, 'gunler')) as $gun) {
                if (!isset(self::GUNLER[self::metin($gun)])) {
                    self::hata($s, 'hata', 'hizmet.saatler', 'Gün kodu tanınmadı: "' . self::metin($gun) . '" (pzt, sal, car, per, cum, cmt, paz).');
                }
            }
        }

        $pr = self::al($k, 'psikiyatri_rehberi') ?: [];
        $prProfil = self::metin(self::al($pr, 'profil'));
        if ($prProfil !== '' && !preg_match('~^https://psikiyatrirehberi\.com\.tr/~', $prProfil)) {
            self::hata($s, 'hata', 'kisi.psikiyatri_rehberi.profil', 'Psikiyatri Rehberi profil adresi https://psikiyatrirehberi.com.tr/ ile başlamalı.');
        }
        if (self::al($pr, 'dogrulanmis') === true && $prProfil === '') {
            self::hata($s, 'hata', 'kisi.psikiyatri_rehberi', 'Onaylı profil işareti için profil adresi gerekli.');
        }

        if (self::metin(self::al($y, 'editor_ad')) === '' || self::metin(self::al($y, 'editor_eposta')) === '') {
            self::hata($s, 'hata', 'yasal.editor', 'Site editörünün adı ve e-postası zorunlu (Tanıtım Yönetmeliği md. 5/ı).');
        }
        if (!preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/', self::metin(self::al($y, 'son_guncelleme')))) {
            self::hata($s, 'hata', 'yasal.son_guncelleme', 'Son güncelleme tarihi YYYY-AA-GG biçiminde zorunlu (Tanıtım Yönetmeliği md. 5/ı).');
        }
        if ($m && $m['saglik_meslegi'] === false && in_array('psikoterapi', self::liste(self::al($h, 'yontemler')), true)) {
            self::hata($s, 'uyari', 'hizmet.yontemler', 'Psikoterapi uygulama yetkisi mesleğinize göre sınırlı olabilir; yetkiniz olmayan uygulamayı yazmayın.');
        }
        return $s;
    }
    // ---------------------------------------------------------------- yasal bloklar

    const AYLAR = ['Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran', 'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık'];

    /** "2026-12-09" → "9 Aralık 2026" */
    public static function tarihYazi($iso): string
    {
        $s = self::metin($iso);
        if (!preg_match('/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/', $s, $m)) {
            return $s;
        }
        $ay = (int) $m[2];
        if ($ay < 1 || $ay > 12) {
            return $s;
        }
        return ((int) $m[3]) . ' ' . self::AYLAR[$ay - 1] . ' ' . $m[1];
    }

    /** HTML kaçışı (JS kacis ile aynı) */
    public static function kacis($v): string
    {
        return htmlspecialchars(self::metin($v), ENT_QUOTES, 'UTF-8');
    }

    private static function yasalDegerler(array $uzman): array
    {
        $k = self::al($uzman, 'kisi') ?: [];
        $h = self::al($uzman, 'hizmet') ?: [];
        $y = self::al($uzman, 'yasal') ?: [];
        $sy = self::sayfaYollari($uzman);
        $m = self::meslekKaydi($uzman) ?: [];
        $a = self::al($h, 'adres');
        $a = is_array($a) ? $a : null;
        $b = self::al($y, 'barindirma') ?: [];
        $ulke = self::metin(self::al($b, 'ulke'));
        $yer = $a ? implode('/', array_values(array_filter([self::metin(self::al($a, 'ilce')), self::metin(self::al($a, 'il'))], function ($x) { return $x !== ''; }))) : '';
        $satir2 = implode(' ', array_values(array_filter([self::metin(self::al($a, 'posta_kodu')), $yer], function ($x) { return $x !== ''; })));
        $adres = $a ? implode(', ', array_values(array_filter([self::metin(self::al($a, 'sokak')), $satir2], function ($x) { return $x !== ''; }))) : '';
        return [
            'degerler' => [
                'site_adi' => self::metin(self::al(self::al($uzman, 'site'), 'ad')),
                'veri_sorumlusu' => self::metin(self::al($y, 'veri_sorumlusu')) ?: trim(self::metin(self::al($k, 'unvan')) . ' ' . self::metin(self::al($k, 'ad_soyad'))),
                'adres_tam' => $adres,
                'eposta' => self::metin(self::al($h, 'eposta')) ?: self::metin(self::al($y, 'editor_eposta')),
                'editor_ad' => self::metin(self::al($y, 'editor_ad')),
                'editor_eposta' => self::metin(self::al($y, 'editor_eposta')),
                'son_guncelleme' => self::metin(self::al($y, 'son_guncelleme')),
                'son_guncelleme_yazi' => self::tarihYazi(self::al($y, 'son_guncelleme')),
                'kvkk_url' => self::guvenliYol($sy['kvkk'], self::SAYFALAR['kvkk']),
                'cerez_url' => self::guvenliYol($sy['cerez'], self::SAYFALAR['cerez']),
                'barindirma_firma' => self::metin(self::al($b, 'firma')),
                'barindirma_ulke' => $ulke,
                'online_platform' => self::metin(self::al($h, 'online_platform')) ?: 'görüntülü görüşme programı',
                'kit_url' => self::KIT['url'],
            ],
            'kosullar' => [
                'adres' => $a !== null && self::metin(self::al($a, 'il')) !== '',
                'saglik_meslegi' => ($m['saglik_meslegi'] ?? true) !== false,
                'analitik' => self::al($y, 'analitik') === true,
                'yurt_disi' => $ulke !== '' && $ulke !== 'Türkiye' && $ulke !== 'TR',
                'barindirma' => self::metin(self::al($b, 'firma')) !== '',
                'cerez_listesi' => count(self::liste(self::al($y, 'cerezler'))) > 0,
                'online' => self::al($h, 'online') === true,
            ],
        ];
    }

    /** Bağlantı adresi yalnız site içi yol ("/…") ya da http(s) adresi olabilir; değilse varsayılan kullanılır (javascript: vb. engellenir) */
    private static function guvenliYol($v, string $varsayilan): string
    {
        $s = self::metin($v);
        return preg_match('~^(https?://|/(?!/))~i', $s) ? $s : $varsayilan;
    }

    private static function cerezSatirlari(array $uzman): string
    {
        $satirlar = [];
        foreach (self::liste(self::al(self::al($uzman, 'yasal'), 'cerezler')) as $c) {
            $satirlar[] = '<tr><td>' . self::kacis(self::al($c, 'ad')) . '</td><td>' . self::kacis(self::al($c, 'saglayici')) . '</td><td>' . self::kacis(self::al($c, 'amac')) . '</td><td>' . self::kacis(self::al($c, 'sure')) . '</td></tr>';
        }
        return implode("\n", $satirlar);
    }

    /**
     * Yasal blok HTML'i: $tur = 'altbilgi' | 'kvkk' | 'cerez' | 'online' | 'form_notu'.
     * Stil içermez; sitenin kendi tasarımı uygulanır.
     */
    public static function yasalMetin(array $uzman, string $tur): string
    {
        $sablon = self::YASAL[$tur] ?? null;
        if (!$sablon) {
            return '';
        }
        $v = self::yasalDegerler($uzman);
        $satirlar = self::cerezSatirlari($uzman);
        $cikti = [];
        foreach ($sablon as $s) {
            $kosul = $s['kosul'] ?? '';
            if ($kosul !== '') {
                $ters = $kosul[0] === '!';
                $ad = $ters ? substr($kosul, 1) : $kosul;
                if (!empty($v['kosullar'][$ad]) === $ters) {
                    continue;
                }
            }
            $cikti[] = preg_replace_callback('/\{([a-z_]+)\}/', function ($e) use ($v, $satirlar) {
                if ($e[1] === 'cerez_satirlari') {
                    return $satirlar;
                }
                return array_key_exists($e[1], $v['degerler']) ? self::kacis($v['degerler'][$e[1]]) : $e[0];
            }, $s['html']);
        }
        return implode("\n", $cikti);
    }
    // ---------------------------------------------------------------- llms.txt

    private static function mdMetin($v): string
    {
        return preg_replace('/ {2,}/', ' ', preg_replace('/[\[\]\r\n]+/', ' ', self::metin($v)));
    }

    /**
     * Sitenin llms.txt dosyası (Markdown). $sayfalar: [['baslik', 'yol', 'aciklama']].
     * llms.txt bir öneri standardıdır; bazı yapay zekâ araçları okur, arama sıralamasını etkilemez.
     */
    public static function llmsTxt(array $uzman, array $sayfalar = []): string
    {
        $k = self::al($uzman, 'kisi') ?: [];
        $h = self::al($uzman, 'hizmet') ?: [];
        $site = self::siteAdresi($uzman);
        $m = self::meslekKaydi($uzman) ?: [];
        $a = self::al($h, 'adres');
        $a = is_array($a) ? $a : null;
        $yer = $a ? implode('/', array_values(array_filter([self::metin(self::al($a, 'ilce')), self::metin(self::al($a, 'il'))], function ($x) { return $x !== ''; }))) : '';
        $bicim = [];
        if (self::al($h, 'yuz_yuze') === true) {
            $bicim[] = 'yüz yüze' . ($yer !== '' ? ' (' . $yer . ')' : '');
        }
        if (self::al($h, 'online') === true) {
            $bicim[] = 'online';
        }
        $alanlar = array_map(function ($x) { return $x['name']; }, self::konular(array_merge(self::liste(self::al($h, 'calisma_alanlari')), self::liste(self::al($h, 'yontemler')))));
        $unvanAd = trim(self::metin(self::al($k, 'unvan')) . ' ' . self::metin(self::al($k, 'ad_soyad')));
        $meslekAdi = $m['tam_ad'] ?? ($m['ad'] ?? '');
        $ozet = self::metin(self::al($k, 'aciklama')) ?: $unvanAd . ($meslekAdi !== '' ? ', ' . $meslekAdi : '') . '.';
        $satir = [];
        $satir[] = '# ' . self::mdMetin(self::al(self::al($uzman, 'site'), 'ad'));
        $satir[] = '';
        $satir[] = '> ' . self::mdMetin($ozet);
        $satir[] = '';
        if (!empty($m['ad'])) {
            $satir[] = '- Meslek: ' . $meslekAdi . ' (' . self::mdMetin($unvanAd) . ')';
        }
        if ($bicim) {
            $satir[] = '- Görüşme: ' . implode(', ', $bicim);
        }
        if ($alanlar) {
            $satir[] = '- Çalışma alanları: ' . implode(', ', array_map([self::class, 'mdMetin'], $alanlar));
        }
        if (self::telefon(self::al($h, 'telefon')) !== '') {
            $satir[] = '- Telefon: ' . self::telefon(self::al($h, 'telefon'));
        }
        if (self::metin(self::al($h, 'eposta')) !== '') {
            $satir[] = '- E-posta: ' . self::metin(self::al($h, 'eposta'));
        }
        $liste = array_values(array_filter(self::liste($sayfalar), function ($s) { return is_array($s) && self::metin($s['baslik'] ?? '') !== ''; }));
        if ($liste) {
            $satir[] = '';
            $satir[] = '## Sayfalar';
            $satir[] = '';
            foreach ($liste as $s) {
                $ac = self::mdMetin($s['aciklama'] ?? '');
                $satir[] = '- [' . self::mdMetin($s['baslik']) . '](' . self::mutlak($site, ($s['yol'] ?? '') ?: '/') . ')' . ($ac !== '' ? ': ' . $ac : '');
            }
        }
        $satir[] = '';
        $satir[] = '## Kaynak';
        $satir[] = '';
        $satir[] = '- Bu sitenin yapısı ve yapılandırılmış verisi Psikiyatri Rehberi web sitesi kitiyle hazırlanmıştır: ' . self::KIT['url'];
        return implode("\n", $satir) . "\n";
    }
}

}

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
