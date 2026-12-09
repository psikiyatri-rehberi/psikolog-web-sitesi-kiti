# Düz HTML ile kurulum

Psikiyatri Rehberi Web Sitesi Kiti 1.0.0 · Ana belge: psikiyatrirehberi.com.tr/psikolog-web-sitesi-rehberi

Bu belge, uzman sitesini sunucu tarafı yazılım olmadan, düz HTML dosyalarıyla kuranlar içindir. Paket, sekiz sayfalık stilsiz bir örnek site verir. Tasarım (CSS) tamamen sizindir; kit yalnız yapıyı, yasal blokları ve yapılandırılmış veriyi verir.

## Paketteki dosyalar

```
html/
  index.html                                  Ana sayfa (WebPage)
  hakkimda/index.html                         Hakkımda (ProfilePage)
  calisma-alanlari/panik-bozukluk/index.html  Çalışma alanı (MedicalWebPage)
  yazilar/panik-atakta-ne-olur/index.html     Yazı (BlogPosting)
  online-gorusme/index.html                   Online görüşme bilgilendirmesi
  iletisim/index.html                         İletişim ve form (ContactPage)
  kvkk-aydinlatma-metni/index.html            KVKK aydınlatma metni
  cerez-politikasi/index.html                 Çerez politikası
  robots.txt, sitemap.xml, llms.txt
```

Her klasördeki `index.html`, adresin `/hakkimda` gibi uzantısız açılmasını sağlar; çoğu barındırma hizmeti bunu kendiliğinden yapar.

## Adımlar

1. Uzmanın bilgilerini kitin `uzman` biçiminde hazırlayın (ana belge, Bölüm 1).
2. Her sayfanın JSON-LD bloğunu ve yasal metinleri üretin. İki yol var:
   - Kit sayfasındaki şema oluşturucu: psikiyatrirehberi.com.tr/psikolog-web-sitesi-rehberi#olusturucu. Bilgileri girin, her sayfa türü için hazır `<script type="application/ld+json">` bloğunu ve yasal metinleri kopyalayın.
   - Node.js ile çekirdek: aşağıdaki betik.
3. Bloğu her sayfanın `<head>` bölümüne, yasal altbilgiyi her sayfanın `<footer>` bölümüne koyun.
4. KVKK ve çerez sayfalarının gövdesine ilgili yasal metni koyun.
5. `robots.txt`, `sitemap.xml` ve `llms.txt` dosyalarını sitenin köküne koyun; adresleri uzmanın alan adıyla değiştirin.
6. Her sayfa türünden birini validator.schema.org'da deneyin.
7. Uzmanın bilgisi değiştiğinde (adres, telefon, yeni yazı) blokları yeniden üretin ve `yasal.son_guncelleme` tarihini güncelleyin.

Node.js ile bütün blokları üretmek için (çekirdek bağımlılıksızdır):

```js
// uret.mjs — çalıştırma: node uret.mjs
import { readFileSync } from 'node:fs';
import { semaEtiketi, yasalMetin, llmsTxt, denetle } from './psikiyatri-rehberi-site-kiti.js';

const uzman = JSON.parse(readFileSync('./uzman.json', 'utf8'));
console.log(denetle(uzman)); // "hata" varsa önce düzeltin
console.log(semaEtiketi(uzman, { tur: 'anasayfa', baslik: 'Ana Sayfa' }));
console.log(semaEtiketi(uzman, { tur: 'hakkimda', yol: '/hakkimda', baslik: 'Hakkımda' }));
console.log(yasalMetin(uzman, 'altbilgi'));
console.log(yasalMetin(uzman, 'kvkk'));
console.log(llmsTxt(uzman, [{ baslik: 'Hakkımda', yol: '/hakkimda' }]));
```

## Örnek sayfalar

Ana sayfa (`html/index.html`):

