## Cara Pengetesan

### 1. Setup
```bash
git clone https://github.com/naufalpinandhita/aku-sabar.git
cd aku-sabar
composer install
cp .env.example .env
php artisan key:generate
```

### 2. Automated Test (PHPUnit)
```bash
php artisan test
```
Atau khusus test antrean:
```bash
php artisan test tests/Feature/QueueTest.php
```

### 3. Manual di Browser
```bash
php artisan migrate --seed
php artisan serve
```
- **Display Antrean:** `http://127.0.0.1:8000`
- **Login Admin:** `http://127.0.0.1:8000/login` (`admin@mail.com` / `password`)
