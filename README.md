# نظام إدارة الكليات (الطلاب، المحاضرات، الامتحانات، الدرجات)
==========================

### Overview & Project Purpose

نظام إدارة الكليات هو تطبيق إلكتروني مفتوح المصدر لادارة الكليات من خلال نظام إدارة للطلاب، المحاضرات، الامتحانات، الدرجات. يهدف هذا المشروع إلى توفير نظام إدارة شامل وموثوق للكليات، مما يسهل على الإدارات والأาจารย والأفراد إدارة وتحليل البيانات.

### Project Structure Mapping

- `app/`: مجلد التطبيق
  - `models/`: مجلد المॉडيلات
  - `controllers/`: مجلد التحكم
  - `routes/`: مجلد الطرق
  - `services/`: مجلد الخدمات
- `config/`: مجلد الإعدادات
- `database/`: مجلد قاعدة البيانات
- `docker/`: مجلد docker
- `tests/`: مجلد الاختبارات
- `README.md`: هذا الملف

### Step-by-Step Instructions for Running the Environment using Docker-compose up

1. **تأكد من أن لديك docker-compose installed على نظامك.**
2. **افتح مجلد المشروع في المتصفح.**
3. **أدخل الأمر التالي في terminal:**
   bash
docker-compose up -d

   هذا الأمر سيبدأ تشغيل الخدمات في الخلفية.
4. **أدخل الأمر التالي في terminal:**
   bash
docker-compose exec app bash

   هذا الأمر سيسمح لك بالدخول إلى container.
5. **أدخل الأمر التالي في terminal:**
   bash
python manage.py migrate

   هذا الأمر سيقوم بإنشاء قاعدة البيانات.
6. **أدخل الأمر التالي في terminal:**
   bash
python manage.py runserver 0.0.0.0:8000

   هذا الأمر سيقوم بتشغيل server.
7. **افتح متصفحك وادخل العنوان التالي:**
   bash
http://localhost:8000

   هذا العنوان سيقوم بتوجيهك إلى تطبيق النظام.

### Modules, Tables, and Roles

- **Modules:**
  - Students
  - Lectures
  - Exams
  - Grades
- **Tables:**
  - students
  - lectures
  - exams
  - grades
- **Roles:**
  - Admin
  - Lecturer
  - Student

### Contact Developer Details

- **Developer Name:** [Your Name]
- **Developer Email:** [your email]
- **Developer Phone:** [your phone number]
- **Developer GitHub:** [your github profile]

### License

نظام إدارة الكليات هو تطبيق مفتوح المصدر، ويمكنك استخدام هذا المشروع حسب رغبتك. يرجى ذكر اسم المطور في أي مشروع تستخدم هذا المشروع.

---

## 📧 للتواصل (Contact)
almednyakrm@gmail.com
