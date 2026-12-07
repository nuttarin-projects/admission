# 🎓 Admission System (ระบบรับสมัครเรียนออนไลน์)

ระบบรับสมัครเรียนออนไลน์ พัฒนาด้วยภาษา **PHP 8.2** ตามสถาปัตยกรรม **MVC (Model-View-Controller)** รองรับการชำระเงินออนไลน์ผ่านบัตรเครดิต/เดบิตด้วย **Omise Payment Gateway** พร้อมระบบ **Webhook** และ **3D Secure (OTP)** และทำงานร่วมกับ **Docker** โดยเชื่อมต่อฐานข้อมูลกลางผ่าน Docker Network (`shared_db_net`)

---

## ✨ Features (ฟีเจอร์หลัก)
- **Start Page:** เริ่มต้นสมัครเรียนด้วยการตรวจสอบเลขบัตรประจำตัวประชาชน 13 หลัก และวันเดือนปีเกิด
- **Application Form:** หน้ากรอกข้อมูลรายละเอียดการสมัครเรียน พร้อมตัวเลือกคณะและสาขาวิชาแบบสัมพันธ์กัน (Cascading Dropdown)
- **Profile Page:** แสดงข้อมูลรายละเอียดผู้สมัคร สถานะการอนุมัติใบสมัคร และสถานะการชำระเงิน
- **Payment Page (Transfer & Credit Card):**
  - **Bank Transfer:** รองรับการแจ้งโอนเงินพร้อมอัปโหลดหลักฐานสลิปการโอน
  - **Credit/Debit Card (Omise):** ชำระเงินผ่านบัตรเครดิต/เดบิต ด้วย **Omise.js** และ **Omise PHP SDK** รองรับทั้งการตัดบัตรทันทีและระบบยืนยันตัวตน **3D Secure (OTP)**
  - **Webhook Integration:** รับ Event `charge.complete` จาก Omise Server แบบ Asynchronous เพื่อยืนยันยอดเงินและอนุมัติสถานะ (`apv_status`) อัตโนมัติ ป้องกันข้อมูลตกหล่นกรณีผู้สมัครปิดเบราว์เซอร์หรืออินเทอร์เน็ตหลุดระหว่างทำรายการ
- **Check-Status Page:** ระบบเข้าสู่ระบบด้วยเลขบัตรประชาชนและวันเกิด เพื่อตรวจสอบสถานะการสมัครเรียนย้อนหลัง
- **Real-time Validation:** ใช้ **AJAX** ร่วมกับ **jQuery Validation** ในการตรวจสอบความถูกต้องของข้อมูลและเช็กข้อมูลซ้ำแบบ Real-time
- **Cookie & Access Control:** จัดการสิทธิ์การเข้าถึงและเปลี่ยนเส้นทาง (Redirect) ในแต่ละขั้นตอนด้วย Cookie

---

## 🔄 Payment & Webhook Architecture

```text
[Student Browser] ──(1. ส่ง Card Token)──> [AdmissionController::chargeCreditCard()]
                                                      │
                                      (2. สร้าง Charge + return_uri)
                                                      ▼
[3DS / OTP Page] <──(3. กรณี Pending / OTP)── [Omise Payment Gateway]
       │                                              │
       └────(4. ยืนยัน OTP สำเร็จ)────────────────────┤
                                                      │ (5. ส่ง Event: charge.complete)
                                                      ▼
[MySQL: tr_payment] <──(6. อนุมัติสถานะอัตโนมัติ)── [AdmissionController::handleWebhook()]
```

---

## 📸 Screenshots (ตัวอย่างหน้าจอระบบ)

| หน้าเริ่มต้นสมัครเรียน (Start Page) | หน้ากรอกใบสมัคร (Application Form) |
| :---: | :---: |
| ![Start Page](screenshots/start.png) | ![Application Form](screenshots/form.png) |

| หน้าข้อมูลผู้สมัครและสถานะ (Profile Page) | หน้าชำระเงินค่าลงทะเบียน (Payment Page) |
| :---: | :---: |
| ![Profile Page](screenshots/profile.png) | ![Payment Page](screenshots/payment.png) |

| หน้าตรวจสอบสถานะการสมัคร (Check-Status Page) |
| :---: |
| ![Check-Status Page](screenshots/check-status.png) |

---

## 🛠️ Technology Stack

### Backend & Payment Gateway
- **PHP 8.2** (OOP, MVC Architecture, PDO Prepared Statements)
- **Composer** (Dependency Management)
- **Omise PHP SDK & Omise.js** (Credit/Debit Card, 3D Secure & Webhook)
- **MySQL 5.7** (Shared Database via `shared_db_net`)
- **Apache** (Configured Document Root to `/public`)

