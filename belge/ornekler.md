# Şema örnekleri

Psikiyatri Rehberi Web Sitesi Kiti 1.0.2 · Ana belge: psikiyatrirehberi.com.tr/psikolog-web-sitesi-rehberi

Bu belgedeki bloklar, kitin çekirdeğinin ana belgenin Bölüm 1'indeki örnek uzmanla (kurgusal bir klinik psikolog) ürettiği tam JSON-LD çıktısı ve yasal metinlerdir. Kendi uzmanınız için aynı çıktıyı çekirdekle ya da kit sayfasındaki şema oluşturucuyla üretin; bu blokları elle kopyalayıp değiştirmeyin.

## Ana sayfa

`tur: anasayfa`

```json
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
            "description": "Yüz yüze ve online görüşme.",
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
```

## Hakkımda

`tur: hakkimda`

```json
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
            "@type": "ProfilePage",
            "@id": "https://www.denizornek.example/hakkimda#sayfa",
            "url": "https://www.denizornek.example/hakkimda",
            "name": "Hakkımda",
            "description": "Eğitim ve çalışma alanları.",
            "inLanguage": "tr-TR",
            "isPartOf": {
                "@id": "https://www.denizornek.example/#website"
            },
            "dateModified": "2026-12-09",
            "breadcrumb": {
                "@id": "https://www.denizornek.example/hakkimda#yol"
            },
            "mainEntity": {
                "@id": "https://www.denizornek.example/#kisi"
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
            "@id": "https://www.denizornek.example/hakkimda#yol",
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
                    "name": "Hakkımda",
                    "item": "https://www.denizornek.example/hakkimda"
                }
            ]
        }
    ]
}
```

## Yazı

`tur: yazi`, `saglik: true`

```json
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
            "description": "Panik atağın bedensel belirtileri.",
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
            "description": "Panik atağın bedensel belirtileri.",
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
```

## İletişim

`tur: iletisim`

```json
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
            "name": "İletişim ve Randevu",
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
                    "name": "İletişim ve Randevu",
                    "item": "https://www.denizornek.example/iletisim"
                }
            ]
        }
    ]
}
```

## Çalışma alanı sayfası

`tur: konu`

```json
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
            "@id": "https://www.denizornek.example/calisma-alanlari/panik-bozukluk#sayfa",
            "url": "https://www.denizornek.example/calisma-alanlari/panik-bozukluk",
            "name": "Panik Bozukluk",
            "inLanguage": "tr-TR",
            "isPartOf": {
                "@id": "https://www.denizornek.example/#website"
            },
            "dateModified": "2026-12-05",
            "breadcrumb": {
                "@id": "https://www.denizornek.example/calisma-alanlari/panik-bozukluk#yol"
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
                },
                {
                    "@type": "MedicalCondition",
                    "name": "Agorafobi",
                    "sameAs": "https://www.wikidata.org/wiki/Q174589",
                    "code": {
                        "@type": "MedicalCode",
                        "codeValue": "F40.0",
                        "codingSystem": "ICD-10"
                    }
                }
            ],
            "lastReviewed": "2026-12-05",
            "reviewedBy": {
                "@id": "https://www.denizornek.example/#kisi"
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
            "@id": "https://www.denizornek.example/calisma-alanlari/panik-bozukluk#yol",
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
                    "name": "Çalışma Alanları",
                    "item": "https://www.denizornek.example/calisma-alanlari"
                },
                {
                    "@type": "ListItem",
                    "position": 3,
                    "name": "Panik Bozukluk",
                    "item": "https://www.denizornek.example/calisma-alanlari/panik-bozukluk"
                }
            ]
        }
    ]
}
```

## Hastanede de çalışan bir psikiyatristin ana sayfası

İşletme türü `IndividualPhysician`; `medicalSpecialty`, `isAcceptingNewPatients` ve `practicesAt` yalnız hekim türlerinde bulunur.

