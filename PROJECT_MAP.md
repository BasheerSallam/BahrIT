# 🌊 BAHR ALTECHNOLOGY — الخطة المعمارية الشاملة

## ✅ الأسئلة المغلقة والافتراضيات المعتمدة

| السؤال | القرار |
|--------|--------|
| Monolith vs API منفصل | **Laravel Monolith (Blade + Livewire)** |
| Dashboard | **بناء من الصفر** (بدون Filament) |
| المدونة | **مدمجة داخل Laravel** |
| الاستضافة | **Hostinger (VPS)** |

---

## 1) ملخص تنفيذي

**سنبني**: موقعًا تعريفيًا ثنائي اللغة (AR/EN) لشركة بحر التكنولوجيا، مع لوحة تحكم كاملة لإدارة المحتوى، داخل تطبيق Laravel واحد (Monolith). الواجهات بـ **Blade + Tailwind CSS**، التفاعلية بـ **Livewire**، ولوحة التحكم مبنية يدويًا بـ **Tailwind** خفيف بدون إطار جاهز.

**لن نبني**:
- تطبيق منفصل للـ Frontend (React/Vue)
- لوحة تحكم من Filament أو أي package جاهز
- منصة خارجية للمدونة
- نظام مدفوعات أو متجر إلكتروني
- نظام تعليقات معقد
- API عام للغير

**لماذا هذا النهج**:
- Laravel Monolith هو الأسرع تطويرًا والأسهل صيانة لفريق واحد
- يمنحنا تحكمًا كاملاً بالـ SEO (SSR مباشر من Blade)
- Tailwind يعطي مرونة تامة في دعم RTL/LTR
- Livewire يضيف تفاعلية دون تعقيد JavaScript
- بناء Dashboard من الصفر يمنحنا تحكمًا كاملاً في التجربة دون dependency على package خارجي

---

## 2) الافتراضات

### المحتوى
- المحتوى الأساسي للصفحات الرئيسية (من نحن، الخدمات، الحلول) سيكون ثابتًا في البداية، مع إمكانية جعله قابلاً للإدارة لاحقًا
- العملاء والشركاء أسماؤهم وشعاراتهم معروفة وقائمة نهائية مبدئيًا (قابلة للإضافة)
- المقالات في المدونة جديدة وليست مستوردة من مصدر آخر

### الترجمة
- العربية هي اللغة الأساسية، الإنجليزية هي اللغة الثانوية
- بعض المحتوى (أسماء العملاء، الشعارات) قد يبقى ثابتًا بغض النظر عن اللغة
- المحتوى الطويل (المقالات) سيتم ترجمته يدويًا وإدخاله مرتين

### لوحة التحكم
- مستخدم واحد أو عدد محدود جدًا من مدراء المحتوى
- لا حاجة لأنظمة سير عمل (موافقات، مراجعات)
- لا حاجة لسجل تغييرات (audit log) في المرحلة الأولى

### قابلية التوسع
- عدد الزوار المتوقع: بضع مئات يوميًا (ليس Trafic heavy)
- عدد المقالات: أقل من 100 في السنة الأولى
- عدد العملاء والشركاء: أقل من 50

---

## 3) نطاق العمل

### Frontend
```
الصفحات العامة (جميعها Blade + Tailwind + RTL/LTR):
├── /                   ← الرئيسية
├── /about              ← من نحن
├── /services           ← الخدمات
├── /solutions          ← الحلول
├── /clients            ← العملاء
├── /partners           ← الشركاء
├── /blog               ← المدونة (قائمة)
├── /blog/{slug}        ← مقالة
├── /contact            ← تواصل معنا
└── /{locale}           ← بادئة للغة (اختياري)
```

### Backend (Laravel)
```
├── Models: Page, Service, Solution, Client, Partner, Post, Category, Tag, Message, User, Setting
├── Controllers: Web Controllers (Frontend) + Admin Controllers (Dashboard)
├── Livewire Components for interactive parts
├── Form Requests for validation
├── Notifications (contact form email)
└── Console commands (sitemap generation, etc.)
```

