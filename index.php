<?php
require 'functions.php';

$ilanlar = jsonOku($ilanDosyasi);

$arama = isset($_GET['arama']) ? trim($_GET['arama']) : '';

$gosterilecekler = [];
if ($ilanlar !== null) {
    foreach ($ilanlar as $ilan) {
        if ($arama !== '' && strpos(kucukHarf($ilan['baslik']), kucukHarf($arama)) === false) {
            continue;
        }
        $gosterilecekler[] = $ilan;
    }
}

sayfaBasi('İlanlar');
?>

<form method="get" class="arama">
    <input type="text" name="arama" placeholder="İlan başlığında ara..." value="<?php echo guvenli($arama); ?>">
    <button type="submit">Ara</button>
    <?php if ($arama !== '') { ?>
        <a href="index.php">Aramayı temizle</a>
    <?php } ?>
</form>

<form id="filtre-formu" class="filtreler">
    <label>Konum
        <input type="text" id="filtre-konum" placeholder="İl veya ilçe">
    </label>
    <label>Min. fiyat
        <input type="number" id="filtre-min" min="0">
    </label>
    <label>Max. fiyat
        <input type="number" id="filtre-max" min="0">
    </label>
    <label>Tür
        <select id="filtre-tur">
            <option value="">Tümü</option>
            <?php foreach ($emlakTurleri as $tur) { ?>
                <option value="<?php echo guvenli($tur); ?>"><?php echo guvenli($tur); ?></option>
            <?php } ?>
        </select>
    </label>
    <label>Durum
        <select id="filtre-durum">
            <option value="">Tümü</option>
            <?php foreach ($durumlar as $durum) { ?>
                <option value="<?php echo guvenli($durum); ?>"><?php echo guvenli($durum); ?></option>
            <?php } ?>
        </select>
    </label>
    <button type="submit">Filtrele</button>
    <button type="button" id="filtre-temizle">Filtreleri Temizle</button>
</form>

<?php if ($ilanlar === null) { ?>
    <div class="mesaj hata">Veri dosyası okunamadı.</div>
<?php } elseif (count($ilanlar) === 0) { ?>
    <p class="bos">Henüz ilan eklenmedi.</p>
<?php } elseif (count($gosterilecekler) === 0) { ?>
    <p class="bos">Uygun ilan bulunamadı.</p>
<?php } else { ?>
    <div class="ilan-listesi">
        <?php foreach ($gosterilecekler as $ilan) {
            ilanKarti($ilan);
        } ?>
    </div>
    <p class="bos" id="filtre-bos" style="display: none;">Uygun ilan bulunamadı.</p>
<?php } ?>

<?php sayfaSonu(); ?>
