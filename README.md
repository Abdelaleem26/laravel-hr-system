# نظام إدارة الموظفين — Laravel HR System

**إعداد: عبدالعليم جمال**

باك-إند Laravel 12 لنظام إدارة موظفين في شركة: مصادقة، أدوار وصلاحيات، أقسام ومناصب، حضور وانصراف، إجازات، رواتب، مشاريع ومهام، إعلانات، ولوحة تحكم — ومعاه واجهة جوال تجريبية تفتح من المتصفح.

## 📱 جرّبه من موبايلك بدون لابتوب

### الطريقة 1 — من نفس السيرفر (الأسهل بعد النشر)
1. انشر المشروع على أي استضافة PHP (الخطوات تحت).
2. افتح من موبايلك: `https://your-domain.com/app` أو `/demo.html`
3. سجّل دخول بالحساب التجريبي: `admin@company.test` / `password`
4. جرّب: قائمة الموظفين، تسجيل حضور، طلب إجازة واعتمادها، المهام.

### الطريقة 2 — من اللابتوب على نفس الواي فاي
```bash
php artisan serve --host=0.0.0.0 --port=8000
```
افتح من الموبايل: `http://<IP-اللابتوب>:8000/app`

### الطريقة 3 — من Postman على الموبايل
استورد ملف `docs/HR-System.postman_collection.json` في تطبيق Postman، غيّر متغير `base_url` لرابط سيرفرك، وشغّل طلب Login (التوكن يُحفظ تلقائياً).

## ⚙️ التشغيل على جهازك (لابتوب/سيرفر)

### المتطلبات
- PHP 8.2+ مع إضافات: `mbstring`, `xml`, `sqlite3` (أو `pdo_mysql`), `curl`, `zip`
- Composer 2
- SQLite (افتراضي، بدون إعداد) أو MySQL

### خطوات التشغيل
```bash
# 1) تثبيت الاعتماديات
composer install

# 2) إعداد البيئة
cp .env.example .env
php artisan key:generate

# 3) قاعدة البيانات + بيانات تجريبية
touch database/database.sqlite
php artisan migrate --seed

# 4) تشغيل السيرفر
php artisan serve
```

### حسابات تجريبية (كلمة المرور لكلها: `password`)
| الدور | البريد |
|---|---|
| مدير النظام | admin@company.test |
| موارد بشرية | hr@company.test |
| مدير قسم | manager@company.test |
| موظف | employee@company.test |

## 🚀 النشر على استضافة مجانية (من الموبايل)

الخيار الأبسط بدون سيرفر خاص — Render (خطة مجانية):
1. ارفع المشروع على GitHub من موبايلك (تطبيق GitHub).
2. من متصفح الموبايل افتح render.com وسجّل بحساب GitHub.
3. New → Web Service → اختر الريبو.
4. Build Command: `composer install --no-dev --optimize-autoloader`
5. Start Command: `php artisan migrate --force --seed && php artisan serve --host=0.0.0.0 --port=$PORT`
6. أضف متغيرات بيئة: `APP_KEY` (من `php artisan key:generate --show`)، و`DB_CONNECTION=sqlite` مع ملف قاعدة بيانات دائم إن أمكن، أو استخدم MySQL مجاني من نفس المنصة.
7. افتح رابط الخدمة من موبايلك على `/app`.

بدائل: Railway، أو أي استضافة PHP مشتركة تدعم Composer (ارفع الملفات، شغّل `composer install` من SSH أو من لوحة التحكم).

## 🔐 الأدوار والصلاحيات
| الدور | الصلاحيات |
|---|---|
| admin | كل شيء (يتخطى كل الـ Policies عبر `Gate::before`) |
| hr | إدارة الموظفين والإجازات والرواتب والإعلانات |
| manager | موظفو قسمه، اعتماد إجازات فريقه، مهام فريقه |
| employee | بياناته، حضوره، إجازاته، مهامه، راتبه |

المصادقة عبر Laravel Sanctum (توكن Bearer). ميدلوير `role` في `app/Http/Middleware/RoleMiddleware.php` بديل بسيط لحزمة Spatie بدون اعتماديات خارجية.

## 🗄️ الجداول
`roles`, `role_user`, `users`, `departments`, `positions`, `employees` (soft delete), `attendances` (فريد لكل موظف/يوم), `leave_types`, `leave_requests`, `payrolls` (فريد لكل موظف/شهر), `projects`, `project_employee`, `tasks`, `announcements`, `personal_access_tokens`, `cache`, `jobs`, `failed_jobs`.

## 🔌 أهم الـ Endpoints (`/api/v1`)
| المسار | الوصف |
|---|---|
| POST `/auth/login` | تسجيل دخول → توكن |
| GET `/auth/me` | بيانات المستخدم الحالي |
| GET `/dashboard/stats` | إحصائيات لوحة التحكم |
| GET/POST `/employees` | قائمة/إنشاء موظف (HR/Admin) |
| POST `/attendance/check` | تسجيل دخول/خروج (بعد 09:00 = تأخير) |
| GET `/attendance/my` | سجل حضوري + ملخص |
| POST `/leave-requests` | طلب إجازة (تحقق من الرصيد والتداخل) |
| POST `/leave-requests/{id}/decide` | اعتماد/رفض (HR/مدير) |
| GET `/leave-requests/my-balance` | رصيد إجازاتي |
| POST `/payrolls/generate-month` | توليد رواتب شهر كامل |
| POST `/payrolls/{id}/mark-paid` | تأكيد الصرف |
| GET `/tasks/my` | مهامي |
| GET `/announcements` | الإعلانات المنشورة |

تفاصيل كل طلب في `docs/HR-System.postman_collection.json` وفي `docs/API.md`.

