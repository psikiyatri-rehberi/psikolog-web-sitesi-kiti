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
