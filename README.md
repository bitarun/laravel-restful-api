# 🔌 Laravel API

[English](#english) | [فارسی](#فارسی)

A clean, versioned **RESTful API** built with Laravel 13 and Sanctum, covering authentication, product management, and user management — with policy-based authorization, self-generated API documentation, and a full Feature test suite covering both happy paths and permission boundaries.

یک **REST API** تمیز و نسخه‌بندی‌شده، ساخته‌شده با لاراول ۱۳ و Sanctum، شامل احراز هویت، مدیریت محصولات و مدیریت کاربران — با کنترل دسترسی مبتنی بر Policy، مستندات API تولید‌شده به‌صورت خودکار، و مجموعه‌ی کاملی از تست‌های Feature که هم مسیرهای موفق و هم مرزهای دسترسی را پوشش می‌دهند.

---

## English

### Overview
This is a token-based REST API (no web/session routes involved) exposing Auth, Product, and User resources under a clean `v1` namespace, built with an eye toward real-world API concerns: ownership-based authorization, resource transformation, transactional writes, and living documentation.

### ✨ Key Strengths

#### 📐 Proper API Versioning & Structure
- Every endpoint lives under a `v1` prefix with a matching route name (`api.v1.*`), so introducing a `v2` later requires no restructuring of existing routes.
- A custom `Route::fallback()` handler returns a clean JSON `404` for unmatched routes — instead of Laravel's default HTML error page leaking into an API response.

#### 🔐 Token Auth + Ownership-Based Authorization
- **Sanctum** token authentication for register/login/logout, with rate-limited auth endpoints (`throttle:6,1`) to blunt brute-force attempts.
- **Policy-based authorization** (`ProductPolicy`, `UserPolicy`) enforced via `Gate::authorize()` inside the controllers — update/delete are correctly restricted to the resource's owner, and this is *actually verified* in tests (`test_product_update_forbidden_for_non_owner`, `test_user_delete_forbidden_for_other_user`), not just assumed.

#### 🎨 Consistent API Resource Layer
- `ProductResource` and `UserResource` shape every response consistently and even embed **HATEOAS-style navigation links** (`self`, `update`, `delete`) generated from named routes — a nice touch that makes the API more self-descriptive and easier for API clients to navigate.
- Nested resources are composed cleanly: a `UserResource` embeds `ProductResource::collection($this->products)` rather than duplicating transformation logic.

#### 🛡️ Transactional Data Integrity
- Every write operation (`store`, `update`, `destroy`) wraps its database changes in `DB::beginTransaction()` / `commit()` / `rollBack()`, guaranteeing the database is never left in a partial state if something fails mid-request.

#### 📚 Living, Auto-Generated API Documentation
- Integrated with **Scribe** (`knuckleswtf/scribe`), generating interactive API docs directly from PHPDoc annotations on the controllers (`@group`, `@authenticated`, `@response`, `@bodyParam`) — the documentation stays close to the code and is regenerated rather than hand-maintained separately.

#### 🧪 Thorough, Intent-Driven Test Suite
- Tests don't just check the "happy path" — they explicitly assert **403 Forbidden** responses for non-owners trying to update or delete someone else's product or account, directly validating the authorization policies.
- A reusable `Auth` test trait offers two authentication strategies: a full register→login flow for true end-to-end coverage, and a fast `withAuthHeaderFast()` shortcut for tests that don't need to exercise the auth flow itself — a thoughtful trade-off between realism and test speed.
- The full authentication lifecycle (register → login → logout) is tested end-to-end in a single test, including asserting that tokens are actually revoked after logout.

### 🛠️ Tech Stack
- **Backend:** PHP 8.3, Laravel 13
- **Auth:** Laravel Sanctum (token-based)
- **API Docs:** Scribe
- **Testing:** PHPUnit 12, model factories, `RefreshDatabase`

### 🚀 Getting Started
```bash
composer install

cp .env.example .env
php artisan key:generate

php artisan migrate

php artisan serve
```

### 📖 API Documentation
```bash
php artisan scribe:generate
```
Docs will be available at `/docs`.

### ✅ Running the Tests
```bash
php artisan test
```

---

## فارسی

### معرفی
این پروژه یک **REST API مبتنی بر توکن** است (بدون هیچ روت وب/سشنی) که منابع Auth، Product و User را زیر یک namespace تمیز به نام `v1` در معرض دید قرار می‌دهد؛ با در نظر گرفتن دغدغه‌های واقعی طراحی API: احراز دسترسی مبتنی بر مالکیت، تبدیل استاندارد داده‌ها (Resource)، نوشتن تراکنشی، و مستندات زنده.

### ✨ نقاط قوت اصلی

#### 📐 نسخه‌بندی و ساختار درست API
- تمام اندپوینت‌ها زیر پیشوند `v1` و با نام‌گذاری یکسان روت (`api.v1.*`) قرار دارند، به‌طوری که افزودن `v2` در آینده نیازی به بازسازی روت‌های فعلی ندارد.
- یک هندلر اختصاصی `Route::fallback()` برای روت‌های نامعتبر یک پاسخ JSON تمیز با کد `404` برمی‌گرداند — به‌جای صفحه خطای HTML پیش‌فرض لاراول که در یک پاسخ API نامناسب است.

#### 🔐 احراز هویت توکنی + کنترل دسترسی مبتنی بر مالکیت
- احراز هویت با توکن **Sanctum** برای ثبت‌نام/ورود/خروج، همراه با محدودسازی نرخ درخواست (`throttle:6,1`) روی اندپوینت‌های احراز هویت برای کاهش ریسک حملات Brute-force.
- **احراز دسترسی مبتنی بر Policy** (`ProductPolicy`, `UserPolicy`) که از طریق `Gate::authorize()` داخل کنترلرها اعمال می‌شود — عملیات ویرایش/حذف به‌درستی فقط به مالک منبع محدود شده، و این موضوع در تست‌ها **واقعاً بررسی شده** (`test_product_update_forbidden_for_non_owner`, `test_user_delete_forbidden_for_other_user`)، نه فقط یک فرض بدون تأیید.

#### 🎨 لایه‌ی Resource یکپارچه برای API
- `ProductResource` و `UserResource` ساختار هر پاسخ را یکدست می‌کنند و حتی **لینک‌های ناوبری به سبک HATEOAS** (`self`, `update`, `delete`) را از روی روت‌های نام‌گذاری‌شده تولید می‌کنند — نکته‌ی ظریفی که API را خودتوضیح‌دهنده‌تر و برای کلاینت‌ها قابل‌پیمایش‌تر می‌کند.
- منابع تودرتو به‌شکل تمیزی ترکیب شده‌اند: `UserResource` مستقیماً `ProductResource::collection($this->products)` را در خود جای می‌دهد، به‌جای تکرار منطق تبدیل داده.

#### 🛡️ یکپارچگی تراکنشی داده
- هر عملیات نوشتن (`store`, `update`, `destroy`) تغییرات دیتابیس را داخل `DB::beginTransaction()` / `commit()` / `rollBack()` قرار می‌دهد، که تضمین می‌کند در صورت بروز خطای میانی، دیتابیس هرگز در حالت نیمه‌کاره باقی نمی‌ماند.

#### 📚 مستندات زنده و خودکارتولیدشونده‌ی API
- یکپارچه‌شده با **Scribe** (`knuckleswtf/scribe`)، که مستندات تعاملی API را مستقیماً از annotationهای PHPDoc روی کنترلرها (`@group`, `@authenticated`, `@response`, `@bodyParam`) تولید می‌کند — مستندات به کد نزدیک می‌ماند و به‌جای نگهداری دستی و جدا، هرباره بازتولید می‌شود.

#### 🧪 مجموعه تست کامل و هدفمند
- تست‌ها فقط «مسیر موفق» را بررسی نمی‌کنند — بلکه صراحتاً پاسخ **۴۰۳ Forbidden** را برای کاربرانی که سعی می‌کنند محصول یا حساب کاربری دیگری را ویرایش/حذف کنند بررسی می‌کنند، و این‌طوری Policyهای دسترسی را مستقیماً اعتبارسنجی می‌کنند.
- یک Trait تست قابل‌استفاده‌ی مجدد به نام `Auth` دو استراتژی احراز هویت ارائه می‌دهد: یک مسیر کامل ثبت‌نام→ورود برای پوشش End-to-End واقعی، و یک میان‌بر سریع `withAuthHeaderFast()` برای تست‌هایی که نیازی به اجرای کامل فرآیند احراز هویت ندارند — تعادلی هوشمندانه بین واقع‌گرایی و سرعت اجرای تست.
- کل چرخه‌ی احراز هویت (ثبت‌نام ← ورود ← خروج) در یک تست به‌صورت End-to-End بررسی می‌شود، از جمله اطمینان از این‌که توکن‌ها واقعاً پس از خروج باطل می‌شوند.

### 🛠️ تکنولوژی‌های استفاده‌شده
- **بک‌اند:** PHP 8.3، Laravel 13
- **احراز هویت:** Laravel Sanctum (مبتنی بر توکن)
- **مستندات API:** Scribe
- **تست‌نویسی:** PHPUnit 12، Factoryهای مدل، `RefreshDatabase`

### 🚀 راه‌اندازی پروژه
```bash
composer install

cp .env.example .env
php artisan key:generate

php artisan migrate

php artisan serve
```

### 📖 مستندات API
```bash
php artisan scribe:generate
```
مستندات در آدرس `/docs` در دسترس خواهد بود.

### ✅ اجرای تست‌ها
```bash
php artisan test
```

---

## 📄 License
This project is open-sourced software.
این پروژه به‌صورت متن‌باز منتشر شده است.