### Frontend
- **HTML5 / CSS3**
- **Bootstrap 5**
- **JavaScript / jQuery**
- **jQuery Validation**

### Development Environment
- **Docker** & **Docker Compose**
- **ngrok** (Local Webhook Tunneling)

---

## 📂 Project Structure (โครงสร้างโปรเจกต์)

```text
├── app/
│   ├── Config/
│   │   └── DBManager.php           # ตั้งค่าการเชื่อมต่อฐานข้อมูล (PDO) โดยอ่านค่าจาก .env
│   ├── Controllers/
│   │   └── AdmissionController.php # ควบคุม Logic, Validation, Cookie, Omise Charge และ Webhook Handler
│   └── Models/
│       └── Manager.php             # จัดการคำสั่ง SQL และดึงข้อมูลจากฐานข้อมูล
├── database/
│   └── admission.sql               # ไฟล์โครงสร้างตารางและข้อมูลตั้งต้น (Master Data)
├── public/
│   ├── assets/                     # เก็บไฟล์ CSS, JavaScript และรูปภาพ
│   └── index.php                   # Front Controller (Router) รับ Request และ Webhook Endpoint
├── screenshots/                    # เก็บภาพตัวอย่างหน้าจอสำหรับแสดงใน README
├── views/                          # ส่วนแสดงผลหน้าเว็บ (HTML Templates)
│   ├── check-status.php
│   ├── form.php
│   ├── payment.php
│   ├── profile.php
│   └── start.php
├── .env.example                    # ไฟล์ตัวอย่างการตั้งค่า Environment และ Omise API Keys
├── .gitignore
├── composer.json                   # ไฟล์ระบุ Dependencies (omise/omise-php)
├── docker-compose.yml
└── Dockerfile
```

---

## 🚀 Getting Started (วิธีการติดตั้งและรันโปรเจกต์)

### 1. เตรียมระบบฐานข้อมูลกลาง (Prerequisite)
โปรเจกต์นี้เชื่อมต่อกับ MySQL ผ่าน External Network ชื่อ `shared_db_net` (ต้องรัน Container ของ MySQL และ phpMyAdmin หลักไว้ก่อน)

### 2. Clone โปรเจกต์ลงเครื่อง
```bash
git clone https://github.com/nuttarin-projects/admission.git
cd admission
```

### 3. ตั้งค่า Environment Variables
คัดลอกไฟล์ `.env.example` เป็น `.env` และระบุข้อมูลฐานข้อมูล รวมถึง **Omise Public Key / Secret Key** (สามารถสมัครบัญชีทดสอบได้ที่ [Omise Dashboard](https://omise.co)):
```bash
cp .env.example .env
```

### 4. สร้าง Container และติดตั้ง Dependencies ผ่าน Composer
```bash
# Build และรัน Container
docker compose up -d --build

# ติดตั้ง Omise PHP SDK ผ่าน Composer ภายใน Container
docker exec -it php-apache-mvc composer install
```

### 5. นำเข้าฐานข้อมูล (Import Database)
1. เปิด **phpMyAdmin** ผ่านเบราว์เซอร์ที่: `http://localhost:8080`
2. เข้าสู่ระบบด้วยชื่อผู้ใช้และรหัสผ่านฐานข้อมูลของคุณ
3. สร้างฐานข้อมูลชื่อ `admission` และทำการ **Import** ไฟล์จากโฟลเดอร์ `database/admission.sql`

### 6. การทดสอบ Webhook บนเครื่อง Local (Optional)
หากต้องการทดสอบรับ Webhook (`charge.complete`) จาก Omise บนเครื่อง Local สามารถเปิด Tunnel ผ่าน Docker ได้ดังนี้:
```bash
docker run --rm -it -e NGROK_AUTHTOKEN=YOUR_AUTHTOKEN ngrok/ngrok:latest http host.docker.internal:8001
```
จากนั้นนำลิงก์ Public URL ที่ได้ไปตั้งค่าในเมนู **Webhooks** ของ Omise Dashboard:
`https://ngrok-free.dev`

### 7. เข้าใช้งานระบบ
- **หน้าเว็บไซต์หลัก:** `http://localhost:8001`
- **phpMyAdmin:** `http://localhost:8080`

---

## ⚙️ Useful Docker Commands (คำสั่งจัดการเบื้องต้น)
- **หยุดการทำงานชั่วคราว (เมื่อเลิกใช้งานรายวัน):**
  ```bash
  docker compose stop
  ```
- **เปิดใช้งานต่อ:**
  ```bash
  docker compose start
  ```
- **ปิดและลบ Container ของเว็บ:**
  ```bash
  docker compose down
  ```