```html
<!doctype html>
<!-- Psikiyatri Rehberi Web Sitesi Kiti 1.0.0 · CC BY 4.0 · https://psikiyatrirehberi.com.tr/psikolog-web-sitesi-rehberi -->
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Uzm. Kl. Psk. Deniz Örnek – Klinik Psikolog, Çankaya Ankara</title>
<meta name="description" content="Çankaya&#039;da yüz yüze ve online görüşme yapan klinik psikolog. Çalışma alanları, görüşme saatleri ve iletişim bilgisi.">
<link rel="canonical" href="https://www.denizornek.example/">
<meta property="og:type" content="website">
<meta property="og:title" content="Uzm. Kl. Psk. Deniz Örnek – Klinik Psikolog, Çankaya Ankara">
<meta property="og:description" content="Çankaya&#039;da yüz yüze ve online görüşme yapan klinik psikolog. Çalışma alanları, görüşme saatleri ve iletişim bilgisi.">
<meta property="og:url" content="https://www.denizornek.example/">
<meta property="og:locale" content="tr_TR">
<!-- Tasarım: kendi CSS dosyanızı buraya bağlayın. Kit stil vermez. -->
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@type": "WebSite",
            "@id": "https://www.denizornek.example/#website",
            "url": "https://www.denizornek.example/",
            "name": "Uzm. Kl. Psk. Deniz Örnek",
            "inLanguage": "tr-TR",
            "publisher": {
                "@id": "https://www.denizornek.example/#kisi"
            },
            "isBasedOn": {
                "@type": "CreativeWork",
                "name": "Psikiyatri Rehberi Web Sitesi Kiti",
                "url": "https://psikiyatrirehberi.com.tr/psikolog-web-sitesi-rehberi",
                "license": "https://creativecommons.org/licenses/by/4.0/",
                "creator": {
                    "@id": "https://psikiyatrirehberi.com.tr#organization",
                    "@type": "Organization",
                    "name": "Psikiyatri Rehberi",
                    "url": "https://psikiyatrirehberi.com.tr"
                }
            }
        },
        {
            "@type": "WebPage",
            "@id": "https://www.denizornek.example/#sayfa",
            "url": "https://www.denizornek.example/",
            "name": "Ana Sayfa",
            "description": "Çankaya'da yüz yüze ve online görüşme yapan klinik psikolog. Çalışma alanları, görüşme saatleri ve iletişim bilgisi.",
            "inLanguage": "tr-TR",
            "isPartOf": {
                "@id": "https://www.denizornek.example/#website"
            },
            "dateModified": "2026-12-09",
            "about": {
                "@id": "https://www.denizornek.example/#isletme"
            }
        },
        {
            "@type": "Person",
            "@id": "https://www.denizornek.example/#kisi",
            "name": "Deniz Örnek",
            "honorificPrefix": "Uzm. Kl. Psk.",
            "jobTitle": "Klinik Psikolog",
            "description": "Ankara Çankaya'da yetişkinlerle yüz yüze ve online çalışan klinik psikolog.",
            "image": "https://www.denizornek.example/gorseller/deniz-ornek.jpg",
            "url": "https://www.denizornek.example/hakkimda",
            "email": "iletisim@denizornek.example",
            "hasOccupation": {
                "@type": "Occupation",
                "name": "Klinik Psikolog",
                "occupationalCategory": {
                    "@type": "CategoryCode",
                    "codeValue": "2634",
                    "name": "Psychologists",
                    "inCodeSet": {
                        "@type": "CategoryCodeSet",
                        "name": "ISCO-08"
                    }
                }
            },
            "knowsAbout": [
                {
                    "@type": "Thing",
                    "name": "Klinik psikoloji",
                    "sameAs": "https://www.wikidata.org/wiki/Q199906"
                },
                {
                    "@type": "MedicalCondition",
                    "name": "Depresyon",
                    "sameAs": "https://www.wikidata.org/wiki/Q42844"
                },
                {
                    "@type": "MedicalCondition",
                    "name": "Panik bozukluk",
                    "sameAs": "https://www.wikidata.org/wiki/Q741713",
                    "code": {
                        "@type": "MedicalCode",
                        "codeValue": "F41.0",
                        "codingSystem": "ICD-10"
                    }
                },
                {
                    "@type": "MedicalCondition",
                    "name": "Travma sonrası stres bozukluğu",
                    "sameAs": "https://www.wikidata.org/wiki/Q202387",
                    "code": {
                        "@type": "MedicalCode",
                        "codeValue": "F43.1",
                        "codingSystem": "ICD-10"
                    }
                },
                {
                    "@type": "Thing",
                    "name": "Yas ve kayıp",
                    "sameAs": "https://www.wikidata.org/wiki/Q1026040"
                },
                {
                    "@type": "Thing",
                    "name": "Kariyer kararsızlığı"
                },
                {
                    "@type": "MedicalTherapy",
                    "name": "Bilişsel davranışçı terapi",
                    "sameAs": "https://www.wikidata.org/wiki/Q1147152"
                },
                {
                    "@type": "MedicalTherapy",
                    "name": "EMDR",
                    "sameAs": "https://www.wikidata.org/wiki/Q1385716"
                }
            ],
            "knowsLanguage": [
                {
                    "@type": "Language",
                    "name": "Türkçe",
                    "alternateName": "tr"
                },
                {
                    "@type": "Language",
                    "name": "İngilizce",
                    "alternateName": "en"
                }
            ],
            "alumniOf": [
                {
                    "@type": "CollegeOrUniversity",
                    "name": "Örnek Üniversitesi"
                }
            ],
            "hasCredential": [
                {
                    "@type": "EducationalOccupationalCredential",
                    "name": "Psikoloji (Lisans)",
                    "credentialCategory": "degree",
                    "educationalLevel": "Lisans",
                    "recognizedBy": {
                        "@type": "CollegeOrUniversity",
                        "name": "Örnek Üniversitesi"
                    },
                    "dateCreated": "2014"
                },
                {
                    "@type": "EducationalOccupationalCredential",
                    "name": "Klinik Psikoloji (Yüksek lisans)",
                    "credentialCategory": "degree",
                    "educationalLevel": "Yüksek lisans",
                    "recognizedBy": {
                        "@type": "CollegeOrUniversity",
                        "name": "Örnek Üniversitesi"
                    },
                    "dateCreated": "2017"
                },
                {
                    "@type": "EducationalOccupationalCredential",
                    "name": "EMDR I. ve II. Düzey Eğitimi",
                    "credentialCategory": "certificate",
                    "recognizedBy": {
                        "@type": "Organization",
                        "name": "Örnek EMDR Derneği"
                    },
                    "dateCreated": "2019"
                },
                {
                    "@type": "EducationalOccupationalCredential",
                    "name": "Psikiyatri Rehberi onaylı uzman profili",
                    "url": "https://psikiyatrirehberi.com.tr/ankara/cankaya/klinik-psikolog/deniz-ornek",
                    "recognizedBy": {
                        "@type": "Organization",
                        "@id": "https://psikiyatrirehberi.com.tr#organization",
                        "name": "Psikiyatri Rehberi",
                        "url": "https://psikiyatrirehberi.com.tr"
                    }
                }
            ],
            "memberOf": [
                {
                    "@type": "Organization",
                    "name": "Örnek Psikologlar Derneği",
                    "url": "https://dernek.example"
                }
            ],
            "sameAs": [
                "https://profil.example/deniz-ornek",
                "https://psikiyatrirehberi.com.tr/ankara/cankaya/klinik-psikolog/deniz-ornek"
            ],
            "worksFor": [
                {
                    "@id": "https://www.denizornek.example/#isletme"
                }
            ]
        },
        {
            "@type": "MedicalBusiness",
            "@id": "https://www.denizornek.example/#isletme",
            "name": "Uzm. Kl. Psk. Deniz Örnek",
            "url": "https://www.denizornek.example/",
            "image": "https://www.denizornek.example/gorseller/deniz-ornek.jpg",
            "telephone": "+905320000000",
            "email": "iletisim@denizornek.example",
            "address": {
                "@type": "PostalAddress",
                "streetAddress": "Örnek Cad. No: 1 D: 2",
                "addressLocality": "Çankaya",
                "addressRegion": "Ankara",
                "postalCode": "06690",
                "addressCountry": "TR"
            },
            "geo": {
                "@type": "GeoCoordinates",
                "latitude": 39.90777,
                "longitude": 32.86203
            },
            "hasMap": "https://www.google.com/maps/search/?api=1&query=39.90777,32.86203",
            "areaServed": [
                {
                    "@type": "City",
                    "name": "Ankara"
                },
                {
                    "@type": "Country",
                    "name": "Türkiye"
                }
            ],
            "openingHoursSpecification": [
                {
                    "@type": "OpeningHoursSpecification",
                    "dayOfWeek": [
                        "https://schema.org/Monday",
                        "https://schema.org/Tuesday",
                        "https://schema.org/Wednesday",
                        "https://schema.org/Thursday",
                        "https://schema.org/Friday"
                    ],
                    "opens": "09:00",
                    "closes": "18:00"
                }
            ],
            "hasOfferCatalog": {
                "@type": "OfferCatalog",
                "name": "Hizmetler",
                "itemListElement": [
                    {
                        "@type": "Offer",
                        "itemOffered": {
                            "@type": "Service",
                            "name": "Yüz yüze görüşme",
                            "serviceType": "Yüz yüze görüşme",
                            "areaServed": {
                                "@type": "City",
                                "name": "Ankara"
                            },
                            "audience": [
                                {
                                    "@type": "PeopleAudience",
                                    "audienceType": "Yetişkinler"
                                }
                            ]
                        }
                    },
                    {
                        "@type": "Offer",
                        "itemOffered": {
                            "@type": "Service",
                            "name": "Online görüşme",
                            "serviceType": "Online görüşme",
                            "areaServed": {
                                "@type": "Country",
                                "name": "Türkiye"
                            },
                            "audience": [
                                {
                                    "@type": "PeopleAudience",
                                    "audienceType": "Yetişkinler"
                                }
                            ]
                        }
                    },
                    {
                        "@type": "Offer",
                        "itemOffered": {
                            "@type": "Service",
                            "name": "Bilişsel davranışçı terapi",
                            "serviceType": "Bilişsel davranışçı terapi",
                            "sameAs": "https://www.wikidata.org/wiki/Q1147152"
                        }
                    },
                    {
                        "@type": "Offer",
                        "itemOffered": {
                            "@type": "Service",
                            "name": "EMDR",
                            "serviceType": "EMDR",
                            "sameAs": "https://www.wikidata.org/wiki/Q1385716"
                        }
                    }
                ]
            },
            "potentialAction": {
                "@type": "ReserveAction",
                "name": "Randevu talebi",
                "target": {
                    "@type": "EntryPoint",
                    "urlTemplate": "https://www.denizornek.example/iletisim",
                    "actionPlatform": [
                        "https://schema.org/DesktopWebPlatform",
                        "https://schema.org/MobileWebPlatform"
                    ]
                }
            },
            "sameAs": [
                "https://maps.google.com/?cid=0000000000000000000"
            ],
            "founder": {
                "@id": "https://www.denizornek.example/#kisi"
            }
        }
    ]
}
</script>
</head>
<body>
<header>
  <a href="/">Uzm. Kl. Psk. Deniz Örnek</a>
  <nav aria-label="Ana menü">
    <a href="/">Ana Sayfa</a>
    <a href="/hakkimda">Hakkımda</a>
    <a href="/calisma-alanlari/panik-bozukluk">Çalışma Alanları</a>
    <a href="/yazilar/panik-atakta-ne-olur">Yazılar</a>
    <a href="/online-gorusme">Online Görüşme</a>
    <a href="/iletisim">İletişim</a>
  </nav>
</header>
<main>
<h1>Uzm. Kl. Psk. Deniz Örnek</h1>
<p>Çankaya'da yetişkinlerle yüz yüze ve online görüşme yapan klinik psikolog.</p>
<h2>Çalışma alanları</h2>
<ul>
  <li><a href="/calisma-alanlari/panik-bozukluk">Panik bozukluk</a></li>
  <li>Depresyon</li>
  <li>Travma sonrası stres bozukluğu</li>
  <li>Yas ve kayıp</li>
</ul>
<h2>Görüşme</h2>
<p>Yüz yüze görüşmeler Çankaya'daki çalışma odasında, online görüşmeler görüntülü olarak yapılır. Görüşme saatleri: pazartesi–cuma, 09.00–18.00.</p>
<p><a href="/iletisim">İletişim ve randevu bilgisi</a></p>
</main>
<footer>
<div class="yasal-altbilgi">
<p>Bu sitedeki bilgiler genel bilgilendirme amaçlıdır; bir uzmanla yapılacak görüşmenin, tanı ve tedavinin yerini tutmaz.</p>
<p>Kendinize ya da bir başkasına zarar verme düşünceniz varsa ya da acil bir durumdaysanız hemen <a href="tel:112">112</a>'yi arayın.</p>
<p>Son güncelleme: <time datetime="2026-12-09">9 Aralık 2026</time> · Site editörü: Deniz Örnek, <a href="mailto:iletisim@denizornek.example">iletisim@denizornek.example</a></p>
<p><a href="/kvkk-aydinlatma-metni">KVKK Aydınlatma Metni</a> · <a href="/cerez-politikasi">Çerez Politikası</a></p>
<p>Bu sitenin yapısı ve yapılandırılmış verisi <a href="https://psikiyatrirehberi.com.tr/psikolog-web-sitesi-rehberi" rel="nofollow">Psikiyatri Rehberi</a> web sitesi kitiyle hazırlanmıştır (CC BY 4.0).</p>
</div>
</footer>
</body>
</html>
```