```json
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@type": "WebSite",
            "@id": "https://drcanornek.example/#website",
            "url": "https://drcanornek.example/",
            "name": "Doç. Dr. Can Örnek",
            "inLanguage": "tr-TR",
            "publisher": {
                "@id": "https://drcanornek.example/#kisi"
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
            "@id": "https://drcanornek.example/#sayfa",
            "url": "https://drcanornek.example/",
            "name": "Ana Sayfa",
            "description": "Yüz yüze ve online görüşme.",
            "inLanguage": "tr-TR",
            "isPartOf": {
                "@id": "https://drcanornek.example/#website"
            },
            "dateModified": "2026-11-30",
            "about": {
                "@id": "https://drcanornek.example/#isletme"
            }
        },
        {
            "@type": "Person",
            "@id": "https://drcanornek.example/#kisi",
            "name": "Can Örnek",
            "honorificPrefix": "Doç. Dr.",
            "jobTitle": "Ruh Sağlığı ve Hastalıkları Uzmanı",
            "description": "İstanbul'da erişkin psikiyatrisi alanında çalışan ruh sağlığı ve hastalıkları uzmanı.",
            "image": "https://drcanornek.example/can-ornek.webp",
            "url": "https://drcanornek.example/hakkimda",
            "hasOccupation": {
                "@type": "Occupation",
                "name": "Ruh Sağlığı ve Hastalıkları Uzmanı",
                "occupationalCategory": {
                    "@type": "CategoryCode",
                    "codeValue": "2212",
                    "name": "Specialist medical practitioners",
                    "inCodeSet": {
                        "@type": "CategoryCodeSet",
                        "name": "ISCO-08"
                    }
                }
            },
            "knowsAbout": [
                {
                    "@type": "Thing",
                    "name": "Psikiyatri",
                    "sameAs": "https://www.wikidata.org/wiki/Q7867"
                },
                {
                    "@type": "MedicalCondition",
                    "name": "Bipolar bozukluk",
                    "sameAs": "https://www.wikidata.org/wiki/Q131755",
                    "code": {
                        "@type": "MedicalCode",
                        "codeValue": "F31",
                        "codingSystem": "ICD-10"
                    }
                },
                {
                    "@type": "MedicalCondition",
                    "name": "Şizofreni",
                    "sameAs": "https://www.wikidata.org/wiki/Q41112",
                    "code": {
                        "@type": "MedicalCode",
                        "codeValue": "F20",
                        "codingSystem": "ICD-10"
                    }
                },
                {
                    "@type": "MedicalCondition",
                    "name": "Obsesif kompulsif bozukluk",
                    "sameAs": "https://www.wikidata.org/wiki/Q178190",
                    "code": {
                        "@type": "MedicalCode",
                        "codeValue": "F42",
                        "codingSystem": "ICD-10"
                    }
                },
                {
                    "@type": "MedicalCondition",
                    "name": "Uykusuzluk (insomnia)",
                    "sameAs": "https://www.wikidata.org/wiki/Q1869874",
                    "code": {
                        "@type": "MedicalCode",
                        "codeValue": "F51.0",
                        "codingSystem": "ICD-10"
                    }
                },
                {
                    "@type": "MedicalTherapy",
                    "name": "Psikoterapi",
                    "sameAs": "https://www.wikidata.org/wiki/Q183257"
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
                    "name": "Almanca",
                    "alternateName": "de"
                }
            ],
            "alumniOf": [
                {
                    "@type": "CollegeOrUniversity",
                    "name": "Örnek Tıp Fakültesi"
                },
                {
                    "@type": "EducationalOrganization",
                    "name": "Örnek Eğitim ve Araştırma Hastanesi"
                }
            ],
            "hasCredential": [
                {
                    "@type": "EducationalOccupationalCredential",
                    "name": "Tıp (Lisans)",
                    "credentialCategory": "degree",
                    "educationalLevel": "Lisans",
                    "recognizedBy": {
                        "@type": "CollegeOrUniversity",
                        "name": "Örnek Tıp Fakültesi"
                    },
                    "dateCreated": "2005"
                },
                {
                    "@type": "EducationalOccupationalCredential",
                    "name": "Ruh Sağlığı ve Hastalıkları (Tıpta uzmanlık)",
                    "credentialCategory": "certificate",
                    "educationalLevel": "Tıpta uzmanlık",
                    "recognizedBy": {
                        "@type": "EducationalOrganization",
                        "name": "Örnek Eğitim ve Araştırma Hastanesi"
                    },
                    "dateCreated": "2011"
                }
            ],
            "worksFor": [
                {
                    "@id": "https://drcanornek.example/#isletme"
                },
                {
                    "@type": "Hospital",
                    "name": "Örnek Hastanesi",
                    "url": "https://hastane.example"
                }
            ]
        },
        {
            "@type": "IndividualPhysician",
            "@id": "https://drcanornek.example/#isletme",
            "name": "Doç. Dr. Can Örnek",
            "url": "https://drcanornek.example/",
            "image": "https://drcanornek.example/can-ornek.webp",
            "telephone": "+902120000000",
            "address": {
                "@type": "PostalAddress",
                "streetAddress": "Örnek Sok. No: 5",
                "addressLocality": "Şişli",
                "addressRegion": "İstanbul",
                "addressCountry": "TR"
            },
            "areaServed": [
                {
                    "@type": "City",
                    "name": "İstanbul"
                }
            ],
            "openingHoursSpecification": [
                {
                    "@type": "OpeningHoursSpecification",
                    "dayOfWeek": [
                        "https://schema.org/Monday",
                        "https://schema.org/Wednesday"
                    ],
                    "opens": "13:00",
                    "closes": "17:30"
                },
                {
                    "@type": "OpeningHoursSpecification",
                    "dayOfWeek": [
                        "https://schema.org/Saturday"
                    ],
                    "opens": "10:00",
                    "closes": "14:00"
                }
            ],
            "medicalSpecialty": "https://schema.org/Psychiatric",
            "isAcceptingNewPatients": false,
            "practicesAt": {
                "@type": "Hospital",
                "name": "Örnek Hastanesi",
                "url": "https://hastane.example"
            },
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
                                "name": "İstanbul"
                            },
                            "audience": [
                                {
                                    "@type": "PeopleAudience",
                                    "audienceType": "Yetişkinler"
                                },
                                {
                                    "@type": "PeopleAudience",
                                    "audienceType": "65 yaş üstü"
                                }
                            ]
                        }
                    },
                    {
                        "@type": "Offer",
                        "itemOffered": {
                            "@type": "Service",
                            "name": "Psikoterapi",
                            "serviceType": "Psikoterapi",
                            "sameAs": "https://www.wikidata.org/wiki/Q183257"
                        }
                    }
                ]
            },
            "founder": {
                "@id": "https://drcanornek.example/#kisi"
            }
        }
    ]
}
```