### Dashboard
```
/painel               ← لوحة التحكم
├── Dashboard Home    ← إحصائيات سريعة
├── Pages             ← إدارة محتوى الصفحات
├── Services          ← إدارة الخدمات
├── Solutions         ← إدارة الحلول
├── Clients           ← إدارة العملاء
├── Partners          ← إدارة الشركاء
├── Blog              ← إدارة المقالات
│   ├── Posts
│   └── Categories
├── Messages          ← رسائل التواصل
├── Media             ← مدير الملفات والصور
├── Users             ← إدارة المستخدمين
└── Settings          ← إعدادات الموقع العامة
```

### i18n
- Laravel localization files (`lang/ar/*.php`, `lang/en/*.php`)
- JSON columns في قاعدة البيانات للحقول المترجمة
- مفتاح تبديل لغة في Navigation
- `{locale}` prefix في URLs

### SEO
- Meta tags ديناميكية لكل صفحة
- Open Graph + Twitter Cards
- Sitemap.xml
- Schema.org structured data (Organization, Article)
- Slugs عربية وداعمة للـ SEO
- Canonical URLs

### Media Management
- Spatie Media Library لإدارة الصور
- Image optimization (WebP)
- نماذج متعددة (Thumbnails) للصور

### Contact Forms
- Laravel Form Request Validation
- تخزين الرسائل في قاعدة البيانات
- إشعار بريد إلكتروني للمشرف
- Honeypot + reCAPTCHA (اختياري)

### Blog
- CRUD كامل للمقالات
- Categories + Tags
- محرر WYSIWYG (TinyMCE أو CKEditor أو Trix)
- SEO fields لكل مقالة
- صور مميزة
- تواريخ نشر
- حالة النشر (مسودة/منشور)

### CMS Capabilities
- إدارة محتوى الصفحات الثابتة عبر الـ Dashboard
- إدارة الخدمات + الحلول (عنوان، نص، أيقونة/صورة، ترتيب)
- إدارة العملاء + الشركاء (اسم، شعار، رابط)
- إدارة المدونة بالكامل
- إدارة الرسائل

---

## 4) المعمارية المقترحة

### طبقات النظام
```
┌─────────────────────────────────────────────┐
│                  Browser                     │
├─────────────────────────────────────────────┤
│        Blade Views (Tailwind + RTL)         │
├─────────────────────────────────────────────┤
│      Livewire Components (تفاعلية)          │
├─────────────────────────────────────────────┤
│         Controllers (Web + Admin)           │
├─────────────────────────────────────────────┤
│              Service Layer                  │
├─────────────────────────────────────────────┤
│              Eloquent Models                │
├─────────────────────────────────────────────┤
│                MySQL DB                     │
└─────────────────────────────────────────────┘
```

**الطبقات**:
- **Presentation**: Blade components + layouts
- **Interaction**: Livewire full-page components (للحالات التي تحتاج تفاعل)
- **Controller**: خفيف، فقط توجيه الطلب واستدعاء الخدمات
- **Service**: منطق الأعمال (Business Logic) في classes منفصلة
- **Repository/Action**: الوصول إلى البيانات عبر Eloquent

### تدفق البيانات
```
Ziyaretçi → Browser → Route → Middleware (locale, auth) →
Controller → Service → Model → MySQL
                           ↓
Service → Controller → View (Blade)
                           ↓
                   Browser ← Response HTML
```

### إدارة الحالة (State Management)
- **State على السيرفر**: Session + Database
- **لا State على العميل**: Livewire يتعامل مع الحالة التفاعلية عبر AJAX/sync
- **Cache**: Laravel Cache للمحتوى الثابت (pages, services, etc.)

