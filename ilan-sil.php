<?php
require 'functions.php';
girisKontrol();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    mesajAyarla('hata', 'Silme işlemi sadece form ile yapılabilir.');
    yonlendir('index.php');
}

csrfKontrol();

$id = isset($_POST['id']) ? trim($_POST['id']) : '';

$ilanlar = jsonOku($ilanDosyasi);
if ($ilanlar === null) {
    mesajAyarla('hata', 'Veri dosyası okunamadı.');
    yonlendir('index.php');
}

$yeniListe = [];
$bulundu = false;
foreach ($ilanlar as $ilan) {
    if ($ilan['id'] === $id) {
        $bulundu = true;
    } else {
        $yeniListe[] = $ilan;
    }
}

if (!$bulundu) {
    mesajAyarla('hata', 'İlan bulunamadı.');
    yonlendir('index.php');
}

if (jsonYaz($ilanDosyasi, $yeniListe)) {
    mesajAyarla('basari', 'İlan başarıyla silindi.');
} else {
    mesajAyarla('hata', 'Veri dosyasına yazılamadı.');
}
yonlendir('index.php');
