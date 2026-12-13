# EstateHub

İnternet Programcılığı II dersi dönem projesi. Basit bir emlak ilan sitesi.

## Proje hakkında

Bu projede gayrimenkul ilanlarının eklenip listelendiği, düzenlenip silinebildiği bir site yaptım. Veritabanı yerine JSON dosyası kullandım.

## Özellikler

- İlan ekleme, listeleme, düzenleme ve silme
- Demo kullanıcı ile giriş ve çıkış (session)
- Parola hashli olarak saklanıyor (password_hash / password_verify)
- Başlığa göre arama
- Konum, fiyat, tür ve satılık/kiralık filtresi
- Favoriler sayfası
- m² fiyatı hesaplama

## Kullandığım teknolojiler

PHP, HTML, CSS, JavaScript, JSON, localStorage, Session

## Çalıştırma

Proje klasörü `C:\xampp\htdocs\EstateHub` içinde, XAMPP'tan Apache açılınca çalışıyor.

Adres: http://localhost/EstateHub/

## Veri dosyaları

- `data/ilanlar.json`
- `data/kullanicilar.json`

`data` klasörü `.htaccess` ile tarayıcıdan erişime kapalı.

## Demo hesap

- Kullanıcı adı: `demo`
- Parola: `Estate123`

## localStorage

Son seçilen filtreler ve favori ilanların ID'leri tarayıcıda saklanıyor. Sayfa tekrar açılınca filtreler geri geliyor.

## Eksikler

- Üye olma sayfası yok, sadece demo hesap var.
- İlanlara fotoğraf eklenemiyor.
- Favoriler sadece o tarayıcıda kalıyor.
