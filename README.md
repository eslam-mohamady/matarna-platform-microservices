# منصة «متجرنا» — Matarna Platform

الكود الكامل للمشروع الكبير من كورس **Laravel Microservices** (٢٠ درس).

## الخدمات السبع

| الخدمة | المجلد | البورت | مسؤوليتها |
|---|---|---|---|
| البوابة (API Gateway) | `gateway/` | 8000 | عنوان واحد، تحقق من التوكن، رقم التتبع (correlation id) |
| الكتالوج | `catalog-service/` | 8001 | المنتجات والتصنيفات والمخزون |
| المستخدمين | `users-service/` | 8002 | التسجيل والدخول وتوكنز Sanctum |
| الأوردرات | `orders-service/` | 8003 | إنشاء الأوردر، قاطع الدائرة، حدث `OrderPlaced` |
| الإشعارات | `notifications-service/` | 8004 | تسمع الأحداث من الطابور وترسل الإيميل |
| المدفوعات | `payments-service/` | 8005 | الشحن مع idempotency (بوابة وهمية للتجربة) |
| التقييمات | `reviews-service/` | 8006 | تقييمات المنتجات والمتوسط (الـ Capstone) |

كل خدمة لها قاعدة بياناتها الخاصة (SQLite) — مفيش خدمتين بيشاركوا جدول.

## التشغيل

كل خدمة مشروع Laravel كامل لوحدها. لكل خدمة:

```bash
cd <اسم-الخدمة>
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve --port=<البورت>
```

وفي `orders-service` شغّل عامل الطابور عشان الإشعارات:

```bash
php artisan queue:work --sleep=1
```

## اللي هتشوفه جوه الكود

- **البوابة**: middleware للتحقق من التوكن (`CheckToken`) وتوزيع رقم التتبع (`CorrelationId`)، وتوجيه لكل الخدمات مع `->where('path', '.*')`.
- **الأوردرات**: `CatalogClient` و`UsersClient` للكلام بين الخدمات، `CircuitBreaker` للصمود، حدث `OrderPlaced` وlistener بيحطه على الطابور.
- **المدفوعات**: `FakeGateway` — أي مبلغ قيمته الكسرية ٩٩ قرش بينرفض عشان تجرب مسار الفشل والـ saga.
- **التقييمات**: `ReviewController` + `ReviewTest` (٣ اختبارات، ٧ تأكيدات).

## ملاحظات

- ملفات `.env` الحقيقية وقواعد البيانات مش موجودة عمدًا — اعمل نسختك من `.env.example` زي الخطوات فوق.
- الكود ده نتاج الكورس درس بدرس، وكل ملف اتشرح في الفيديوهات.
