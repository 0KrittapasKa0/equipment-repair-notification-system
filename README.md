# Equipment Repair Notification System (ระบบแจ้งซ่อมอุปกรณ์)

![Project Banner](https://placehold.co/1200x400/2c3e50/ffffff?text=Equipment+Repair+Notification+System)

> **หมายเหตุ:** โปรเจคนี้เป็น **Demo Portfolio** ที่พัฒนาต่อยอดมาจากงานจริง (Freelance Project) ที่ทำให้กับหน่วยงานทางการศึกษาแห่งหนึ่ง โดยมีการปกปิดข้อมูลสำคัญบางส่วนเพื่อความเหมาะสมในการเผยแพร่ครับ

## ภาพรวมโปรเจค (Project Overview)
**ระบบแจ้งซ่อมอุปกรณ์** พัฒนาขึ้นเพื่อแก้ปัญหาความล่าช้าและตกหล่นของการแจ้งซ่อมด้วยกระดาษหรือไลน์แบบเดิม เปลี่ยนมาเป็นระบบ Digital Workflow ที่มีความชัดเจน โปร่งใส และติดตามผลได้

**เป้าหมายทางธุรกิจ:** ลดระยะเวลา Down-time ของอุปกรณ์การเรียนการสอน และช่วยให้ทีมช่างทำงานได้มีประสิทธิภาพมากขึ้นผ่านระบบจัดการส่วนกลาง

## ฟีเจอร์หลัก (Key Features)
- **จัดการสิทธิ์ผู้ใช้ 3 ระดับ:** User (แจ้งซ่อม), Admin (ช่างซ่อม), Super Admin (ผู้ดูแลระบบ)
- **ระบบแจ้งซ่อมออนไลน์:** ฟอร์มแจ้งซ่อมที่ใช้งานง่าย รองรับการอัปโหลดรูปภาพความเสียหาย
- **ติดตามสถานะ Real-time:** ผู้ใช้สามารถเช็คสถานะได้ทันที (รอตรวจสอบ, ซ่อมเสร็จ, ซ่อมไม่ได้)
- **แดชบอร์ดสำหรับช่าง:** ระบบหลังบ้านที่ช่วยให้ทีมช่างค้นหา กรอง และอัปเดตงานซ่อมได้สะดวก
- **ความปลอดภัยข้อมูล:** มีระบบป้องกันการเข้าถึงข้อมูลและยืนยันตัวตนที่รัดกุม (RBAC)
- **Responsive Design:** ใช้งานได้ดีทั้งบนมือถือ แท็บเล็ต และคอมพิวเตอร์

## เทคโนโลยีที่ใช้ (Technology Stack)

### Backend
- **ภาษา:** PHP 8.x (เขียนแบบ Strict Types)
- **ฐานข้อมูล:** MySQL / MariaDB (InnoDB Engine)
- **โครงสร้าง:** MVC-like Architecture
- **ความปลอดภัย:** Prepared Statements, Bcrypt Hashing, Anti-XSS

### Frontend
- **Framework:** Bootstrap 5.3.3 (Modern UI)
- **Scripting:** jQuery 3.7.1
- **Components:** DataTables (ตารางจัดการข้อมูล), SweetAlert2 (แจ้งเตือนสวยงาม)
- **Icons:** Bootstrap Icons

## สถาปัตยกรรมระบบ (System Architecture)
โปรเจคนี้ออกแบบโดยเน้นความเป็นระเบียบและดูแลรักษาง่าย (Maintainability) โดยใช้โครงสร้างแบบ MVC:

```
equipment_repair_notification_system/
├── config/           # การเชื่อมต่อฐานข้อมูล (Singleton)
├── controllers/      # ส่วนประมวลผล Logic (PHP Class)
├── views/            # ส่วนแสดงผล (Frontend)
├── includes/         # Utility Functions & Security
└── assets/           # CSS, JS, และไฟล์รูปภาพ
```

### Design Patterns ที่ใช้
- **Singleton Pattern:** ใช้จัดการ Database connection เพื่อลด resource
- **Factory Pattern:** ใช้จัดการ Session management ให้ปลอดภัย
- **Repository-like:** แยกส่วน Logic ออกจาก View ชัดเจน

## การติดตั้งและใช้งาน (Installation)

### ความต้องการระบบ
- PHP 8.0 ขึ้นไป
- MySQL 5.7 หรือ MariaDB 10.3 ขึ้นไป
- Apache Web Server (ที่เปิดใช้งาน `mod_rewrite`)

### ขั้นตอนการติดตั้ง
1. **Clone repository**
   ```bash
   git clone https://github.com/yourusername/equipment-repair-system.git
   ```

2. **ตั้งค่า Web Server**
   - ชี้ Document Root ไปที่โฟลเดอร์โปรเจค
   - ตรวจสอบให้แน่ใจว่าไฟล์ `.htaccess` ทำงาน (AllowOverride All)

3. **ติดตั้งฐานข้อมูล**
   - สร้างฐานข้อมูลชื่อ `equipment_repair_notification_system`
   - Import ไฟล์ `demo_data.sql` เพื่อสร้างตารางและข้อมูลตัวอย่าง

4. **ตั้งค่าการเชื่อมต่อ**
   - แก้ไขไฟล์ `config/Database.php` หากรหัสผ่านฐานข้อมูลของคุณไม่ตรงกับค่าเริ่มต้น

## ข้อมูล Demo (Demo Data Highlights)
ในระบบมีชุดข้อมูลตัวอย่างที่ครอบคลุมช่วงปี 2024-2025 เพื่อให้เห็นภาพการทำงานจริง:
- **ข้อมูลการแจ้งซ่อม:** 74 รายการ (ครบทุกสถานะ: รอตรวจสอบ, ซ่อมสำเร็จ, ซ่อมไม่ได้)
- **ความสมจริง:** รายละเอียดปัญหาและวิธีการแก้ไขที่เกิดขึ้นจริงในหน่วยงาน
- **สถิติ:** สามารถทดสอบระบบค้นหาและ Filter ข้อมูลจำนวนมากได้ทันที

## บัญชีทดสอบ (Demo Credentials)

| บทบาท (Role) | Username | Password | หมายเหตุ |
|------|----------|----------|----------|
| **Super Admin** | `AdminSuper` | `demo123` | ผู้ดูแลระบบสูงสุด |
| **Admin** | `AdminIT` | `demo123` | ผู้ดูแลแผนก IT |
| **Admin** | `TechSupport` | `demo123` | ทีมซ่อมบำรุง |
| **Admin** | `Maintenance` | `demo123` | ทีมบำรุงรักษา |

## มาตรฐานความปลอดภัย (Security)
โปรเจคนี้ให้ความสำคัญกับ Security First Mindset:
- **ป้องกัน SQL Injection:** ใช้ Prepared Statements 100%
- **ป้องกัน XSS:** มีระบบ Sanitize ข้อมูลทั้งขาเข้าและขาออก
- **Secure Sessions:** ตั้งค่า Cookie แบบ HTTP-only และ Secure
- **ความปลอดภัยไฟล์อัปโหลด:** ตรวจสอบ MIME Type และเปลี่ยนชื่อไฟล์อัตโนมัติ

## License
โปรเจคนี้จัดทำขึ้นเพื่อการศึกษาและเป็น Portfolio เท่านั้น

---
**Developed by:** [Wintapas]
*Freelance Web Developer & Software Engineer*
