# متجر إلكتروني - Laravel 9

مشروع متجر إلكتروني (أصناف + منتجات + لوحة تحكم RTL + واجهة أمامية) مبني بـ Laravel 9 وقاعدة بيانات MySQL.

## المتطلبات
- PHP 8.0.2 أو أحدث
- Composer
- MySQL (مثلاً عبر XAMPP)

## خطوات التشغيل

```bash
composer install
```

```bash
cp .env.example .env
```

```bash
php artisan key:generate
```

أنشئ قاعدة بيانات MySQL باسم `store_db` (من phpMyAdmin أو من سطر الأوامر):

```sql
CREATE DATABASE store_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

عدّل بيانات الاتصال في `.env` إن لزم (`DB_USERNAME` و `DB_PASSWORD`)، ثم:

```bash
php artisan migrate --seed
```

```bash
php artisan serve
```

## الصفحات
| الرابط | الوصف |
|---|---|
| `/` | الواجهة الأمامية (أول 3 منتجات) |
| `/categories` | إدارة الأصناف |
| `/products` | إدارة المنتجات |

## ملاحظات
- مسار الحذف يعمل بطلب GET (`/products/delete/{id}` و `/categories/delete/{id}`) كما في المحاضرة.
- لا يمكن حذف صنف يحتوي على منتجات.
- الـ seeders تضيف 4 أصناف و 7 منتجات تجريبية.

## الاختبار
```bash
php artisan test
```
