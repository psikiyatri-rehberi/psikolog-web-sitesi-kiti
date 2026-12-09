{{-- KVKK, çerez ve online görüşme sayfaları (routes/kit.php) --}}
@extends('layouts.site', ['baslik' => $baslik . ' – ' . config('uzman.site.ad'), 'aciklama' => $aciklama, 'sayfa' => ['tur' => 'sayfa', 'yol' => '/' . request()->path(), 'baslik' => $baslik, 'aciklama' => $aciklama]])

@section('icerik')
    <h1>{{ $baslik }}</h1>
    @include('kit.yasal', ['tur' => $tur])
@endsection
