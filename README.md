# International Human Rights Organization Lanka (IHROL)
### Official NGO Portal, Member Directory, Secured QR Verification & ID Card Generator

> **Registration Number:** G A 00263759  
> **Motto:** *"Respect Rights Womb To Tomb"*  
> **Head Office:** No. 741/B, Lankaramaya, Sirimawo Bandaranayaka Mawatha, Grandpass, Colombo 14, Sri Lanka.  
> **Hotline:** +94 70 234 0424 | **Email:** hrolankaorganization@gmail.com

---

## 🌟 Key Features

1. **Official NGO Homepage (`index.php`)**:
   - Prestigious, trilingual (English, Sinhala, Tamil) responsive landing page.
   - Live Public Member & Official Verification Search Widget right on the homepage.
   - Core Mission Pillars, Organizational statistics, and Contact inquiry portal.

2. **Secured Digital Verification Profile (`verify.php`)**:
   - Direct destination when a member's ID card QR code is scanned using any smartphone.
   - Displays official credential seal, active verification badge, full member particulars, organization registration, and authentic statements.

3. **Authentic Canva-Connected ID Card Generator (`id_card.php`)**:
   - Uses the official high-resolution Canva background template (`canva_front_template.jpg`).
   - Automatically positions member photo, full name, designation, NIC, DOB, Ref No, address, and live dynamic QR code.
   - 1-Click Print & High-Resolution PNG Download.
   - Built-in "Upload Original Blank Template" section to replace or update templates anytime.

4. **Comprehensive Admin Dashboard (`dashboard.php`)**:
   - Real-time search across Name, NIC, Phone, and Reference Numbers.
   - Full CRUD operations (Add, Edit, Delete members).
   - Instant Bulk CSV Import and Export.
   - Dedicated Photo & Scanned IC Upload tool for every member.

---

## 🚀 Live Hosting Deployment Guide (How to host online for FREE)

This application is built with standard **PHP & MySQL**, making it deployable on any web host.

### Option A: Deploy on Railway / Render (Modern Cloud Hosting)
1. Push this repository to your **GitHub** account:
   ```bash
   git remote add origin https://github.com/YOUR_USERNAME/ihrol-lanka.git
   git branch -M main
   git push -u origin main
   ```
2. Go to [Railway.app](https://railway.app) or [Render.com](https://render.com).
3. Connect your GitHub repository.
4. Add a MySQL Database service.
5. Import `hro_db.sql` into the database.
6. The app automatically detects environment variables (`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME` or `MYSQL_URL`) defined in `config/db.php`.

### Option B: Deploy on Free PHP/MySQL Hosting (e.g. InfinityFree / 000webhost / cPanel)
1. Sign up on [InfinityFree.com](https://www.infinityfree.com) (100% Free PHP & MySQL hosting).
2. Go to **phpMyAdmin** in your control panel and import `hro_db.sql`.
3. Upload all files into the `htdocs/` folder via FTP or File Manager.
4. Enter your live database credentials in `config/db.php`.
5. Your website will be live worldwide with a public domain/subdomain!

---

## 💻 Local Setup (XAMPP on Windows)

1. Clone or copy files into `C:\xampp\htdocs\hro` (or `D:\xampp\htdocs\hro`).
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin/` in your browser.
4. Create a database named `hro_db` and import `hro_db.sql`.
5. Open `http://localhost/hro/` to visit the homepage!

---

## 📂 Project Structure

```
├── api/
│   ├── add_member.php            # Add new member API
│   ├── delete_member.php         # Delete member API
│   ├── export_csv.php            # Export members to CSV
│   ├── get_members.php           # Categorized live search & pagination API
│   ├── import_csv.php            # Bulk CSV import API
│   ├── update_member.php         # Update member details API
│   ├── upload_member_image.php   # Upload member photo / IC image API
│   └── upload_template.php       # Upload original blank Canva template API
├── assets/
│   ├── css/style.css             # Main styling
│   ├── images/                   # Official logo, signature, and templates
│   └── js/
│       ├── app.js                # Core frontend dashboard logic
│       ├── html2canvas.min.js    # Client-side card image export
│       └── qrcode.min.js         # Client-side dynamic QR generator
├── config/
│   └── db.php                    # Cloud-ready database connection
├── uploads/                      # Member photos and uploaded ID cards
├── dashboard.php                 # Admin management dashboard
├── hro_db.sql                    # Complete database export
├── id_card.php                   # Official ID Card viewer & print engine
├── index.php                     # Official IHROL NGO Homepage
├── verify.php                    # Public QR mobile verification profile
└── README.md                     # Documentation
```

---
© 2026 International Human Rights Organization Lanka (IHROL). Regd. No. G A 00263759. All Rights Reserved.