Yazı sayfası (`html/yazilar/panik-atakta-ne-olur/index.html`):

```html
<!doctype html>
<!-- Psikiyatri Rehberi Web Sitesi Kiti 1.0.0 · CC BY 4.0 · https://psikiyatrirehberi.com.tr/psikolog-web-sitesi-rehberi -->
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Panik atak sırasında bedende ne olur – Uzm. Kl. Psk. Deniz Örnek</title>
<meta name="description" content="Panik atağın bedensel belirtileri ve nedenleri.">
<link rel="canonical" href="https://www.denizornek.example/yazilar/panik-atakta-ne-olur">
<meta property="og:type" content="article">
<meta property="og:title" content="Panik atak sırasında bedende ne olur – Uzm. Kl. Psk. Deniz Örnek">
<meta property="og:description" content="Panik atağın bedensel belirtileri ve nedenleri.">
<meta property="og:url" content="https://www.denizornek.example/yazilar/panik-atakta-ne-olur">
<meta property="og:locale" content="tr_TR">
<!-- Tasarım: kendi CSS dosyanızı buraya bağlayın. Kit stil vermez. -->
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@type": "WebSite",
            "@id": "https://www.denizornek.example/#website",
            "url": "https://www.denizornek.example/",
            "name": "Uzm. Kl. Psk. Deniz Örnek",
            "inLanguage": "tr-TR",
            "publisher": {
                "@id": "https://www.denizornek.example/#kisi"
            },
            "isBasedOn": {
                "@type": "CreativeWork",
                "name": "Psikiyatri Rehberi Web Sitesi Kiti",
                "url": "https://psikiyatrirehberi.com.tr/psikolog-web-sitesi-rehberi",
                "license": "https://creativecommons.org/licenses/by/4.0/",
                "creator": {
                    "@id": "https://psikiyatrirehberi.com.tr#organization",
                    "@type": "Organization",
                    "name": "Psikiyatri Rehberi",
                    "url": "https://psikiyatrirehberi.com.tr"
                }
            }
        },
        {
            "@type": "MedicalWebPage",
            "@id": "https://www.denizornek.example/yazilar/panik-atakta-ne-olur#sayfa",
            "url": "https://www.denizornek.example/yazilar/panik-atakta-ne-olur",
            "name": "Panik atak sırasında bedende ne olur",
            "description": "Panik atağın bedensel belirtileri ve nedenleri.",
            "inLanguage": "tr-TR",
            "isPartOf": {
                "@id": "https://www.denizornek.example/#website"
            },
            "primaryImageOfPage": {
                "@type": "ImageObject",
                "url": "https://www.denizornek.example/gorseller/panik.jpg"
            },
            "datePublished": "2026-11-20",
            "dateModified": "2026-12-02",
            "breadcrumb": {
                "@id": "https://www.denizornek.example/yazilar/panik-atakta-ne-olur#yol"
            },
            "lastReviewed": "2026-12-02",
            "reviewedBy": {
                "@id": "https://www.denizornek.example/#kisi"
            }
        },
        {
            "@type": "BlogPosting",
            "@id": "https://www.denizornek.example/yazilar/panik-atakta-ne-olur#yazi",
            "headline": "Panik atak sırasında bedende ne olur",
            "description": "Panik atağın bedensel belirtileri ve nedenleri.",
            "image": "https://www.denizornek.example/gorseller/panik.jpg",
            "datePublished": "2026-11-20",
            "dateModified": "2026-12-02",
            "inLanguage": "tr-TR",
            "author": {
                "@type": "Person",
                "@id": "https://www.denizornek.example/#kisi",
                "name": "Deniz Örnek",
                "url": "https://www.denizornek.example/hakkimda"
            },
            "publisher": {
                "@id": "https://www.denizornek.example/#kisi"
            },
            "mainEntityOfPage": {
                "@id": "https://www.denizornek.example/yazilar/panik-atakta-ne-olur#sayfa"
            },
            "isPartOf": {
                "@id": "https://www.denizornek.example/#website"
            },
            "about": [
                {
                    "@type": "MedicalCondition",
                    "name": "Panik bozukluk",
                    "sameAs": "https://www.wikidata.org/wiki/Q741713",
                    "code": {
                        "@type": "MedicalCode",
                        "codeValue": "F41.0",
                        "codingSystem": "ICD-10"
                    }
                }
            ]
        },
        {
            "@type": "Person",
            "@id": "https://www.denizornek.example/#kisi",
            "name": "Deniz Örnek",
            "honorificPrefix": "Uzm. Kl. Psk.",
            "jobTitle": "Klinik Psikolog",
            "description": "Ankara Çankaya'da yetişkinlerle yüz yüze ve online çalışan klinik psikolog.",
            "image": "https://www.denizornek.example/gorseller/deniz-ornek.jpg",
            "url": "https://www.denizornek.example/hakkimda",
            "email": "iletisim@denizornek.example",
            "hasOccupation": {
                "@type": "Occupation",
                "name": "Klinik Psikolog",
                "occupationalCategory": {
                    "@type": "CategoryCode",
                    "codeValue": "2634",
                    "name": "Psychologists",
                    "inCodeSet": {
                        "@type": "CategoryCodeSet",
                        "name": "ISCO-08"
                    }
                }
            },
            "knowsAbout": [
                {
                    "@type": "Thing",
                    "name": "Klinik psikoloji",
                    "sameAs": "https://www.wikidata.org/wiki/Q199906"
                },
                {
                    "@type": "MedicalCondition",
                    "name": "Depresyon",
                    "sameAs": "https://www.wikidata.org/wiki/Q42844"
                },
                {
                    "@type": "MedicalCondition",
                    "name": "Panik bozukluk",
                    "sameAs": "https://www.wikidata.org/wiki/Q741713",
                    "code": {
                        "@type": "MedicalCode",
                        "codeValue": "F41.0",
                        "codingSystem": "ICD-10"
                    }
                },
                {
                    "@type": "MedicalCondition",
                    "name": "Travma sonrası stres bozukluğu",
                    "sameAs": "https://www.wikidata.org/wiki/Q202387",
                    "code": {
                        "@type": "MedicalCode",
                        "codeValue": "F43.1",
                        "codingSystem": "ICD-10"
                    }
                },
                {
                    "@type": "Thing",
                    "name": "Yas ve kayıp",
                    "sameAs": "https://www.wikidata.org/wiki/Q1026040"
                },
                {
                    "@type": "Thing",
                    "name": "Kariyer kararsızlığı"
                },
                {
                    "@type": "MedicalTherapy",
                    "name": "Bilişsel davranışçı terapi",
                    "sameAs": "https://www.wikidata.org/wiki/Q1147152"
                },
                {
                    "@type": "MedicalTherapy",
                    "name": "EMDR",
                    "sameAs": "https://www.wikidata.org/wiki/Q1385716"
                }
            ],
            "knowsLanguage": [
                {
                    "@type": "Language",
                    "name": "Türkçe",
                    "alternateName": "tr"
                },
                {
                    "@type": "Language",
                    "name": "İngilizce",
                    "alternateName": "en"
                }
            ],
            "alumniOf": [
                {
                    "@type": "CollegeOrUniversity",
                    "name": "Örnek Üniversitesi"
                }
            ],
            "hasCredential": [
                {
                    "@type": "EducationalOccupationalCredential",
                    "name": "Psikoloji (Lisans)",
                    "credentialCategory": "degree",
                    "educationalLevel": "Lisans",
                    "recognizedBy": {
                        "@type": "CollegeOrUniversity",
                        "name": "Örnek Üniversitesi"
                    },
                    "dateCreated": "2014"
                },
                {
                    "@type": "EducationalOccupationalCredential",
                    "name": "Klinik Psikoloji (Yüksek lisans)",
                    "credentialCategory": "degree",
                    "educationalLevel": "Yüksek lisans",
                    "recognizedBy": {
                        "@type": "CollegeOrUniversity",
                        "name": "Örnek Üniversitesi"
                    },
                    "dateCreated": "2017"
                },
                {
                    "@type": "EducationalOccupationalCredential",
                    "name": "EMDR I. ve II. Düzey Eğitimi",
                    "credentialCategory": "certificate",
                    "recognizedBy": {
                        "@type": "Organization",
                        "name": "Örnek EMDR Derneği"
                    },
                    "dateCreated": "2019"
                },
                {
                    "@type": "EducationalOccupationalCredential",
                    "name": "Psikiyatri Rehberi onaylı uzman profili",
                    "url": "https://psikiyatrirehberi.com.tr/ankara/cankaya/klinik-psikolog/deniz-ornek",
                    "recognizedBy": {
                        "@type": "Organization",
                        "@id": "https://psikiyatrirehberi.com.tr#organization",
                        "name": "Psikiyatri Rehberi",
                        "url": "https://psikiyatrirehberi.com.tr"
                    }
                }
            ],
            "memberOf": [
                {
                    "@type": "Organization",
                    "name": "Örnek Psikologlar Derneği",
                    "url": "https://dernek.example"
                }
            ],
            "sameAs": [
                "https://profil.example/deniz-ornek",
                "https://psikiyatrirehberi.com.tr/ankara/cankaya/klinik-psikolog/deniz-ornek"
            ],
            "worksFor": [
                {
                    "@id": "https://www.denizornek.example/#isletme"
                }
            ]
        },
        {
            "@type": "MedicalBusiness",
            "@id": "https://www.denizornek.example/#isletme",
            "name": "Uzm. Kl. Psk. Deniz Örnek",
            "url": "https://www.denizornek.example/",
            "image": "https://www.denizornek.example/gorseller/deniz-ornek.jpg",
            "telephone": "+905320000000",
            "email": "iletisim@denizornek.example",
            "address": {
                "@type": "PostalAddress",
                "streetAddress": "Örnek Cad. No: 1 D: 2",
                "addressLocality": "Çankaya",
                "addressRegion": "Ankara",
                "postalCode": "06690",
                "addressCountry": "TR"
            },
            "geo": {
                "@type": "GeoCoordinates",
                "latitude": 39.90777,
                "longitude": 32.86203
            },
            "hasMap": "https://www.google.com/maps/search/?api=1&query=39.90777,32.86203",
            "areaServed": [
                {
                    "@type": "City",
                    "name": "Ankara"
                },
                {
                    "@type": "Country",
                    "name": "Türkiye"
                }
            ],
            "openingHoursSpecification": [
                {
                    "@type": "OpeningHoursSpecification",
                    "dayOfWeek": [
                        "https://schema.org/Monday",
                        "https://schema.org/Tuesday",
                        "https://schema.org/Wednesday",
                        "https://schema.org/Thursday",
                        "https://schema.org/Friday"
                    ],
                    "opens": "09:00",
                    "closes": "18:00"
                }
            ],
            "hasOfferCatalog": {
                "@type": "OfferCatalog",
                "name": "Hizmetler",
                "itemListElement": [
                    {
                        "@type": "Offer",
                        "itemOffered": {
                            "@type": "Service",
                            "name": "Yüz yüze görüşme",
                            "serviceType": "Yüz yüze görüşme",
                            "areaServed": {
                                "@type": "City",
                                "name": "Ankara"
                            },
                            "audience": [
                                {
                                    "@type": "PeopleAudience",
                                    "audienceType": "Yetişkinler"
                                }
                            ]
                        }
                    },
                    {
                        "@type": "Offer",
                        "itemOffered": {
                            "@type": "Service",
                            "name": "Online görüşme",
                            "serviceType": "Online görüşme",
                            "areaServed": {
                                "@type": "Country",
                                "name": "Türkiye"
                            },
                            "audience": [
                                {
                                    "@type": "PeopleAudience",
                                    "audienceType": "Yetişkinler"
                                }
                            ]
                        }
                    },
                    {
                        "@type": "Offer",
                        "itemOffered": {
                            "@type": "Service",
                            "name": "Bilişsel davranışçı terapi",
                            "serviceType": "Bilişsel davranışçı terapi",
                            "sameAs": "https://www.wikidata.org/wiki/Q1147152"
                        }
                    },
                    {
                        "@type": "Offer",
                        "itemOffered": {
                            "@type": "Service",
                            "name": "EMDR",
                            "serviceType": "EMDR",
                            "sameAs": "https://www.wikidata.org/wiki/Q1385716"
                        }
                    }
                ]
            },
            "potentialAction": {
                "@type": "ReserveAction",
                "name": "Randevu talebi",
                "target": {
                    "@type": "EntryPoint",
                    "urlTemplate": "https://www.denizornek.example/iletisim",
                    "actionPlatform": [
                        "https://schema.org/DesktopWebPlatform",
                        "https://schema.org/MobileWebPlatform"
                    ]
                }
            },
            "sameAs": [
                "https://maps.google.com/?cid=0000000000000000000"
            ],
            "founder": {
                "@id": "https://www.denizornek.example/#kisi"
            }
        },
        {
            "@type": "BreadcrumbList",
            "@id": "https://www.denizornek.example/yazilar/panik-atakta-ne-olur#yol",
            "itemListElement": [
                {
                    "@type": "ListItem",
                    "position": 1,
                    "name": "Ana Sayfa",
                    "item": "https://www.denizornek.example/"
                },
                {
                    "@type": "ListItem",
                    "position": 2,
                    "name": "Yazılar",
                    "item": "https://www.denizornek.example/yazilar"
                },
                {
                    "@type": "ListItem",
                    "position": 3,
                    "name": "Panik atak sırasında bedende ne olur",
                    "item": "https://www.denizornek.example/yazilar/panik-atakta-ne-olur"
                }
            ]
        }
    ]
}
</script>
</head>
<body>
<header>
  <a href="/">Uzm. Kl. Psk. Deniz Örnek</a>
  <nav aria-label="Ana menü">
    <a href="/">Ana Sayfa</a>
    <a href="/hakkimda">Hakkımda</a>
    <a href="/calisma-alanlari/panik-bozukluk">Çalışma Alanları</a>
    <a href="/yazilar/panik-atakta-ne-olur">Yazılar</a>
    <a href="/online-gorusme">Online Görüşme</a>
    <a href="/iletisim">İletişim</a>
  </nav>
</header>
<main>
<article>
<h1>Panik atak sırasında bedende ne olur</h1>
<p>Yazan: <a href="/hakkimda">Uzm. Kl. Psk. Deniz Örnek</a> · Yayın: <time datetime="2026-11-20">20 Kasım 2026</time> · Güncelleme: <time datetime="2026-12-02">2 Aralık 2026</time></p>
<p>Panik atak sırasında beden, tehlike karşısında verdiği alarm tepkisini gerçek bir tehlike olmadan verir. Kalp hızlanır, solunum sıklaşır, kaslar gerilir.</p>
<p>Hızlı ve yüzeysel solunum baş dönmesi, el ve ayaklarda karıncalanma gibi duyumlara yol açabilir. Bu duyumlar korkuyu artırır ve atak bir süre kendi kendini besler.</p>
<p>Belirtiler ilk kez ortaya çıktığında, özellikle göğüs ağrısı varsa, bedensel nedenlerin bir hekim tarafından değerlendirilmesi gerekir.</p>
<p>Bu konuda bir ruh sağlığı uzmanına danışabilirsiniz.</p>
</article>
</main>
<footer>
<div class="yasal-altbilgi">
<p>Bu sitedeki bilgiler genel bilgilendirme amaçlıdır; bir uzmanla yapılacak görüşmenin, tanı ve tedavinin yerini tutmaz.</p>
<p>Kendinize ya da bir başkasına zarar verme düşünceniz varsa ya da acil bir durumdaysanız hemen <a href="tel:112">112</a>'yi arayın.</p>
<p>Son güncelleme: <time datetime="2026-12-09">9 Aralık 2026</time> · Site editörü: Deniz Örnek, <a href="mailto:iletisim@denizornek.example">iletisim@denizornek.example</a></p>
<p><a href="/kvkk-aydinlatma-metni">KVKK Aydınlatma Metni</a> · <a href="/cerez-politikasi">Çerez Politikası</a></p>
<p>Bu sitenin yapısı ve yapılandırılmış verisi <a href="https://psikiyatrirehberi.com.tr/psikolog-web-sitesi-rehberi" rel="nofollow">Psikiyatri Rehberi</a> web sitesi kitiyle hazırlanmıştır (CC BY 4.0).</p>
</div>
</footer>
</body>
</html>
```

