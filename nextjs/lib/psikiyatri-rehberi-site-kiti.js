/*! Psikiyatri Rehberi Web Sitesi Kiti · şema çekirdeği (JavaScript)
 *  Sürüm ve belgeler: https://psikiyatrirehberi.com.tr/psikolog-web-sitesi-rehberi
 *  Lisans: CC BY 4.0 (https://creativecommons.org/licenses/by/4.0/deed.tr). Atıf koşulu belgelerde.
 *  Aynı girdiden PHP çekirdeğiyle (psikiyatri-rehberi-site-kiti.php) birebir aynı JSON-LD'yi üretir.
 *  Bağımlılık yok; tarayıcıda, Node.js'te ve Next.js'te çalışır. */

export const KIT = {
  ad: 'Psikiyatri Rehberi Web Sitesi Kiti',
  surum: '1.0.0',
  url: 'https://psikiyatrirehberi.com.tr/psikolog-web-sitesi-rehberi',
  lisans: 'https://creativecommons.org/licenses/by/4.0/',
};

// VERI-BASLA (araclar/derle.py veri/*.json dosyalarından doldurur; elle değiştirmeyin)
export const MESLEKLER = {
  "psikolog": {
    "ad": "Psikolog",
    "unvanlar": [
      "Psk."
    ],
    "sart": "Psikoloji lisans diploması.",
    "saglik_meslegi": true,
    "isletme_tipi": "MedicalBusiness",
    "isco": "2634",
    "isco_ad": "Psychologists",
    "alan": "psikoloji",
    "tibbi_brans": null
  },
  "uzman_psikolog": {
    "ad": "Uzman Psikolog",
    "unvanlar": [
      "Uzm. Psk."
    ],
    "sart": "Psikoloji lisansı üzerine psikoloji alanında yüksek lisans.",
    "saglik_meslegi": true,
    "isletme_tipi": "MedicalBusiness",
    "isco": "2634",
    "isco_ad": "Psychologists",
    "alan": "psikoloji",
    "tibbi_brans": null
  },
  "klinik_psikolog": {
    "ad": "Klinik Psikolog",
    "unvanlar": [
      "Uzm. Kl. Psk.",
      "Kl. Psk."
    ],
    "sart": "1219 sayılı Kanun ek madde 13(a): psikoloji ya da psikolojik danışma ve rehberlik lisansı üzerine klinik psikoloji yüksek lisansı; ya da başka bir lisans üzerine psikoloji veya klinik psikoloji yüksek lisansına ek olarak klinik psikoloji doktorası.",
    "saglik_meslegi": true,
    "isletme_tipi": "MedicalBusiness",
    "isco": "2634",
    "isco_ad": "Psychologists",
    "alan": "klinik-psikoloji",
    "tibbi_brans": null
  },
  "psikolojik_danisman": {
    "ad": "Psikolojik Danışman",
    "unvanlar": [
      "Psk. Dan."
    ],
    "sart": "Psikolojik danışma ve rehberlik (PDR) lisans diploması. 1219 sayılı Kanun'da sağlık meslek mensubu olarak sayılmaz; psikolog unvanı kullanılamaz.",
    "saglik_meslegi": false,
    "isletme_tipi": "LocalBusiness",
    "isco": "2635",
    "isco_ad": "Social work and counselling professionals",
    "alan": "psikolojik-danismanlik",
    "tibbi_brans": null
  },
  "psikiyatrist": {
    "ad": "Psikiyatrist",
    "tam_ad": "Ruh Sağlığı ve Hastalıkları Uzmanı",
    "unvanlar": [
      "Uzm. Dr.",
      "Doç. Dr.",
      "Prof. Dr."
    ],
    "sart": "Tıp fakültesi diploması ve Ruh Sağlığı ve Hastalıkları alanında tıpta uzmanlık belgesi.",
    "saglik_meslegi": true,
    "isletme_tipi": "IndividualPhysician",
    "isco": "2212",
    "isco_ad": "Specialist medical practitioners",
    "alan": "psikiyatri",
    "tibbi_brans": "https://schema.org/Psychiatric"
  },
  "cocuk_psikiyatristi": {
    "ad": "Çocuk ve Ergen Psikiyatristi",
    "tam_ad": "Çocuk ve Ergen Ruh Sağlığı ve Hastalıkları Uzmanı",
    "unvanlar": [
      "Uzm. Dr.",
      "Doç. Dr.",
      "Prof. Dr."
    ],
    "sart": "Tıp fakültesi diploması ve Çocuk ve Ergen Ruh Sağlığı ve Hastalıkları alanında tıpta uzmanlık belgesi.",
    "saglik_meslegi": true,
    "isletme_tipi": "IndividualPhysician",
    "isco": "2212",
    "isco_ad": "Specialist medical practitioners",
    "alan": "cocuk-ergen-psikiyatrisi",
    "tibbi_brans": "https://schema.org/Psychiatric"
  }
};
export const KONULAR = {
  "psikoloji": {
    "ad": "Psikoloji",
    "en": "Psychology",
    "grup": "alan",
    "tip": "Thing",
    "wikidata": "Q9418",
    "icd10": null
  },
  "klinik-psikoloji": {
    "ad": "Klinik psikoloji",
    "en": "Clinical psychology",
    "grup": "alan",
    "tip": "Thing",
    "wikidata": "Q199906",
    "icd10": null
  },
  "psikolojik-danismanlik": {
    "ad": "Psikolojik danışmanlık",
    "en": "Counseling psychology",
    "grup": "alan",
    "tip": "Thing",
    "wikidata": "Q12166572",
    "icd10": null
  },
  "psikiyatri": {
    "ad": "Psikiyatri",
    "en": "Psychiatry",
    "grup": "alan",
    "tip": "Thing",
    "wikidata": "Q7867",
    "icd10": null
  },
  "cocuk-ergen-psikiyatrisi": {
    "ad": "Çocuk ve ergen psikiyatrisi",
    "en": "Child and adolescent psychiatry",
    "grup": "alan",
    "tip": "Thing",
    "wikidata": "Q1741745",
    "icd10": null
  },
  "depresyon": {
    "ad": "Depresyon",
    "en": "Major depressive disorder",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q42844",
    "icd10": null
  },
  "anksiyete-bozukluklari": {
    "ad": "Anksiyete bozuklukları",
    "en": "Anxiety disorder",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q544006",
    "icd10": null
  },
  "yaygin-anksiyete": {
    "ad": "Yaygın anksiyete bozukluğu",
    "en": "Generalized anxiety disorder",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q845224",
    "icd10": null
  },
  "panik-bozukluk": {
    "ad": "Panik bozukluk",
    "en": "Panic disorder",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q741713",
    "icd10": "F41.0"
  },
  "sosyal-anksiyete": {
    "ad": "Sosyal anksiyete bozukluğu",
    "en": "Social anxiety disorder",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q281928",
    "icd10": "F40.1"
  },
  "agorafobi": {
    "ad": "Agorafobi",
    "en": "Agoraphobia",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q174589",
    "icd10": "F40.0"
  },
  "ozgul-fobi": {
    "ad": "Özgül fobiler",
    "en": "Specific phobia",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q2015728",
    "icd10": null
  },
  "okb": {
    "ad": "Obsesif kompulsif bozukluk",
    "en": "Obsessive-compulsive disorder",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q178190",
    "icd10": "F42"
  },
  "tssb": {
    "ad": "Travma sonrası stres bozukluğu",
    "en": "Post-traumatic stress disorder",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q202387",
    "icd10": "F43.1"
  },
  "uyum-bozuklugu": {
    "ad": "Uyum bozukluğu",
    "en": "Adjustment disorder",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q317158",
    "icd10": "F43.2"
  },
  "dehb": {
    "ad": "Dikkat eksikliği ve hiperaktivite bozukluğu",
    "en": "Attention deficit hyperactivity disorder",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q181923",
    "icd10": "F90.0"
  },
  "otizm": {
    "ad": "Otizm spektrum bozukluğu",
    "en": "Autism spectrum disorder",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q1436063",
    "icd10": null
  },
  "ogrenme-guclugu": {
    "ad": "Özgül öğrenme güçlüğü",
    "en": "Learning disability",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q860740",
    "icd10": null
  },
  "bipolar": {
    "ad": "Bipolar bozukluk",
    "en": "Bipolar disorder",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q131755",
    "icd10": "F31"
  },
  "sizofreni": {
    "ad": "Şizofreni",
    "en": "Schizophrenia",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q41112",
    "icd10": "F20"
  },
  "psikoz": {
    "ad": "Psikoz",
    "en": "Psychosis",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q170082",
    "icd10": null
  },
  "kisilik-bozukluklari": {
    "ad": "Kişilik bozuklukları",
    "en": "Personality disorder",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q270673",
    "icd10": "F60"
  },
  "sinirda-kisilik": {
    "ad": "Sınırda (borderline) kişilik bozukluğu",
    "en": "Borderline personality disorder",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q208166",
    "icd10": "F60.3"
  },
  "yeme-bozukluklari": {
    "ad": "Yeme bozuklukları",
    "en": "Eating disorder",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q373822",
    "icd10": "F50"
  },
  "anoreksiya": {
    "ad": "Anoreksiya nervoza",
    "en": "Anorexia nervosa",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q131749",
    "icd10": "F50.0"
  },
  "bulimiya": {
    "ad": "Bulimiya nervoza",
    "en": "Bulimia nervosa",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q64513386",
    "icd10": "F50.2"
  },
  "uykusuzluk": {
    "ad": "Uykusuzluk (insomnia)",
    "en": "Insomnia",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q1869874",
    "icd10": "F51.0"
  },
  "uyku-bozukluklari": {
    "ad": "Uyku bozuklukları",
    "en": "Sleep disorder",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q177190",
    "icd10": null
  },
  "madde-bagimliligi": {
    "ad": "Madde bağımlılığı",
    "en": "Substance dependence",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q3378593",
    "icd10": null
  },
  "alkol-bagimliligi": {
    "ad": "Alkol bağımlılığı",
    "en": "Alcohol dependence",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q4713263",
    "icd10": "F10.2"
  },
  "nikotin-bagimliligi": {
    "ad": "Sigara (nikotin) bağımlılığı",
    "en": "Nicotine dependence",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q18553444",
    "icd10": null
  },
  "kumar-bagimliligi": {
    "ad": "Kumar bağımlılığı",
    "en": "Problem gambling",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q748309",
    "icd10": "F63.0"
  },
  "internet-bagimliligi": {
    "ad": "İnternet bağımlılığı",
    "en": "Internet use disorder",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q831735",
    "icd10": null
  },
  "oyun-bagimliligi": {
    "ad": "Oyun bağımlılığı",
    "en": "Video game addiction",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q16058933",
    "icd10": null
  },
  "dogum-sonrasi-depresyon": {
    "ad": "Doğum sonrası depresyon",
    "en": "Postpartum depression",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q935129",
    "icd10": null
  },
  "hastalik-kaygisi": {
    "ad": "Hastalık kaygısı (hipokondri)",
    "en": "Hypochondriasis",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q105434",
    "icd10": null
  },
  "somatik-belirti": {
    "ad": "Somatik belirti bozukluğu",
    "en": "Somatic symptom disorder",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q936549",
    "icd10": null
  },
  "ayrilma-kaygisi": {
    "ad": "Ayrılma kaygısı bozukluğu",
    "en": "Separation anxiety disorder",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q2300749",
    "icd10": "F93.0"
  },
  "secici-mutizm": {
    "ad": "Seçici konuşmazlık (selektif mutizm)",
    "en": "Selective mutism",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q377493",
    "icd10": "F94.0"
  },
  "okul-reddi": {
    "ad": "Okul reddi",
    "en": "School refusal",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q1316515",
    "icd10": null
  },
  "tik-bozukluklari": {
    "ad": "Tik bozuklukları",
    "en": "Tic disorder",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q1077139",
    "icd10": null
  },
  "enurezis": {
    "ad": "Altını ıslatma (enürezis)",
    "en": "Enuresis",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q318005",
    "icd10": "F98.0"
  },
  "trikotillomani": {
    "ad": "Saç yolma (trikotillomani)",
    "en": "Trichotillomania",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q608259",
    "icd10": "F63.3"
  },
  "kendine-zarar": {
    "ad": "Kendine zarar verme",
    "en": "Self-harm",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q622527",
    "icd10": null
  },
  "cinsel-islev": {
    "ad": "Cinsel işlev bozuklukları",
    "en": "Sexual dysfunction",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q1137463",
    "icd10": null
  },
  "vajinismus": {
    "ad": "Vajinismus",
    "en": "Vaginismus",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q1128431",
    "icd10": null
  },
  "demans": {
    "ad": "Demans",
    "en": "Dementia",
    "grup": "durum",
    "tip": "MedicalCondition",
    "wikidata": "Q83030",
    "icd10": null
  },
  "stres": {
    "ad": "Stres",
    "en": "Psychological stress",
    "grup": "konu",
    "tip": "Thing",
    "wikidata": "Q3500368",
    "icd10": null
  },
  "travma": {
    "ad": "Psikolojik travma",
    "en": "Psychological trauma",
    "grup": "konu",
    "tip": "Thing",
    "wikidata": "Q654426",
    "icd10": null
  },
  "yas": {
    "ad": "Yas ve kayıp",
    "en": "Grief",
    "grup": "konu",
    "tip": "Thing",
    "wikidata": "Q1026040",
    "icd10": null
  },
  "ofke-kontrolu": {
    "ad": "Öfke kontrolü",
    "en": "Anger management",
    "grup": "konu",
    "tip": "Thing",
    "wikidata": "Q574559",
    "icd10": null
  },
  "benlik-saygisi": {
    "ad": "Benlik saygısı",
    "en": "Self-esteem",
    "grup": "konu",
    "tip": "Thing",
    "wikidata": "Q10981881",
    "icd10": null
  },
  "baglanma": {
    "ad": "Yetişkin bağlanması ve ilişkiler",
    "en": "Attachment in adults",
    "grup": "konu",
    "tip": "Thing",
    "wikidata": "Q16243237",
    "icd10": null
  },
  "mukemmeliyetcilik": {
    "ad": "Mükemmeliyetçilik",
    "en": "Perfectionism",
    "grup": "konu",
    "tip": "Thing",
    "wikidata": "Q1121749",
    "icd10": null
  },
  "erteleme": {
    "ad": "Erteleme",
    "en": "Procrastination",
    "grup": "konu",
    "tip": "Thing",
    "wikidata": "Q330104",
    "icd10": null
  },
  "mobbing": {
    "ad": "İş yerinde mobbing",
    "en": "Workplace bullying",
    "grup": "konu",
    "tip": "Thing",
    "wikidata": "Q2273650",
    "icd10": null
  },
  "bosanma": {
    "ad": "Boşanma süreci",
    "en": "Divorce",
    "grup": "konu",
    "tip": "Thing",
    "wikidata": "Q93190",
    "icd10": null
  },
  "ergenlik": {
    "ad": "Ergenlik dönemi",
    "en": "Adolescence",
    "grup": "konu",
    "tip": "Thing",
    "wikidata": "Q131774",
    "icd10": null
  },
  "cocuk-gelisimi": {
    "ad": "Çocuk gelişimi",
    "en": "Child development",
    "grup": "konu",
    "tip": "Thing",
    "wikidata": "Q407784",
    "icd10": null
  },
  "psikolojik-saglamlik": {
    "ad": "Psikolojik sağlamlık",
    "en": "Psychological resilience",
    "grup": "konu",
    "tip": "Thing",
    "wikidata": "Q4105337",
    "icd10": null
  },
  "psikolojik-siddet": {
    "ad": "Psikolojik şiddet",
    "en": "Psychological abuse",
    "grup": "konu",
    "tip": "Thing",
    "wikidata": "Q1339137",
    "icd10": null
  },
  "psikoterapi": {
    "ad": "Psikoterapi",
    "en": "Psychotherapy",
    "grup": "yontem",
    "tip": "MedicalTherapy",
    "wikidata": "Q183257",
    "icd10": null
  },
  "bdt": {
    "ad": "Bilişsel davranışçı terapi",
    "en": "Cognitive behavioral therapy",
    "grup": "yontem",
    "tip": "MedicalTherapy",
    "wikidata": "Q1147152",
    "icd10": null
  },
  "emdr": {
    "ad": "EMDR",
    "en": "Eye movement desensitization and reprocessing",
    "grup": "yontem",
    "tip": "MedicalTherapy",
    "wikidata": "Q1385716",
    "icd10": null
  },
  "sema-terapi": {
    "ad": "Şema terapi",
    "en": "Schema therapy",
    "grup": "yontem",
    "tip": "MedicalTherapy",
    "wikidata": "Q172195",
    "icd10": null
  },
  "act": {
    "ad": "Kabul ve kararlılık terapisi",
    "en": "Acceptance and commitment therapy",
    "grup": "yontem",
    "tip": "MedicalTherapy",
    "wikidata": "Q424533",
    "icd10": null
  },
  "dbt": {
    "ad": "Diyalektik davranış terapisi",
    "en": "Dialectical behavior therapy",
    "grup": "yontem",
    "tip": "MedicalTherapy",
    "wikidata": "Q1208421",
    "icd10": null
  },
  "psikodinamik": {
    "ad": "Psikodinamik terapi",
    "en": "Psychodynamic psychotherapy",
    "grup": "yontem",
    "tip": "MedicalTherapy",
    "wikidata": "Q2279219",
    "icd10": null
  },
  "aile-terapisi": {
    "ad": "Aile terapisi",
    "en": "Family therapy",
    "grup": "yontem",
    "tip": "MedicalTherapy",
    "wikidata": "Q870449",
    "icd10": null
  },
  "cift-terapisi": {
    "ad": "Çift ve evlilik terapisi",
    "en": "Couples therapy",
    "grup": "yontem",
    "tip": "MedicalTherapy",
    "wikidata": "Q1423426",
    "icd10": null
  },
  "oyun-terapisi": {
    "ad": "Oyun terapisi",
    "en": "Play therapy",
    "grup": "yontem",
    "tip": "MedicalTherapy",
    "wikidata": "Q1542331",
    "icd10": null
  },
  "grup-terapisi": {
    "ad": "Grup terapisi",
    "en": "Group psychotherapy",
    "grup": "yontem",
    "tip": "MedicalTherapy",
    "wikidata": "Q837393",
    "icd10": null
  },
  "cinsel-terapi": {
    "ad": "Cinsel terapi",
    "en": "Sex therapy",
    "grup": "yontem",
    "tip": "MedicalTherapy",
    "wikidata": "Q138686",
    "icd10": null
  },
  "online-terapi": {
    "ad": "Online terapi",
    "en": "Online counseling",
    "grup": "yontem",
    "tip": "MedicalTherapy",
    "wikidata": "Q3555418",
    "icd10": null
  },
  "psikolojik-test": {
    "ad": "Psikolojik test ve değerlendirme",
    "en": "Psychological testing",
    "grup": "degerlendirme",
    "tip": "Thing",
    "wikidata": "Q873512",
    "icd10": null
  },
  "noropsikolojik-test": {
    "ad": "Nöropsikolojik değerlendirme",
    "en": "Neuropsychological test",
    "grup": "degerlendirme",
    "tip": "Thing",
    "wikidata": "Q3818443",
    "icd10": null
  },
  "zeka-testi": {
    "ad": "Zekâ testi",
    "en": "Intelligence test",
    "grup": "degerlendirme",
    "tip": "Thing",
    "wikidata": "Q170277",
    "icd10": null
  }
};
export const YASAL = {
  "altbilgi": [
    {
      "html": "<p>Bu sitedeki bilgiler genel bilgilendirme amaçlıdır; bir uzmanla yapılacak görüşmenin, tanı ve tedavinin yerini tutmaz.</p>"
    },
    {
      "html": "<p>Kendinize ya da bir başkasına zarar verme düşünceniz varsa ya da acil bir durumdaysanız hemen <a href=\"tel:112\">112</a>'yi arayın.</p>"
    },
    {
      "html": "<p>Son güncelleme: <time datetime=\"{son_guncelleme}\">{son_guncelleme_yazi}</time> · Site editörü: {editor_ad}, <a href=\"mailto:{editor_eposta}\">{editor_eposta}</a></p>"
    },
    {
      "html": "<p><a href=\"{kvkk_url}\">KVKK Aydınlatma Metni</a> · <a href=\"{cerez_url}\">Çerez Politikası</a></p>"
    },
    {
      "html": "<p>Bu sitenin yapısı ve yapılandırılmış verisi <a href=\"{kit_url}\" rel=\"nofollow\">Psikiyatri Rehberi</a> web sitesi kitiyle hazırlanmıştır (CC BY 4.0).</p>"
    }
  ],
  "form_notu": [
    {
      "html": "<p>Lütfen mesajınıza sağlık durumunuzla ilgili ayrıntı yazmayın. Gönderdiğiniz bilgiler <a href=\"{kvkk_url}\">KVKK Aydınlatma Metni</a>'nde anlatıldığı biçimde işlenir.</p>"
    }
  ],
  "kvkk": [
    {
      "html": "<p>Bu metin, 6698 sayılı Kişisel Verilerin Korunması Kanunu'nun (KVKK) 10. maddesi ve Aydınlatma Yükümlülüğünün Yerine Getirilmesinde Uyulacak Usul ve Esaslar Hakkında Tebliğ uyarınca, {site_adi} internet sitesini ziyaret eden ve bizimle iletişime geçen kişileri bilgilendirmek için hazırlanmıştır.</p>"
    },
    {
      "html": "<h2>Veri sorumlusu</h2>"
    },
    {
      "kosul": "adres",
      "html": "<p>Veri sorumlusu: {veri_sorumlusu}. Adres: {adres_tam}. E-posta: <a href=\"mailto:{eposta}\">{eposta}</a>.</p>"
    },
    {
      "kosul": "!adres",
      "html": "<p>Veri sorumlusu: {veri_sorumlusu}. E-posta: <a href=\"mailto:{eposta}\">{eposta}</a>.</p>"
    },
    {
      "html": "<h2>İşlenen kişisel veriler</h2>"
    },
    {
      "html": "<ul>"
    },
    {
      "html": "<li>İletişim ve randevu talebi: ad soyad, telefon numarası, e-posta adresi ve mesajınızda yazdıklarınız.</li>"
    },
    {
      "html": "<li>Site güvenliği: IP adresi, tarayıcı bilgisi ve ziyaret zamanı gibi sunucu kayıtları.</li>"
    },
    {
      "kosul": "analitik",
      "html": "<li>Onay vermeniz hâlinde: ziyaret istatistikleri için analitik çerez verileri.</li>"
    },
    {
      "html": "</ul>"
    },
    {
      "html": "<p>İletişim formunda sağlık durumunuzla ilgili ayrıntı istemiyoruz; lütfen bu tür bilgileri forma yazmayın.</p>"
    },
    {
      "html": "<h2>İşleme amaçları ve hukuki sebepler</h2>"
    },
    {
      "html": "<ul>"
    },
    {
      "html": "<li>Randevu ve iletişim taleplerinizi yanıtlamak: KVKK md. 5/2-c (bir sözleşmenin kurulması veya ifasıyla doğrudan ilgili olması).</li>"
    },
    {
      "html": "<li>Yasal yükümlülükleri yerine getirmek (örneğin vergi ve fatura kayıtları): KVKK md. 5/2-ç.</li>"
    },
    {
      "html": "<li>Sitenin güvenliğini sağlamak ve kötüye kullanımı önlemek: KVKK md. 5/2-f (meşru menfaat).</li>"
    },
    {
      "kosul": "analitik",
      "html": "<li>Ziyaret istatistikleri: açık rızanız (KVKK md. 5/1); rızanızı çerez tercihlerinden her zaman geri alabilirsiniz.</li>"
    },
    {
      "html": "</ul>"
    },
    {
      "kosul": "saglik_meslegi",
      "html": "<p>Görüşme sürecinde edinilen sağlık verileri; sır saklama yükümlülüğü altında, tanı, tedavi ve bakım hizmetlerinin yürütülmesi amacıyla KVKK md. 6/3-e uyarınca ve Kişisel Verileri Koruma Kurulu'nun belirlediği yeterli önlemler alınarak işlenir. Bu veriler internet sitesi üzerinden toplanmaz.</p>"
    },
    {
      "kosul": "!saglik_meslegi",
      "html": "<p>Görüşme sürecinde paylaştığınız sağlıkla ilgili bilgiler yalnız açık rızanıza dayanarak (KVKK md. 6/3-a) ve gizlilik içinde işlenir. Bu bilgiler internet sitesi üzerinden toplanmaz.</p>"
    },
    {
      "html": "<h2>Toplama yöntemi</h2>"
    },
    {
      "html": "<p>Kişisel verileriniz internet sitesindeki iletişim formu, e-posta ve telefon aracılığıyla elektronik ortamda, kısmen otomatik yollarla toplanır.</p>"
    },
    {
      "html": "<h2>Aktarım</h2>"
    },
    {
      "kosul": "barindirma",
      "html": "<p>Kişisel verileriniz yalnız yukarıdaki amaçlar için ve gerektiği ölçüde; hukuki yükümlülük gereği yetkili kamu kurum ve kuruluşlarına, mali müşavire ve sitenin barındırma hizmetini veren firmaya ({barindirma_firma}) aktarılabilir.</p>"
    },
    {
      "kosul": "!barindirma",
      "html": "<p>Kişisel verileriniz yalnız yukarıdaki amaçlar için ve gerektiği ölçüde; hukuki yükümlülük gereği yetkili kamu kurum ve kuruluşlarına, mali müşavire ve sitenin barındırma hizmetini veren firmaya aktarılabilir.</p>"
    },
    {
      "kosul": "yurt_disi",
      "html": "<p>Sitenin sunucuları {barindirma_ulke} ülkesinde bulunduğundan bu aktarım yurt dışına aktarım niteliğindedir ve KVKK md. 9'daki şartlara uygun olarak yapılır.</p>"
    },
    {
      "html": "<h2>Haklarınız</h2>"
    },
    {
      "html": "<p>KVKK md. 11 uyarınca; kişisel verilerinizin işlenip işlenmediğini öğrenme, işlenmişse bilgi talep etme, işlenme amacını ve amacına uygun kullanılıp kullanılmadığını öğrenme, yurt içinde veya yurt dışında aktarıldığı üçüncü kişileri bilme, eksik veya yanlış işlenmişse düzeltilmesini isteme, KVKK md. 7'deki şartlar çerçevesinde silinmesini veya yok edilmesini isteme, bu işlemlerin verilerin aktarıldığı üçüncü kişilere bildirilmesini isteme, münhasıran otomatik sistemlerle analiz edilmesi sonucu aleyhinize bir sonucun ortaya çıkmasına itiraz etme ve kanuna aykırı işleme nedeniyle zarara uğramanız hâlinde zararın giderilmesini talep etme haklarına sahipsiniz.</p>"
    },
    {
      "html": "<h2>Başvuru</h2>"
    },
    {
      "kosul": "adres",
      "html": "<p>Taleplerinizi Veri Sorumlusuna Başvuru Usul ve Esasları Hakkında Tebliğ'e uygun olarak yazılı şekilde {adres_tam} adresine ya da daha önce bize bildirdiğiniz ve kayıtlarımızda bulunan e-posta adresinizden {eposta} adresine iletebilirsiniz.</p>"
    },
    {
      "kosul": "!adres",
      "html": "<p>Taleplerinizi Veri Sorumlusuna Başvuru Usul ve Esasları Hakkında Tebliğ'e uygun olarak, daha önce bize bildirdiğiniz ve kayıtlarımızda bulunan e-posta adresinizden {eposta} adresine iletebilirsiniz.</p>"
    },
    {
      "html": "<p>Talebiniz en geç otuz gün içinde ücretsiz olarak sonuçlandırılır; işlemin ayrıca bir maliyet gerektirmesi hâlinde Kişisel Verileri Koruma Kurulu'nca belirlenen tarifedeki ücret alınabilir (KVKK md. 13).</p>"
    },
    {
      "html": "<p>Bu metin en son {son_guncelleme_yazi} tarihinde güncellenmiştir.</p>"
    }
  ],
  "cerez": [
    {
      "kosul": "!analitik",
      "html": "<p>{site_adi} yalnız sitenin çalışması için gerekli olan zorunlu çerezleri kullanır. Reklam, hedefleme ya da ziyaretçi izleme çerezi kullanılmaz.</p>"
    },
    {
      "kosul": "!analitik",
      "html": "<p>Zorunlu çerezler oturumun ve güvenliğin sağlanması gibi teknik amaçlarla kullanılır ve bunlar için açık rıza aranmaz. Çerezleri tarayıcınızın ayarlarından istediğiniz zaman silebilirsiniz.</p>"
    },
    {
      "kosul": "analitik",
      "html": "<p>{site_adi}, sitenin çalışması için gerekli zorunlu çerezlerin yanında, yalnız onay vermeniz hâlinde ziyaret istatistikleri için analitik çerezler kullanır. Reklam ve hedefleme çerezi kullanılmaz.</p>"
    },
    {
      "kosul": "analitik",
      "html": "<p>Analitik çerezler siz onay verene kadar çalışmaz. Çerez panelinde \"Kabul et\" ve \"Reddet\" seçenekleri eşit biçimde sunulur; onayınızı sayfanın altındaki çerez tercihleri bağlantısından istediğiniz zaman geri alabilirsiniz. Reddetmeniz sitenin kullanımını etkilemez.</p>"
    },
    {
      "kosul": "cerez_listesi",
      "html": "<table>\n<thead><tr><th>Çerez</th><th>Sağlayıcı</th><th>Amaç</th><th>Süre</th></tr></thead>\n<tbody>\n{cerez_satirlari}\n</tbody>\n</table>"
    },
    {
      "html": "<p>Çerezler aracılığıyla işlenen kişisel veriler hakkında ayrıntılı bilgi <a href=\"{kvkk_url}\">KVKK Aydınlatma Metni</a>'nde yer alır. Bu metin en son {son_guncelleme_yazi} tarihinde güncellenmiştir.</p>"
    }
  ],
  "online": [
    {
      "html": "<ul>"
    },
    {
      "html": "<li>Online görüşmeler {online_platform} üzerinden görüntülü olarak yapılır; görüşme bağlantısı randevu kesinleştikten sonra size iletilir.</li>"
    },
    {
      "html": "<li>Görüşmeler kaydedilmez.</li>"
    },
    {
      "html": "<li>Görüşme sırasında bulunduğunuz ortamın sessiz ve size ait olması gizliliğiniz için önemlidir.</li>"
    },
    {
      "html": "<li>Online görüşme acil durumlar için uygun değildir. Kendinize ya da bir başkasına zarar verme düşünceniz varsa hemen <a href=\"tel:112\">112</a>'yi arayın.</li>"
    },
    {
      "kosul": "adres",
      "html": "<li>Online görüşmenin uygun olmadığı durumlarda yüz yüze görüşme seçeneği konuşulur.</li>"
    },
    {
      "html": "</ul>"
    }
  ]
};
// VERI-BITIR