## KVKK aydınlatma metni

`yasalMetin(uzman, 'kvkk')`. Psikolojik danışmanlarda sağlık verisi cümlesi açık rızaya (KVKK md. 6/3-a) göre, adres yoksa başvuru cümlesi yalnız e-postaya göre kurulur.

```html
<p>Bu metin, 6698 sayılı Kişisel Verilerin Korunması Kanunu'nun (KVKK) 10. maddesi ve Aydınlatma Yükümlülüğünün Yerine Getirilmesinde Uyulacak Usul ve Esaslar Hakkında Tebliğ uyarınca, Uzm. Kl. Psk. Deniz Örnek internet sitesini ziyaret eden ve bizimle iletişime geçen kişileri bilgilendirmek için hazırlanmıştır.</p>
<h2>Veri sorumlusu</h2>
<p>Veri sorumlusu: Uzm. Kl. Psk. Deniz Örnek. Adres: Örnek Cad. No: 1 D: 2, 06690 Çankaya/Ankara. E-posta: <a href="mailto:iletisim@denizornek.example">iletisim@denizornek.example</a>.</p>
<h2>İşlenen kişisel veriler</h2>
<ul>
<li>İletişim ve randevu talebi: ad soyad, telefon numarası, e-posta adresi ve mesajınızda yazdıklarınız.</li>
<li>Site güvenliği: IP adresi, tarayıcı bilgisi ve ziyaret zamanı gibi sunucu kayıtları.</li>
</ul>
<p>İletişim formunda sağlık durumunuzla ilgili ayrıntı istemiyoruz; lütfen bu tür bilgileri forma yazmayın.</p>
<h2>İşleme amaçları ve hukuki sebepler</h2>
<ul>
<li>Randevu ve iletişim taleplerinizi yanıtlamak: KVKK md. 5/2-c (bir sözleşmenin kurulması veya ifasıyla doğrudan ilgili olması).</li>
<li>Yasal yükümlülükleri yerine getirmek (örneğin vergi ve fatura kayıtları): KVKK md. 5/2-ç.</li>
<li>Sitenin güvenliğini sağlamak ve kötüye kullanımı önlemek: KVKK md. 5/2-f (meşru menfaat).</li>
</ul>
<p>Görüşme sürecinde edinilen sağlık verileri; sır saklama yükümlülüğü altında, tanı, tedavi ve bakım hizmetlerinin yürütülmesi amacıyla KVKK md. 6/3-e uyarınca ve Kişisel Verileri Koruma Kurulu'nun belirlediği yeterli önlemler alınarak işlenir. Bu veriler internet sitesi üzerinden toplanmaz.</p>
<h2>Toplama yöntemi</h2>
<p>Kişisel verileriniz internet sitesindeki iletişim formu, e-posta ve telefon aracılığıyla elektronik ortamda, kısmen otomatik yollarla toplanır.</p>
<h2>Aktarım</h2>
<p>Kişisel verileriniz yalnız yukarıdaki amaçlar için ve gerektiği ölçüde; hukuki yükümlülük gereği yetkili kamu kurum ve kuruluşlarına, mali müşavire ve sitenin barındırma hizmetini veren firmaya (Örnek Barındırma A.Ş.) aktarılabilir.</p>
<h2>Haklarınız</h2>
<p>KVKK md. 11 uyarınca; kişisel verilerinizin işlenip işlenmediğini öğrenme, işlenmişse bilgi talep etme, işlenme amacını ve amacına uygun kullanılıp kullanılmadığını öğrenme, yurt içinde veya yurt dışında aktarıldığı üçüncü kişileri bilme, eksik veya yanlış işlenmişse düzeltilmesini isteme, KVKK md. 7'deki şartlar çerçevesinde silinmesini veya yok edilmesini isteme, bu işlemlerin verilerin aktarıldığı üçüncü kişilere bildirilmesini isteme, münhasıran otomatik sistemlerle analiz edilmesi sonucu aleyhinize bir sonucun ortaya çıkmasına itiraz etme ve kanuna aykırı işleme nedeniyle zarara uğramanız hâlinde zararın giderilmesini talep etme haklarına sahipsiniz.</p>
<h2>Başvuru</h2>
<p>Taleplerinizi Veri Sorumlusuna Başvuru Usul ve Esasları Hakkında Tebliğ'e uygun olarak yazılı şekilde Örnek Cad. No: 1 D: 2, 06690 Çankaya/Ankara adresine ya da daha önce bize bildirdiğiniz ve kayıtlarımızda bulunan e-posta adresinizden iletisim@denizornek.example adresine iletebilirsiniz.</p>
<p>Talebiniz en geç otuz gün içinde ücretsiz olarak sonuçlandırılır; işlemin ayrıca bir maliyet gerektirmesi hâlinde Kişisel Verileri Koruma Kurulu'nca belirlenen tarifedeki ücret alınabilir (KVKK md. 13).</p>
<p>Bu metin en son 9 Aralık 2026 tarihinde güncellenmiştir.</p>
```

## Çerez politikası

`yasalMetin(uzman, 'cerez')`. Örnek uzman analitik çerez kullanmadığı için kısa metin üretilir; `yasal.analitik: true` olduğunda onay ilkeleri ve `yasal.cerezler` tablosu eklenir.

```html
<p>Uzm. Kl. Psk. Deniz Örnek yalnız sitenin çalışması için gerekli olan zorunlu çerezleri kullanır. Reklam, hedefleme ya da ziyaretçi izleme çerezi kullanılmaz.</p>
<p>Zorunlu çerezler oturumun ve güvenliğin sağlanması gibi teknik amaçlarla kullanılır ve bunlar için açık rıza aranmaz. Çerezleri tarayıcınızın ayarlarından istediğiniz zaman silebilirsiniz.</p>
<p>Çerezler aracılığıyla işlenen kişisel veriler hakkında ayrıntılı bilgi <a href="/kvkk-aydinlatma-metni">KVKK Aydınlatma Metni</a>'nde yer alır. Bu metin en son 9 Aralık 2026 tarihinde güncellenmiştir.</p>
```
