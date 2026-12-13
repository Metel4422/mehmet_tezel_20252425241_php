<?php
require 'functions.php';

$ilanlar = jsonOku($ilanDosyasi);

sayfaBasi('Favori İlanlarım');

if ($ilanlar === null) {
    echo '<div class="mesaj hata">Veri dosyası okunamadı.</div>';
} else {
    ?>
    <div class="ilan-listesi" id="favori-listesi">
        <?php foreach ($ilanlar as $ilan) {
            ilanKarti($ilan);
        } ?>
    </div>
    <p class="bos" id="favori-bos" style="display: none;">Henüz favori ilan eklenmedi.</p>
    <?php
}

sayfaSonu();
