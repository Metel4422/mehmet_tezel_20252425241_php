# EstateHub

İzmir Ekonomi Üniversitesi **İnternet Programcılığı II** dersi için hazırlanmış basit bir gayrimenkul ilan ve portföy yönetim sitesidir.

## Projenin amacı

Kullanıcıların gayrimenkul ilanlarını ekleyebildiği, listeleyebildiği, düzenleyebildiği, silebildiği ve filtreleyebildiği basit bir PHP web uygulamasıdır. Veriler veritabanı yerine JSON dosyalarında saklanır.

## Çalışan özellikler

- İlan ekleme, listeleme, güncelleme ve silme (CRUD)
- Her ilan için değişmeyen benzersiz ID (`uniqid()`)
- İlanların `data/ilanlar.json` dosyasında kalıcı olarak saklanması
- Demo hesabıyla giriş, `password_hash()` / `password_verify()` ile parola kontrolü
- PHP session ile oturum kontrolü ve çıkış
- İlan ekleme, düzenleme ve silme sadece giriş yapan kullanıcıya açıktır
- İlan başlığına göre arama
- Konum, fiyat aralığı, emlak türü ve satılık/kiralık filtreleri (localStorage'a kaydedilir)
- Favorilere ekleme/çıkarma ve favoriler sayfası (localStorage)
- Metrekare başına fiyat hesaplama (fiyat / metrekare)
- PHP tarafında form doğrulama, CSRF kontrolü ve `htmlspecialchars()` ile güvenli çıktı
- Bozuk JSON dosyasında veriyi silmeden hata mesajı gösterme

## Kullanılan teknolojiler

PHP, HTML, CSS, JavaScript, JSON, localStorage, PHP Session, Git

## Kurulum ve çalıştırma (XAMPP)

1. XAMPP'ı kurun (https://www.apachefriends.org).
2. Proje klasörünü `EstateHub` adıyla `C:\xampp\htdocs\` içine kopyalayın.
   Sonuç: `C:\xampp\htdocs\EstateHub\index.php`
3. **XAMPP Control Panel**'i açın ve **Apache** satırındaki **Start** butonuna basın.
4. Tarayıcıda şu adresi açın:

   **http://localhost/EstateHub/**

Port 80 başka bir program tarafından kullanılıyorsa Apache farklı bir portta çalışabilir (örneğin `http://localhost:8080/EstateHub/`).

## JSON dosyaları

| Dosya | İçerik |
|---|---|
| `data/ilanlar.json` | İlanlar (6 adet hayali örnek ilan) |
| `data/kullanicilar.json` | Demo kullanıcı ve parola hashi |
| `data/.htaccess` | `data` klasörünün tarayıcıdan açılmasını engeller |

`http://localhost/EstateHub/data/kullanicilar.json` adresi açılmaya çalışıldığında Apache **403 Forbidden** döndürür.

## Demo hesabı

| Kullanıcı adı | Parola |
|---|---|
| `demo` | `Estate123` |

Parola JSON dosyasında düz metin olarak değil, `password_hash()` ile oluşturulmuş hash olarak saklanır. Bu hesap sadece bu projeye ait deneme hesabıdır.

## localStorage'da saklanan bilgiler

| Anahtar | İçerik |
|---|---|
| `estatehub_filtreler` | Son kullanılan filtreler (konum, min/max fiyat, tür, satılık/kiralık) |
| `estatehub_favoriler` | Favori ilanların ID listesi |

Sayfa kapatılıp yeniden açıldığında filtreler forma geri yazılır ve ilan listesine otomatik uygulanır. Parola, parola hashi ve giriş bilgisi localStorage'da saklanmaz.

## Bilinen eksikler

- Üyelik oluşturma ekranı yoktur, sadece demo hesabı vardır.
- Fotoğraf yükleme yoktur, ilanlar metin tabanlı kartlarla gösterilir.
- Favoriler tarayıcıya özeldir; başka bir tarayıcıda görünmez.
- Başlık araması sunucuda (PHP), filtreler tarayıcıda (JavaScript) çalışır.
