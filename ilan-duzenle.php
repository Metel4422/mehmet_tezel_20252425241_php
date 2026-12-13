<?php
require 'functions.php';
girisKontrol();

$id = isset($_GET['id']) ? trim($_GET['id']) : '';
$hatalar = [];

$ilanlar = jsonOku($ilanDosyasi);
if ($ilanlar === null) {
    sayfaBasi('İlan Düzenle');
    echo '<div class="mesaj hata">Veri dosyası okunamadı.</div>';
    sayfaSonu();
    exit;
}

$ilan = ilanBul($ilanlar, $id);
if ($id === '' || $ilan === null) {
    mesajAyarla('hata', 'İlan bulunamadı.');
    yonlendir('index.php');
}

$form = $ilan;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfKontrol();

    list($hatalar, $form) = ilanDogrula($_POST);

    if (count($hatalar) === 0) {
        foreach ($ilanlar as $sira => $kayit) {
            if ($kayit['id'] === $id) {
                $ilanlar[$sira] = ['id' => $id] + $form;
            }
        }

        if (jsonYaz($ilanDosyasi, $ilanlar)) {
            mesajAyarla('basari', 'İlan başarıyla güncellendi.');
            yonlendir('ilan-detay.php?id=' . urlencode($id));
        } else {
            $hatalar[] = 'Veri dosyasına yazılamadı.';
        }
    }
}

sayfaBasi('İlan Düzenle');
hatalariGoster($hatalar);
ilanFormu($form, 'Değişiklikleri Kaydet');
sayfaSonu();
