# Galeri

PHP ve MySQL ile yapılmış araba galerisi uygulaması.

## Çalıştırma
1. Klasörü XAMPP `htdocs` içine koy.
2. phpMyAdmin'de `araba_galerisi` adında veritabanı oluştur, `arabalar.sql` dosyasını içe aktar.
3. `db.ornek.php` dosyasını `db.php` adıyla kopyala, bağlantı bilgilerini kendine göre düzelt.
4. Tarayıcıda `localhost/galeri` adresini aç.

## Giriş Bilgileri
- Kullanıcı adı: admin
- Şifre: 1234

## Sayfalar
- `index.php` arabaları listeler
- `giris.php` giriş formu
- `cikis.php` oturumu kapatır
- `araba_ekle.php` korumalı sayfa, giriş yapmadan açılmaz
- `testler.php` fonksiyon testleri

## Testler
![Test sonuçları](testler.png)

## Kontrol Listesi
- [x] Tüm dosyalar GitHub'da
- [x] arabalar.json depoda
- [x] db.ornek.php var, gerçek şifre yok
- [x] Testler çalışıyor, ekran görüntüsü eklendi
- [x] Depo herkese açık