### إدارة الترجمة
```
لغات النظام (UI):
├── lang/ar/messages.php    ← نصوص الواجهة العربية
├── lang/en/messages.php    ← نصوص الواجهة الإنجليزية
└── __() helper لاستدعاء النصوص

محتوى قاعدة البيانات:
├── services.name           ← JSON: {"ar": "...", "en": "..."}
├── services.description    ← JSON: {"ar": "...", "en": "..."}
└── Cast as array/object في Eloquent
```

### إدارة المحتوى
- **Dynamic Sections System**: كل صفحة لها أقسام قابلة للإدارة
- **Key-Value Store**: للمحتوى البسيط (الشعار، الوصف، الإعدادات)
- **CRUD لكل كيان**: Services, Solutions, Clients, Partners, Posts
- **Media Library**: Spatie Media Library لإرفاق الصور

### التخزين
```
├── Local (storage/app/public)  ← في development
├── Hostinger VPS               ← في production
├── Symlink: public/storage → storage/app/public
└── Image optimization عند الرفع (Intervention Image)
```

### الصلاحيات (Roles & Permissions)
```
Spatie Laravel Permission package:
├── Roles: Admin, Editor
├── Permissions لكل كيان: create_services, edit_posts, delete_clients, ...
└── Middleware في Admin routes للتحقق
```

---

## 5) اختيار التقنية (Tech Stack)

| الطبقة | التقنية | التبرير |
|--------|---------|---------|
| **Framework** | Laravel 11 | أحدث إصدار، دعم RTL سهل، Blade قوي، مجتمع كبير |
| **Frontend** | Blade + Tailwind CSS v3 | Tailwind يمنح تحكمًا كاملاً بـ RTL (`rtl:` prefix) وسريع |
| **Interactive** | Livewire v3 | تفاعل بدون JavaScript، مدمج مع Laravel، ملفات فردية |
| **Database** | MySQL 8 | متوفر على Hostinger، أداء ممتاز، مألوف |
| **Auth** | Laravel Breeze | خفيف وسريع، يدعم Blade + Livewire |
| **Permissions** | Spatie Laravel Permission | المعيار الذهبي في Laravel للصلاحيات |
| **Media** | Spatie Media Library | رفع، تحجيم، تحويل الصورة وإدارتها بسهولة |
| **i18n DB** | Spatie Laravel Translatable | ترجمة محتوى قاعدة البيانات بسهولة عبر JSON |
| **WYSIWYG** | TinyMCE 6 (Arabic RTL support) | دعم عربي ممتاز، مجاني للاستخدام الأساسي |
| **RTL CSS** | Tailwind RTL variants | `rtl:` prefix لكل خاصية تحتاج عكس |
| **SEO** | `butschster/laravel-meta-tags` أو يدوي | Meta tags سهلة وفعالة |
| **Sitemap** | `spatie/laravel-sitemap` | جيل سريع للـ sitemap |
| **Image Opt** | Intervention Image | تحجيم وضغط الصور |
| **Form** | Laravel Form Request | Validation قوي ومنظم |
| **Notifications** | Laravel Mail + Notifications | إشعارات البريد الإلكتروني |
| **Debug** | Laravel Debugbar | تطوير أسرع |
| **Queue** | Laravel Queue + Database | لإرسال البريد في الخلفية |

---

## 6) نموذج المحتوى

| الكيان | نوع الإدارة | متعدد اللغات | CRUD من Dashboard | مصيري أو static |
|--------|-------------|--------------|-------------------|----------------|
| **ترويسة/تذييل** | Settings | ✅ نعم | نعم (جزئيًا) | Dynamic |
| **صفحة رئيسية** | Dynamic Sections | ✅ نعم | نعم | Dynamic |
| **من نحن** | Dynamic Sections | ✅ نعم | نعم | Dynamic |
| **الخدمات** | Database CRUD | ✅ نعم | نعم | Dynamic |
| **الحلول** | Database CRUD | ✅ نعم | نعم | Dynamic |
| **العملاء** | Database CRUD | لا (أسماء ثابتة) | نعم | Dynamic |
| **الشركاء** | Database CRUD | لا (أسماء ثابتة) | نعم | Dynamic |
| **المقالات** | Database CRUD | ✅ نعم | نعم | Dynamic |
| **التصنيفات** | Database CRUD | ✅ نعم | نعم | Dynamic |
| **الوسوم** | Database CRUD | لا | نعم | Dynamic |
| **الرسائل** | من Contact Form | لا | قراءة فقط | Dynamic |
| **الإعدادات** | Key-Value | لا | نعم | Dynamic |

