
var FILTRE_ANAHTARI = 'estatehub_filtreler';
var FAVORI_ANAHTARI = 'estatehub_favoriler';

function favorileriGetir() {
    var kayit = localStorage.getItem(FAVORI_ANAHTARI);
    if (kayit === null) {
        return [];
    }
    try {
        var liste = JSON.parse(kayit);
        if (Array.isArray(liste)) {
            return liste;
        }
    } catch (hata) {
    }
    return [];
}

function favorileriKaydet(liste) {
    localStorage.setItem(FAVORI_ANAHTARI, JSON.stringify(liste));
}

function favoriButonlariniGuncelle() {
    var favoriler = favorileriGetir();
    var butonlar = document.querySelectorAll('.favori-buton');

    for (var i = 0; i < butonlar.length; i++) {
        var id = butonlar[i].getAttribute('data-id');
        if (favoriler.indexOf(id) !== -1) {
            butonlar[i].textContent = 'Favorilerden Çıkar';
        } else {
            butonlar[i].textContent = 'Favorilere Ekle';
        }
    }
}

function favoriDegistir(id) {
    var favoriler = favorileriGetir();
    var sira = favoriler.indexOf(id);

    if (sira === -1) {
        favoriler.push(id);
    } else {
        favoriler.splice(sira, 1);
    }

    favorileriKaydet(favoriler);
    favoriButonlariniGuncelle();
    favoriSayfasiniGoster();
}

function favoriSayfasiniGoster() {
    var liste = document.getElementById('favori-listesi');
    if (liste === null) {
        return;
    }

    var favoriler = favorileriGetir();
    var kartlar = liste.querySelectorAll('.ilan-karti');
    var mevcutIdler = [];
    var gorunenSayisi = 0;

    for (var i = 0; i < kartlar.length; i++) {
        var id = kartlar[i].getAttribute('data-id');
        mevcutIdler.push(id);

        if (favoriler.indexOf(id) !== -1) {
            kartlar[i].style.display = 'block';
            gorunenSayisi++;
        } else {
            kartlar[i].style.display = 'none';
        }
    }

    var temizListe = [];
    for (var j = 0; j < favoriler.length; j++) {
        if (mevcutIdler.indexOf(favoriler[j]) !== -1) {
            temizListe.push(favoriler[j]);
        }
    }
    if (temizListe.length !== favoriler.length) {
        favorileriKaydet(temizListe);
    }

    document.getElementById('favori-bos').style.display = (gorunenSayisi === 0) ? 'block' : 'none';
}

function kucukHarf(metin) {
    return metin.toLocaleLowerCase('tr-TR');
}

function formdanFiltreleriAl() {
    return {
        konum: document.getElementById('filtre-konum').value.trim(),
        minFiyat: document.getElementById('filtre-min').value,
        maxFiyat: document.getElementById('filtre-max').value,
        tur: document.getElementById('filtre-tur').value,
        durum: document.getElementById('filtre-durum').value
    };
}

function filtreleriFormaYaz(filtre) {
    document.getElementById('filtre-konum').value = filtre.konum || '';
    document.getElementById('filtre-min').value = filtre.minFiyat || '';
    document.getElementById('filtre-max').value = filtre.maxFiyat || '';
    document.getElementById('filtre-tur').value = filtre.tur || '';
    document.getElementById('filtre-durum').value = filtre.durum || '';
}

function filtreleriUygula(filtre) {
    var kartlar = document.querySelectorAll('.ilan-listesi .ilan-karti');
    var gorunenSayisi = 0;

    for (var i = 0; i < kartlar.length; i++) {
        var kart = kartlar[i];
        var uygun = true;

        var konum = kucukHarf(kart.getAttribute('data-konum'));
        var fiyat = parseFloat(kart.getAttribute('data-fiyat'));

        if (filtre.konum !== '' && konum.indexOf(kucukHarf(filtre.konum)) === -1) {
            uygun = false;
        }
        if (filtre.minFiyat !== '' && fiyat < parseFloat(filtre.minFiyat)) {
            uygun = false;
        }
        if (filtre.maxFiyat !== '' && fiyat > parseFloat(filtre.maxFiyat)) {
            uygun = false;
        }
        if (filtre.tur !== '' && kart.getAttribute('data-tur') !== filtre.tur) {
            uygun = false;
        }
        if (filtre.durum !== '' && kart.getAttribute('data-durum') !== filtre.durum) {
            uygun = false;
        }

        if (uygun) {
            kart.style.display = 'block';
            gorunenSayisi++;
        } else {
            kart.style.display = 'none';
        }
    }

    var bosMesaj = document.getElementById('filtre-bos');
    if (bosMesaj !== null) {
        bosMesaj.style.display = (kartlar.length > 0 && gorunenSayisi === 0) ? 'block' : 'none';
    }
}

function filtreleriBaslat() {
    var form = document.getElementById('filtre-formu');
    if (form === null) {
        return;
    }

    var kayit = localStorage.getItem(FILTRE_ANAHTARI);
    if (kayit !== null) {
        try {
            var filtre = JSON.parse(kayit);
            filtreleriFormaYaz(filtre);
            filtreleriUygula(formdanFiltreleriAl());
        } catch (hata) {
            localStorage.removeItem(FILTRE_ANAHTARI);
        }
    }

    form.addEventListener('submit', function (olay) {
        olay.preventDefault();
        var filtre = formdanFiltreleriAl();
        localStorage.setItem(FILTRE_ANAHTARI, JSON.stringify(filtre));
        filtreleriUygula(filtre);
    });

    document.getElementById('filtre-temizle').addEventListener('click', function () {
        localStorage.removeItem(FILTRE_ANAHTARI);
        form.reset();
        filtreleriUygula(formdanFiltreleriAl());
    });
}

var favoriButonlari = document.querySelectorAll('.favori-buton');
for (var i = 0; i < favoriButonlari.length; i++) {
    favoriButonlari[i].addEventListener('click', function () {
        favoriDegistir(this.getAttribute('data-id'));
    });
}

favoriButonlariniGuncelle();
favoriSayfasiniGoster();
filtreleriBaslat();
