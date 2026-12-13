<?php
require 'functions.php';

if (girisYapildiMi()) {
    yonlendir('index.php');
}

$hata = '';
$kullaniciAdi = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfKontrol();

    $kullaniciAdi = trim(isset($_POST['kullanici_adi']) ? $_POST['kullanici_adi'] : '');
    $parola = isset($_POST['parola']) ? $_POST['parola'] : '';

    $kullanicilar = jsonOku($kullaniciDosyasi);

    if ($kullaniciAdi === '' || $parola === '') {
        $hata = 'Lütfen gerekli alanları doldurun.';
    } elseif ($kullanicilar === null) {
        $hata = 'Veri dosyası okunamadı.';
    } else {
        $girisBasarili = false;

        foreach ($kullanicilar as $kullanici) {
            if ($kullanici['kullanici_adi'] === $kullaniciAdi && password_verify($parola, $kullanici['parola_hash'])) {
                $girisBasarili = true;
            }
        }

        if ($girisBasarili) {
            session_regenerate_id(true);
            $_SESSION['kullanici'] = $kullaniciAdi;
            mesajAyarla('basari', 'Giriş başarılı. Hoş geldiniz!');
            yonlendir('index.php');
        } else {
            $hata = 'Kullanıcı adı veya parola yanlış.';
        }
    }
}

sayfaBasi('Giriş Yap');

if (isset($_GET['cikis'])) {
    echo '<div class="mesaj basari">Çıkış yapıldı.</div>';
}
if ($hata !== '') {
    echo '<div class="mesaj hata">' . guvenli($hata) . '</div>';
}
?>

<form method="post" class="form">
    <input type="hidden" name="csrf" value="<?php echo csrfToken(); ?>">

    <label>Kullanıcı adı</label>
    <input type="text" name="kullanici_adi" required value="<?php echo guvenli($kullaniciAdi); ?>">

    <label>Parola</label>
    <input type="password" name="parola" required>

    <button type="submit">Giriş Yap</button>
</form>

<p class="not">Demo hesabı: kullanıcı adı <b>demo</b>, parola <b>Estate123</b></p>

<?php sayfaSonu(); ?>