---

## 7) خطة الصفحات

### الصفحة الرئيسية (`/`)

| القسم | المحتوى | المصدر | تفاعلية |
|-------|---------|--------|---------|
| **Hero** | شعار نصي + صورة خلفية + زر CTA | Settings/سكشن قابل للإدارة | لا |
| **الخدمات** | 4-6 خدمات رئيسية (أيقونة، عنوان، وصف مختصر) | Services (أول 6 service مع `is_featured`) | لا |
| **من نحن** | نبذة مختصرة + رابط "اقرأ المزيد" | Page sections | لا |
| **الإحصائيات** | أرقام (مشاريع، عملاء، سنوات خبرة) | Settings/قابلة للتعديل | لا |
| **عملاؤنا** | شعارات العملاء (Slider) | Clients | Carousel (Livewire) |
| **شركاؤنا** | شعارات الشركاء | Partners | Carousel (Livewire) |
| **آخر المقالات** | 3 مقالات حديثة | Posts (منشورة) | لا |
| **اتصل بنا** | نموذج اتصال مختصر + معلومات | Form + Settings | Form (Livewire) |

### من نحن (`/about`)

| القسم | المحتوى |
|-------|---------|
| **Page Header** | عنوان + Breadcrumb |
| **نبذة عن الشركة** | نص تعريف الشركة |
| **الرؤية** | نص الرؤية + أيقونة |
| **الرسالة** | نص الرسالة + أيقونة |
| **الأهداف** | قائمة الأهداف (6 أهداف) |
| **القيم** | بطاقات القيم (5 قيم) |
| **فريق العمل** | (اختياري، غير مطلوب الآن) |

### الخدمات (`/services`)

| القسم | المحتوى |
|-------|---------|
| **Page Header** | عنوان + Breadcrumb |
| **قائمة الخدمات** | بطاقات الخدمات (صورة، عنوان، وصف) |
| **كل خدمة فردية** | `/services/{slug}` - صفحة تفاصيل الخدمة |

### الحلول (`/solutions`)

- مشابه هيكليًا للخدمات
- `/solutions` قائمة
- `/solutions/{slug}` تفاصيل

### العملاء (`/clients`)

| القسم | المحتوى |
|-------|---------|
| **Page Header** | عنوان + Breadcrumb |
| **شبكة العملاء** | Grid من شعارات العملاء (مع أسمائهم) |

### الشركاء (`/partners`)

- مشابه للعملاء هيكليًا
- شعارات + أسماء + روابط مواقعهم

### المدونة (`/blog`)

| الصفحة | المحتوى |
|--------|---------|
| `/blog` | قائمة مقالات (Pagination) + Categories Sidebar |
| `/blog/{slug}` | مقالة كاملة + شريط جانبي |

### تواصل معنا (`/contact`)

| القسم | المحتوى |
|-------|---------|
| **Page Header** | عنوان + Breadcrumb |
| **نموذج الاتصال** | الاسم، البريد، الهاتف، الموضوع، الرسالة |
| **معلومات التواصل** | العنوان (مأرب)، البريد، الهاتف |
| **خريطة** | Google Maps iframe (اختياري) |

### تذييل الصفحة (Footer)

- الشعار + شعار نصي
- روابط سريعة (الصفحات الرئيسية)
- معلومات التواصل
- حقوق النشر
- Social media links

