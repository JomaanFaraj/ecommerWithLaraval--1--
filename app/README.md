# متجر ون 🛍️

متجر إلكتروني متكامل مبني بـ **Laravel 13**، بواجهة عربية كاملة (RTL) ولوحة إدارة، يغطي دورة الشراء كاملة: من تصفح المنتجات إلى السلة وإتمام الطلب ومتابعته.

> مشروع تعليمي بُني لتطبيق مفاهيم الباك اند الاحترافية: العلاقات، المعاملات (Transactions)، الأقفال، الأحداث والطوابير، الصلاحيات، والاختبارات الآلية.

## لقطات الشاشة

| المتجر | صفحة المنتج |
|---|---|
| ![المتجر](docs/screenshots/shop.png) | ![المنتج](docs/screenshots/product.png) |

| السلة | لوحة الإدارة |
|---|---|
| ![السلة](docs/screenshots/cart.png) | ![الإدارة](docs/screenshots/admin-dashboard.png) |

| إدارة الطلبات |
|---|
| ![الطلبات](docs/screenshots/admin-orders.png) |

## المزايا

### للعميل
- تصفح المنتجات مع **بحث وفلترة بالتصنيف وترتيب بالسعر**
- صفحة منتج بمعرض صور ومنتجات مشابهة
- **سلة مشتريات** مع التحقق من المخزون
- إتمام الطلب (الدفع عند الاستلام) وتتبع حالته
- **إشعارات داخلية (جرس)** عند تغيّر حالة الطلب
- تسجيل وتحقق من البريد، وبريد ترحيبي وبريد تأكيد الطلب
- ملف شخصي مع صورة رمزية وتغيير كلمة المرور

### للأدمن
- إدارة المنتجات (صور متعددة، صورة رئيسية، حد أقصى 5) والتصنيفات
- إدارة الطلبات بـ **آلة حالات (State Machine)** وإرجاع المخزون عند الإلغاء
- إدارة العملاء وعرض طلباتهم
- إشعارات عند **طلب جديد** و**نفاد المخزون**

## الجوانب التقنية

| المفهوم | التطبيق |
|---|---|
| المعاملات والأقفال | `DB::transaction` + `lockForUpdate` لمنع بيع القطعة الأخيرة مرتين |
| أسعار الطلب | تُنسخ وقت الشراء فلا تتغير الفواتير القديمة |
| الصلاحيات | Middleware + Policies، وحماية من ثغرة IDOR |
| الأحداث والطوابير | `OrderPlaced` و`Registered` مع Listeners في الطابور |
| الإشعارات | قناة `database` للعميل والأدمن |
| الحالات | `Enum` مع انتقالات مسموحة فقط |
| الاختبارات | PHPUnit: الصلاحيات، الطلب، المخزون، الإلغاء |

## التقنيات

Laravel 13 · PHP 8.x · MySQL · Blade · Tailwind CSS 4 · Alpine.js · Vite · Laravel Breeze · PHPUnit

## التشغيل محلياً

**المتطلبات:** PHP 8.2+، Composer، Node.js 20.19+، MySQL.

```bash
git clone https://github.com/USERNAME/REPO.git
cd REPO

composer install
npm install

cp .env.example .env
php artisan key:generate
```

أنشئ قاعدة بيانات، ثم عدّل في `.env`:

```env
APP_NAME="متجر ون"
APP_LOCALE=ar
DB_DATABASE=ecommercedb
DB_USERNAME=root
DB_PASSWORD=

QUEUE_CONNECTION=database
MAIL_MAILER=log
```

```bash
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

وفي نافذة أخرى لتشغيل الطابور (البريد والأحداث):

```bash
php artisan queue:work
```

> أثناء تعديل التصميم استخدم `npm run dev` بدل `npm run build`.

## حسابات التجربة

| الدور | البريد الأكتروني  | كلمة المرور |
|---|---|---|
| أدمن | admin@example.com | `123456789` |
| عميل | jomaan.faraj@gmial.com | `123456789` |

> للتجربة المحلية فقط. غيّرها قبل أي نشر حقيقي.

## الاختبارات

أنشئ قاعدة `ecommerce_test`، ثم:

```bash
php artisan test
```

## المخطط المبسط

```
categories ──< products ──< product_images
users ──1 carts ──< cart_items >── products
users ──< orders ──< order_items
```

## المؤلف

**[جمعان فرج جمعان قوقح]** · [GitHub](https://github.com/JomaanFaraj)
