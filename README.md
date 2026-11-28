# منصة «متجرنا» — Matarna Platform

مشروع كامل بـ ٧ خدمات Laravel صغيرة بتشتغل مع بعض (Microservices)، من كورس **Laravel Microservices** (٢٠ درس).
كل خدمة مشروع Laravel لوحده، ليها قاعدة بياناتها، وبتكلّم التانية عن طريق HTTP.

الكود ده نتاج الكورس درس بدرس، وكل ملف فيه اتشرح في الفيديوهات.

---

## أول حاجة: إيه اللي هتلاقيه هنا؟

| الخدمة | المجلد | البورت | مسؤوليتها |
|---|---|---|---|
| البوابة (API Gateway) | `gateway/` | 8000 | عنوان واحد للعالم كله، بتتحقق من التوكن، وبتوزّع رقم التتبع (correlation id) |
| المستخدمين | `users-service/` | 8002 | التسجيل والدخول وتوكنز Sanctum |
| الكتالوج | `catalog-service/` | 8001 | المنتجات والتصنيفات والمخزون |
| الأوردرات | `orders-service/` | 8003 | إنشاء الأوردر، قاطع الدائرة (Circuit Breaker)، حدث `OrderPlaced` |
| الإشعارات | `notifications-service/` | 8004 | بتسمع الأحداث من الطابور وبعتبر إنها بعتت إيميل |
| المدفوعات | `payments-service/` | 8005 | الشحن مع idempotency (بوابة وهمية للتجربة) |
| التقييمات | `reviews-service/` | 8006 | تقييمات المنتجات والمتوسط (الـ Capstone) |

كل خدمة ليها قاعدة بيانات SQLite خاصة بيها — مفيش خدمتين بيشاركوا جدول. ده أهم قاعدة في المايكروسيرفسز.

المفاهيم اللي المشروع بيطبّقها فعليًا: API Gateway، Service-to-Service Calls، Circuit Breaker، Saga/Compensating Action، Idempotent Receiver، Queue + Events، Correlation ID، Caching.

---

## قبل أي حاجة: إيه هو GitHub وإيه اللي إحنا بنعمله؟

- **GitHub** موقع بيحفظ الكود على الإنترنت. المجلد اللي فيه المشروع على GitHub اسمه **Repository** (أو "ريبو" باختصار).
- كل مرة بتحفظ فيها تغيير في الكود وتبعته لـ GitHub، الحفظة دي اسمها **Commit**، وليها رسالة بتوصف اللي اتغير.
- الريبو ده **عام (public)**: أي حد عنده اللينك يقدر يشوف الكود وينزّله. مفيش فيه أي حاجة سرية — ملفات `.env` الحقيقية وقواعد البيانات مش موجودة عمدًا.

---

## ١. نزّل الكود على جهازك

عندك طريقتين، اختار واحدة:

### الطريقة الأولى (الأسهل): Download ZIP

1. افتح صفحة الريبو على GitHub.
2. اضغط الزرار الأخضر اللي مكتوب عليه **Code**.
3. من القائمة اختار **Download ZIP**.
4. هيتنزّل ملف اسمه `matarna-platform-microservices-main.zip` (أو قريب من كده) في مجلد التنزيلات.
5. فك الضغط (كليك يمين → Extract All على ويندوز، أو دبل كليك على ماك).
6. هتلاقي مجلد اسمه `matarna-platform-microservices-main` — ده المشروع. **مهم:** اشتغل من جوّه المجلد اللي اتفك، مش من جوّه ملف الـ ZIP.

### الطريقة التانية: git clone

لو عندك Git متسطّب (خطوة ٢ تحت):

```bash
git clone https://github.com/eslam-mohamady/matarna-platform-microservices.git
cd matarna-platform-microservices
```

الفرق إن `clone` بيفضل مربوط بالريبو، فتقدر بعد كده تعمل `git pull` وتجيب أي تحديث بأمر واحد.