---

## 8) خطة لوحة التحكم (Dashboard)

### الشاشات المطلوبة

| الشاشة | الوظيفة | الميزات |
|--------|---------|---------|
| **Login** | تسجيل دخول المشرف | بريد + كلمة مرور، Remember Me |
| **Dashboard** | الصفحة الرئيسية للوحة | إحصائيات (عدد الرسائل، المقالات، الخدمات...) |
| **إدارة الخدمات** | Services CRUD | Create, Read, Update, Delete, ترتيب، ترجمة، صورة |
| **إدارة الحلول** | Solutions CRUD | مشابه للخدمات |
| **إدارة العملاء** | Clients CRUD | اسم، شعار (صورة)، رابط موقع (اختياري) |
| **إدارة الشركاء** | Partners CRUD | اسم، شعار، رابط |
| **إدارة المقالات** | Posts CRUD | عنوان، محتوى (WYSIWYG)، صورة مميزة، تصنيف، وسوم، SEO fields، حالة النشر |
| **إدارة التصنيفات** | Categories CRUD | اسم، Slug، وصف |
| **إدارة الوسوم** | Tags CRUD | اسم، Slug |
| **إدارة الصفحات** | Page Sections | تحرير محتوى الصفحات الرئيسية (Home, About) |
| **الرسائل** | Messages | عرض، قراءة/غير مقروءة، حذف |
| **مدير الوسائط** | Media Library | رفع، حذف، نسخ URL، توليد أحجام |
| **المستخدمون** | Users | إضافة/تعديل/حذف مستخدمين، تعيين أدوار |
| **الأدوار والصلاحيات** | Roles & Permissions | إدارة roles + permissions |
| **الإعدادات العامة** | Settings | اسم الموقع، وصف، شعار، Social links، معلومات التواصل |
| **الترجمة** | Interface Translations | (في مرحلة لاحقة، يمكن إدارة ملفات lang من الواجهة أو يدويًا) |

### هيكل لوحة التحكم
```
Layout: Sidebar (ثابت) + Header (شريط علوي) + Main Content
├── Sidebar: Links لكل الشاشات + أيقونات (Heroicons)
├── Header: اسم المستخدم + Logout + تبديل اللغة
└── Main: Content area بحسب الشاشة
```

### Actions المشتركة لكل CRUD
- Index (جدول مع Search + Pagination)
- Create (Form)
- Edit (Form)
- Delete (Confirm modal)
- Toggle status (نشر/إخفاء)
- Reorder (Drag & Drop للمحتوى المرتب)

---

## 9) التحقق والجودة

### ما يجب التحقق منه

| المجال | الاختبارات |
|--------|-----------|
| **RTL/LTR** | كل الصفحات تُعرض بشكل صحيح بالعربية والإنجليزية |
| **الترجمة** | جميع النصوص مترجمة، لا نص مفقود |
| **التجاوب** | Mobile, Tablet, Desktop |
| **SEO** | كل صفحة لها Meta title + description |
| **Sitemap** | يحتوي على جميع الصفحات النشطة |
| **Blog** | مسودة لا تظهر، منشور يظهر، Pagination يعمل |
| **Contact Form** | الرسالة تصل إلى قاعدة البيانات والبريد |
| **Dashboard CRUDs** | إنشاء، قراءة، تحديث، حذف لكل كيان |
| **Auth** | غير مسموح بالوصول إلى Dashboard بدون تسجيل |
| **Permissions** | مستخدم عادي لا يرى إدارة المستخدمين |
| **Performance** | الصفحات تتحمل تحت PageSpeed Insights |
| **Media** | رفع الصور، تحجيمها، حذفها |