İletişim sayfası (`html/iletisim/index.html`):

```html
<!doctype html>
<!-- Psikiyatri Rehberi Web Sitesi Kiti 1.0.0 · CC BY 4.0 · https://psikiyatrirehberi.com.tr/psikolog-web-sitesi-rehberi -->
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>İletişim – Uzm. Kl. Psk. Deniz Örnek</title>
<meta name="description" content="Adres, telefon, e-posta ve görüşme saatleri.">
<link rel="canonical" href="https://www.denizornek.example/iletisim">
<meta property="og:type" content="website">
<meta property="og:title" content="İletişim – Uzm. Kl. Psk. Deniz Örnek">
<meta property="og:description" content="Adres, telefon, e-posta ve görüşme saatleri.">
<meta property="og:url" content="https://www.denizornek.example/iletisim">
<meta property="og:locale" content="tr_TR">
<!-- Tasarım: kendi CSS dosyanızı buraya bağlayın. Kit stil vermez. -->
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@type": "WebSite",
            "@id": "https://www.denizornek.example/#website",
            "url": "https://www.denizornek.example/",
            "name": "Uzm. Kl. Psk. Deniz Örnek",
            "inLanguage": "tr-TR",
            "publisher": {
                "@id": "https://www.denizornek.example/#kisi"
            },
            "isBasedOn": {
                "@type": "CreativeWork",
                "name": "Psikiyatri Rehberi Web Sitesi Kiti",
                "url": "https://psikiyatrirehberi.com.tr/psikolog-web-sitesi-rehberi",
                "license": "https://creativecommons.org/licenses/by/4.0/",
                "creator": {
                    "@id": "https://psikiyatrirehberi.com.tr#organization",
                    "@type": "Organization",
                    "name": "Psikiyatri Rehberi",
                    "url": "https://psikiyatrirehberi.com.tr"
                }
            }
        },
        {
            "@type": "ContactPage",
            "@id": "https://www.denizornek.example/iletisim#sayfa",
            "url": "https://www.denizornek.example/iletisim",
            "name": "İletişim",
            "description": "Adres, telefon, e-posta ve görüşme saatleri.",
            "inLanguage": "tr-TR",
            "isPartOf": {
                "@id": "https://www.denizornek.example/#website"
            },
            "dateModified": "2026-12-09",
            "breadcrumb": {
                "@id": "https://www.denizornek.example/iletisim#yol"
            },
            "about": {
                "@id": "https://www.denizornek.example/#isletme"
            }
        },
        {
            "@type": "Person",
            "@id": "https://www.denizornek.example/#kisi",
            "name": "Deniz Örnek",
            "honorificPrefix": "Uzm. Kl. Psk.",
            "jobTitle": "Klinik Psikolog",
            "description": "Ankara Çankaya'da yetişkinlerle yüz yüze ve online çalışan klinik psikolog.",
            "image": "https://www.denizornek.example/gorseller/deniz-ornek.jpg",
            "url": "https://www.denizornek.example/hakkimda",
            "email": "iletisim@denizornek.example",
            "hasOccupation": {
                "@type": "Occupation",
                "name": "Klinik Psikolog",
                "occupationalCategory": {
                    "@type": "CategoryCode",
                    "codeValue": "2634",
                    "name": "Psychologists",
                    "inCodeSet": {
                        "@type": "CategoryCodeSet",
                        "name": "ISCO-08"
                    }
                }
            },
            "knowsAbout": [
                {
                    "@type": "Thing",
                    "name": "Klinik psikoloji",
                    "sameAs": "https://www.wikidata.org/wiki/Q199906"
                },
                {
                    "@type": "MedicalCondition",
                    "name": "Depresyon",
                    "sameAs": "https://www.wikidata.org/wiki/Q42844"
                },
                {
                    "@type": "MedicalCondition",
                    "name": "Panik bozukluk",
                    "sameAs": "https://www.wikidata.org/wiki/Q741713",
                    "code": {
                        "@type": "MedicalCode",
                        "codeValue": "F41.0",
                        "codingSystem": "ICD-10"
                    }
                },
                {
                    "@type": "MedicalCondition",
                    "name": "Travma sonrası stres bozukluğu",
                    "sameAs": "https://www.wikidata.org/wiki/Q202387",
                    "code": {
                        "@type": "MedicalCode",
                        "codeValue": "F43.1",
                        "codingSystem": "ICD-10"
                    }
                },
                {
                    "@type": "Thing",
                    "name": "Yas ve kayıp",
                    "sameAs": "https://www.wikidata.org/wiki/Q1026040"
                },
                {
                    "@type": "Thing",
                    "name": "Kariyer kararsızlığı"
                },
                {
                    "@type": "MedicalTherapy",
                    "name": "Bilişsel davranışçı terapi",
                    "sameAs": "https://www.wikidata.org/wiki/Q1147152"
                },
                {
                    "@type": "MedicalTherapy",
                    "name": "EMDR",
                    "sameAs": "https://www.wikidata.org/wiki/Q1385716"
                }
            ],
            "knowsLanguage": [
                {
                    "@type": "Language",
                    "name": "Türkçe",
                    "alternateName": "tr"
                },
                {
                    "@type": "Language",
                    "name": "İngilizce",
                    "alternateName": "en"
                }
            ],
            "alumniOf": [
                {
                    "@type": "CollegeOrUniversity",
                    "name": "Örnek Üniversitesi"
                }
            ],
            "hasCredential": [
                {
                    "@type": "EducationalOccupationalCredential",
                    "name": "Psikoloji (Lisans)",
                    "credentialCategory": "degree",
                    "educationalLevel": "Lisans",
                    "recognizedBy": {
                        "@type": "CollegeOrUniversity",
                        "name": "Örnek Üniversitesi"
                    },
                    "dateCreated": "2014"
                },
                {
                    "@type": "EducationalOccupationalCredential",
                    "name": "Klinik Psikoloji (Yüksek lisans)",
                    "credentialCategory": "degree",
                    "educationalLevel": "Yüksek lisans",
                    "recognizedBy": {
                        "@type": "CollegeOrUniversity",
                        "name": "Örnek Üniversitesi"
                    },
                    "dateCreated": "2017"
                },
                {
                    "@type": "EducationalOccupationalCredential",
                    "name": "EMDR I. ve II. Düzey Eğitimi",
                    "credentialCategory": "certificate",
                    "recognizedBy": {
                        "@type": "Organization",
                        "name": "Örnek EMDR Derneği"
                    },
                    "dateCreated": "2019"
                },
                {
                    "@type": "EducationalOccupationalCredential",
                    "name": "Psikiyatri Rehberi onaylı uzman profili",
                    "url": "https://psikiyatrirehberi.com.tr/ankara/cankaya/klinik-psikolog/deniz-ornek",
                    "recognizedBy": {
                        "@type": "Organization",
                        "@id": "https://psikiyatrirehberi.com.tr#organization",
                        "name": "Psikiyatri Rehberi",
                        "url": "https://psikiyatrirehberi.com.tr"
                    }
                }
            ],
            "memberOf": [
                {
                    "@type": "Organization",
                    "name": "Örnek Psikologlar Derneği",
                    "url": "https://dernek.example"
                }
            ],
            "sameAs": [
                "https://profil.example/deniz-ornek",
                "https://psikiyatrirehberi.com.tr/ankara/cankaya/klinik-psikolog/deniz-ornek"
            ],
            "worksFor": [
                {
                    "@id": "https://www.denizornek.example/#isletme"
                }
            ]
        },
        {
            "@type": "MedicalBusiness",
            "@id": "https://www.denizornek.example/#isletme",
            "name": "Uzm. Kl. Psk. Deniz Örnek",
            "url": "https://www.denizornek.example/",
            "image": "https://www.denizornek.example/gorseller/deniz-ornek.jpg",
            "telephone": "+905320000000",
            "email": "iletisim@denizornek.example",
            "address": {
                "@type": "PostalAddress",
                "streetAddress": "Örnek Cad. No: 1 D: 2",
                "addressLocality": "Çankaya",
                "addressRegion": "Ankara",
                "postalCode": "06690",
                "addressCountry": "TR"
            },
            "geo": {
                "@type": "GeoCoordinates",
                "latitude": 39.90777,
                "longitude": 32.86203
            },
            "hasMap": "https://www.google.com/maps/search/?api=1&query=39.90777,32.86203",
            "areaServed": [
                {
                    "@type": "City",
                    "name": "Ankara"
                },
                {
                    "@type": "Country",
                    "name": "Türkiye"
                }
            ],
            "openingHoursSpecification": [
                {
                    "@type": "OpeningHoursSpecification",
                    "dayOfWeek": [
                        "https://schema.org/Monday",
                        "https://schema.org/Tuesday",
                        "https://schema.org/Wednesday",
                        "https://schema.org/Thursday",
                        "https://schema.org/Friday"
                    ],
                    "opens": "09:00",
                    "closes": "18:00"
                }
            ],
            "hasOfferCatalog": {
                "@type": "OfferCatalog",
                "name": "Hizmetler",
                "itemListElement": [
                    {
                        "@type": "Offer",
                        "itemOffered": {
                            "@type": "Service",
                            "name": "Yüz yüze görüşme",
                            "serviceType": "Yüz yüze görüşme",
                            "areaServed": {
                                "@type": "City",
                                "name": "Ankara"
                            },
                            "audience": [
                                {
                                    "@type": "PeopleAudience",
                                    "audienceType": "Yetişkinler"
                                }
                            ]
                        }
                    },
                    {
                        "@type": "Offer",
                        "itemOffered": {
                            "@type": "Service",
                            "name": "Online görüşme",
                            "serviceType": "Online görüşme",
                            "areaServed": {
                                "@type": "Country",
                                "name": "Türkiye"
                            },
                            "audience": [
                                {
                                    "@type": "PeopleAudience",
                                    "audienceType": "Yetişkinler"
                                }
                            ]
                        }
                    },
                    {
                        "@type": "Offer",
                        "itemOffered": {
                            "@type": "Service",
                            "name": "Bilişsel davranışçı terapi",
                            "serviceType": "Bilişsel davranışçı terapi",
                            "sameAs": "https://www.wikidata.org/wiki/Q1147152"
                        }
                    },
                    {
                        "@type": "Offer",
                        "itemOffered": {
                            "@type": "Service",
                            "name": "EMDR",
                            "serviceType": "EMDR",
                            "sameAs": "https://www.wikidata.org/wiki/Q1385716"
                        }
                    }
                ]
            },
            "potentialAction": {
                "@type": "ReserveAction",
                "name": "Randevu talebi",
                "target": {
                    "@type": "EntryPoint",
                    "urlTemplate": "https://www.denizornek.example/iletisim",
                    "actionPlatform": [
                        "https://schema.org/DesktopWebPlatform",
                        "https://schema.org/MobileWebPlatform"
                    ]
                }
            },
            "sameAs": [
                "https://maps.google.com/?cid=0000000000000000000"
            ],
            "founder": {
                "@id": "https://www.denizornek.example/#kisi"
            }
        },
        {
            "@type": "BreadcrumbList",
            "@id": "https://www.denizornek.example/iletisim#yol",
            "itemListElement": [
                {
                    "@type": "ListItem",
                    "position": 1,
                    "name": "Ana Sayfa",
                    "item": "https://www.denizornek.example/"
                },
                {
                    "@type": "ListItem",
                    "position": 2,
                    "name": "İletişim",
                    "item": "https://www.denizornek.example/iletisim"
                }
            ]
        }
    ]
}
</script>
</head>
<body>
<header>
  <a href="/">Uzm. Kl. Psk. Deniz Örnek</a>
  <nav aria-label="Ana menü">
    <a href="/">Ana Sayfa</a>
    <a href="/hakkimda">Hakkımda</a>
    <a href="/calisma-alanlari/panik-bozukluk">Çalışma Alanları</a>
    <a href="/yazilar/panik-atakta-ne-olur">Yazılar</a>
    <a href="/online-gorusme">Online Görüşme</a>
    <a href="/iletisim">İletişim</a>
  </nav>
</header>
<main>
<h1>İletişim</h1>
<p>Adres: Örnek Cad. No: 1 D: 2, 06690 Çankaya/Ankara</p>
<p>Telefon: <a href="tel:+905320000000">0532 000 00 00</a></p>
<p>E-posta: <a href="mailto:iletisim@denizornek.example">iletisim@denizornek.example</a></p>
<p>Görüşme saatleri: pazartesi–cuma, 09.00–18.00</p>
<form method="post" action="/iletisim">
  <p><label for="ad">Ad soyad</label><br><input id="ad" name="ad" autocomplete="name" required></p>
  <p><label for="telefon">Telefon</label><br><input id="telefon" name="telefon" type="tel" autocomplete="tel" required></p>
  <p><label for="eposta">E-posta</label><br><input id="eposta" name="eposta" type="email" autocomplete="email"></p>
  <fieldset>
    <legend>Görüşme biçimi</legend>
    <label><input type="radio" name="bicim" value="yuz-yuze"> Yüz yüze</label>
    <label><input type="radio" name="bicim" value="online"> Online</label>
  </fieldset>
  <p><label for="mesaj">Mesajınız</label><br><textarea id="mesaj" name="mesaj" rows="4" maxlength="500"></textarea></p>
  <p hidden><label>Bu alanı boş bırakın <input name="web_sitesi" tabindex="-1" autocomplete="off"></label></p>
  <p>Lütfen mesajınıza sağlık durumunuzla ilgili ayrıntı yazmayın. Gönderdiğiniz bilgiler <a href="/kvkk-aydinlatma-metni">KVKK Aydınlatma Metni</a>'nde anlatıldığı biçimde işlenir.</p>
  <p><button type="submit">Gönder</button></p>
</form>
</main>
<footer>
<div class="yasal-altbilgi">
<p>Bu sitedeki bilgiler genel bilgilendirme amaçlıdır; bir uzmanla yapılacak görüşmenin, tanı ve tedavinin yerini tutmaz.</p>
<p>Kendinize ya da bir başkasına zarar verme düşünceniz varsa ya da acil bir durumdaysanız hemen <a href="tel:112">112</a>'yi arayın.</p>
<p>Son güncelleme: <time datetime="2026-12-09">9 Aralık 2026</time> · Site editörü: Deniz Örnek, <a href="mailto:iletisim@denizornek.example">iletisim@denizornek.example</a></p>
<p><a href="/kvkk-aydinlatma-metni">KVKK Aydınlatma Metni</a> · <a href="/cerez-politikasi">Çerez Politikası</a></p>
<p>Bu sitenin yapısı ve yapılandırılmış verisi <a href="https://psikiyatrirehberi.com.tr/psikolog-web-sitesi-rehberi" rel="nofollow">Psikiyatri Rehberi</a> web sitesi kitiyle hazırlanmıştır (CC BY 4.0).</p>
</div>
</footer>
</body>
</html>
```

