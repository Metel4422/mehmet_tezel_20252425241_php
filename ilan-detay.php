<?php
require 'functions.php';

$id = isset($_GET['id']) ? trim($_GET['id']) : '';

$ilanlar = jsonOku($ilanDosyasi);
$ilan = null;
if ($ilanlar !== null) {
    $ilan = ilanBul($ilanlar, $id);
}

sayfaBasi('İlan Detayı');

if ($ilanlar === null) {
    echo '<div class="mesaj hata">Veri dosyası okunamadı.</div>';
    sayfaSonu();
    exit;
}

if ($ilan === null) {
    echo '<div class="mesaj hata">İlan bulunamadı.</div>';
    echo '<p><a href="index.php">Ana sayfaya dön</a></p>';
    sayfaSonu();
    exit;
}
?>

<div class="detay">
    <h2><?php echo guvenli($ilan['baslik']); ?></h2>
    <table>
        <tr><th>İlan No</th><td><?php echo guvenli($ilan['id']); ?></td></tr>
        <tr><th>Fiyat</th><td><?php echo paraBicimi($ilan['fiyat']); ?></td></tr>
        <tr><th>m² fiyatı</th><td><?php echo paraBicimi(metrekareFiyati($ilan)); ?></td></tr>
        <tr><th>İl / İlçe</th><td><?php echo guvenli($ilan['il'] . ' / ' . $ilan['ilce']); ?></td></tr>
        <tr><th>Metrekare</th><td><?php echo guvenli($ilan['metrekare']); ?> m²</td></tr>
        <tr><th>Oda sayısı</th><td><?php echo $ilan['oda_sayisi'] > 0 ? guvenli($ilan['oda_sayisi']) : '-'; ?></td></tr>
        <tr><th>Emlak türü</th><td><?php echo guvenli($ilan['emlak_turu']); ?></td></tr>
        <tr><th>Durum</th><td><?php echo guvenli($ilan['durum']); ?></td></tr>
        <tr><th>Açıklama</th><td><?php echo nl2br(guvenli($ilan['aciklama'])); ?></td></tr>
    </table>

    <p>
        <button type="button" class="favori-buton" data-id="<?php echo guvenli($ilan['id']); ?>">Favorilere Ekle</button>
    </p>

    <?php if (girisYapildiMi()) { ?>
        <p>
            <a href="ilan-duzenle.php?id=<?php echo urlencode($ilan['id']); ?>">Düzenle</a>
        </p>
        <form method="post" action="ilan-sil.php" onsubmit="return confirm('Bu ilanı silmek istediğinize emin misiniz?');">
            <input type="hidden" name="csrf" value="<?php echo csrfToken(); ?>">
            <input type="hidden" name="id" value="<?php echo guvenli($ilan['id']); ?>">
            <button type="submit" class="sil">İlanı Sil</button>
        </form>
    <?php } ?>
</div>

<p><a href="index.php">Ana sayfaya dön</a></p>

<?php sayfaSonu(); ?>
