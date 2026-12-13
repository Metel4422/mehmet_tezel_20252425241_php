<?php
require 'functions.php';
girisKontrol();

$hatalar = [];

$form = [
    'baslik' => '', 'aciklama' => '', 'fiyat' => '', 'il' => 'İzmir', 'ilce' => '',
    'metrekare' => '', 'oda_sayisi' => '', 'emlak_turu' => '', 'durum' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfKontrol();

    list($hatalar, $form) = ilanDogrula($_POST);

    if (count($hatalar) === 0) {
        $ilanlar = jsonOku($ilanDosyasi);

        if ($ilanlar === null) {
            $hatalar[] = 'Veri dosyası okunamadı.';
        } else {
            $yeniIlan = ['id' => uniqid()] + $form;
            $ilanlar[] = $yeniIlan;

            if (jsonYaz($ilanDosyasi, $ilanlar)) {
                mesajAyarla('basari', 'İlan başarıyla eklendi.');
                yonlendir('index.php');
            } else {
                $hatalar[] = 'Veri dosyasına yazılamadı.';
            }
        }
    }
}

sayfaBasi('İlan Ekle');
hatalariGoster($hatalar);
ilanFormu($form, 'İlanı Kaydet');
sayfaSonu();