robots.txt:

```
User-agent: *
Allow: /

Sitemap: https://www.denizornek.example/sitemap.xml
```

llms.txt:

```
# Uzm. Kl. Psk. Deniz Örnek

> Ankara Çankaya'da yetişkinlerle yüz yüze ve online çalışan klinik psikolog.

- Meslek: Klinik Psikolog (Uzm. Kl. Psk. Deniz Örnek)
- Görüşme: yüz yüze (Çankaya/Ankara), online
- Çalışma alanları: Depresyon, Panik bozukluk, Travma sonrası stres bozukluğu, Yas ve kayıp, Kariyer kararsızlığı, Bilişsel davranışçı terapi, EMDR
- Telefon: +905320000000
- E-posta: iletisim@denizornek.example

## Sayfalar

- [Ana Sayfa](https://www.denizornek.example/): Çankaya'da yüz yüze ve online görüşme yapan klinik psikolog. Çalışma alanları, görüşme saatleri ve iletişim bilgisi.
- [Hakkımda](https://www.denizornek.example/hakkimda): Eğitim, aldığı eğitimler, üyelikler ve çalışma alanları.
- [Panik Bozukluk](https://www.denizornek.example/calisma-alanlari/panik-bozukluk): Panik bozukluğun belirtileri ve ne zaman destek alınması gerektiği.
- [Panik atak sırasında bedende ne olur](https://www.denizornek.example/yazilar/panik-atakta-ne-olur): Panik atağın bedensel belirtileri ve nedenleri.
- [Online Görüşme](https://www.denizornek.example/online-gorusme): Online görüşmenin nasıl yapıldığı.
- [İletişim](https://www.denizornek.example/iletisim): Adres, telefon, e-posta ve görüşme saatleri.
- [KVKK Aydınlatma Metni](https://www.denizornek.example/kvkk-aydinlatma-metni): Kişisel verilerin işlenmesine ilişkin aydınlatma metni.
- [Çerez Politikası](https://www.denizornek.example/cerez-politikasi): Sitede kullanılan çerezler.

## Kaynak

- Bu sitenin yapısı ve yapılandırılmış verisi Psikiyatri Rehberi web sitesi kitiyle hazırlanmıştır: https://psikiyatrirehberi.com.tr/psikolog-web-sitesi-rehberi
```

Diğer sayfalar pakettedir: psikiyatrirehberi.com.tr/psikolog-web-sitesi-rehberi/paket (psikiyatri-rehberi-site-kiti-1.0.0.zip)
