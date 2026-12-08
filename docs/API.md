# HR System API — توثيق الـ Endpoints

الأساس: `{base_url}/api/v1` — مثال: `http://localhost:8000/api/v1`

كل الطلبات بعد تسجيل الدخول تحتاج هيدر:
```
Authorization: Bearer <token>
Accept: application/json
```

## Auth
### POST /auth/login
```json
{ "email": "admin@company.test", "password": "password" }
```
الرد: `{ "token": "...", "user": {...} }`

### GET /auth/me — GET /auth/logout — POST /auth/logout-all — POST /auth/change-password
```json
{ "current_password": "password", "password": "newpassword123", "password_confirmation": "newpassword123" }
```

## Dashboard
### GET /dashboard/stats
إحصائيات عامة (للإدارة) أو شخصية (للموظف).

## Departments — GET/POST /departments، GET/PUT/DELETE /departments/{id}
إنشاء قسم:
```json
{ "name": "الجودة", "code": "QA", "manager_id": 1 }
```

## Positions — GET/POST /positions، GET/PUT/DELETE /positions/{id}
```json
{ "title": "مهندس جودة", "department_id": 2, "level": "mid", "base_salary": 14000 }
```

## Employees — GET/POST /employees، GET/PUT/DELETE /employees/{id}
فلاتر: `?department_id=&status=&search=&per_page=`
إنشاء موظف (ينشئ User + Employee + Role في معاملة واحدة):
```json
{
  "name": "موظف جديد", "email": "new@company.test",
  "password": "password123", "password_confirmation": "password123",
  "role": "employee", "department_id": 2, "position_id": 1,
  "hire_date": "2026-12-07", "salary": 12000, "employment_type": "full_time"
}
```
### GET /employees/my-team — فريق المدير الحالي.

## Attendance
### POST /attendance/check
```json
{ "type": "check_in" }   // أو "check_out"
```
بعد 09:00 يُحسب تأخيراً مع عدد الدقائق تلقائياً، وساعات العمل تُحسب عند الخروج.
### GET /attendance/my — GET /attendance?from=&to=&status= — GET /attendance/{id}

## Leave Types — GET/POST /leave-types، GET/PUT/DELETE /leave-types/{id}
```json
{ "name": "إجازة سنوية", "code": "ANNUAL", "days_per_year": 21, "is_paid": true }
```

## Leave Requests
### POST /leave-requests
```json
{ "leave_type_id": 1, "start_date": "2026-12-20", "end_date": "2026-12-22", "reason": "إجازة عائلية" }
```
يتحقق تلقائياً من: الرصيد السنوي المتبقي، وتداخل التواريخ مع طلبات قائمة، وحساب أيام العمل فقط (بدون جمعة/سبت).
### POST /leave-requests/{id}/decide
```json
{ "action": "approve" }   // أو { "action": "reject", "rejection_reason": "..." }
```
### POST /leave-requests/{id}/cancel — GET /leave-requests/my-balance — GET /leave-requests?status=

## Payroll
### POST /payrolls/generate-month
```json
{ "salary_month": "2026-12" }
```
يولّد كشفاً لكل موظف نشط لم يُولَّد له كشف في الشهر.
### GET /payrolls?salary_month=2026-12 — GET /payrolls/my — POST /payrolls/{id}/mark-paid
الصافي = الأساسي + البدلات + إضافي + مكافأة − الخصومات − خصم التأمينات.
خصم التأمينات = الأساسي × نسبة الموظف ÷ 100 (الافتراضي 11%، وتتغير من `insurance_rate` في ملف الموظف).

## Holidays — GET /holidays?year=2026
قائمة العطلات الرسمية. أيام الإجازة بتتحسب أيام عمل بس (بدون عطلة نهاية الأسبوع وبدون العطلات دي).

## Admin UI — GET /admin
لوحة تحكم الإدارة في المتصفح (نفس الـ API وحسابات الدخول التجريبية).

## Projects — GET/POST /projects، GET/PUT/DELETE /projects/{id}
```json
{ "name": "مشروع جديد", "code": "PRJ-NEW", "manager_id": 1, "status": "active", "employee_ids": [1, 2] }
```

## Tasks — GET/POST /tasks، GET/PUT/DELETE /tasks/{id} — GET /tasks/my
```json
{ "title": "مراجعة التقرير", "assigned_to": 1, "priority": "high", "due_date": "2026-12-15", "project_id": 1 }
```
تغيير الحالة إلى `done` يسجّل `completed_at` تلقائياً.

## Announcements — GET/POST /announcements، GET/PUT/DELETE /announcements/{id}
```json
{ "title": "اجتماع عام", "body": "...", "audience": "all", "is_pinned": true }
```
`audience`: `all` | `departments` (يحتاج `department_id`) | `employees`.

## رموز الأخطاء
| الكود | المعنى |
|---|---|
| 401 | غير مسجّل دخول / بيانات دخول خاطئة |
| 403 | مسجّل دخول لكن بلا صلاحية |
| 404 | المورد غير موجود |
| 422 | بيانات غير صالحة (مع تفاصيل الحقول) / قاعدة عمل (رصيد غير كافٍ، تداخل تواريخ) |