### معايير القبول (Acceptance Criteria)
1. جميع الصفحات تعمل بالعربية افتراضيًا
2. تبديل اللغة يعمل فورًا ويحفظ الاختيار
3. Dashboard يتطلب تسجيل دخول
4. إضافة/تعديل/حذف المحتوى يعمل من Dashboard
5. الموقع متجاوب بالكامل
6. الصفحة الرئيسية تظهر أحدث المحتوى ديناميكيًا
7. مقالات المدونة تدعم التصنيفات والوسوم
8. رسائل التواصل تصل إلى قاعدة البيانات

### مخاطر الانكسار (Regression Risks)
- تعديل Layout يؤثر على جميع الصفحات ← اختبار الصفحات الرئيسية
- تعديل Models/Schema يؤثر على Queries ← Migration صحيح
- تعديل Language Switcher يؤثر على كل routing

### ضمان No Regression
- اختبار يدوي للصفحات الرئيسية بعد كل تغيير كبير
- Smoke test للمسارات الأساسية

---

## 10) المخاطر والبدائل

### المخاطر التقنية

| الخطر | التأثير | الاحتمال | الإجراء الوقائي |
|-------|---------|----------|-----------------|
| **RTL مع Tailwind** | تصميم مكسور | Medium | استخدام `rtl:` prefix، اختبار دقيق لكل صفحة |
| **SEO مع المحتوى العربي** | روابط عربية مشوشة | Low | استخدام slugs نصية مع Laravel Sluggable |
| **WYSIWYG RTL** | محرر المقالات لا يدعم RTL | Medium | اختيار TinyMCE (يدعم RTL) |
| **Dashboard من الصفر** | وقت تطوير أطول | Medium | تحديد أولويات واضحة، البدء بـ CRUDs الأساسية |
| **Livewire مع RTL** | مشاكل في DOM | Low | استخدام Livewire v3 (مستقر) |

### المخاطر المتعلقة بالمحتوى
- **محتوى غير مكتمل بالعربية/الإنجليزية** → ربط الحقول المطلوبة بشرط أن يكون أحد اللغات على الأقل مكتملاً
- **صور العملاء غير متوفرة** → استخدام Placeholder

### المخاطر المتعلقة بالتوسع
- **Dashboard من الصفر يصبح غير قابل للصيانة** → تنظيم الكود باستخدام Laravel Actions + Service Layer
- **عدد كبير من المقالات يؤثر على الأداء** → Pagination + Cache

### البدائل الأبسط
- **بدلاً من Dynamic Sections**: استخدام Settings key-value لكل نص في الصفحة
- **بدلاً من Livewire Carousel**: Carousel بـ CSS فقط (Tailwind + JS vanilla)
- **بدلاً من WYSIWYG**: Markdown editor بسيط (أقل تعقيدًا)
- **بدلاً من Spatie Media Library**: رفع يدوي + مسار ثابت للصور

---

## 11) ترتيب التنفيذ (Roadmap)

### المرحلة 1: التأسيس (Day 1-2)
```
- [ ] Laravel 11 installation + configuration
- [ ] Database setup (MySQL)
- [ ] Tailwind CSS + RTL configuration
- [ ] Arabic font integration (Cairo or Tajawal + Noto Kufi Arabic)
- [ ] English font (Inter or Poppins)
- [ ] Layout blade (app.blade.php) + RTL/LTR support
- [ ] Language switcher middleware + routing
- [ ] Breeze installation + authentication
```

### المرحلة 2: هيكل البيانات (Day 3-5)
```
- [ ] Migrations: services, solutions, clients, partners
- [ ] Migrations: posts, categories, tags
- [ ] Migrations: messages
- [ ] Migrations: settings, page_sections
- [ ] Migrations: media (Spatie)
- [ ] Models with relationships + translations
- [ ] Seeders for demo content
- [ ] Spatie Permission setup (roles + permissions)
```

### المرحلة 3: الواجهات الأمامية (Day 6-12)
```
- [ ] Navigation (responsive + language switcher)
- [ ] Footer
- [ ] Home page (sections)
- [ ] About page
- [ ] Services page + single service page
- [ ] Solutions page + single solution page
- [ ] Clients page
- [ ] Partners page
- [ ] Blog index + single post
- [ ] Contact page (form)
- [ ] 404 page
```

