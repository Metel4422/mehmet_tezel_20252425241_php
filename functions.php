<?php

session_start();

$ilanDosyasi = __DIR__ . '/data/ilanlar.json';
$kullaniciDosyasi = __DIR__ . '/data/kullanicilar.json';

$emlakTurleri = ['Daire', 'Villa', 'Müstakil Ev', 'Arsa'];
$durumlar = ['Satılık', 'Kiralık'];

function jsonOku($dosya)
{
    if (!file_exists($dosya)) {
        return null;
    }

    $icerik = file_get_contents($dosya);
    if ($icerik === false) {
        return null;
    }

    $veri = json_decode($icerik, true);
    if (!is_array($veri)) {
        return null;
    }

    return $veri;
}

function jsonYaz($dosya, $veri)
{
    $json = json_encode($veri, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    if ($json === false) {
        return false;
    }

    $sonuc = file_put_contents($dosya, $json, LOCK_EX);
    return $sonuc !== false;
}

function ilanBul($ilanlar, $id)
{
    foreach ($ilanlar as $ilan) {
        if ($ilan['id'] === $id) {
            return $ilan;
        }
    }
    return null;
}

function girisYapildiMi()
{
    return isset($_SESSION['kullanici']);
}

function girisKontrol()
{
    if (!girisYapildiMi()) {
        mesajAyarla('hata', 'Bu işlem için önce giriş yapmalısınız.');
        yonlendir('giris.php');
    }
}

function yonlendir($sayfa)
{
    header('Location: ' . $sayfa);
    exit;
}

function mesajAyarla($tur, $metin)
{
    $_SESSION['mesaj'] = ['tur' => $tur, 'metin' => $metin];
}

function mesajGoster()
{
    if (isset($_SESSION['mesaj'])) {
        $mesaj = $_SESSION['mesaj'];
        echo '<div class="mesaj ' . guvenli($mesaj['tur']) . '">' . guvenli($mesaj['metin']) . '</div>';
        unset($_SESSION['mesaj']);
    }
}

function guvenli($metin)
{
    return htmlspecialchars((string) $metin, ENT_QUOTES, 'UTF-8');
}

function csrfToken()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrfKontrol()
{
    $gelen = isset($_POST['csrf']) ? $_POST['csrf'] : '';
    if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $gelen)) {
        mesajAyarla('hata', 'Geçersiz form isteği. Lütfen sayfayı yenileyip tekrar deneyin.');
        yonlendir('index.php');
    }
}

