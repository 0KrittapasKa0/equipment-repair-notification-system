# ข้อมูล Demo ระบบแจ้งซ่อมอุปกรณ์

## ไฟล์ข้อมูล
- **ไฟล์:** `demo_data.sql`
- **จุดประสงค์:** ชุดข้อมูลสาธิตสำหรับ Portfolio Demo Project
- **ช่วงเวลา:** 2024 - 2025

---

## บัญชีผู้ใช้งาน (Accounts)

| Username | Password | Role | หมายเหตุ |
|----------|----------|------|----------|
| AdminSuper | `demo123` | Super Admin | ผู้ดูแลระบบสูงสุด |
| AdminIT | `demo123` | Admin | ผู้ดูแลแผนก IT |
| TechSupport | `demo123` | Admin | ทีมซ่อมบำรุง |
| Maintenance | `demo123` | Admin | ทีมบำรุงรักษา |

> **หมายเหตุ:** รหัสผ่านทุก account คือ `demo123` (เข้ารหัสด้วย bcrypt)

---

## ข้อมูลการแจ้งซ่อม (Repair Reports)

### สถิติภาพรวม
- **จำนวนรายการทั้งหมด:** 74 รายการ
- **ปี 2024:** 36 รายการ
- **ปี 2025:** 38 รายการ

### สถานะการซ่อม (Status)
| สถานะ | จำนวน | เปอร์เซ็นต์ | คำอธิบาย |
|-------|--------|------------|-----------|
| ซ่อมสำเร็จ (1) | 55 รายการ | ~74% | ซ่อมแซมเสร็จสมบูรณ์ |
| รอดำเนินการ (0) | 11 รายการ | ~15% | ยังไม่ได้ดำเนินการ |
| ซ่อมไม่ได้ (2) | 8 รายการ | ~11% | ต้องเปลี่ยนอุปกรณ์ใหม่ |

### ประเภทอุปกรณ์ (Device Types)
| อุปกรณ์ | จำนวน | ตัวอย่างปัญหา |
|---------|--------|---------------|
| เมาส์ | 25 รายการ | คลิกไม่ติด, เซ็นเซอร์เสีย, แบตหมด |
| คีย์บอร์ด | 23 รายการ | ปุ่มกดไม่ติด, สายขาด, น้ำหก |
| จอมอนิเตอร์ | 14 รายการ | จอเพี้ยน, ไม่มีสัญญาณ, สีผิดปกติ |
| คอมพิวเตอร์ | 12 รายการ | ช้า, ร้อน, boot ไม่ขึ้น |

### ห้องที่แจ้งซ่อมบ่อย (Top 5)
1. **ห้อง A-xxx:** 15 รายการ
2. **ห้อง B-xxx:** 14 รายการ
3. **ห้อง C-xxx:** 13 รายการ
4. **ห้อง D-xxx:** 13 รายการ
5. **ห้อง E-xxx:** 13 รายการ

> ข้อมูลกระจายทั่วทุกอาคารอย่างสมจริง

---

## จุดเด่นของข้อมูล Demo

### ความหลากหลาย
- ครบทุกประเภทอุปกรณ์
- ครบทุกสถานะ (รอดำเนินการ, ซ่อมสำเร็จ, ซ่อมไม่ได้)
- หลายช่างและทีมงาน
- ปัญหาที่หลากหลายและสมจริง

### ความสมจริง
- ชื่อ-นามสกุลภาษาไทยที่สมจริง
- Serial Number ตาม format ที่ถูกต้อง (TYPE-YEAR-NUMBER)
- คำอธิบายปัญหาและวิธีแก้ไขที่เป็นจริง
- เวลาซ่อมที่สมเหตุสมผล

### ครอบคลุมช่วงเวลา
- ข้อมูลย้อนหลังตลอดปี 2024
- ข้อมูลปัจจุบันปี 2025
- มีทั้งข้อมูลเก่าที่ซ่อมแล้วและข้อมูลใหม่ที่รอดำเนินการ

---

## วิธีการนำเข้าข้อมูล

### วิธีที่ 1: ใช้ phpMyAdmin
1. เปิด phpMyAdmin
2. เลือกฐานข้อมูล `equipment_repair_notification_system`
3. คลิกแท็บ "Import"
4. เลือกไฟล์ `demo_data.sql`
5. คลิก "Go"

### วิธีที่ 2: ใช้ Command Line
```bash
# เปิด Command Prompt/PowerShell
cd C:\xampp\mysql\bin

# นำเข้าข้อมูล
mysql -u root -p equipment_repair_notification_system < C:\xampp\htdocs\equipment_repair_notification_system\demo_data.sql
```

### วิธีที่ 3: ใช้ MySQL Workbench
1. เปิด MySQL Workbench
2. เชื่อมต่อฐานข้อมูล
3. File > Run SQL Script
4. เลือกไฟล์ `demo_data.sql`
5. Execute

---

## หมายเหตุสำคัญ

> **คำเตือน:** ไฟล์นี้จะ **ลบข้อมูลเดิมทั้งหมด** ก่อนนำเข้าข้อมูลใหม่  
> กรุณาสำรองข้อมูลเดิมก่อนใช้งาน!

### สิ่งที่สคริปต์จะทำ:
1. ลบข้อมูลเก่าทั้งหมดในตาราง `account` และ `report`
2. เพิ่มบัญชีผู้ใช้ 4 accounts
3. เพิ่มรายการแจ้งซ่อม 74 รายการ

---

## ตัวอย่างสถิติที่สามารถวิเคราะห์ได้

### 1. การกระจายตามเดือน
```sql
SELECT 
    YEAR(report_date) as year,
    MONTH(report_date) as month,
    COUNT(*) as total
FROM report
GROUP BY year, month
ORDER BY year, month;
```

### 2. อัตราความสำเร็จในการซ่อม
```sql
SELECT 
    status,
    COUNT(*) as count,
    ROUND(COUNT(*) * 100.0 / (SELECT COUNT(*) FROM report), 2) as percentage
FROM report
GROUP BY status;
```

### 3. Top 5 อุปกรณ์ที่เสียบ่อย
```sql
SELECT 
    device_type,
    COUNT(*) as total_reports
FROM report
GROUP BY device_type
ORDER BY total_reports DESC
LIMIT 5;
```

### 4. ประสิทธิภาพการทำงานของช่าง
```sql
SELECT 
    inspector,
    COUNT(*) as total_fixed,
    SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) as successful_repairs
FROM report
WHERE inspector IS NOT NULL
GROUP BY inspector
ORDER BY total_fixed DESC;
```

---

## สรุป

ชุดข้อมูล Demo นี้ออกแบบมาเพื่อ:
- แสดงความสามารถของระบบแจ้งซ่อมอุปกรณ์
- ให้ข้อมูลที่เพียงพอสำหรับการวิเคราะห์และรายงาน
- สมจริงและเหมาะสมสำหรับการนำเสนอใน Portfolio
- ครอบคลุมทุกฟีเจอร์ของระบบ

---

**สร้างโดย:** wintapas  
**ช่วงเวลาข้อมูล:** 2024-2025  
**โปรเจกต์:** Equipment Repair Notification System (Demo)