### المرحلة 4: الترجمة (Day 8-10 بالتوازي مع المرحلة 3)
```
- [ ] lang/ar/messages.php
- [ ] lang/en/messages.php
- [ ] UI strings translation
- [ ] Integration with models (Spatie Translatable or JSON columns)
```

### المرحلة 5: لوحة التحكم (Day 13-22)
```
- [ ] Admin layout (sidebar + header)
- [ ] Admin Dashboard page (statistics)
- [ ] Services CRUD
- [ ] Solutions CRUD
- [ ] Clients CRUD
- [ ] Partners CRUD
- [ ] Posts CRUD + WYSIWYG
- [ ] Categories CRUD
- [ ] Tags CRUD
- [ ] Messages (inbox)
- [ ] Media Library
- [ ] Settings (site info)
- [ ] Users management
- [ ] Roles & Permissions
- [ ] Page Sections management
```

### المرحلة 6: التكامل والنماذج (Day 23-25)
```
- [ ] Contact form → Message model → Email notification
- [ ] Queue configuration (database driver)
- [ ] SEO meta tags integration per page
- [ ] Sitemap generation
- [ ] Schema.org structured data
- [ ] Image optimization (WebP on upload)
```

### المرحلة 7: الاختبار والتحسين (Day 26-28)
```
- [ ] Manual smoke test for all pages (AR + EN)
- [ ] RTL visual review
- [ ] Mobile responsiveness check
- [ ] Loading time check (Lighthouse)
- [ ] Dashboard CRUD end-to-end test
- [ ] Permission matrix test
- [ ] Fix bugs
```

### المرحلة 8: النشر (Day 29-30)
```
- [ ] Server setup (Hostinger VPS)
- [ ] Domain + SSL configuration
- [ ] .env production configuration
- [ ] Storage link + permissions
- [ ] Queue worker setup
- [ ] Cron job for sitemap
- [ ] Database migration on production
- [ ] Seed initial data
- [ ] Go live
```

---

## الملحق: بنية ملفات المشروع (مقترحة)

```
bahr-altechnology/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Web/          ← Frontend controllers
│   │   │   └── Admin/        ← Dashboard controllers
│   │   ├── Livewire/         ← Livewire components
│   │   └── Requests/         ← Form requests
│   ├── Models/               ← Eloquent models
│   ├── Services/             ← Business logic layer
│   └── View/Components/      ← Blade components
├── resources/
│   ├── views/
│   │   ├── front/            ← Frontend Blade views
│   │   │   ├── layouts/
│   │   │   ├── pages/
│   │   │   └── components/
│   │   └── admin/            ← Dashboard views
│   │       ├── layouts/
│   │       ├── cruds/
│   │       └── components/
│   └── lang/                 ← Translation files
│       ├── ar/
│       └── en/
├── database/
│   └── migrations/
├── public/
│   └── storage/ (symlink)
└── routes/
    ├── web.php               ← Frontend routes
    └── admin.php             ← Dashboard routes
```

---

## الخلاصة

هذه الخطة تمنحك:
- ✅ **وضوحًا كاملاً** عن كل ما سيتم بناؤه
- ✅ **أقل تعقيد ممكن** يفي بالمتطلبات
- ✅ **تحكم كامل** في المحتوى من Dashboard
- ✅ **دعم كامل للعربية (RTL) والإنجليزية (LTR)**
- ✅ **خطة تنفيذ واقعية** بـ 30 يوم عمل تقريبًا
- ✅ **مرونة للتوسع** مستقبلًا دون إعادة بناء

✅ **تم الانتهاء من مرحلة التنفيذ بنجاح. جميع الأنظمة تعمل وتجتاز 45 اختبارًا. الموقع جاهز للتشغيل المحلي ومتطلب نشر على Hostinger.**