---

## ٢. نزّل البرامج اللي المشروع محتاجها

المشروع Laravel، فمحتاج حاجتين أساسيتين: **PHP** و**Composer**.

- **PHP** هو اللغة اللي الكود مكتوب بيها. المشروع محتاج **PHP 8.3 أو أحدث**.
- **Composer** برنامج بيجيب "المكتبات" اللي Laravel محتاجها (مجلد `vendor/`). من غيره المشروع مش هيشتغل.

### ويندوز

1. نزّل PHP من [windows.php.net/download](https://windows.php.net/download/) — اختار نسخة **PHP 8.3 أو 8.4 (x64, Thread Safe)** بصيغة ZIP.
2. فك الضغط في مسار بسيط، مثلًا `C:\php`.
3. ضيف `C:\php` للـ PATH: افتح Start → اكتب "environment variables" → **Edit the system environment variables** → زرار **Environment Variables** → في **System variables** اختار `Path` → **Edit** → **New** → اكتب `C:\php` → OK في كل النوافذ.
4. نزّل Composer من [getcomposer.org/download](https://getcomposer.org/download/) → شغّل `Composer-Setup.exe` → Next لحد الآخر (هو بيلاقي PHP لوحده).
5. اقفل أي تيرمينال مفتوح وافتح واحد جديد، وبعدين اتأكد:

```bash
php -v
composer -V
```

لازم تشوف رقم نسخة PHP (٨.٣ أو أعلى) ورقم نسخة Composer. لو "command not found"، يبقى الـ PATH مش مظبوط — رجّع خطوة ٣.

### ماك

```bash
/bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"
brew install php composer
php -v
composer -V
```

### لينكس (Ubuntu/Debian)

```bash
sudo apt update
sudo apt install -y php php-cli php-mbstring php-xml php-sqlite3 php-curl unzip
php -v
```

وبعدين Composer:

```bash
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
composer -V
```

### حاجتين اختياريتين بس بتسهّل عليك

- **Git** من [git-scm.com/downloads](https://git-scm.com/downloads) — لو عايز تعمل clone وتتابع التحديثات. على ويندوز بيجيب معاه **Git Bash** وهو أحسن تيرمينال للأوامر اللي تحت.
- **VS Code** من [code.visualstudio.com](https://code.visualstudio.com/) — بتفتح بيه مجلد المشروع وتشوف الملفات وتعدّل فيها.

---

## ٣. شغّل الخدمات

كل خدمة بتتظبط بنفس الخطوات الخمسة. هنجرب الأول على `users-service` بالتفصيل، وبعدها الباقي نفس الحكاية.

افتح تيرمينال (على ويندوز: Git Bash) وروح لمجلد المشروع:

```bash
cd matarna-platform-microservices
```

### الخطوة ١: نزّل مكتبات الخدمة

```bash
cd users-service
composer install
```

ده بيقرأ `composer.json` و`composer.lock` وينزّل كل المكتبات في مجلد `vendor/`. محتاج إنترنت أول مرة بس، وممكن ياخد كام دقيقة.

### الخطوة ٢: اعمل ملف الإعدادات `.env`

```bash
cp .env.example .env
```

على ويندوز لو `cp` مش موجودة:

```bash
copy .env.example .env
```

ملف `.env` هو إعدادات المشروع (اسم التطبيق، قاعدة البيانات، الطابور...). مش موجود في الريبو عشان ميبقاش فيه أسرار، فبتعمله من `.env.example`.

### الخطوة ٣: اعمل مفتاح التشفير

```bash
php artisan key:generate
```

من غير المفتاح ده أي صفحة هتطلع لك خطأ 500 ويقولك `No application encryption key has been specified`.

### الخطوة ٤: اعمل ملف قاعدة البيانات وابني الجداول

```bash
touch database/database.sqlite
php artisan migrate --seed
```

- `touch` بتعمل ملف فاضي لقاعدة البيانات SQLite. على ويندوز: `type nul > database\database.sqlite`
- `migrate` بتبني الجداول، و`--seed` بتحط داتا تجريبية (في `catalog-service` بتحط ٤ تصنيفات و٢٠ منتج، وفي `reviews-service` بتحط ٥ تقييمات).

### الخطوة ٥: شغّل الخدمة

```bash
php artisan serve --port=8002
```

البورت 8002 ده بتاع `users-service`. **كل خدمة ليها بورت مختلف** (شوف الجدول فوق). سيبه شغال في التيرمينال ده، وافتح تيرمينال جديد للخدمة اللي بعدها.

هتلاقي مكتوب `Server running on [http://127.0.0.1:8002]`. جرّب تفتح في المتصفح:

```
http://127.0.0.1:8002/api/health
```

لازم تشوف حاجة زي `{"service":"users","status":"ok","db":"up"}`.

### نفس الخطوات لباقي الخدمات

افتح تيرمينال جديد لكل خدمة، وكرّر الخطوات الخمسة، وغيّر اسم المجلد والبورت:

| المجلد | أمر التشغيل |
|---|---|
| `users-service` | `php artisan serve --port=8002` |
| `catalog-service` | `php artisan serve --port=8001` |
| `orders-service` | `php artisan serve --port=8003` |
| `notifications-service` | `php artisan serve --port=8004` |
| `payments-service` | `php artisan serve --port=8005` |
| `reviews-service` | `php artisan serve --port=8006` |
| `gateway` | `php artisan serve --port=8000` |

مثال لـ `catalog-service`:

```bash
cd catalog-service
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve --port=8001
```

**ملحوظة مهمة:** كل خدمة بتتنصّب لوحدها (`composer install` جوه مجلدها). مفيش `composer install` واحد للمشروع كله، لأن كل خدمة تطبيق Laravel مستقل.

### على ماك/لينكس: تعمل كل ده بأمر واحد؟

لو مش عايز تكرر الخطوات ٧ مرات بإيدك، الأمر ده بيعملها كلها (من مجلد المشروع):

```bash
for s in users-service:8002 catalog-service:8001 orders-service:8003 notifications-service:8004 payments-service:8005 reviews-service:8006 gateway:8000; do
  dir="${s%%:*}"; port="${s##*:}"
  echo "=== $dir على البورت $port"
  ( cd "$dir" && composer install && cp -n .env.example .env && php artisan key:generate && touch database/database.sqlite && php artisan migrate --seed )
done
```

بعدها افتح تيرمينال لكل خدمة وشغّلها بـ `php artisan serve --port=...`. (الأمر ده مش بيشغّل الخدمات، بيجهّزها بس.)

### تشغيل عامل الطابور (Queue Worker)

`orders-service` بتحط حدث `OrderPlaced` على الطابور، و`notifications-service` بتستقبل الإشعار. عشان ده يشتغل، افتح تيرمينال كمان جوه `orders-service` وشغّل:

```bash
php artisan queue:work --sleep=1
```

سيبه شغال. من غيره الأوردر هيتعمل عادي، بس الإشعار مش هيوصل للطابور.

---

## ٤. جرّب المشروع بنفسك من الأول للآخر

كل الأوامر تحت على ماك/لينكس/Git Bash. على ويندوز PowerShell علامات التنصيص بتختلف، فاستخدم **Git Bash** أو برنامج زي **Postman** (فيه نفس الروابط والـ JSON).

### ١) اعمل مستخدم جديد

```bash
curl -s -X POST http://127.0.0.1:8002/api/register \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"name":"Eslam","email":"eslam@example.com","password":"password123","password_confirmation":"password123"}'
```

هترجع لك حاجة زي:

```json
{"user":{"name":"Eslam","email":"eslam@example.com","id":1},"token":"1|xxxxxxxxxxxx"}
```

خد قيمة `token` دي (كلها، من غير علامات التنصيص) واحفظها. هي اللي هتستخدمها في كل طلب جاي.

> ليه سجّلنا على 8002 مش على البوابة؟ لأن التسجيل والدخول بيفضلوا على خدمة المستخدمين مباشرة. البوابة بتحمي باقي الخدمات بالتوكن.

### ٢) شوف المنتجات من خلال البوابة (8000)

```bash
curl -s http://127.0.0.1:8000/api/products \
  -H "Authorization: Bearer TOKEN_HENA" \
  -H "Accept: application/json"
```

بدّل `TOKEN_HENA` بالتوكن بتاعك. لو شلت الهيدر ده هتاخد `401 Unauthenticated` — دي وظيفة `CheckToken` في البوابة.

جرّب كمان:

```bash
curl -s "http://127.0.0.1:8000/api/products/search?q=a" -H "Authorization: Bearer TOKEN_HENA"
curl -s http://127.0.0.1:8000/api/categories/1/products -H "Authorization: Bearer TOKEN_HENA"
```

ولو ضفت `-i` لأي طلب هتشوف هيدر `X-Correlation-ID` في الرد — نفس الرقم بيتنقل بين الخدمات عشان تتبع الطلب الواحد في اللوجات.

### ٣) اعمل أوردر

```bash
curl -s -X POST http://127.0.0.1:8000/api/orders \
  -H "Authorization: Bearer TOKEN_HENA" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"items":[{"product_id":1,"quantity":2}]}'
```

اللي بيحصل جوه: `orders-service` بتسأل `users-service` عن صاحب التوكن، بتسأل `catalog-service` عن المنتج والسعر والمخزون، بتحجز الكمية، بتعمل الأوردر، وبعدين ترمي حدث `OrderPlaced` على الطابور.

بعد ثانية، افتح:

```bash
curl -s http://127.0.0.1:8004/api/notifications
```

هتلاقي إشعار `order_placed` — ده اللي الـ queue worker عمله.

### ٤) ادفع

```bash
curl -s -X POST http://127.0.0.1:8000/api/payments \
  -H "Authorization: Bearer TOKEN_HENA" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"order_id":1,"amount":2599.98,"idempotency_key":"order-1-try-1"}'
```

- البوابة الوهمية بترفض أي مبلغ كسوره **٩٩ قرش** (يعني `99.99` أو `1299.99`). جرّب مبلغ كده وهتشوف مسار الفشل: `payments-service` هتكلّم `orders-service` تلغي الأوردر، والمخزون بيرجع للكتالوج تاني (Compensating Action).
- جرّب تعيد نفس الطلب بنفس `idempotency_key` — هترجع لك نفس الدفعة القديمة بدل ما تتعمل تاني.

### ٥) قيّم المنتج

```bash
curl -s -X POST http://127.0.0.1:8006/api/reviews \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"product_id":1,"user_id":1,"rating":5,"comment":"ممتاز"}'

curl -s http://127.0.0.1:8006/api/reviews/product/1/average
```

`reviews-service` بتسأل `catalog-service` الأول إن المنتج موجود فعلًا قبل ما تقبل التقييم.

---

## ٥. فين إيه في الكود؟

- **البوابة** (`gateway/`): `app/Http/Middleware/CheckToken.php` بيتحقق من التوكن عند `users-service`، و`CorrelationId.php` بيوزّع رقم التتبع، و`routes/api.php` فيها التوجيه لكل خدمة مع `->where('path', '.*')` عشان يمرر أي مسار جوه الخدمة.
- **الأوردرات** (`orders-service/`): `app/Services/CatalogClient.php` و`UsersClient.php` للكلام بين الخدمات، `app/Support/CircuitBreaker.php` للصمود (بعد ٥ فشل بيفتح الدائرة ٣٠ ثانية)، `app/Events/OrderPlaced.php` و`app/Listeners/SendOrderPlacedNotification.php` (الـ listener ده `ShouldQueue` يعني بيتنفّذ في الطابور).
- **المدفوعات** (`payments-service/`): `app/Services/FakeGateway.php` هي البوابة الوهمية، و`PaymentController` فيه الـ idempotency والـ saga.
- **التقييمات** (`reviews-service/`): `app/Http/Controllers/Api/ReviewController.php`، والاختبارات في `tests/Feature/ReviewTest.php` (٣ اختبارات).
- **الكتالوج** (`catalog-service/`): `app/Repositories/ProductRepository.php` للاستعلامات، وكاش `Cache::remember` في `ProductController::show`.

### شغّل الاختبارات

جوه `reviews-service` (بعد `composer install`):

```bash
php artisan test
```

لازم تشوف ٣ اختبارات ناجحة (`PASS`).

---

## ٦. مشاكل شائعة وحلولها

| المشكلة | السبب | الحل |
|---|---|---|
| `could not find driver` | إضافة SQLite مش متفعّلة في PHP | ويندوز: افتح `php.ini` وشيل `;` من `extension=pdo_sqlite` و`extension=sqlite3`. لينكس: `sudo apt install php-sqlite3` |
| `No application encryption key has been specified` | نسيت `key:generate` | شغّل `php artisan key:generate` جوه الخدمة |
| `SQLSTATE[HY000] [14] Unable to open database file` | ملف قاعدة البيانات مش موجود | `touch database/database.sqlite` جوه الخدمة |
| `Failed to listen on 127.0.0.1:8002 (reason: Address already in use)` | البورت مشغول | غيّر البورت (`--port=8012`) أو اقفل البرنامج اللي واخده |
| `401 Unauthenticated` من البوابة | مفيش توكن، أو `users-service` مش شغالة | ضيف `Authorization: Bearer ...` وتأكد إن 8002 شغالة |
| `Connection refused` لما البوابة تكلّم خدمة | الخدمة اللي ورا مش شغالة | شغّل كل الخدمات، أو على الأقل الخدمة اللي بتطلبها |
| `Class "App\..." not found` | `composer install` مش اتعمل أو الـ autoload قديم | `composer install` وبعدها `composer dump-autoload` |
| `Permission denied` على `storage` أو `bootstrap/cache` (ماك/لينكس) | صلاحيات الملفات | `chmod -R 775 storage bootstrap/cache` |
| Composer بيقول نسخة PHP قديمة | PHP أقل من ٨.٣ | نزّل PHP 8.3+ واتأكد بـ `php -v` |
| الصفحة بتطلع 500 ومفيش رسالة | `APP_DEBUG` مقفول | في `.env` خلي `APP_DEBUG=true` وشوف الخطأ، واللوج في `storage/logs/laravel.log` |

---

## ٧. ملاحظات

- ملفات `.env` الحقيقية وقواعد البيانات مش موجودة عمدًا. كل خدمة ليها `.env.example` وانت بتعمل نسختك منه.
- `docker-compose.yml` موجود للتجربة، وبيشغّل ٥ خدمات من السبعة (`catalog`, `users`, `orders`, `notifications`, `payments`). البوابة وخدمة التقييمات مش جوّه الملف، وكلتاهم بتكلّم الخدمات على `127.0.0.1` — فطريقة `php artisan serve` اللي فوق هي الطريقة الكاملة والمضمونة.
- ملفات `AGENTS.md` و`CLAUDE.md` اللي جوه كل خدمة دي ملفات بتتولّد مع Laravel لأدوات الذكاء الاصطناعي، مش محتاجها عشان تشغّل المشروع، ومش لازم تعمل الخطوات اللي جواها.
- كل خدمة ليها قاعدة بياناتها الخاصة (SQLite) — مفيش خدمتين بيشاركوا جدول، وده مقصود.
