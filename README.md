# Satış Meydanı - İlan Sitesi

Bu proje, bir staj çalışması olarak geliştirilmiş web tabanlı bir ilan sitesidir. Laravel framework kullanılarak yapılmıştır.

## 🚀 Kurulum Talimatları

Projeyi bilgisayarınızda çalıştırmak için aşağıdaki adımları sırayla takip edin:

### 1. Gereksinimler
* PHP 8.2+
* Composer
* MySQL
* Node.js & NPM

### 2. Adımlar
1. Projeyi klonlayın:
   `git clone https://github.com/akaryalin/satis-meydani-staj.git`
   
2. Proje klasörüne girin:
   `cd proje-adi`

3. Bağımlılıkları yükleyin:
   `composer install`
   `npm install`

4. .env dosyasını oluşturun:
   `cp .env.example .env`
   *(Not: .env dosyasını açıp kendi veritabanı bilgilerinizi ve API anahtarlarınızı girin.)*

5. Uygulama anahtarını oluşturun:
   `php artisan key:generate`

6. Veritabanını oluşturun ve verileri yükleyin:
   `php artisan migrate`
   `php artisan db:seed --class=FakeListingSeeder`

7. Uygulamayı başlatın:
   `php artisan serve`

Artık `http://127.0.0.1:8000` adresinden projeyi inceleyebilirsiniz.