function ilanDogrula($form)
{
    global $emlakTurleri, $durumlar;

    $hatalar = [];
    $bosAlanlar = [];

    $baslik = trim(isset($form['baslik']) ? $form['baslik'] : '');
    $aciklama = trim(isset($form['aciklama']) ? $form['aciklama'] : '');
    $fiyat = trim(isset($form['fiyat']) ? $form['fiyat'] : '');
    $il = trim(isset($form['il']) ? $form['il'] : '');
    $ilce = trim(isset($form['ilce']) ? $form['ilce'] : '');
    $metrekare = trim(isset($form['metrekare']) ? $form['metrekare'] : '');
    $odaSayisi = trim(isset($form['oda_sayisi']) ? $form['oda_sayisi'] : '');
    $emlakTuru = trim(isset($form['emlak_turu']) ? $form['emlak_turu'] : '');
    $durum = trim(isset($form['durum']) ? $form['durum'] : '');

    if ($baslik === '') $bosAlanlar[] = 'İlan başlığı';
    if ($aciklama === '') $bosAlanlar[] = 'Açıklama';
    if ($fiyat === '') $bosAlanlar[] = 'Fiyat';
    if ($il === '') $bosAlanlar[] = 'İl';
    if ($ilce === '') $bosAlanlar[] = 'İlçe';
    if ($metrekare === '') $bosAlanlar[] = 'Metrekare';
    if ($emlakTuru === '') $bosAlanlar[] = 'Emlak türü';
    if ($durum === '') $bosAlanlar[] = 'Satılık / Kiralık';
    if ($odaSayisi === '' && $emlakTuru !== 'Arsa') $bosAlanlar[] = 'Oda sayısı';

    if (count($bosAlanlar) > 0) {
        $hatalar[] = 'Lütfen gerekli alanları doldurun: ' . implode(', ', $bosAlanlar);
    }

    if ($fiyat !== '') {
        if (!is_numeric($fiyat)) {
            $hatalar[] = 'Fiyat yalnızca sayı olmalıdır.';
        } elseif ($fiyat <= 0) {
            $hatalar[] = 'Fiyat sıfırdan büyük olmalıdır.';
        }
    }

    if ($metrekare !== '') {
        if (!is_numeric($metrekare)) {
            $hatalar[] = 'Metrekare yalnızca sayı olmalıdır.';
        } elseif ($metrekare <= 0) {
            $hatalar[] = 'Metrekare sıfırdan büyük olmalıdır.';
        }
    }

    if ($odaSayisi !== '' && !ctype_digit($odaSayisi)) {
        $hatalar[] = 'Oda sayısı 0 veya daha büyük bir tam sayı olmalıdır.';
    } elseif ($odaSayisi === '0' && $emlakTuru !== 'Arsa') {
        $hatalar[] = 'Oda sayısı en az 1 olmalıdır.';
    }

    if ($emlakTuru !== '' && !in_array($emlakTuru, $emlakTurleri)) {
        $hatalar[] = 'Geçersiz emlak türü seçildi.';
    }
    if ($durum !== '' && !in_array($durum, $durumlar)) {
        $hatalar[] = 'Satılık veya Kiralık seçilmelidir.';
    }

    $ilan = [
        'baslik' => $baslik,
        'aciklama' => $aciklama,
        'fiyat' => $fiyat,
        'il' => $il,
        'ilce' => $ilce,
        'metrekare' => $metrekare,
        'oda_sayisi' => $odaSayisi,
        'emlak_turu' => $emlakTuru,
        'durum' => $durum,
    ];

    if (count($hatalar) === 0) {
        $ilan['fiyat'] = $fiyat + 0;
        $ilan['metrekare'] = $metrekare + 0;
        $ilan['oda_sayisi'] = (int) $odaSayisi;
    }

    return [$hatalar, $ilan];
}

function metrekareFiyati($ilan)
{
    if ($ilan['metrekare'] <= 0) {
        return 0;
    }
    return $ilan['fiyat'] / $ilan['metrekare'];
}

function paraBicimi($sayi)
{
    return number_format($sayi, 0, ',', '.') . ' TL';
}

function kucukHarf($metin)
{
    $metin = str_replace(['I', 'İ'], ['ı', 'i'], $metin);
    return mb_strtolower($metin, 'UTF-8');
}

function sayfaBasi($baslik)
{
    ?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo guvenli($baslik); ?> - EstateHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="ust-menu">
        <a href="index.php" class="logo">EstateHub</a>
        <a href="index.php">Ana Sayfa</a>
        <a href="ilan-ekle.php">İlan Ekle</a>
        <a href="favoriler.php">Favoriler</a>
        <?php if (girisYapildiMi()) { ?>
            <a href="cikis.php">Çıkış (<?php echo guvenli($_SESSION['kullanici']); ?>)</a>
        <?php } else { ?>
            <a href="giris.php">Giriş</a>
        <?php } ?>
    </div>
    <div class="sayfa">
        <h1><?php echo guvenli($baslik); ?></h1>
        <?php mesajGoster(); ?>
    <?php
}

function sayfaSonu()
{
    ?>
    </div>
    <script src="script.js"></script>
</body>
</html>
    <?php
}

