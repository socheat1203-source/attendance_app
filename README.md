# 📋 Attendance App — ប្រព័ន្ធកត់វត្តមានសិស្ស

គម្រោង Laravel 13 កម្រិតដំបូង សម្រាប់ **គ្រូបន្ទុកថ្នាក់** កត់វត្តមានសិស្សក្នុងថ្នាក់ខ្លួនប្រចាំថ្ងៃ ជំនួសការកត់លើក្រដាស។

## 🎯 គោលបំណង
- គ្រូបន្ទុកថ្នាក់ **Login** ហើយកត់វត្តមានបានតែ **ថ្នាក់ខ្លួនឯង**
- កត់វត្តមានបានលឿន៖ ចុច **មក / អវត្តមាន / ច្បាប់** ឬ "មកទាំងអស់"
- រក្សាទុកទិន្នន័យក្នុង Database មិនបាត់ដូចក្រដាស ហើយកែថ្ងៃមុនៗបាន
- របាយការណ៍ប្រចាំខែ៖ ចំនួនមក/អវត្តមាន/ច្បាប់ ភាគរយមករៀន និងការព្រមាន ⚠ ពេលអវត្តមានលើសពី 3 ដង
- អ្នកគ្រប់គ្រង (Admin) គ្រប់គ្រងគណនីគ្រូ ថ្នាក់ និងសិស្ស

## 👥 តួនាទី (Role)
| មុខងារ | គ្រូ (teacher) | អ្នកគ្រប់គ្រង (admin) |
|---|:---:|:---:|
| កត់វត្តមាន | ✅ តែថ្នាក់ខ្លួនឯង | ✅ គ្រប់ថ្នាក់ |
| របាយការណ៍ | ✅ តែថ្នាក់ខ្លួនឯង | ✅ គ្រប់ថ្នាក់ |
| គ្រប់គ្រងសិស្ស / ថ្នាក់ / គ្រូ | ❌ (403) | ✅ |

## 🔐 Login
ត្រូវបំពេញ **User name + Email + Password** ឱ្យត្រូវគ្នាទាំង 3 (ចុច 👁 ដើម្បីមើលពាក្យសម្ងាត់)។
ក្រោយ Login បានចូល **Dashboard** ដែលបង្ហាញវត្តមានថ្ងៃនេះ នៃថ្នាក់ទាំងអស់របស់គ្រូ។
ដាក់ឡូហ្គោសាលានៅ `public/images/logo.png` វានឹងបង្ហាញលើទំព័រ Login ដោយស្វ័យប្រវត្តិ។

## 🔑 គណនីសាកល្បង (Development ប៉ុណ្ណោះ)
Seeder បង្កើតគណនីសាកល្បង 2៖ Admin 1 នាក់ និងគ្រូបន្ទុកថ្នាក់ 10A 1 នាក់
(អ៊ីមែល និងពាក្យសម្ងាត់ មើលក្នុង `database/seeders/DatabaseSeeder.php`)

## 🏫 គណនីពិតរបស់សាលា (Admin 1 + គ្រូ 1)
```bash
php artisan school:accounts
```
ពាក្យបញ្ជានេះសួរឈ្មោះ អ៊ីមែល និងពាក្យសម្ងាត់ (យ៉ាងតិច 8 តួ មិនបង្ហាញពេលវាយ)
សម្រាប់ **Admin ខាងសាលា** និង **គ្រូបន្ទុកថ្នាក់** ហើយភ្ជាប់គ្រូទៅថ្នាក់មួយ។
បើយល់ព្រម វាលុបគណនីផ្សេងទៀត (ឧ. គណនីសាកល្បង)។ សិស្ស និងវត្តមាន **មិនត្រូវលុបទេ**។

⚠️ កុំរត់ `migrate:fresh --seed` ក្រោយពេលកំណត់គណនីពិត ព្រោះវាលុបទិន្នន័យទាំងអស់ ហើយបង្កើតគណនីសាកល្បងឡើងវិញ។

## 🖥 ទំព័រ
| URL | ទំព័រ | អ្នកប្រើ |
|---|---|---|
| `/login` | ចូលប្រព័ន្ធ | គ្រប់គ្នា |
| `/attendances` | កត់វត្តមាន | គ្រូ + admin |
| `/report` | របាយការណ៍ប្រចាំខែ | គ្រូ + admin |
| `/students` | គ្រប់គ្រងសិស្ស | admin |
| `/classrooms` | គ្រប់គ្រងថ្នាក់ + កំណត់គ្រូបន្ទុកថ្នាក់ | admin |
| `/teachers` | គ្រប់គ្រងគណនីគ្រូ | admin |

## 🗂 Database
```
users (id, name, email, role, password)          role = admin / teacher
   │ 1
   └──1 classrooms (id, name, teacher_id)        គ្រូម្នាក់ កាន់ 1 ថ្នាក់ (unique)
            │ 1
            └──< students (id, classroom_id, name, gender, phone)
                     │ 1
                     └──< attendances (id, student_id, date, status, note)
                          status = present (មក) / absent (អវត្តមាន) / permission (ច្បាប់)
                          unique(student_id, date) → 1 ដងក្នុង 1 ថ្ងៃ
```

## 🔒 សុវត្ថិភាព
- គ្រប់ទំព័រ (លើកលែងតែ `/login`) ត្រូវ Login ជាមុន (Middleware `auth`)
- ទំព័រ admin ការពារដោយ Middleware `admin` (`app/Http/Middleware/AdminOnly.php`)
- គ្រូមិនអាចកត់វត្តមានសិស្សថ្នាក់ផ្សេង ទោះកែ URL ឬ Form ក៏ដោយ (`AttendanceController::store`)
- Password ត្រូវបាន hash មុនរក្សាទុក

## 📁 ឯកសារសំខាន់ៗ
| ផ្នែក | ទីតាំង |
|---|---|
| Routes | `routes/web.php` |
| Login / Logout | `app/Http/Controllers/AuthController.php`, `resources/views/auth/login.blade.php` |
| Middleware admin | `app/Http/Middleware/AdminOnly.php` (ចុះឈ្មោះក្នុង `bootstrap/app.php`) |
| Controllers | `AttendanceController`, `StudentController`, `ClassroomController`, `TeacherController` |
| Models | `User`, `Classroom`, `Student`, `Attendance` |
| Migrations | `database/migrations/2026_12_08_*` |
| Views | `resources/views/` (layouts, auth, attendances, students, classrooms, teachers) |
| សារខ្មែរ | `lang/km/validation.php` |

## 🚀 របៀបដំណើរការ
1. បើក WAMP (MySQL) ហើយមាន Database `attendance_app`
2. ក្នុង Terminal៖
```bash
php artisan migrate:fresh --seed
php artisan serve --port=8030
```
3. បើក http://127.0.0.1:8030 ហើយ Login

## 📚 អ្វីដែលរៀនបានពីគម្រោងនេះ
MVC · Migration · CRUD · Relationship (`hasOne` / `hasMany` / `belongsTo`) · Foreign Key + Unique ·
Login (`Auth::attempt`) · Middleware · Role (admin/teacher) · Form ផ្ញើ Array (`status[1]`) ·
`updateOrCreate` · Validation ភាសាខ្មែរ · `withCount` · Blade Layout
