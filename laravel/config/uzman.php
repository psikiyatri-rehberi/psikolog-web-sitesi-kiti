<?php
// Psikiyatri Rehberi Web Sitesi Kiti · uzman bilgileri.
// Bilgiler resources/data/uzman.json dosyasındadır (kitin "uzman" biçimi); bütün platformlarda aynı dosya kullanılır.
// Değişiklikten sonra config önbelleği kullanılıyorsa: php artisan config:cache

$dosya = resource_path('data/uzman.json');

return is_file($dosya) ? (json_decode((string) file_get_contents($dosya), true) ?: []) : [];