function hatalariGoster($hatalar)
{
    foreach ($hatalar as $hata) {
        echo '<div class="mesaj hata">' . guvenli($hata) . '</div>';
    }
}

function ilanKarti($ilan)
{
    ?>
    <div class="ilan-karti"
         data-id="<?php echo guvenli($ilan['id']); ?>"
         data-konum="<?php echo guvenli($ilan['il'] . ' ' . $ilan['ilce']); ?>"
         data-fiyat="<?php echo guvenli($ilan['fiyat']); ?>"
         data-tur="<?php echo guvenli($ilan['emlak_turu']); ?>"
         data-durum="<?php echo guvenli($ilan['durum']); ?>">
        <h3><?php echo guvenli($ilan['baslik']); ?></h3>
        <p><?php echo guvenli($ilan['ilce'] . ' / ' . $ilan['il']); ?></p>
        <p><?php echo guvenli($ilan['durum'] . ' ' . $ilan['emlak_turu']); ?></p>
        <p>
            <?php echo guvenli($ilan['metrekare']); ?> m²
            <?php if ($ilan['oda_sayisi'] > 0) { ?>
                - <?php echo guvenli($ilan['oda_sayisi']); ?> oda
            <?php } ?>
        </p>
        <p class="fiyat"><?php echo paraBicimi($ilan['fiyat']); ?></p>
        <p>m² fiyatı: <?php echo paraBicimi(metrekareFiyati($ilan)); ?></p>
        <a href="ilan-detay.php?id=<?php echo urlencode($ilan['id']); ?>">Detay</a>
        <button type="button" class="favori-buton" data-id="<?php echo guvenli($ilan['id']); ?>">Favorilere Ekle</button>
    </div>
    <?php
}

function ilanFormu($form, $butonYazisi)
{
    global $emlakTurleri, $durumlar;
    ?>
    <form method="post" class="form">
        <input type="hidden" name="csrf" value="<?php echo csrfToken(); ?>">

        <label>İlan başlığı *</label>
        <input type="text" name="baslik" maxlength="100" required value="<?php echo guvenli($form['baslik']); ?>">

        <label>Açıklama *</label>
        <textarea name="aciklama" rows="4" required><?php echo guvenli($form['aciklama']); ?></textarea>

        <label>Fiyat (TL) *</label>
        <input type="number" name="fiyat" min="1" step="any" required value="<?php echo guvenli($form['fiyat']); ?>">

        <label>İl *</label>
        <input type="text" name="il" required value="<?php echo guvenli($form['il']); ?>">

        <label>İlçe *</label>
        <input type="text" name="ilce" required value="<?php echo guvenli($form['ilce']); ?>">

        <label>Metrekare *</label>
        <input type="number" name="metrekare" min="1" step="any" required value="<?php echo guvenli($form['metrekare']); ?>">

        <label>Oda sayısı (arsa için boş bırakılabilir)</label>
        <input type="number" name="oda_sayisi" min="0" step="1" value="<?php echo guvenli($form['oda_sayisi']); ?>">

        <label>Emlak türü *</label>
        <select name="emlak_turu" required>
            <option value="">Seçiniz</option>
            <?php foreach ($emlakTurleri as $tur) { ?>
                <option value="<?php echo guvenli($tur); ?>" <?php if ($form['emlak_turu'] === $tur) echo 'selected'; ?>>
                    <?php echo guvenli($tur); ?>
                </option>
            <?php } ?>
        </select>

        <label>Satılık / Kiralık *</label>
        <select name="durum" required>
            <option value="">Seçiniz</option>
            <?php foreach ($durumlar as $durum) { ?>
                <option value="<?php echo guvenli($durum); ?>" <?php if ($form['durum'] === $durum) echo 'selected'; ?>>
                    <?php echo guvenli($durum); ?>
                </option>
            <?php } ?>
        </select>

        <button type="submit"><?php echo guvenli($butonYazisi); ?></button>
    </form>
    <?php
}
