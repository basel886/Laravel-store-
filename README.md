# متجر إلكتروني - Laravel 9

مشروع متجر إلكتروني فيه أصناف ومنتجات ولوحة تحكم وصفحة رئيسية.

## طريقة التشغيل

```bash
composer install
cp .env.example .env
php artisan key:generate
```

أنشئ قاعدة بيانات MySQL اسمها `store_db` من phpMyAdmin، ثم:

```bash
php artisan migrate --seed
php artisan serve
```

الصفحة الرئيسية: http://127.0.0.1:8000
لوحة التحكم: `/categories` و `/products`
