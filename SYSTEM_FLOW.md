# SYSTEM_FLOW — بحر التكنولوجيا

## تدفق المستخدم العام (User Journey)

### Visitor Flow (Frontend)
```
[زيارة الموقع] → [اكتشاف اللغة (Accept-Language)] → 
[إعادة توجيه: /ar/ أو /en/] →
[تصفح الصفحات] → [إرسال نموذج اتصال] → [تأكيد الإرسال]
                                    ↓
                            [رسالة في DB + إيميل للمشرف]
```

### Language Switch Flow
```
[مفتاح اللغة في Navigation] → [POST /language/{locale}] →
[تحديث Session (applocale)] → [Refresh الصفحة باللغة الجديدة]
```

### Blog Flow
```
[زيارة /blog] → [استعلام Posts (منشورة + Paginated)] →
[عرض القائمة] → [النقر على مقالة] → [/blog/{slug}] →
[استعلام المقالة + عرضها]
```

### Contact Form Flow
```
[تعبئة النموذج] → [Validation (Form Request)] →
[تخزين في messages table] → [Queue: إشعار بريد] →
[رسالة نجاح للمستخدم]
```

### Admin Flow (Dashboard)
```
[تسجيل دخول /admin/login] → [Auth Middleware] →
[Main Dashboard (إحصائيات)] → [اختيار كيان] →
[CRUD: Index → Create/Edit → Delete] → [تحديث المحتوى]
```

### Admin CRUD Standard Flow
```
[Index: جدول + Search + Pagination + فلترة]
    → [Create: Form + Validation + Store]
    → [Edit: Form + Validation + Update]
    → [Delete: Confirm Modal → Soft Delete / Force Delete]
    → [Toggle Status: نشر / مسودة]
    → [Reorder: Drag & Drop (للخدمات والحلول)]
```

## Middleware Chain

### Frontend Routes
```
web → SetLocale (from session) → ShareData (settings, nav) → Controller
```

### Admin Routes
```
web → auth → SetLocale (admin) → permission → AdminController
```

## Data Flow Diagram

```
[Blade View] ← [Controller] ← [Service Layer] ← [Model] ← [MySQL]
     ↓                ↓               ↓
[Livewire] ← → [Form Request]    [Cache]
```

## Redirection Map

| من | إلى | الحالة |
|----|-----|--------|
| `/` | `/{locale}` | 302 (اكتشاف اللغة) |
| `/admin` | `/admin/dashboard` | 302 |
| `/admin/login` | Dashboard (إن كان مسجل) | 302 |
| أي 404 | `/404` | 404 |

## Language Support

| الميزة | العربية | الإنجليزية |
|--------|---------|------------|
| الاتجاه | RTL | LTR |
| الخط | Tajawal / Noto Kufi | Inter |
| التاريخ | هجري (اختياري) | ميلادي |
| الأرقام | هندية / عربية | عربية |
| الرقم الافتراضي | نعم (Ar) | لا |

## Cache Strategy

| العنصر | الـ Cache | المدة |
|--------|-----------|-------|
| الخدمات | DB query cache | 24h |
| العملاء | DB query cache | 24h |
| الشركاء | DB query cache | 24h |
| آخر المقالات | DB query cache | 1h |
| الإعدادات | Forever (cleared on update) | ∞ |
| الصفحات | Full page cache (optional) | 1h |