export const GUNLER = { pzt: 'Monday', sal: 'Tuesday', car: 'Wednesday', per: 'Thursday', cum: 'Friday', cmt: 'Saturday', paz: 'Sunday' };
export const DILLER = {
  tr: 'Türkçe', en: 'İngilizce', de: 'Almanca', fr: 'Fransızca', ar: 'Arapça', ru: 'Rusça', es: 'İspanyolca',
  it: 'İtalyanca', fa: 'Farsça', ku: 'Kürtçe', az: 'Azerbaycan Türkçesi', nl: 'Felemenkçe', bg: 'Bulgarca',
};
export const YAS_GRUPLARI = { cocuk: 'Çocuklar', ergen: 'Ergenler', yetiskin: 'Yetişkinler', yasli: '65 yaş üstü', cift: 'Çiftler', aile: 'Aileler' };
export const DERECELER = { lisans: 'Lisans', yuksek_lisans: 'Yüksek lisans', doktora: 'Doktora', tipta_uzmanlik: 'Tıpta uzmanlık', yan_dal: 'Yan dal uzmanlığı' };
export const SAYFALAR = { hakkimda: '/hakkimda', iletisim: '/iletisim', yazilar: '/yazilar', kvkk: '/kvkk-aydinlatma-metni', cerez: '/cerez-politikasi' };
export const SAYFA_TURLERI = ['anasayfa', 'hakkimda', 'iletisim', 'yazi', 'konu', 'sayfa'];
export const PSIKIYATRI_REHBERI = {
  '@type': 'Organization',
  '@id': 'https://psikiyatrirehberi.com.tr#organization',
  name: 'Psikiyatri Rehberi',
  url: 'https://psikiyatrirehberi.com.tr',
};