## 🖥️ لوحة تحكم الإدارة
لوحة إدارة كاملة من المتصفح على `/admin` (نفس حسابات الدخول التجريبية): إحصائيات، إضافة موظفين وتعديل نسبة التأمينات وحذفهم، الأقسام، الحضور، الإجازات مع العطلات الرسمية، الرواتب مع تفصيلة التأمينات وتوليد الشهر وتأكيد الصرف، المشاريع والمهام، والإعلانات. واجهة الجوال التجريبية لسه موجودة على `/app`.

## 💰 التأمينات والرواتب
الصافي = الأساسي + البدلات + إضافي + مكافأة − الخصومات − خصم التأمينات.
خصم التأمينات = الراتب الأساسي × نسبة الموظف ÷ 100، والنسبة الافتراضية 11% (حصة الموظف) وتتغير لكل موظف من حقل `insurance_rate` في ملف الموظف أو من لوحة الإدارة. مثال: أساسي 10000 + بدلات 1000 − خصومات 500 − تأمينات 1100 = صافي 9400.

## 📅 العطلات الرسمية
جدول `holidays` فيه عطلات 2026 (منها عيد الميلاد 2026-01-07 وعيد العمال 2026-05-01)، وأيام الإجازة بتتحسب أيام عمل بس: بدون عطلة نهاية الأسبوع وبدون العطلات الرسمية. مثال: إجازة من الاثنين 2026-01-05 إلى الخميس 2026-01-08 = 3 أيام عمل بدل 4، لأن 2026-01-07 عطلة. قائمة العطلات على `GET /api/v1/holidays`، وبتظهر في فورم الإجازة في لوحة الإدارة.

## 🧪 الاختبارات
```bash
php artisan test
```
تشمل: تسجيل الدخول (صحيح/خاطئ)، إنشاء موظف (HR مسموح/موظف ممنوع)، طلب إجازة، اعتماد إجازة، رفض تجاوز الرصيد، الرواتب والتأمينات وتوليد الشهر وتأكيد الصرف، الإجازات فوق العطلات الرسمية، والحضور (دخول في الميعاد، تأخير بعد 09:00، دخول مكرر، خروج).

## 🛠️ اتعمل على مراحل
1. أول حاجة: الجداول والموديلات والعلاقات بينها.
2. بعدها: المصادقة والأدوار والصلاحيات.
3. بعدها: الـ API كله (موظفين، حضور، إجازات، رواتب، مهام).
4. في الآخر: واجهة الجوال التجريبية وملف Postman.

## 📝 ملاحظات سريعة
- حسابات الديمو لازم تتغير قبل ما يطلع لايف.
- وقت التأخير في الحضور متظبط على 09:00 حسب لائحة الشركة، لو اتغيرت تتعدل من `AttendanceController`.
- نسبة التأمينات الافتراضية 11% حصة موظف؛ حصة صاحب العمل لسه مش في الحساب، لو الشركة بتحسبها تتضاف في `Payroll::insuranceFor`.

## 📁 بنية المشروع
```
app/
  Enums/            # حالات الموظف/الإجازة/الحضور/المهام
  Models/           # 13 موديل بالعلاقات (منها Holiday)
  Http/
    Controllers/Api/  # 13 كنترولر (منها HolidayController)
    Middleware/       # role + EnsureEmployeeActive
    Requests/         # 14 FormRequest بالتحقق العربي
    Resources/        # 11 API Resource
  Policies/           # 5 Policies
  Providers/          # Gate::before للأدمن
database/
  migrations/         # 15 ملف (منها holidays + insurance_rate + insurance_deduction)
  factories/          # 14 Factory
  seeders/            # 7 Seeder (منها HolidaySeeder)
routes/api.php        # كل المسارات تحت /api/v1
public/demo.html      # واجهة الجوال التجريبية
public/admin.html     # لوحة تحكم الإدارة (/admin)
docs/                 # Postman + API docs
tests/Feature/        # اختبارات
```

## ✅ نتائج التحقق (آخر تشغيل — 2026-12-07)
تم التحقق فعلياً على PHP 8.3.6 في نفس بيئة البناء:
- `php -l` على كل ملفات PHP: سليم، بدون أخطاء.
- `composer install`: ناجح (Laravel 12.75.0 + Sanctum 4).
- `php artisan migrate:fresh --seed`: ناجح — 12 migration + 5 seeders (16 مستخدم، 15 موظف، 6 أقسام، 5 أنواع إجازات).
- `php artisan test`: **13 اختبار ناجح (26 assertion)** — دخول، موظفين، إجازات، حساب راتب وأيام عمل.
- تجربة حية بالـ API على `php artisan serve`:
  - تسجيل دخول أدمن/موظف/HR: 200 + توكن.
  - `GET /employees`: 200 مع `data/links/meta` (15 موظف).
  - `GET /dashboard/stats`: 200 بإحصائيات حقيقية.
  - تسجيل دخول + خروج حضور: 200 (التأخير بعد 09:00 بيتحسب، ودقائق التأخير موجبة).
  - طلب إجازة: 201 (يومين عمل) → اعتماد من HR: 200 `approved`.
  - توليد رواتب شهر 2026-12: 13 كشف.
  - موظف يحاول ينشئ موظف: 403. دخول بدون توكن: 401. باسورد غلط: 401.
  - واجهة الجوال `/demo.html` والصفحة الرئيسية `/`: 200.
- ملحوظة: حاولت أطلع رابط عام مؤقت بـ Cloudflare Tunnel من نفس الجهاز، لكن بروكسي الشبكة هنا بيعترض TLS لـ `api.trycloudflare.com` فمقدرتش. النشر على Render (الخطوات فوق) هو الطريق للرابط العام.