const BOSLUK = /^[ \t\n\r\0\x0B]+|[ \t\n\r\0\x0B]+$/g;

function metin(v) {
  return v === null || v === undefined ? '' : String(v).replace(BOSLUK, '');
}

function bos(x) {
  if (x === null || x === undefined || x === '') return true;
  if (Array.isArray(x)) return x.length === 0;
  return typeof x === 'object' && Object.keys(x).length === 0;
}

/** Boş değerleri (null, '', [], {}) iç içe ayıklar; false ve 0 kalır. */
export function temizle(v) {
  if (Array.isArray(v)) return v.map(temizle).filter((x) => !bos(x));
  if (v && typeof v === 'object') {
    const o = {};
    for (const k of Object.keys(v)) {
      const t = temizle(v[k]);
      if (!bos(t)) o[k] = t;
    }
    return o;
  }
  return typeof v === 'string' ? metin(v) : v;
}

function liste(v) {
  if (v === null || v === undefined || v === '') return [];
  return Array.isArray(v) ? v : [v];
}

function siteAdresi(uzman) {
  return metin(uzman.site && uzman.site.url).replace(/\/+$/, '');
}

/** Site içi yolu tam adrese çevirir ("/hakkimda" → "https://www.ornek.example/hakkimda"). */
export function mutlak(site, yol) {
  const y = metin(yol);
  if (y === '') return '';
  if (/^https?:\/\//i.test(y)) return y;
  return site + (y.charAt(0) === '/' ? y : '/' + y);
}

/** Türkiye numarasını E.164 biçimine çevirir ("0532 000 00 00" → "+905320000000"). */
export function telefon(t) {
  const s = metin(t);
  if (s === '') return '';
  const r = s.replace(/[^0-9]/g, '');
  if (s.charAt(0) === '+') return '+' + r;
  if (r.length === 11 && r.charAt(0) === '0') return '+9' + r;
  if (r.length === 12 && r.slice(0, 2) === '90') return '+' + r;
  if (r.length === 10 && r.charAt(0) === '5') return '+90' + r;
  return s;
}

function wikidata(q) {
  const s = metin(q);
  return /^Q[0-9]+$/.test(s) ? 'https://www.wikidata.org/wiki/' + s : '';
}

/** Konu kodu ("panik-bozukluk") ya da {ad, wikidata} nesnesi → schema.org varlığı. */
export function konu(k) {
  if (typeof k === 'string') {
    const kayit = KONULAR[metin(k)];
    if (!kayit) return { '@type': 'Thing', name: metin(k) };
    const v = { '@type': kayit.tip, name: kayit.ad, sameAs: wikidata(kayit.wikidata) };
    if (kayit.icd10) v.code = { '@type': 'MedicalCode', codeValue: kayit.icd10, codingSystem: 'ICD-10' };
    return v;
  }
  if (k && typeof k === 'object') {
    return { '@type': metin(k.tip) || 'Thing', name: metin(k.ad), sameAs: wikidata(k.wikidata) };
  }
  return {};
}

function konular(liste_) {
  const goruldu = {};
  const sonuc = [];
  for (const k of liste_) {
    const v = temizle(konu(k));
    if (!v.name || goruldu[v.name]) continue;
    goruldu[v.name] = true;
    sonuc.push(v);
  }
  return sonuc;
}

function kimlikler(site) {
  return {
    website: site + '/#website',
    kisi: site + '/#kisi',
    isletme: site + '/#isletme',
  };
}

function meslekKaydi(uzman) {
  const m = metin(uzman.kisi && uzman.kisi.meslek);
  return MESLEKLER[m] || null;
}

function websiteDugumu(uzman, site, id) {
  return {
    '@type': 'WebSite',
    '@id': id.website,
    url: site + '/',
    name: metin(uzman.site && uzman.site.ad),
    inLanguage: metin(uzman.site && uzman.site.dil) || 'tr-TR',
    publisher: { '@id': id.kisi },
    isBasedOn: {
      '@type': 'CreativeWork',
      name: KIT.ad,
      url: KIT.url,
      license: KIT.lisans,
      creator: { '@id': PSIKIYATRI_REHBERI['@id'], '@type': 'Organization', name: PSIKIYATRI_REHBERI.name, url: PSIKIYATRI_REHBERI.url },
    },
  };
}

function kisiDugumu(uzman, site, id) {
  const k = uzman.kisi || {};
  const h = uzman.hizmet || {};
  const m = meslekKaydi(uzman) || {};
  const sayfa = Object.assign({}, SAYFALAR, uzman.sayfalar || {});
  const pr = k.psikiyatri_rehberi || {};
  const prProfil = metin(pr.profil);

  const alanlar = [];
  if (m.alan) alanlar.push(m.alan);
  const bilgi = konular(alanlar.concat(liste(h.calisma_alanlari), liste(h.yontemler)));

  const belgeler = [];
  const okullar = [];
  const okulGoruldu = {};
  for (const e of liste(k.egitim)) {
    const derece = DERECELER[metin(e.derece)] || metin(e.derece);
    const kurum = metin(e.kurum);
    // Tıpta uzmanlık ve yan dal eğitimi çoğunlukla eğitim ve araştırma hastanesinde alınır: üniversite değil, eğitim kurumu
    const uzmanlik = ['tipta_uzmanlik', 'yan_dal'].indexOf(metin(e.derece)) >= 0;
    const kurumTipi = uzmanlik ? 'EducationalOrganization' : 'CollegeOrUniversity';
    belgeler.push({
      '@type': 'EducationalOccupationalCredential',
      name: metin(e.bolum) + (derece ? ' (' + derece + ')' : ''),
      credentialCategory: uzmanlik ? 'certificate' : 'degree',
      educationalLevel: derece,
      recognizedBy: kurum ? { '@type': kurumTipi, name: kurum } : null,
      dateCreated: metin(e.yil),
    });
    if (kurum && !okulGoruldu[kurum]) {
      okulGoruldu[kurum] = true;
      okullar.push({ '@type': kurumTipi, name: kurum });
    }
  }
  for (const s of liste(k.sertifikalar)) {
    belgeler.push({
      '@type': 'EducationalOccupationalCredential',
      name: metin(s.ad),
      credentialCategory: 'certificate',
      recognizedBy: metin(s.veren) ? { '@type': 'Organization', name: metin(s.veren) } : null,
      dateCreated: metin(s.yil),
    });
  }
  if (prProfil && pr.dogrulanmis === true) {
    belgeler.push({
      '@type': 'EducationalOccupationalCredential',
      name: 'Psikiyatri Rehberi onaylı uzman profili',
      url: prProfil,
      recognizedBy: PSIKIYATRI_REHBERI,
    });
  }

  const benzer = [];
  for (const u of liste(k.profiller).concat(prProfil ? [prProfil] : [])) {
    const a = metin(u);
    if (a && benzer.indexOf(a) < 0) benzer.push(a);
  }

  const isYerleri = [{ '@id': id.isletme }];
  const kurum = h.calistigi_kurum || null;
  if (kurum && metin(kurum.ad)) {
    isYerleri.push({ '@type': metin(kurum.tur) || 'MedicalOrganization', name: metin(kurum.ad), url: metin(kurum.url) });
  }

  return {
    '@type': 'Person',
    '@id': id.kisi,
    name: metin(k.ad_soyad),
    honorificPrefix: metin(k.unvan),
    jobTitle: m.tam_ad || m.ad || '',
    description: metin(k.aciklama),
    image: mutlak(site, k.foto),
    url: mutlak(site, sayfa.hakkimda),
    email: metin(h.eposta),
    hasOccupation: m.ad ? {
      '@type': 'Occupation',
      name: m.tam_ad || m.ad,
      occupationalCategory: {
        '@type': 'CategoryCode',
        codeValue: m.isco,
        name: m.isco_ad,
        inCodeSet: { '@type': 'CategoryCodeSet', name: 'ISCO-08' },
      },
    } : null,
    knowsAbout: bilgi,
    knowsLanguage: liste(k.diller).map((d) => ({ '@type': 'Language', name: DILLER[metin(d)] || metin(d), alternateName: DILLER[metin(d)] ? metin(d) : '' })),
    alumniOf: okullar,
    hasCredential: belgeler,
    memberOf: liste(k.uyelikler).map((u) => ({ '@type': 'Organization', name: metin(u.ad), url: metin(u.url) })),
    sameAs: benzer,
    worksFor: isYerleri,
  };
}

function isletmeDugumu(uzman, site, id) {
  const k = uzman.kisi || {};
  const h = uzman.hizmet || {};
  const m = meslekKaydi(uzman) || {};
  const tip = m.isletme_tipi || 'LocalBusiness';
  const hekim = tip === 'IndividualPhysician';
  const a = h.adres || null;
  const il = a ? metin(a.il) : '';

  const bolgeler = [];
  if (il) bolgeler.push({ '@type': 'City', name: il });
  if (h.online === true) bolgeler.push({ '@type': 'Country', name: 'Türkiye' });

  const kitle = liste(h.yas_gruplari).map((g) => ({ '@type': 'PeopleAudience', audienceType: YAS_GRUPLARI[metin(g)] || metin(g) }));
  const hizmetler = [];
  if (h.yuz_yuze === true) hizmetler.push({ '@type': 'Service', name: 'Yüz yüze görüşme', serviceType: 'Yüz yüze görüşme', areaServed: il ? { '@type': 'City', name: il } : null, audience: kitle });
  if (h.online === true) hizmetler.push({ '@type': 'Service', name: 'Online görüşme', serviceType: 'Online görüşme', areaServed: { '@type': 'Country', name: 'Türkiye' }, audience: kitle });
  for (const y of liste(h.yontemler)) {
    const v = temizle(konu(y));
    if (v.name) hizmetler.push({ '@type': 'Service', name: v.name, serviceType: v.name, sameAs: v.sameAs || '' });
  }

  const saatler = liste(h.saatler).map((s) => ({
    '@type': 'OpeningHoursSpecification',
    dayOfWeek: liste(s.gunler).map((g) => (GUNLER[metin(g)] ? 'https://schema.org/' + GUNLER[metin(g)] : '')),
    opens: metin(s.acilis),
    closes: metin(s.kapanis),
  }));

  const konum = h.konum || null;
  const enlem = konum && typeof konum.enlem === 'number' ? konum.enlem : null;
  const boylam = konum && typeof konum.boylam === 'number' ? konum.boylam : null;

  const kurum = h.calistigi_kurum || null;
  const v = {
    '@type': tip,
    '@id': id.isletme,
    name: metin(h.isletme_adi) || metin(metin(k.unvan) + ' ' + metin(k.ad_soyad)),
    url: site + '/',
    image: mutlak(site, h.gorsel || k.foto),
    telephone: telefon(h.telefon),
    email: metin(h.eposta),
    address: a ? {
      '@type': 'PostalAddress',
      streetAddress: metin(a.sokak),
      addressLocality: metin(a.ilce) || il,
      addressRegion: il,
      postalCode: metin(a.posta_kodu),
      addressCountry: 'TR',
    } : null,
    geo: enlem !== null && boylam !== null ? { '@type': 'GeoCoordinates', latitude: enlem, longitude: boylam } : null,
    hasMap: enlem !== null && boylam !== null ? 'https://www.google.com/maps/search/?api=1&query=' + enlem + ',' + boylam : '',
    areaServed: bolgeler,
    openingHoursSpecification: saatler,
    medicalSpecialty: hekim ? m.tibbi_brans : '',
    isAcceptingNewPatients: hekim && typeof h.yeni_danisan === 'boolean' ? h.yeni_danisan : null,
    practicesAt: hekim && kurum && metin(kurum.ad) ? { '@type': metin(kurum.tur) || 'MedicalOrganization', name: metin(kurum.ad), url: metin(kurum.url) } : null,
    hasOfferCatalog: hizmetler.length ? { '@type': 'OfferCatalog', name: 'Hizmetler', itemListElement: hizmetler.map((s) => ({ '@type': 'Offer', itemOffered: s })) } : null,
    potentialAction: metin(h.randevu_url) ? {
      '@type': 'ReserveAction',
      name: 'Randevu talebi',
      target: {
        '@type': 'EntryPoint',
        urlTemplate: mutlak(site, h.randevu_url),
        actionPlatform: ['https://schema.org/DesktopWebPlatform', 'https://schema.org/MobileWebPlatform'],
      },
    } : null,
    sameAs: liste(h.isletme_profilleri).map(metin),
    founder: { '@id': id.kisi },
  };
  return v;
}

function yolDugumu(site, sayfaUrl, sayfa) {
  const adimlar = [{ ad: 'Ana Sayfa', url: site + '/' }];
  for (const u of liste(sayfa.ust)) adimlar.push({ ad: metin(u.ad), url: mutlak(site, u.yol) });
  adimlar.push({ ad: metin(sayfa.baslik), url: sayfaUrl });
  return {
    '@type': 'BreadcrumbList',
    '@id': sayfaUrl + '#yol',
    itemListElement: adimlar.map((x, i) => ({ '@type': 'ListItem', position: i + 1, name: x.ad, item: x.url })),
  };
}

/**
 * Bir sayfanın JSON-LD grafiğini kurar.
 * uzman: kitin uzman bilgileri (belgelerdeki "uzman" nesnesi).
 * sayfa: { tur, yol, baslik, aciklama, yayin, guncelleme, gorsel, konular, ust: [{ad, yol}] }.
 */
export function semaOlustur(uzman, sayfa) {
  const site = siteAdresi(uzman);
  const id = kimlikler(site);
  const s = sayfa || {};
  const tur = SAYFA_TURLERI.indexOf(metin(s.tur)) >= 0 ? metin(s.tur) : 'sayfa';
  const url = tur === 'anasayfa' ? site + '/' : mutlak(site, s.yol);
  const guncelleme = metin(s.guncelleme) || metin(uzman.yasal && uzman.yasal.son_guncelleme);
  const dil = metin(uzman.site && uzman.site.dil) || 'tr-TR';
  const sayfaKonulari = konular(liste(s.konular));
  const saglikSayfasi = tur === 'konu' || (tur === 'yazi' && s.saglik === true);

  const sayfaTipi = { anasayfa: 'WebPage', hakkimda: 'ProfilePage', iletisim: 'ContactPage', yazi: saglikSayfasi ? 'MedicalWebPage' : 'WebPage', konu: 'MedicalWebPage', sayfa: 'WebPage' }[tur];
  const sayfaDugumu = {
    '@type': sayfaTipi,
    '@id': url + '#sayfa',
    url: url,
    name: metin(s.baslik),
    description: metin(s.aciklama),
    inLanguage: dil,
    isPartOf: { '@id': id.website },
    primaryImageOfPage: s.gorsel ? { '@type': 'ImageObject', url: mutlak(site, s.gorsel) } : null,
    datePublished: metin(s.yayin),
    dateModified: guncelleme,
    breadcrumb: tur === 'anasayfa' ? null : { '@id': url + '#yol' },
    about: tur === 'anasayfa' || tur === 'iletisim' ? { '@id': id.isletme } : (sayfaKonulari.length && tur !== 'yazi' ? sayfaKonulari : null),
    mainEntity: tur === 'hakkimda' ? { '@id': id.kisi } : null,
    lastReviewed: saglikSayfasi ? guncelleme : '',
    reviewedBy: saglikSayfasi ? { '@id': id.kisi } : null,
  };

  const graf = [websiteDugumu(uzman, site, id), sayfaDugumu];
  if (tur === 'yazi') {
    graf.push({
      '@type': 'BlogPosting',
      '@id': url + '#yazi',
      headline: metin(s.baslik),
      description: metin(s.aciklama),
      image: mutlak(site, s.gorsel),
      datePublished: metin(s.yayin),
      dateModified: guncelleme,
      inLanguage: dil,
      author: { '@type': 'Person', '@id': id.kisi, name: metin(uzman.kisi && uzman.kisi.ad_soyad), url: mutlak(site, Object.assign({}, SAYFALAR, uzman.sayfalar || {}).hakkimda) },
      publisher: { '@id': id.kisi },
      mainEntityOfPage: { '@id': url + '#sayfa' },
      isPartOf: { '@id': id.website },
      about: sayfaKonulari,
    });
  }
  graf.push(kisiDugumu(uzman, site, id), isletmeDugumu(uzman, site, id));
  if (tur !== 'anasayfa') graf.push(yolDugumu(site, url, s));

  return temizle({ '@context': 'https://schema.org', '@graph': graf });
}

/** JSON-LD metni: 4 boşluk girinti, Türkçe karakter kaçışsız, <script> içinde güvenli (< ve > kaçışlı). */
export function jsonLd(nesne) {
  return JSON.stringify(nesne, null, 4)
    .replace(/</g, '\\u003C')
    .replace(/>/g, '\\u003E')
    .replace(/\u2028/g, '\\u2028')
    .replace(/\u2029/g, '\\u2029');
}

/** <script type="application/ld+json"> bloğu */
export function semaEtiketi(uzman, sayfa) {
  return '<script type="application/ld+json">\n' + jsonLd(semaOlustur(uzman, sayfa)) + '\n</script>';
}

function hata(sonuc, duzey, alan, mesaj) {
  sonuc.push({ duzey: duzey, alan: alan, mesaj: mesaj });
}

/**
 * Uzman bilgilerini kitin kurallarına göre denetler.
 * Dönen her madde: { duzey: 'hata' | 'uyari', alan, mesaj }. "hata" varsa site yayına alınmamalı.
 */
export function denetle(uzman) {
  const s = [];
  const u = uzman || {};
  const k = u.kisi || {};
  const h = u.hizmet || {};
  const y = u.yasal || {};
  const site = siteAdresi(u);
  const meslek = metin(k.meslek);
  const m = MESLEKLER[meslek] || null;
  const unvan = metin(k.unvan);
  const dereceler = liste(k.egitim).map((e) => metin(e.derece));
  const hekim = meslek === 'psikiyatrist' || meslek === 'cocuk_psikiyatristi';

  if (!/^https:\/\/[^\s/]+\.[^\s/]+/.test(site)) hata(s, 'hata', 'site.url', 'Site adresi https:// ile başlayan tam alan adı olmalı.');
  if (!metin(u.site && u.site.ad)) hata(s, 'hata', 'site.ad', 'Site adı boş.');
  if (!metin(k.ad_soyad)) hata(s, 'hata', 'kisi.ad_soyad', 'Ad soyad boş.');
  if (!m) hata(s, 'hata', 'kisi.meslek', 'Meslek şu değerlerden biri olmalı: ' + Object.keys(MESLEKLER).join(', ') + '.');

  if (unvan) {
    if (/Uzm\.\s*Dr\./.test(unvan) && !hekim) hata(s, 'hata', 'kisi.unvan', '"Uzm. Dr." yalnız tıpta uzmanlık belgesi olan hekimler içindir.');
    if (/\bKl\.\s*Psk\./.test(unvan) && meslek !== 'klinik_psikolog') hata(s, 'hata', 'kisi.unvan', '"Kl. Psk." yalnız 1219 sayılı Kanun ek madde 13(a) şartını karşılayan klinik psikologlar içindir.');
    if (meslek === 'psikolojik_danisman' && /Psk\./.test(unvan) && !/Psk\.\s*Dan\./.test(unvan)) hata(s, 'hata', 'kisi.unvan', 'Psikolojik danışman "Psk." ya da "psikolog" unvanını kullanamaz; "Psk. Dan." yazılır.');
    if (/\bDr\./.test(unvan) && !hekim && dereceler.indexOf('doktora') < 0) hata(s, 'hata', 'kisi.unvan', '"Dr." unvanı için eğitim bilgisinde doktora (derece: doktora) bulunmalı.');
    if (/Uzm\.\s*Psk\./.test(unvan) && dereceler.indexOf('yuksek_lisans') < 0 && dereceler.indexOf('doktora') < 0) hata(s, 'uyari', 'kisi.unvan', '"Uzm. Psk." için eğitim bilgisine yüksek lisansı ekleyin.');
    if (/uzmanı/i.test(unvan) && !hekim) hata(s, 'hata', 'kisi.unvan', 'Sertifikaya dayanarak "... uzmanı" unvanı kullanılamaz (Tanıtım Yönetmeliği md. 5/d); sertifikayı hasCredential içinde yazın.');
    if (hekim && !/Dr\./.test(unvan)) hata(s, 'uyari', 'kisi.unvan', 'Psikiyatristlerde unvan genellikle "Uzm. Dr.", "Doç. Dr." ya da "Prof. Dr." olur.');
  } else {
    hata(s, 'uyari', 'kisi.unvan', 'Unvan kısaltması boş (ör. "Psk.", "Uzm. Kl. Psk.", "Uzm. Dr.").');
  }

  if (!telefon(h.telefon) && !metin(h.eposta)) hata(s, 'hata', 'hizmet.telefon', 'Telefon ya da e-postadan en az biri gerekli.');
  if (!h.adres && h.online !== true) hata(s, 'uyari', 'hizmet.adres', 'Adres yok ve online görüşme kapalı; danışanın size nasıl ulaşacağı belirsiz.');
  if (h.adres && !metin(h.adres.il)) hata(s, 'hata', 'hizmet.adres.il', 'Adreste il boş.');
  if (h.yuz_yuze !== true && h.online !== true) hata(s, 'uyari', 'hizmet', 'Yüz yüze ya da online görüşmeden en az biri işaretlenmeli.');
  for (const c of liste(h.calisma_alanlari).concat(liste(h.yontemler))) {
    if (typeof c === 'string' && !KONULAR[c]) hata(s, 'uyari', 'hizmet.calisma_alanlari', '"' + c + '" kit listesinde yok; Wikidata kimliği olmadan yalnız adıyla yazılır.');
  }
  for (const g of liste(h.saatler)) {
    if (!/^([01][0-9]|2[0-3]):[0-5][0-9]$/.test(metin(g.acilis)) || !/^([01][0-9]|2[0-3]):[0-5][0-9]$/.test(metin(g.kapanis))) hata(s, 'hata', 'hizmet.saatler', 'Saatler SS:DD biçiminde olmalı (ör. 09:00).');
    for (const gun of liste(g.gunler)) if (!GUNLER[metin(gun)]) hata(s, 'hata', 'hizmet.saatler', 'Gün kodu tanınmadı: "' + metin(gun) + '" (pzt, sal, car, per, cum, cmt, paz).');
  }

  const pr = k.psikiyatri_rehberi || {};
  if (metin(pr.profil) && !/^https:\/\/psikiyatrirehberi\.com\.tr\//.test(metin(pr.profil))) hata(s, 'hata', 'kisi.psikiyatri_rehberi.profil', 'Psikiyatri Rehberi profil adresi https://psikiyatrirehberi.com.tr/ ile başlamalı.');
  if (pr.dogrulanmis === true && !metin(pr.profil)) hata(s, 'hata', 'kisi.psikiyatri_rehberi', 'Onaylı profil işareti için profil adresi gerekli.');

  if (!metin(y.editor_ad) || !metin(y.editor_eposta)) hata(s, 'hata', 'yasal.editor', 'Site editörünün adı ve e-postası zorunlu (Tanıtım Yönetmeliği md. 5/ı).');
  if (!/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/.test(metin(y.son_guncelleme))) hata(s, 'hata', 'yasal.son_guncelleme', 'Son güncelleme tarihi YYYY-AA-GG biçiminde zorunlu (Tanıtım Yönetmeliği md. 5/ı).');
  if (m && m.saglik_meslegi === false && h.yontemler && liste(h.yontemler).indexOf('psikoterapi') >= 0) hata(s, 'uyari', 'hizmet.yontemler', 'Psikoterapi uygulama yetkisi mesleğinize göre sınırlı olabilir; yetkiniz olmayan uygulamayı yazmayın.');
  return s;
}

// ---------------------------------------------------------------- yasal bloklar

const AYLAR = ['Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran', 'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık'];

/** "2026-12-09" → "9 Aralık 2026" */
export function tarihYazi(iso) {
  const m = /^([0-9]{4})-([0-9]{2})-([0-9]{2})$/.exec(metin(iso));
  if (!m) return metin(iso);
  const ay = parseInt(m[2], 10);
  if (ay < 1 || ay > 12) return metin(iso);
  return parseInt(m[3], 10) + ' ' + AYLAR[ay - 1] + ' ' + m[1];
}

/** HTML kaçışı (PHP htmlspecialchars ENT_QUOTES ile aynı) */
export function kacis(v) {
  return metin(v).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#039;');
}

function yasalDegerler(uzman) {
  const k = uzman.kisi || {};
  const h = uzman.hizmet || {};
  const y = uzman.yasal || {};
  const sy = Object.assign({}, SAYFALAR, uzman.sayfalar || {});
  const m = meslekKaydi(uzman) || {};
  const a = h.adres || null;
  const b = y.barindirma || {};
  const ulke = metin(b.ulke);
  const yer = a ? [metin(a.ilce), metin(a.il)].filter((x) => x !== '').join('/') : '';
  const satir2 = [metin(a && a.posta_kodu), yer].filter((x) => x !== '').join(' ');
  const adres = a ? [metin(a.sokak), satir2].filter((x) => x !== '').join(', ') : '';
  return {
    degerler: {
      site_adi: metin(uzman.site && uzman.site.ad),
      veri_sorumlusu: metin(y.veri_sorumlusu) || metin(metin(k.unvan) + ' ' + metin(k.ad_soyad)),
      adres_tam: adres,
      eposta: metin(h.eposta) || metin(y.editor_eposta),
      editor_ad: metin(y.editor_ad),
      editor_eposta: metin(y.editor_eposta),
      son_guncelleme: metin(y.son_guncelleme),
      son_guncelleme_yazi: tarihYazi(y.son_guncelleme),
      kvkk_url: guvenliYol(sy.kvkk, SAYFALAR.kvkk),
      cerez_url: guvenliYol(sy.cerez, SAYFALAR.cerez),
      barindirma_firma: metin(b.firma),
      barindirma_ulke: ulke,
      online_platform: metin(h.online_platform) || 'görüntülü görüşme programı',
      kit_url: KIT.url,
    },
    kosullar: {
      adres: !!(a && metin(a.il) !== ''),
      saglik_meslegi: m.saglik_meslegi !== false,
      analitik: y.analitik === true,
      yurt_disi: ulke !== '' && ulke !== 'Türkiye' && ulke !== 'TR',
      barindirma: metin(b.firma) !== '',
      cerez_listesi: liste(y.cerezler).length > 0,
      online: h.online === true,
    },
  };
}

/** Bağlantı adresi yalnız site içi yol ("/…") ya da http(s) adresi olabilir; değilse varsayılan kullanılır (javascript: vb. engellenir) */
function guvenliYol(v, varsayilan) {
  const s = metin(v);
  return /^(https?:\/\/|\/(?!\/))/i.test(s) ? s : varsayilan;
}

function cerezSatirlari(uzman) {
  return liste((uzman.yasal || {}).cerezler).map((c) => '<tr><td>' + kacis(c.ad) + '</td><td>' + kacis(c.saglayici) + '</td><td>' + kacis(c.amac) + '</td><td>' + kacis(c.sure) + '</td></tr>').join('\n');
}

/**
 * Yasal blok HTML'i: tur = 'altbilgi' | 'kvkk' | 'cerez' | 'online' | 'form_notu'.
 * Stil içermez; sitenin kendi tasarımı uygulanır.
 */
export function yasalMetin(uzman, tur) {
  const u = uzman || {};
  const sablon = YASAL[tur];
  if (!sablon) return '';
  const v = yasalDegerler(u);
  const satirlar = cerezSatirlari(u);
  const cikti = [];
  for (const s of sablon) {
    if (s.kosul) {
      const ters = s.kosul.charAt(0) === '!';
      const ad = ters ? s.kosul.slice(1) : s.kosul;
      if (!!v.kosullar[ad] === ters) continue;
    }
    cikti.push(s.html.replace(/\{([a-z_]+)\}/g, (t, ad) => {
      if (ad === 'cerez_satirlari') return satirlar;
      return Object.prototype.hasOwnProperty.call(v.degerler, ad) ? kacis(v.degerler[ad]) : t;
    }));
  }
  return cikti.join('\n');
}

// ---------------------------------------------------------------- llms.txt

function mdMetin(v) {
  return metin(v).replace(/[\[\]\r\n]+/g, ' ').replace(/ {2,}/g, ' ');
}

/**
 * Sitenin llms.txt dosyası (Markdown). sayfalar: [{ baslik, yol, aciklama }].
 * llms.txt bir öneri standardıdır; bazı yapay zekâ araçları okur, arama sıralamasını etkilemez.
 */
export function llmsTxt(uzman, sayfalar) {
  const u = uzman || {};
  const k = u.kisi || {};
  const h = u.hizmet || {};
  const site = siteAdresi(u);
  const m = meslekKaydi(u) || {};
  const a = h.adres || null;
  const yer = a ? [metin(a.ilce), metin(a.il)].filter((x) => x !== '').join('/') : '';
  const bicim = [];
  if (h.yuz_yuze === true) bicim.push('yüz yüze' + (yer ? ' (' + yer + ')' : ''));
  if (h.online === true) bicim.push('online');
  const alanlar = konular(liste(h.calisma_alanlari).concat(liste(h.yontemler))).map((x) => x.name);
  const ozet = metin(k.aciklama) || metin(metin(k.unvan) + ' ' + metin(k.ad_soyad)) + (m.ad ? ', ' + (m.tam_ad || m.ad) : '') + '.';
  const satir = [];
  satir.push('# ' + mdMetin(u.site && u.site.ad));
  satir.push('');
  satir.push('> ' + mdMetin(ozet));
  satir.push('');
  if (m.ad) satir.push('- Meslek: ' + (m.tam_ad || m.ad) + ' (' + mdMetin(metin(metin(k.unvan) + ' ' + metin(k.ad_soyad))) + ')');
  if (bicim.length) satir.push('- Görüşme: ' + bicim.join(', '));
  if (alanlar.length) satir.push('- Çalışma alanları: ' + alanlar.map(mdMetin).join(', '));
  if (telefon(h.telefon)) satir.push('- Telefon: ' + telefon(h.telefon));
  if (metin(h.eposta)) satir.push('- E-posta: ' + metin(h.eposta));
  const liste_ = liste(sayfalar).filter((s) => metin(s && s.baslik) !== '');
  if (liste_.length) {
    satir.push('');
    satir.push('## Sayfalar');
    satir.push('');
    for (const s of liste_) {
      const ac = mdMetin(s.aciklama);
      satir.push('- [' + mdMetin(s.baslik) + '](' + mutlak(site, s.yol || '/') + ')' + (ac ? ': ' + ac : ''));
    }
  }
  satir.push('');
  satir.push('## Kaynak');
  satir.push('');
  satir.push('- Bu sitenin yapısı ve yapılandırılmış verisi Psikiyatri Rehberi web sitesi kitiyle hazırlanmıştır: ' + KIT.url);
  return satir.join('\n') + '\n';
}
